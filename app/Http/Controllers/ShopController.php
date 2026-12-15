<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SiteSetting;
use App\Services\Catalog;
use App\Services\OrderNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function index(Catalog $catalog)
    {
        $s = SiteSetting::get();

        return view('shop', [
            's' => $s,
            'shop' => [
                'products' => $catalog->products(),
                'options' => $catalog->options(),
                'types' => \App\Models\Product::TYPES,
                'ok' => $s['order_success'],
            ],
        ]);
    }

    public function order(Request $request, Catalog $catalog, OrderNotifier $notifier): JsonResponse
    {
        // Ловушка для ботов: скрытое поле должно остаться пустым.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\-\s]{7,40}$/'],
            'city' => ['required', 'string', 'max:120'],
            'delivery_point' => ['required', 'string', 'max:160'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.product' => ['required', 'integer'],
            'items.*.freq' => ['required', 'integer'],
            'items.*.opts' => ['array'],
            'items.*.opts.*' => ['string', 'max:20'],
            'items.*.qty' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $items = array_map(fn ($i) => $catalog->price($i), $data['items']);
        $total = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $items));

        $order = DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'number' => 'tmp-'.Str::random(10),
                'name' => strip_tags($data['name']),
                'phone' => $data['phone'],
                'city' => strip_tags($data['city']),
                'delivery_point' => strip_tags($data['delivery_point']),
                'comment' => isset($data['comment']) ? strip_tags($data['comment']) : null,
                'items' => $items,
                'total' => $total,
            ]);
            $order->update(['number' => 'IL-'.str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)]);

            return $order;
        });

        $notifier->send($order);

        return response()->json(['ok' => true, 'number' => $order->number]);
    }
}
