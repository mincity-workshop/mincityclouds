@extends('layouts.admin')
@section('title', 'Admin Panel - Mincity Cloud')
@section('page_title', 'Transaksi / Order')
@section('page_subtitle', 'Kelola pesanan, status layanan, dan invoice pelanggan')
@section('page_icon', 'fa-list-check')

@section('content')
        <div class="space-y-6">
            @if(session('status'))
                <div class="text-emerald-700 text-sm font-semibold bg-emerald-50 border border-emerald-100 rounded-xl p-3">{{ session('status') }}</div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="text-red-600 text-xs font-semibold bg-red-50 border border-red-100 rounded-lg p-3">{{ $errors->first() }}</div>
            @endif

            <!-- Manual Order Input -->
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900">Input Order Manual</h2>
                        <p class="text-xs text-gray-500 mt-1">Tambahkan pesanan secara manual (mis. order via WhatsApp/transfer langsung).</p>
                    </div>
                    <button type="button" onclick="toggleManualForm()" class="bg-brand-600 hover:bg-brand-700 text-white text-xs px-4 py-2 rounded-xl font-bold transition-colors">
                        <i class="fa-solid fa-plus mr-1"></i> Tampilkan Form
                    </button>
                </div>

                <div id="manual-order-form" class="hidden border-t border-gray-100 pt-5">
                    <form method="POST" action="{{ route('admin.orders.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Layanan / Produk <span class="text-red-500">*</span></label>
                                <select name="item_code" id="manual-item-code" required onchange="toggleManualRdmFields()" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    <option value="">-- Pilih kategori / layanan --</option>
                                    <optgroup label="Paket Hosting / Website">
                                        @foreach($catalog->where('category', 'hosting') as $item)
                                            <option value="{{ $item['code'] }}" data-rdm="{{ !empty($item['is_rdm']) ? '1' : '0' }}" @selected(old('item_code') === $item['code'])>{{ $item['name'] }} — Rp {{ number_format($item['price'],0,',','.') }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Produk Digital">
                                        @foreach($catalog->where('category', '!=', 'hosting') as $item)
                                            <option value="{{ $item['code'] }}" data-rdm="0" @selected(old('item_code') === $item['code'])>{{ $item['name'] }} — Rp {{ number_format($item['price'],0,',','.') }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Invoice <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="invoice_date" required value="{{ old('invoice_date', now()->format('Y-m-d\TH:i')) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Pemesan <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name') }}" placeholder="Nama madrasah / pribadi" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="customer_email" required value="{{ old('customer_email') }}" placeholder="email@domain.com" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_whatsapp" required value="{{ old('customer_whatsapp') }}" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Status <span class="text-red-500">*</span></label>
                                <select name="status" id="manual-status" onchange="toggleManualServiceUrl()" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    <option value="pending" @selected(old('status')==='pending')>Pending</option>
                                    <option value="processing" @selected(old('status')==='processing')>Processing</option>
                                    <option value="active" @selected(old('status')==='active')>Active</option>
                                    <option value="suspended" @selected(old('status')==='suspended')>Suspended (Ditangguhkan)</option>
                                    <option value="cancelled" @selected(old('status')==='cancelled')>Cancelled (Dibatalkan)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Metode Pembayaran</label>
                                <select name="payment_method" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    <option value="">-- Pilih metode --</option>
                                    @foreach(['Midtrans','Transfer Bank','QRIS','Tunai','Manual'] as $m)
                                        <option value="{{ $m }}" @selected(old('payment_method')===$m)>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">ID Pembayaran / Referensi</label>
                                <input type="text" name="payment_id" value="{{ old('payment_id') }}" placeholder="Contoh: ORDER-123 / Ref Bank" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div id="manual-service-url-wrap" class="{{ old('status')==='active' ? '' : 'hidden' }}">
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL Layanan (wajib jika Active)</label>
                                <input type="url" name="service_url" value="{{ old('service_url') }}" placeholder="https://namamadrasah.mincity.my.id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Masa Aktif Sampai</label>
                                <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                                <p class="text-[10px] text-gray-400 mt-1">Kosongkan untuk RDM aktif → otomatis 1 tahun.</p>
                            </div>
                        </div>

                        <div id="manual-rdm-fields" class="hidden border-t border-gray-100 pt-4 space-y-4">
                            <div class="bg-amber-50 p-3 rounded-xl border border-amber-200 text-xs text-amber-800">
                                <i class="fa-solid fa-circle-info mr-1"></i> Data RDM wajib diisi untuk paket Hosting RDM.
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Subdomain RDM</label>
                                    <div class="flex rounded-xl overflow-hidden border border-gray-300 focus-within:ring-2 focus-within:ring-brand-500">
                                        <input type="text" name="subdomain" id="manual-subdomain" value="{{ old('subdomain') }}" placeholder="mtsn1bulukumba" oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9-]/g, '')" class="w-full px-3.5 py-2.5 text-sm outline-none">
                                        <span class="inline-flex items-center px-3 bg-gray-100 text-gray-700 font-bold text-xs border-l border-gray-300 select-none shrink-0">.mincity.my.id</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Token RDM</label>
                                    <input type="text" name="rdm_token" id="manual-token" value="{{ old('rdm_token') }}" placeholder="Token RDM Kemenag" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NSM</label>
                                    <input type="text" name="nsm" id="manual-nsm" value="{{ old('nsm') }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NPSN</label>
                                    <input type="text" name="npsn" id="manual-npsn" value="{{ old('npsn') }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jenjang</label>
                                    <select name="jenjang" id="manual-jenjang" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                        <option value="">-- Pilih jenjang --</option>
                                        @foreach(['RA' => 'RA (Raudhatul Athfal)', 'MI' => 'MI (Madrasah Ibtidaiyah)', 'MTs' => 'MTs (Madrasah Tsanawiyah)', 'MA' => 'MA (Madrasah Aliyah)'] as $val => $label)
                                            <option value="{{ $val }}" @selected(old('jenjang')===$val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-gray-900 hover:bg-black text-white font-bold px-5 py-2.5 rounded-xl text-sm transition-colors">
                                Simpan Order Manual
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Orders table -->
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Manajemen Pesanan Layanan</h2>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.orders.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs px-3.5 py-2 rounded-xl font-bold transition-colors">
                            <i class="fa-solid fa-rotate-right mr-1"></i> Refresh
                        </a>
                        <span class="bg-emerald-100 text-emerald-800 text-xs px-3 py-1.5 rounded-xl font-bold border border-emerald-200"><i class="fa-solid fa-database mr-1"></i> Database</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[980px]">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                                <th class="p-4 rounded-tl-xl font-bold">ID / Tanggal</th>
                                <th class="p-4 font-bold">Pelanggan</th>
                                <th class="p-4 font-bold">Layanan &amp; Data RDM</th>
                                <th class="p-4 font-bold">Status</th>
                                <th class="p-4 rounded-tr-xl font-bold text-right">Aksi Admin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($orders as $tx)
                                <tr class="hover:bg-gray-50 transition-colors align-top">
                                    <td class="p-4">
                                        <div class="font-bold text-gray-900">{{ $tx->invoice_id }}</div>
                                        <div class="text-xs text-gray-500 mb-2">{{ $tx->created_at->format('d M Y, H:i') }}</div>
                                        <form method="POST" action="{{ route('admin.orders.update', $tx) }}" class="space-y-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase">Ubah Tanggal Invoice</label>
                                            <input type="datetime-local" name="invoice_date" value="{{ $tx->created_at->format('Y-m-d\TH:i') }}" class="w-full text-xs border border-gray-300 rounded-lg px-2 py-1.5 outline-none focus:ring-2 focus:ring-brand-500">
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase">Metode Pembayaran</label>
                                            <select name="payment_method" class="w-full text-xs border border-gray-300 rounded-lg px-2 py-1.5 outline-none bg-white">
                                                <option value="">-</option>
                                                @foreach(['Midtrans','Transfer Bank','QRIS','Tunai','Manual'] as $m)
                                                    <option value="{{ $m }}" @selected($tx->payment_method===$m)>{{ $m }}</option>
                                                @endforeach
                                            </select>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase">ID Pembayaran</label>
                                            <input type="text" name="payment_id" value="{{ $tx->payment_id }}" placeholder="ID/Ref pembayaran" class="w-full text-xs border border-gray-300 rounded-lg px-2 py-1.5 outline-none focus:ring-2 focus:ring-brand-500">
                                            <button type="submit" class="text-[11px] bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-2.5 py-1 rounded-lg">Simpan Data Invoice</button>
                                        </form>
                                        <div class="flex items-center gap-3 mt-2">
                                            <a href="{{ route('orders.invoice', $tx->invoice_id) }}" target="_blank" class="text-[11px] text-brand-600 hover:underline inline-block"><i class="fa-solid fa-print mr-1"></i>Invoice</a>
                                            <a href="{{ route('admin.orders.edit', $tx) }}" class="text-[11px] text-blue-600 hover:underline inline-block"><i class="fa-solid fa-pen mr-1"></i>Edit</a>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-gray-800">{{ $tx->customer_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $tx->customer_email }}</div>
                                        @if($tx->customer_whatsapp)<div class="text-[11px] text-brand-600 mt-1"><i class="fa-brands fa-whatsapp mr-1"></i>{{ $tx->customer_whatsapp }}</div>@endif
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-brand-700">{{ $tx->item_name }}</div>
                                        <div class="text-xs font-bold text-gray-800">{{ $tx->formatted_price }}</div>
                                        @if($tx->nsm || $tx->subdomain)
                                            <div class="text-[11px] text-gray-500 mt-1 space-y-0.5">
                                                @if($tx->subdomain)<div>Domain: <span class="text-brand-700 font-semibold">{{ $tx->subdomain }}</span></div>@endif
                                                <div>NSM: {{ $tx->nsm ?? '-' }} | NPSN: {{ $tx->npsn ?? '-' }}</div>
                                                @if($tx->rdm_token)
                                                    <div class="flex items-center gap-1.5">Token: <span class="font-mono text-gray-700 bg-gray-100 px-1.5 py-0.5 rounded">{{ $tx->rdm_token }}</span>
                                                        <button type="button" onclick="copyText(@json($tx->rdm_token), 'Token RDM')" class="text-brand-600 hover:text-brand-800" title="Salin Token"><i class="fa-regular fa-copy"></i></button>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        @if($tx->service_url)
                                            <div class="text-[11px] text-brand-600 mt-1 truncate max-w-[220px]"><i class="fa-solid fa-link"></i> <a href="{{ $tx->normalized_service_url }}" target="_blank" class="hover:underline">{{ $tx->service_url }}</a></div>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $tx->status_badge_class }}">{{ ucfirst($tx->status) }}</span>
                                        @if($tx->expires_at)
                                            <div class="text-[10px] text-gray-500 mt-1.5">Aktif s/d<br><span class="font-semibold text-gray-700">{{ $tx->expires_at->format('d M Y') }}</span></div>
                                            @if($tx->wa_reminder_sent_at)
                                                <div class="text-[10px] text-emerald-600 mt-1"><i class="fa-solid fa-check mr-1"></i>Pengingat WA terkirim</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="p-4 text-right">
                                        <form method="POST" action="{{ route('admin.orders.status', $tx) }}" class="space-y-2 inline-block text-left min-w-[220px]">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="toggleServiceUrl(this, '{{ $tx->id }}')" class="w-full text-xs border border-gray-300 rounded-lg px-2.5 py-1.5 outline-none font-semibold {{ $tx->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($tx->status === 'processing' ? 'bg-blue-50 text-blue-700' : ($tx->status === 'suspended' ? 'bg-amber-50 text-amber-700' : ($tx->status === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-gray-50'))) }}">
                                                <option value="pending" @selected($tx->status === 'pending')>⏳ Pending Pembayaran</option>
                                                <option value="processing" @selected($tx->status === 'processing')>⚙️ Diproses Admin</option>
                                                <option value="active" @selected($tx->status === 'active')>✅ Aktif / Selesai</option>
                                                <option value="suspended" @selected($tx->status === 'suspended')>⛔ Suspended (Ditangguhkan)</option>
                                                <option value="cancelled" @selected($tx->status === 'cancelled')>✖ Cancelled (Dibatalkan)</option>
                                            </select>
                                            <div id="service-url-wrap-{{ $tx->id }}" class="{{ $tx->status === 'active' ? '' : 'hidden' }}">
                                                <input type="url" name="service_url" value="{{ $tx->service_url }}" placeholder="https://namamadrasah.mincity.my.id" class="w-full text-xs border border-gray-300 rounded-lg px-2.5 py-1.5 outline-none focus:ring-2 focus:ring-brand-500">
                                                <p class="text-[10px] text-gray-400 mt-1">Wajib saat status Aktif.</p>
                                            </div>
                                            <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white text-xs font-bold px-3 py-1.5 rounded-lg">Simpan Status</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.orders.destroy', $tx) }}" class="mt-2" onsubmit="return confirm('Hapus invoice {{ $tx->invoice_id }}? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-bold px-3 py-1.5 rounded-lg">
                                                <i class="fa-solid fa-trash mr-1"></i> Hapus Invoice
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-500">
                                        <i class="fa-solid fa-inbox text-3xl text-gray-300 mb-2 block"></i>
                                        Belum ada pesanan layanan yang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection

@push('scripts')
<script>
function toggleServiceUrl(selectEl, id) {
    const wrap = document.getElementById('service-url-wrap-' + id);
    if (!wrap) return;
    if (selectEl.value === 'active') wrap.classList.remove('hidden');
    else wrap.classList.add('hidden');
}
function toggleManualForm() {
    const el = document.getElementById('manual-order-form');
    if (el) el.classList.toggle('hidden');
}
function toggleManualRdmFields() {
    const sel = document.getElementById('manual-item-code');
    const wrap = document.getElementById('manual-rdm-fields');
    if (!sel || !wrap) return;
    const opt = sel.options[sel.selectedIndex];
    const isRdm = opt && opt.dataset.rdm === '1';
    wrap.classList.toggle('hidden', !isRdm);
    ['manual-subdomain','manual-nsm','manual-npsn','manual-token'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.required = isRdm;
    });
    const jenjang = document.getElementById('manual-jenjang');
    if (jenjang && sel.value === 'rdm-ra') jenjang.value = 'RA';
}
function toggleManualServiceUrl() {
    const sel = document.getElementById('manual-status');
    const wrap = document.getElementById('manual-service-url-wrap');
    if (!sel || !wrap) return;
    wrap.classList.toggle('hidden', sel.value !== 'active');
}
document.addEventListener('DOMContentLoaded', function() {
    toggleManualRdmFields();
    toggleManualServiceUrl();
    @if(isset($errors) && $errors->any())
        const f = document.getElementById('manual-order-form');
        if (f) f.classList.remove('hidden');
    @endif
});
</script>
@endpush
