<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\TelegramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::orderByDesc('created_at')->get();
        $catalog = collect(config('mincity.packages'))->concat(config('mincity.products'))->values();

        return view('admin.orders.index', [
            'orders' => $orders,
            'catalog' => $catalog,
            'brand' => config('mincity.brand'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $catalog = collect(config('mincity.packages'))->concat(config('mincity.products'));
        $codes = $catalog->pluck('code')->implode(',');

        $validated = $request->validate([
            'item_code' => ['required', 'string', 'in:'.$codes],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:120'],
            'customer_whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'status' => ['required', 'in:pending,processing,active,suspended,cancelled'],
            'invoice_date' => ['required', 'date'],
            'expires_at' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:60'],
            'payment_id' => ['nullable', 'string', 'max:120'],
            'subdomain' => ['nullable', 'string', 'max:63', 'regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/'],
            'nsm' => ['nullable', 'string', 'max:30'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'jenjang' => ['nullable', 'string', 'in:RA,MI,MTs,MA'],
            'rdm_token' => ['nullable', 'string', 'max:255'],
            'service_url' => ['nullable', 'url', 'max:255'],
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

        if ($validated['status'] === 'active' && empty($validated['service_url'])) {
            return back()->withErrors(['service_url' => 'URL layanan wajib diisi saat status Aktif.'])->withInput();
        }

        $subdomain = ! empty($validated['subdomain'])
            ? strtolower($validated['subdomain']).'.mincity.my.id'
            : null;
        $jenjang = $validated['jenjang'] ?? ($item['code'] === 'rdm-ra' ? 'RA' : null);

        $invoiceDate = Carbon::parse($validated['invoice_date']);
        $expiresAt = ! empty($validated['expires_at'])
            ? Carbon::parse($validated['expires_at'])
            : ($isRdm && in_array($validated['status'], ['processing', 'active'], true)
                ? $invoiceDate->copy()->addYear()
                : null);

        $order = Order::create([
            'invoice_id' => $this->generateInvoiceId(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => strtolower($validated['customer_email']),
            'customer_whatsapp' => Order::normalizeWhatsapp($validated['customer_whatsapp']),
            'item_code' => $item['code'],
            'item_name' => $item['name'],
            'price' => $item['price'],
            'status' => $validated['status'],
            'expires_at' => $expiresAt,
            'payment_url' => $item['payment_url'] ?? null,
            'payment_method' => $validated['payment_method'] ?? null,
            'payment_id' => $validated['payment_id'] ?? null,
            'service_url' => $validated['service_url'] ?? null,
            'subdomain' => $subdomain,
            'nsm' => $isRdm ? ($validated['nsm'] ?? null) : null,
            'npsn' => $isRdm ? ($validated['npsn'] ?? null) : null,
            'jenjang' => $jenjang,
            'rdm_token' => $isRdm ? ($validated['rdm_token'] ?? null) : null,
        ]);
        $order->created_at = $invoiceDate;
        $order->updated_at = now();
        $order->save();

        return back()->with('status', "Order manual {$order->invoice_id} berhasil ditambahkan.");
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'invoice_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:60'],
            'payment_id' => ['nullable', 'string', 'max:120'],
        ]);

        $order->created_at = Carbon::parse($data['invoice_date']);
        if ($request->has('payment_method')) {
            $order->payment_method = $data['payment_method'];
        }
        if ($request->has('payment_id')) {
            $order->payment_id = $data['payment_id'];
        }
        $order->save();

        return back()->with('status', "Data invoice {$order->invoice_id} diperbarui.");
    }

    public function edit(Order $order): View
    {
        $catalog = collect(config('mincity.packages'))->concat(config('mincity.products'))->values();

        return view('admin.orders.edit', [
            'order' => $order,
            'catalog' => $catalog,
            'brand' => config('mincity.brand'),
        ]);
    }

    public function updateDetails(Request $request, Order $order, TelegramService $telegram): RedirectResponse
    {
        $catalog = collect(config('mincity.packages'))->concat(config('mincity.products'));
        $allowedCodes = $catalog->pluck('code')->push($order->item_code)->filter()->unique()->implode(',');

        $data = $request->validate([
            'invoice_id' => ['required', 'string', 'max:50', 'unique:orders,invoice_id,'.$order->id],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:120'],
            'customer_whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'item_code' => ['required', 'string', 'in:'.$allowedCodes],
            'price' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:pending,processing,active,suspended,cancelled'],
            'invoice_date' => ['required', 'date'],
            'expires_at' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:60'],
            'payment_id' => ['nullable', 'string', 'max:120'],
            'payment_url' => ['nullable', 'string', 'max:500'],
            'service_url' => ['nullable', 'url', 'max:255'],
            'subdomain' => ['nullable', 'string', 'max:100'],
            'nsm' => ['nullable', 'string', 'max:30'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'jenjang' => ['nullable', 'string', 'in:RA,MI,MTs,MA'],
            'rdm_token' => ['nullable', 'string', 'max:255'],
        ]);

        $item = $catalog->firstWhere('code', $data['item_code']) ?? [
            'code' => $order->item_code,
            'name' => $order->item_name,
        ];
        $jenjang = $data['jenjang'] ?? ($item['code'] === 'rdm-ra' ? 'RA' : $order->jenjang);
        $subdomain = $data['subdomain'] ?? null;
        if ($subdomain) {
            $subdomain = strtolower(trim($subdomain));
            // keep full domain if already contains it
            if (! str_ends_with($subdomain, '.mincity.my.id') && $subdomain !== '') {
                $subdomain = preg_replace('/[^a-z0-9-]/', '', $subdomain).'.mincity.my.id';
            }
        }

        $oldStatus = $order->status;
        $expiresAt = ! empty($data['expires_at']) ? Carbon::parse($data['expires_at'])->toDateString() : null;
        if ($order->isRdm() && in_array($data['status'], ['processing', 'active'], true) && ! $expiresAt) {
            $expiresAt = Carbon::parse($data['invoice_date'])->addYear()->toDateString();
        }

        $order->fill([
            'invoice_id' => $data['invoice_id'],
            'customer_name' => $data['customer_name'],
            'customer_email' => strtolower($data['customer_email']),
            'customer_whatsapp' => ! empty($data['customer_whatsapp'])
                ? Order::normalizeWhatsapp($data['customer_whatsapp'])
                : $order->customer_whatsapp,
            'item_code' => $item['code'],
            'item_name' => $item['name'],
            'price' => $data['price'],
            'status' => $data['status'],
            'expires_at' => $expiresAt ?: null,
            'wa_reminder_sent_at' => $expiresAt !== optional($order->expires_at)->toDateString()
                ? null
                : $order->wa_reminder_sent_at,
            'payment_method' => $data['payment_method'] ?? null,
            'payment_id' => $data['payment_id'] ?? null,
            'payment_url' => $data['payment_url'] ?? null,
            'service_url' => $data['service_url'] ?? null,
            'subdomain' => $subdomain ?: null,
            'nsm' => $data['nsm'] ?? null,
            'npsn' => $data['npsn'] ?? null,
            'jenjang' => $jenjang ?: null,
            'rdm_token' => $data['rdm_token'] ?? null,
        ]);
        $order->created_at = Carbon::parse($data['invoice_date']);
        $order->save();

        if ($oldStatus !== $order->status) {
            $telegram->send(implode("\n", [
                '👤 <b>Status Order Diubah Admin</b>',
                'Invoice: <code>'.e($order->invoice_id).'</code>',
                'Nama: '.e($order->customer_name),
                'Layanan: '.e($order->item_name),
                'Status: '.e($oldStatus).' → '.e($order->status),
                'URL Layanan: '.e($order->service_url ?: '-'),
            ]));
        }

        return redirect()->route('admin.orders.index')->with('status', "Invoice {$order->invoice_id} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, Order $order, TelegramService $telegram): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,active,suspended,cancelled'],
            'service_url' => ['nullable', 'url', 'max:255'],
        ]);

        if ($data['status'] === 'active' && empty($data['service_url']) && empty($order->service_url)) {
            return back()->withErrors(['service_url' => 'URL layanan wajib diisi saat status Aktif.']);
        }

        $oldStatus = $order->status;
        $oldExpiry = optional($order->expires_at)->toDateString();
        $order->status = $data['status'];
        if ($order->isRdm() && in_array($data['status'], ['processing', 'active'], true) && ! $order->expires_at) {
            $order->expires_at = now()->addYear()->toDateString();
        }
        if (optional($order->expires_at)->toDateString() !== $oldExpiry) {
            $order->wa_reminder_sent_at = null;
        }
        if (! empty($data['service_url'])) {
            $order->service_url = $data['service_url'];
        }
        $order->save();

        if ($oldStatus !== $order->status) {
            $telegram->send(implode("\n", [
                '👤 <b>Status Order Diubah Admin</b>',
                'Invoice: <code>'.e($order->invoice_id).'</code>',
                'Nama: '.e($order->customer_name),
                'Layanan: '.e($order->item_name),
                'Status: '.e($oldStatus).' → '.e($order->status),
                'URL Layanan: '.e($order->service_url ?: '-'),
            ]));
        }

        return back()->with('status', "Status {$order->invoice_id} diperbarui menjadi ".strtoupper($order->status).'.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $invoice = $order->invoice_id;
        $order->delete();

        return back()->with('status', "Invoice {$invoice} berhasil dihapus.");
    }

    private function generateInvoiceId(): string
    {
        do {
            $id = 'INV-'.str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (Order::where('invoice_id', $id)->exists());

        return $id;
    }
}
