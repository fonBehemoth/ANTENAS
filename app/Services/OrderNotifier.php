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

        $this->deliver($text, "Нове замовлення {$order->number}", $order->number);
    }

    public function sendCustom(\App\Models\CustomRequest $r): void
    {
        $text = "🛠 Заявка на кастомну антену #{$r->id}\n{$r->name}, {$r->phone}"
            .($r->frequency ? "\nЧастота: {$r->frequency}" : '')
            .($r->connector ? "\nРоз’єм: {$r->connector}" : '')
            .($r->cable ? "\nКабель: {$r->cable}" : '')
            ."\n\n{$r->task}\n\n".url('/admin/custom-requests/'.$r->id.'/edit');
        $this->deliver($text, "Кастомна антена: заявка #{$r->id}", 'custom-'.$r->id);
    }

    private function deliver(string $text, string $subject, string $ref): void
    {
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
                Log::warning('Telegram notification failed', ['ref' => $ref, 'error' => $e->getMessage()]);
            }
        }

        if ($to = config('services.orders.email')) {
            try {
                Mail::raw($text, fn ($m) => $m->to($to)->subject($subject));
            } catch (\Throwable $e) {
                Log::warning('Order email failed', ['ref' => $ref, 'error' => $e->getMessage()]);
            }
        }
    }
}
