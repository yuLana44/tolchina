<?php

namespace App\Services;

use App\Models\Order;
use YooKassa\Client;
use YooKassa\Model\PaymentInterface;

class YooKassaService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setAuth(
            config('yookassa.shop_id'),
            config('yookassa.secret_key')
        );
    }

    /**
     * Создать платёж и вернуть URL для редиректа.
     */
    public function createPayment(Order $order): ?string
    {
        $returnUrl = url(config('yookassa.return_url') . '?order_id=' . $order->id);
        $amount = number_format((float) $order->amount, 2, '.', ''); // рубли, формат для ЮKassa
        $description = 'Билет на каток и бронирование коньков — ' . $order->full_name;

        $payment = $this->client->createPayment(
            [
                'amount' => [
                    'value' => $amount,
                    'currency' => 'RUB',
                ],
                'confirmation' => [
                    'type' => 'redirect',
                    'return_url' => $returnUrl,
                ],
                'capture' => true,
                'description' => $description,
                'metadata' => [
                    'order_id' => (string) $order->id,
                ],
            ],
            uniqid('', true)
        );

        if ($payment && $payment->getStatus() !== 'canceled') {
            $order->update([
                'yookassa_payment_id' => $payment->getId(),
            ]);
            return $payment->getConfirmation()?->getConfirmationUrl();
        }

        return null;
    }

    public function getPaymentInfo(string $paymentId): ?PaymentInterface
    {
        try {
            return $this->client->getPaymentInfo($paymentId);
        } catch (\Throwable) {
            return null;
        }
    }
}
