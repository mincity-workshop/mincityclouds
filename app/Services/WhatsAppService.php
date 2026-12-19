<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function enabled(): bool
    {
        return filled(config('services.whatsapp.access_token'))
            && filled(config('services.whatsapp.phone_number_id'));
    }

    public function send(string $to, string $message): bool
    {
        $to = Order::normalizeWhatsapp($to);

        if (! $to || ! $this->enabled()) {
            Log::info('WhatsApp notification skipped', [
                'to' => $to,
                'reason' => ! $to ? 'invalid number' : 'gateway not configured',
            ]);

            return false;
        }

        $version = config('services.whatsapp.version', 'v21.0');
        $phoneId = config('services.whatsapp.phone_number_id');
        $token = config('services.whatsapp.access_token');

        try {
            $response = Http::timeout(15)
                ->withToken($token)
                ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'text',
                    'text' => ['body' => $message],
                ]);

            if (! $response->successful()) {
                Log::warning('WhatsApp notification failed', [
                    'to' => $to,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('WhatsApp notification exception', [
                'to' => $to,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
