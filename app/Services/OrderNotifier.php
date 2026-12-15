<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Уведомление о новом заказе: Telegram и/или email. Ошибка уведомления не ломает оформление заказа. */
class OrderNotifier
{
    public function send(Order $order): void
    {
        $lines = collect($order->items)->map(fn ($i) => "• {$i['name']} ({$i['sku']}) × {$i['qty']} = ".($i['price'] * $i['qty']).' грн')->implode("\n");
        $text = "🛒 Нове замовлення {$order->number}\n{$order->name}, {$order->phone}\n{$order->city}, {$order->delivery_point}\n\n{$lines}\n\nРазом: {$order->total} грн"
            .($order->comment ? "\nКоментар: {$order->comment}" : '')
            ."\n\n".url('/admin/orders/'.$order->id.'/edit');

        $token = config('services.telegram.bot_token');
        $chat = config('services.telegram.chat_id');
        if ($token && $chat) {
            try {
                Http::timeout(8)->asForm()->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chat,
                    'text' => $text,
                    'disable_web_page_preview' => 'true',
                ])->throw();
            } catch (\Throwable $e) {
                Log::warning('Telegram notification failed', ['order' => $order->number, 'error' => $e->getMessage()]);
            }
        }

        if ($to = config('services.orders.email')) {
            try {
                Mail::raw($text, fn ($m) => $m->to($to)->subject("Нове замовлення {$order->number}"));
            } catch (\Throwable $e) {
                Log::warning('Order email failed', ['order' => $order->number, 'error' => $e->getMessage()]);
            }
        }
    }
}
