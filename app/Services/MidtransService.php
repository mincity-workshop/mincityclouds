<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function enabled(): bool
    {
        return filled(config('midtrans.server_key')) && filled(config('midtrans.client_key'));
    }

    public function createTransaction(Order $order): array
    {
        if (! $this->enabled()) {
            throw new RuntimeException('Kredensial Midtrans belum dikonfigurasi.');
        }

        $response = Http::withBasicAuth(config('midtrans.server_key'), '')
            ->asJson()
            ->timeout(20)
            ->post($this->snapUrl().'/transactions', [
                'transaction_details' => [
                    'order_id' => $order->invoice_id,
                    'gross_amount' => (int) $order->price,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email' => $order->customer_email,
                ],
                'item_details' => [
                    [
                        'id' => $order->item_code,
                        'name' => $order->item_name,
                        'price' => (int) $order->price,
                        'quantity' => 1,
                    ],
                ],
                'callbacks' => [
                    'finish' => route('orders.finish'),
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal membuat transaksi Midtrans: '.$response->body());
        }

        $data = $response->json();

        if (empty($data['token'])) {
            throw new RuntimeException('Token Snap Midtrans tidak diterima.');
        }

        return [
            'token' => $data['token'],
            'redirect_url' => $data['redirect_url'] ?? null,
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = config('midtrans.server_key');
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');

        if (blank($serverKey) || $orderId === '' || $statusCode === '' || $grossAmount === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
        $received = (string) ($payload['signature_key'] ?? '');

        return hash_equals($expected, $received);
    }

    private function snapUrl(): string
    {
        return config('midtrans.is_production')
            ? 'https://api.midtrans.com/snap/v1'
            : 'https://api.sandbox.midtrans.com/snap/v1';
    }
}
