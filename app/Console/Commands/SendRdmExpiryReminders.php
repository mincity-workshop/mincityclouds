<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\TelegramService;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class SendRdmExpiryReminders extends Command
{
    protected $signature = 'rdm:expiry-reminders {--days=14 : Kirim pengingat N hari sebelum masa aktif berakhir}';

    protected $description = 'Kirim pengingat WhatsApp 2 pekan sebelum masa aktif layanan RDM berakhir';

    public function handle(WhatsAppService $whatsapp, TelegramService $telegram): int
    {
        $days = max(1, (int) $this->option('days'));
        $targetDate = now()->addDays($days)->toDateString();

        $orders = Order::query()
            ->where('item_code', 'like', 'rdm-%')
            ->whereIn('status', ['processing', 'active'])
            ->whereDate('expires_at', $targetDate)
            ->whereNull('wa_reminder_sent_at')
            ->whereNotNull('customer_whatsapp')
            ->get();

        if ($orders->isEmpty()) {
            $this->info('Tidak ada pengingat yang perlu dikirim.');

            return self::SUCCESS;
        }

        foreach ($orders as $order) {
            $message = implode("\n", [
                "Assalamu'alaikum {$order->customer_name},",
                '',
                'Pengingat Mincity Cloud: masa aktif layanan RDM Anda akan berakhir pada '.$order->expires_at->format('d M Y').' (2 pekan lagi).',
                '',
                'Invoice: '.$order->invoice_id,
                'Layanan: '.$order->item_name,
                'Domain: '.($order->subdomain ?: '-'),
                '',
                'Silakan perpanjang sebelum masa aktif berakhir agar layanan tetap aktif.',
                'Jika sudah memperpanjang, abaikan pesan ini.',
                '',
                'Salam,',
                'Admin Mincity Cloud',
            ]);

            if ($whatsapp->send($order->customer_whatsapp, $message)) {
                $order->update(['wa_reminder_sent_at' => now()]);
                $this->info("Terkirim: {$order->invoice_id} → {$order->customer_whatsapp}");
            } else {
                $this->warn("Gagal: {$order->invoice_id} → {$order->customer_whatsapp}");
                $telegram->send('⚠️ <b>Gagal kirim pengingat WhatsApp RDM</b>'."\n"
                    .'Invoice: <code>'.e($order->invoice_id).'</code>'."\n"
                    .'WA: '.e($order->customer_whatsapp ?: '-')."\n"
                    .'Expired: '.e(optional($order->expires_at)->toDateString() ?: '-'));
            }
        }

        return self::SUCCESS;
    }
}
