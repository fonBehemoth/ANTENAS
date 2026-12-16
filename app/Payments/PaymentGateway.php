<?php

namespace App\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

/** Платіжний провайдер. Новий (monobank, Stripe…) додається класом і рядком у config/shop.php. */
interface PaymentGateway
{
    /** Посилання на оплату для покупця або null, якщо оплата не онлайн (посилання надсилає продавець). */
    public function createPayment(Order $order): ?string;

    /** Обробка повідомлення від провайдера про оплату. Має сам перевіряти підпис. */
    public function handleWebhook(Request $request): void;
}
