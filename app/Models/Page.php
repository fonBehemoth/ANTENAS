<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'body', 'meta_title', 'meta_description', 'in_topbar', 'in_footer', 'is_published', 'sort'];

    protected function casts(): array
    {
        return ['in_topbar' => 'boolean', 'in_footer' => 'boolean', 'is_published' => 'boolean'];
    }

    public function url(): string
    {
        return route('page', $this->slug);
    }
}
