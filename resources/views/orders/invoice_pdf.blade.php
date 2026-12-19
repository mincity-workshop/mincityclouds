<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin: 24px; }
        .header-table { width: 100%; border-bottom: 2px solid #16a34a; padding-bottom: 12px; margin-bottom: 18px; }
        .header-table td { vertical-align: top; }
        .brand { text-align: right; }
        .brand h2 { margin: 0 0 4px 0; font-size: 18px; }
        .brand p { margin: 0; color: #666; font-size: 10px; line-height: 1.6; }
        h1 { color: #16a34a; margin: 0 0 8px 0; font-size: 28px; }
        .muted { color: #666; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; background: #f3f4f6; }
        .info-table { width: 100%; margin-bottom: 18px; }
        .info-table td { vertical-align: top; width: 50%; padding-right: 10px; }
        .pay-box { background: #f8fafc; border: 1px solid #e5e7eb; padding: 10px; border-radius: 6px; margin-top: 6px; }
        .items { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .items th, .items td { border: 1px solid #ddd; padding: 10px; }
        .items th { background: #f8f9fa; text-align: left; }
        .right { text-align: right; }
        .total { text-align: right; font-size: 16px; font-weight: bold; color: #16a34a; margin-top: 10px; }
        .footer { text-align: center; color: #777; font-size: 10px; border-top: 1px solid #ddd; padding-top: 14px; margin-top: 40px; }
        .watermark {
            position: fixed;
            top: 38%;
            left: 18%;
            font-size: 90px;
            font-weight: bold;
            color: rgba(22, 163, 74, 0.12);
            border: 6px solid rgba(22, 163, 74, 0.12);
            padding: 10px 25px;
            transform: rotate(-25deg);
            z-index: -1;
        }
        .watermark.cancelled { color: rgba(220, 38, 38, 0.12); border-color: rgba(220, 38, 38, 0.12); }
        .watermark.suspended { color: rgba(245, 158, 11, 0.14); border-color: rgba(245, 158, 11, 0.14); }
        .logo { height: 55px; margin-bottom: 6px; }
    </style>
</head>
<body>
    @if($order->status === 'active')
        <div class="watermark">LUNAS</div>
    @elseif($order->status === 'cancelled')
        <div class="watermark cancelled">DIBATALKAN</div>
    @elseif($order->status === 'suspended')
        <div class="watermark suspended">SUSPENDED</div>
    @endif

    <table class="header-table">
        <tr>
            <td style="width:55%;">
                <h1>INVOICE</h1>
                <p><strong>ID Transaksi:</strong> {{ $order->invoice_id }}<br>
                <strong>Tanggal:</strong> {{ $order->created_at->format('d F Y, H:i') }}<br>
                <strong>Status:</strong> <span class="badge">{{ strtoupper($order->status) }}</span></p>
            </td>
            <td class="brand" style="width:45%;">
                @if(!empty($logoPath) && file_exists($logoPath))
                    <img src="{{ $logoPath }}" class="logo" alt="Logo">
                @endif
                <h2>Mincity Cloud</h2>
                <p>https://mincity.my.id<br>admin@mincity.my.id<br>Jl. Manggis Kel. Tanete, Bulukumba, Sulsel<br>WhatsApp: 082293017952</p>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td>
                <strong>Ditagihkan kepada:</strong><br>
                {{ $order->customer_name }}<br>
                {{ $order->customer_email }}<br>
                @if($order->customer_whatsapp)WA: {{ $order->customer_whatsapp }}<br>@endif
                @if($order->subdomain)
                    Subdomain RDM: <strong>{{ $order->subdomain }}</strong><br>
                @endif
                @if($order->nsm)
                    NSM: {{ $order->nsm }}<br>
                    NPSN: {{ $order->npsn ?? '-' }}
                @endif
            </td>
            <td>
                <strong>Informasi Pembayaran:</strong>
                <div class="pay-box">
                    <div><strong>Metode:</strong> {{ $order->payment_method ?: '-' }}</div>
                    <div style="margin-top:4px;"><strong>ID Pembayaran:</strong> {{ $order->payment_id ?: '-' }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th class="right" style="width: 180px;">Harga</th>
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
                <td class="right">{{ $order->formatted_price }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">Total Tagihan: {{ $order->formatted_price }}</div>

    <div class="footer">
        <p>Dokumen ini adalah bukti pembayaran dan penagihan resmi yang sah dari Mincity Cloud (mincity.my.id).</p>
    </div>
</body>
</html>
