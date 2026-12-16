<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Заявка на кастомну антену (форма «Кастомні антени»). */
class CustomRequest extends Model
{
    protected $fillable = ['name', 'phone', 'frequency', 'connector', 'cable', 'task', 'is_done', 'admin_note'];

    protected function casts(): array
    {
        return ['is_done' => 'boolean'];
    }
}
