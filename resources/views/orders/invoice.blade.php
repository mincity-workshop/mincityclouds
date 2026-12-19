<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $nsmPart = $order->nsm ?: 'NONNSM';
        $invNo = $order->invoice_id;
        $fileName = $nsmPart . '_invoice_' . $invNo;
    @endphp
    <title>{{ $fileName }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 40px; color: #333; max-width: 900px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; gap: 20px; border-bottom: 2px solid #16a34a; padding-bottom: 20px; margin-bottom: 30px; align-items: flex-start; flex-wrap: wrap; }
        .header h1 { color: #16a34a; margin: 0 0 8px 0; font-size: 28px; }
        .header h2 { margin: 0 0 6px 0; }
        .muted { color: #666; }
        .details { margin-bottom: 24px; line-height: 1.7; display: flex; justify-content: space-between; gap: 24px; flex-wrap: wrap; }
        .details .box { min-width: 220px; flex: 1; }
        .table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table { border-collapse: collapse; margin-bottom: 24px; width: 100%; min-width: 520px; }
        .table th, .table td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: top; }
        .table th { background-color: #f8f9fa; }
        .total { font-size: 20px; font-weight: bold; text-align: right; color: #16a34a; }
        .footer { text-align: center; color: #777; font-size: 12px; border-top: 1px solid #ddd; padding-top: 20px; margin-top: 50px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f3f4f6; }
        .actions { margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 8px; }
        .btn { display: inline-block; background: #16a34a; color: #fff; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }
        .logo { height: 64px; width: auto; object-fit: contain; margin-bottom: 8px; display: block; }
        .pay-meta { margin-top: 10px; padding: 12px 14px; background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; word-break: break-word; }
        .invoice-wrap { position: relative; overflow: hidden; }
        .watermark {
            position: absolute;
            top: 35%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-28deg);
            font-size: 110px;
            font-weight: 900;
            letter-spacing: 8px;
            color: rgba(22, 163, 74, 0.13);
            border: 8px solid rgba(22, 163, 74, 0.13);
            padding: 10px 30px;
            border-radius: 16px;
            text-transform: uppercase;
            pointer-events: none;
            z-index: 0;
            white-space: nowrap;
        }
        .watermark.cancelled { color: rgba(220, 38, 38, 0.12); border-color: rgba(220, 38, 38, 0.12); }
        .watermark.suspended { color: rgba(245, 158, 11, 0.14); border-color: rgba(245, 158, 11, 0.14); }
        .content { position: relative; z-index: 1; }
        @media (max-width: 640px) {
            body { padding: 16px; }
            .header h1 { font-size: 24px; }
            .header > div:last-child { text-align: left !important; }
            .header .logo { margin-left: 0 !important; }
            .total { font-size: 18px; text-align: left; }
            .watermark { font-size: 56px; border-width: 5px; padding: 8px 16px; }
            .table th, .table td { padding: 9px; font-size: 13px; }
        }
        @media print { .actions { display: none; } body { padding: 0; } .watermark { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
</head>
<body>
<div class="invoice-wrap">
    @if($order->status === 'active')
        <div class="watermark">LUNAS</div>
    @elseif($order->status === 'cancelled')
        <div class="watermark cancelled">DIBATALKAN</div>
    @elseif($order->status === 'suspended')
        <div class="watermark suspended">SUSPENDED</div>
    @endif
    <div class="content">
    <div class="actions">
        <a href="#" class="btn" onclick="window.print(); return false;">Cetak / Simpan PDF</a>
        <a href="#" class="btn" style="background:#374151; margin-left:8px;" onclick="downloadInvoice(); return false;">Download Invoice</a>
    </div>
    <div class="header">
        <div>
            <h1>INVOICE</h1>
            <p><strong>ID Transaksi:</strong> {{ $order->invoice_id }}<br>
            <strong>Tanggal:</strong> {{ $order->created_at->format('d F Y, H:i') }}<br>
            <strong>Status:</strong> <span class="badge">{{ strtoupper($order->status) }}</span></p>
        </div>
        <div style="text-align: right;">
            <img src="{{ $logoUrl }}" alt="Logo Perusahaan" class="logo" style="margin-left:auto;">
            <h2>Mincity Cloud</h2>
            <p class="muted" style="margin:0;">https://mincity.my.id<br>admin@mincity.my.id<br>Jl. Manggis Kel. Tanete, Bulukumba, Sulsel<br>WhatsApp: 082293017952</p>
        </div>
    </div>

    <div class="details">
        <div class="box">
            <strong>Ditagihkan kepada:</strong><br>
            {{ $order->customer_name }}<br>
            {{ $order->customer_email }}<br>
            @if($order->customer_whatsapp)WA: {{ $order->customer_whatsapp }}<br>@endif
            @if($order->subdomain)
                Subdomain RDM: <strong>{{ $order->subdomain }}</strong><br>
            @endif
            @if($order->nsm)
                NSM: {{ $order->nsm }} <br> NPSN: {{ $order->npsn ?? '-' }}
            @endif
        </div>
        <div class="box">
            <strong>Informasi Pembayaran:</strong>
            <div class="pay-meta">
                <div><strong>Metode:</strong> {{ $order->payment_method ?: '-' }}</div>
                <div style="margin-top:4px;"><strong>ID Pembayaran:</strong> {{ $order->payment_id ?: '-' }}</div>
            </div>
        </div>
    </div>

    <div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th style="text-align: right; width: 200px;">Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    {{ $order->item_name }}
                    @if($order->nsm)
                        <br><small><i>(Termasuk Instalasi &amp; Konfigurasi RDM Kemenag)</i></small>
                    @endif
                </td>
                <td style="text-align: right;">{{ $order->formatted_price }}</td>
            </tr>
        </tbody>
    </table>
    </div>
    <div class="total">Total Tagihan: {{ $order->formatted_price }}</div>
    <div class="footer">
        <p>Dokumen ini adalah bukti pembayaran dan penagihan resmi yang sah dari Mincity Cloud (mincity.my.id).</p>
    </div>
    </div>
</div>
</body>
</html>
