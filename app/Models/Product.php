<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const TYPES = [
        'yagi' => 'Яги',
        'lpda' => 'Логопериодическая',
        'omni' => 'Всенаправленная',
        'patch' => 'Патч / панель',
    ];

    protected $fillable = [
        'name', 'slug', 'type', 'image', 'gallery', 'elements', 'gain', 'beam',
        'description', 'base_price', 'frequencies', 'is_active', 'sort',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'frequencies' => 'array',
            'is_active' => 'boolean',
            'gain' => 'float',
        ];
    }
}
