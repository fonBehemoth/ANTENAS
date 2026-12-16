<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Services\Catalog;
use App\Services\OrderNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'featured' => Product::visible()->where('is_featured', true)->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_n')->orderBy('sort')->take(8)->get(),
            'posts' => Post::published()->take(3)->get(),
        ]);
    }

    public function catalog(Request $request)
    {
        $all = Product::visible()->get();
        $q = Product::visible()->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_n');

        $f = $request->validate([
            'type' => ['nullable', 'array'], 'type.*' => ['string', 'max:20'],
            'min' => ['nullable', 'integer', 'min:0'], 'max' => ['nullable', 'integer', 'min:0'],
            'freq' => ['nullable', 'integer', 'min:1'],
            'stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:popular,cheap,expensive,name'],
            'view' => ['nullable', 'in:grid,list'],
        ]);
        if (! empty($f['type'])) {
            $q->whereIn('type', $f['type']);
        }
        if (isset($f['min'])) {
            $q->where('base_price', '>=', $f['min']);
        }
        if (isset($f['max'])) {
            $q->where('base_price', '<=', $f['max']);
        }
        if (! empty($f['stock'])) {
            $q->where('in_stock', true);
        }
        match ($f['sort'] ?? 'popular') {
            'cheap' => $q->orderBy('base_price'),
            'expensive' => $q->orderByDesc('base_price'),
            'name' => $q->orderBy('name'),
            default => $q->orderBy('sort'),
        };
        $match = $q->get();
        if (! empty($f['freq'])) {
            $match = $match->filter(fn ($p) => $p->acceptsFreq((int) $f['freq']))->values();
        }
        $matchIds = $match->pluck('id')->all();
        // Усі товари в DOM (фільтр працює миттєво в браузері), невідповідні приховані; порядок як у сортуванні.
        $products = $match->concat(
            Product::visible()->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_n')
                ->whereNotIn('id', $matchIds ?: [0])->orderBy('sort')->get()
        );

        $freqs = $all->where('freq_any', false)->flatMap(fn ($p) => array_map('intval', $p->frequencies ?? []))->unique()->sort()
            ->mapWithKeys(fn ($fr) => [$fr => $all->filter(fn ($p) => $p->acceptsFreq($fr))->count()]);

        return view('catalog', [
            'products' => $products,
            'matchIds' => $matchIds,
            'f' => $f + ['sort' => 'popular', 'view' => 'grid'],
            'types' => $all->countBy('type'),
            'freqs' => $freqs,
            'priceMin' => (int) $all->min('base_price'),
            'priceMax' => (int) $all->max('base_price'),
        ]);
    }

    public function product(Product $product, Catalog $catalog)
    {
        abort_unless($product->is_active, 404);
        $product->loadAvg('approvedReviews as rating', 'rating')->loadCount('approvedReviews as reviews_n');

        return view('product', [
            'p' => $product,
            'reviews' => $product->approvedReviews()->take(30)->get(),
            'options' => $catalog->options($product),
            'related' => Product::visible()->whereKeyNot($product->id)->orderByRaw('type = ? desc', [$product->type])->orderBy('sort')->take(4)->get(),
        ]);
    }

    public function search(Request $request)
    {
        $term = Str::limit(trim((string) $request->query('q')), 80, '');
        $products = $term === '' ? collect() : Product::visible()
            ->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%"))
            ->orderBy('sort')->get();

        return view('search', ['term' => $term, 'products' => $products]);
    }

    public function cart(Catalog $catalog)
    {
        return view('cart', ['products' => $catalog->products()]);
    }

    public function favorites(Catalog $catalog)
    {
        return view('favorites', ['products' => $catalog->products()]);
    }

    public function review(Request $request, Product $product)
    {
        if (filled($request->input('website'))) {
            return back();
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'text' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        $product->reviews()->create(['name' => strip_tags($data['name']), 'rating' => $data['rating'], 'text' => strip_tags($data['text'])]);

        return redirect()->to(route('product', $product).'#reviews')->with('review_sent', true);
    }

    public function order(Request $request, Catalog $catalog, OrderNotifier $notifier): JsonResponse
    {
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\-\s]{7,40}$/'],
            'city' => ['required', 'string', 'max:120'],
            'delivery_point' => ['required', 'string', 'max:160'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'country' => ['nullable', 'string', 'size:2'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.product' => ['required', 'integer'],
            'items.*.freq' => ['required', 'integer'],
            'items.*.opts' => ['array'],
            'items.*.opts.*' => ['string', 'max:20'],
            'items.*.qty' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        // Ціна — за країною доставки (не за IP). Поки продаємо лише в Україну.
        $country = strtoupper($data['country'] ?? 'UA');
        $region = \App\Support\Region::forCountry($country)
            ?? throw \Illuminate\Validation\ValidationException::withMessages(['country' => 'Доставка в цю країну поки недоступна.']);
        $items = array_map(fn ($i) => $catalog->price($i, $region['currency']), $data['items']);
        $total = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $items));

        $order = DB::transaction(function () use ($data, $items, $total, $region, $country) {
            $order = Order::create([
                'number' => 'tmp-'.Str::random(10),
                'name' => strip_tags($data['name']),
                'phone' => $data['phone'],
                'city' => strip_tags($data['city']),
                'delivery_point' => strip_tags($data['delivery_point']),
                'comment' => isset($data['comment']) ? strip_tags($data['comment']) : null,
                'items' => $items,
                'total' => $total,
                'currency' => $region['currency'],
                'country' => $country,
                'payment_provider' => app(\App\Payments\PaymentManager::class)->forCurrency($region['currency']),
            ]);
            $order->update(['number' => 'IL-'.str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)]);

            return $order;
        });

        $notifier->send($order);

        return response()->json(['ok' => true, 'number' => $order->number, 'message' => SiteSetting::get()['order_success']]);
    }

    public function custom()
    {
        return view('custom');
    }

    public function customRequest(Request $request, OrderNotifier $notifier): JsonResponse
    {
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\-\s]{7,40}$/'],
            'frequency' => ['nullable', 'string', 'max:80'],
            'connector' => ['nullable', 'string', 'max:80'],
            'cable' => ['nullable', 'string', 'max:80'],
            'task' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        $req = \App\Models\CustomRequest::create(array_map(fn ($v) => is_string($v) ? strip_tags($v) : $v, $data));
        $notifier->sendCustom($req);

        return response()->json(['ok' => true, 'message' => \App\Models\SiteSetting::get()['custom_success'] ?? '']);
    }
}
