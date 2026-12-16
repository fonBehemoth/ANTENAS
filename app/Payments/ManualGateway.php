<?php

namespace App\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

/** Поточний режим: продавець підтверджує замовлення й сам надсилає посилання на оплату. */
class ManualGateway implements PaymentGateway
{
    public function createPayment(Order $order): ?string
    {
        return null;
    }

    public function handleWebhook(Request $request): void
    {
        abort(404);
    }
}
