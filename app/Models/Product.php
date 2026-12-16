<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    public const TYPES = [
        'yagi' => 'Яґі',
        'lpda' => 'Логоперіодичні',
        'omni' => 'Всеспрямовані',
        'patch' => 'Патч / панельні',
    ];

    protected $fillable = [
        'name', 'slug', 'sku', 'type', 'image', 'gallery', 'elements', 'gain', 'beam',
        'description', 'short_description', 'specs', 'base_price', 'prices', 'old_price', 'frequencies', 'freq_any', 'option_rules',
        'is_active', 'in_stock', 'is_featured', 'sort', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'frequencies' => 'array',
            'freq_any' => 'boolean',
            'prices' => 'array',
            'option_rules' => 'array',
            'specs' => 'array',
            'is_active' => 'boolean',
            'in_stock' => 'boolean',
            'is_featured' => 'boolean',
            'gain' => 'float',
        ];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true)->latest();
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    /** @return array<int,string> */
    public function galleryUrls(): array
    {
        return collect([$this->image, ...($this->gallery ?? [])])->filter()->map(fn ($p) => Storage::disk('public')->url($p))->values()->all();
    }

    /**
     * Значення параметра, доступні для цього товару.
     * Немає правила — усі; порожній список — параметр не показується.
     */
    public function allowedValues(OptionGroup $group): \Illuminate\Support\Collection
    {
        $rule = ($this->option_rules ?? [])[$group->key] ?? null;

        return $rule === null ? $group->values : $group->values->whereIn('code', $rule)->values();
    }

    protected function optionRules(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::set(fn ($v) => $v === null ? null : json_encode(
            collect(is_string($v) ? json_decode($v, true) : $v)->map(fn ($codes) => array_values(array_map('strval', (array) $codes)))->all(),
            JSON_UNESCAPED_UNICODE
        ));
    }

    /** Ціна у валюті; null — у цій валюті товар не продається. */
    public function priceIn(string $currency): ?int
    {
        if ($currency === config('shop.base_currency')) {
            return (int) $this->base_price;
        }
        $v = ($this->prices ?? [])[$currency] ?? null;

        return $v === null || $v === '' ? null : (int) $v;
    }

    /** Межі частот: [мін, макс]. */
    public function freqBounds(): array
    {
        $f = array_map('intval', $this->frequencies ?? []);

        return $f ? [min($f), max($f)] : [0, 0];
    }

    /** Чи можна замовити цю антену на частоту $mhz. */
    public function acceptsFreq(int $mhz): bool
    {
        if ($this->freq_any) {
            [$lo, $hi] = $this->freqBounds();

            return $mhz >= $lo && $mhz <= $hi;
        }

        return in_array($mhz, array_map('intval', $this->frequencies ?? []), true);
    }

    public function freqRange(): string
    {
        $f = array_map('intval', $this->frequencies ?? []);

        return $f ? (min($f) === max($f) ? min($f) : min($f).'–'.max($f)).' МГц' : '';
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
