<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'new' => 'Новый',
        'confirmed' => 'Подтверждён',
        'paid' => 'Оплачен',
        'shipped' => 'Отправлен',
        'done' => 'Выполнен',
        'cancelled' => 'Отменён',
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
        'items', 'total', 'status', 'payment_status', 'ttn', 'admin_note',
    ];

    protected function casts(): array
    {
        return ['items' => 'array'];
    }
}
