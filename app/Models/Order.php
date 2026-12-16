<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'new' => 'Нове',
        'confirmed' => 'Підтверджено',
        'paid' => 'Оплачено',
        'shipped' => 'Відправлено',
        'done' => 'Виконано',
        'cancelled' => 'Скасовано',
    ];

    public const STATUS_COLORS = [
        'new' => 'danger',
        'confirmed' => 'warning',
        'paid' => 'info',
        'shipped' => 'primary',
        'done' => 'success',
        'cancelled' => 'gray',
    ];

    protected $fillable = [
        'number', 'name', 'phone', 'city', 'delivery_point', 'comment',
        'items', 'total', 'currency', 'country', 'status', 'payment_status', 'payment_provider', 'payment_ref', 'ttn', 'admin_note',
    ];

    protected function casts(): array
    {
        return ['items' => 'array'];
    }
}
