<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptionValue extends Model
{
    protected $fillable = ['option_group_id', 'code', 'label', 'image', 'price_delta', 'price_deltas', 'excludes', 'is_default', 'is_active', 'sort'];

    protected function casts(): array
    {
        return ['price_deltas' => 'array', 
            'excludes' => 'array',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(OptionGroup::class, 'option_group_id');
    }

    /** Доплата у валюті; для іноземної валюти без значення — 0. */
    public function deltaIn(string $currency): int
    {
        return $currency === config('shop.base_currency')
            ? (int) $this->price_delta
            : (int) (($this->price_deltas ?? [])[$currency] ?? 0);
    }
}
