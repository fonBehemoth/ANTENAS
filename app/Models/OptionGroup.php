<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OptionGroup extends Model
{
    protected $fillable = ['key', 'title', 'sort'];

    public function values(): HasMany
    {
        return $this->hasMany(OptionValue::class)->orderBy('sort');
    }
}
