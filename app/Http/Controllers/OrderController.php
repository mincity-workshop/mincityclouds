<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Services\MidtransService;
use App\Services\TelegramService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(Request $request, MidtransService $midtrans, TelegramService $telegram): JsonResponse
    {
        $catalog = collect(config('mincity.packages'))->concat(config('mincity.products'));
        $codes = $catalog->pluck('code')->implode(',');

        $validated = $request->validate([
            'item_code' => ['required', 'string', 'in:'.$codes],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:120'],
            'customer_whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'subdomain' => ['nullable', 'string', 'max:63', 'regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/'],
            'nsm' => ['nullable', 'string', 'max:30'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'rdm_token' => ['nullable', 'string', 'max:255'],
        ], [
            'customer_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
        ]);

        $item = $catalog->firstWhere('code', $validated['item_code']);
        $isRdm = (bool) ($item['is_rdm'] ?? false);

        if ($isRdm) {
            $request->validate([
                'subdomain' => ['required', 'string', 'max:63', 'regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/'],
                'nsm' => ['required', 'string', 'max:30'],
                'npsn' => ['required', 'string', 'max:30'],
                'rdm_token' => ['required', 'string', 'max:255'],
            ]);
        }

        // Ensure client session identity matches (simple session auth)
        $client = $request->session()->get('client');
        $name = $client['name'] ?? $validated['customer_name'];
        $email = strtolower($client['email'] ?? $validated['customer_email']);

        $invoiceId = $this->generateInvoiceId();
        $subdomain = ! empty($validated['subdomain'])
            ? strtolower($validated['subdomain']).'.mincity.my.id'
            : null;
        $jenjang = $item['code'] === 'rdm-ra' ? 'RA' : null;

        $order = Order::create([
            'invoice_id' => $invoiceId,
            'customer_name' => $name,
            'customer_email' => $email,
            'customer_whatsapp' => Order::normalizeWhatsapp($validated['customer_whatsapp']),
            'item_code' => $item['code'],
            'item_name' => $item['name'],
            'price' => $item['price'],
            'status' => 'pending',
            'payment_url' => $item['payment_url'] ?? null,
            'service_url' => null,
            'subdomain' => $subdomain,
            'nsm' => $isRdm ? ($validated['nsm'] ?? null) : null,
            'npsn' => $isRdm ? ($validated['npsn'] ?? null) : null,
            'jenjang' => $jenjang,
            'rdm_token' => $isRdm ? ($validated['rdm_token'] ?? null) : null,
        ]);

        $snapToken = null;
        $paymentUrl = $order->payment_url;
        $waUrl = null;

        if ($midtrans->enabled()) {
            try {
                $transaction = $midtrans->createTransaction($order);
                $snapToken = $transaction['token'];
                $paymentUrl = $transaction['redirect_url'] ?: $paymentUrl;
                $order->update(['payment_url' => $paymentUrl]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if (empty($paymentUrl) || $paymentUrl === '#' || ($midtrans->enabled() && ! $snapToken)) {
            $phone = config('mincity.brand.whatsapp');
            $msg = "Assalamu'alaikum Admin Mincity Cloud, saya telah memesan produk:\n"
                ."ID: {$order->invoice_id}\n"
                ."Produk: {$order->item_name}\n"
                ."Total: {$order->formatted_price}\n"
                .'Mohon info pembayaran.';
            $waUrl = 'https://wa.me/'.$phone.'?text='.rawurlencode($msg);
        }

        $telegramMessage = implode("\n", [
            '🛒 <b>Order Baru Masuk</b>',
            'Invoice: <code>'.e($order->invoice_id).'</code>',
            'Nama: '.e($order->customer_name),
            'Email: '.e($order->customer_email),
            'WhatsApp: '.e($order->customer_whatsapp ?: '-'),
            'Layanan: '.e($order->item_name),
            'Harga: '.e($order->formatted_price),
            'Status: '.e($order->status),
            'Jenjang: '.e($order->jenjang ?: '-'),
            'Subdomain: '.e($order->subdomain ?: '-'),
            'Pembayaran: '.($snapToken ? 'Midtrans Snap' : (($paymentUrl && $paymentUrl !== '#') ? 'Link pembayaran' : 'WhatsApp/manual')),
        ]);
        dispatch(fn () => $telegram->send($telegramMessage))->afterResponse();

        return response()->json([
            'ok' => true,
            'invoice_id' => $order->invoice_id,
            'snap_token' => $snapToken,
            'payment_url' => ($paymentUrl && $paymentUrl !== '#') ? $paymentUrl : null,
            'whatsapp_url' => $waUrl,
            'redirect' => route('client.dashboard'),
        ]);
    }

    public function midtransNotification(Request $request, MidtransService $midtrans, TelegramService $telegram): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Ignored: invalid signature.']);
        }

        $order = Order::where('invoice_id', (string) ($payload['order_id'] ?? ''))->first();

        if (! $order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        if ((int) $order->price !== (int) ($payload['gross_amount'] ?? 0)) {
            return response()->json(['message' => 'Amount mismatch.'], 400);
        }

        $statusCode = (string) ($payload['status_code'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? '');

        $status = null;
        if (in_array($transactionStatus, ['capture', 'settlement'], true)) {
            if ($transactionStatus === 'capture' && $fraudStatus === 'challenge') {
                $status = 'pending';
            } elseif ($statusCode === '200') {
                $status = 'processing';
            }
        } elseif ($transactionStatus === 'pending') {
            $status = 'pending';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $status = 'cancelled';
        }

        $oldStatus = $order->status;
        $newStatus = $status ?? $order->status;

        $update = [
            'status' => $newStatus,
            'payment_method' => $paymentType ?: $order->payment_method,
            'payment_id' => (string) ($payload['transaction_id'] ?? $order->payment_id ?? ''),
        ];

        if ($order->isRdm() && in_array($newStatus, ['processing', 'active'], true) && ! $order->expires_at) {
            $update['expires_at'] = now()->addYear()->toDateString();
        }

        $order->update($update);

        if ($oldStatus !== $newStatus) {
            $emoji = match ($newStatus) {
                'processing', 'active' => '✅',
                'cancelled' => '❌',
                default => 'ℹ️',
            };
            $telegram->send(implode("\n", [
                $emoji.' <b>Update Pembayaran Midtrans</b>',
                'Invoice: <code>'.e($order->invoice_id).'</code>',
                'Nama: '.e($order->customer_name),
                'Layanan: '.e($order->item_name),
                'Total: '.e($order->formatted_price),
                'Status: '.e($oldStatus).' → '.e($newStatus),
                'Metode: '.e($paymentType ?: '-'),
                'Transaction ID: '.e((string) ($payload['transaction_id'] ?? '-')),
            ]));
        }

        return response()->json(['message' => 'Notification handled.']);
    }

    public function invoice(Request $request, string $invoice): View
    {
        $order = $this->findAuthorizedOrder($request, $invoice);

        return view('orders.invoice', [
            'order' => $order,
            'brand' => config('mincity.brand'),
            'logoUrl' => Setting::logoUrl(),
        ]);
    }

    public function download(Request $request, string $invoice)
    {
        $order = $this->findAuthorizedOrder($request, $invoice);
        $nsmPart = $order->nsm ?: 'NONNSM';
        $fileName = $nsmPart.'_invoice_'.$order->invoice_id.'.pdf';

        $logoPath = extension_loaded('gd') ? $this->resolveLogoPath() : '';

        $pdf = Pdf::loadView('orders.invoice_pdf', [
            'order' => $order,
            'brand' => config('mincity.brand'),
            'logoPath' => $logoPath,
        ])->setPaper('a4');

        return $pdf->download($fileName);
    }

    private function findAuthorizedOrder(Request $request, string $invoice): Order
    {
        $order = Order::where('invoice_id', $invoice)->firstOrFail();
        $client = $request->session()->get('client');
        $isAdmin = $request->session()->get('is_admin') === true;
        $isOwner = $client && strtolower($client['email']) === strtolower($order->customer_email);
        abort_unless($isAdmin || $isOwner, 403);

        return $order;
    }

    private function resolveLogoPath(): string
    {
        $setting = Setting::get('company_logo');
        if ($setting && file_exists(public_path($setting))) {
            return public_path($setting);
        }
        $default = public_path('assets/logo-mincity-cloud.png');

        return file_exists($default) ? $default : '';
    }

    private function generateInvoiceId(): string
    {
        do {
            $id = 'INV-'.str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (Order::where('invoice_id', $id)->exists());

        return $id;
    }
}
