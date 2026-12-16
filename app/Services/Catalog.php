<?php

namespace App\Services;

use App\Models\OptionGroup;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Каталог для витрины и пересчёт цены на сервере.
 * Цена из браузера никогда не принимается: считаем заново по базе.
 */
class Catalog
{
    public function products(): array
    {
        return Product::where('is_active', true)->orderBy('sort')->get()->map(fn (Product $p) => [
            'id' => $p->id,
            'slug' => $p->slug,
            'name' => $p->name,
            'type' => $p->type,
            'img' => $p->image ? Storage::disk('public')->url($p->image) : null,
            'gallery' => collect($p->gallery ?? [])->map(fn ($g) => Storage::disk('public')->url($g))->values()->all(),
            'el' => $p->elements,
            'g' => $p->gain,
            'b' => $p->beam,
            'd' => $p->description,
            'p' => $p->base_price,
            'f' => array_values(array_map('intval', $p->frequencies ?? [])),
            'fa' => (bool) $p->freq_any,
        ])->all();
    }

    public function options(?Product $product = null): array
    {
        return OptionGroup::with(['values' => fn ($q) => $q->where('is_active', true)])->orderBy('sort')->get()
            ->map(fn (OptionGroup $g) => [
                'k' => $g->key,
                't' => $g->title,
                'v' => ($product ? $product->allowedValues($g) : $g->values)->map(fn ($v) => [
                    'c' => $v->code,
                    'l' => $v->label,
                    'i' => $v->image ? Storage::disk('public')->url($v->image) : null,
                    'd' => $v->price_delta,
                    'x' => array_values($v->excludes ?? []),
                    'def' => $v->is_default,
                ])->values()->all(),
            ])->filter(fn ($g) => count($g['v']))->values()->all();
    }

    /**
     * Проверяет одну позицию корзины и возвращает её с ценой и артикулом из базы.
     *
     * @param  array{product:int, freq:int, opts:array<string,string>, qty:int}  $item
     */
    public function price(array $item, ?string $currency = null): array
    {
        $product = Product::where('is_active', true)->find($item['product'] ?? 0);
        if (! $product || ! $product->acceptsFreq((int) ($item['freq'] ?? 0))) {
            throw ValidationException::withMessages(['items' => 'Товар або частота більше недоступні. Оновіть сторінку.']);
        }

        $currency ??= config('shop.base_currency');
        $price = $product->priceIn($currency);
        if ($price === null) {
            throw ValidationException::withMessages(['items' => "«{$product->name}» недоступний для доставки в цю країну."]);
        }
        $codes = [];
        $labels = [];
        foreach (OptionGroup::with(['values' => fn ($q) => $q->where('is_active', true)])->orderBy('sort')->get() as $group) {
            $allowed = $product->allowedValues($group);
            if ($allowed->isEmpty()) {
                continue;
            }
            $value = $allowed->firstWhere('code', $item['opts'][$group->key] ?? null);
            if (! $value) {
                throw ValidationException::withMessages(['items' => "Не обрано параметр «{$group->title}»."]);
            }
            $price += $value->deltaIn($currency);
            $codes[] = $value->code;
            $labels[] = "{$group->title}: {$value->label}";
            $excluded[$value->code] = $value->excludes ?? [];
        }
        foreach ($excluded ?? [] as $code => $ex) {
            if (array_intersect($ex, $codes)) {
                throw ValidationException::withMessages(['items' => 'Обрано несумісне поєднання параметрів.']);
            }
        }

        $freq = (int) $item['freq'];

        return [
            'product_id' => $product->id,
            'name' => "{$product->name}, {$freq} МГц",
            'sku' => strtoupper('IL-'.$product->slug.'-'.$freq.($codes ? '-'.implode('-', $codes) : '')),
            'options' => $labels,
            'qty' => max(1, min(50, (int) ($item['qty'] ?? 1))),
            'price' => max(0, $price),
        ];
    }
}
