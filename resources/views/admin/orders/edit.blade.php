@extends('layouts.admin')
@section('title', 'Edit Invoice - Mincity Cloud')
@section('page_title', 'Edit Invoice')
@section('page_subtitle', 'Perbarui data invoice/pesanan')
@section('page_icon', 'fa-file-pen')

@section('content')
        <div class="space-y-6">
            @if(session('status'))
                <div class="text-emerald-700 text-sm font-semibold bg-emerald-50 border border-emerald-100 rounded-xl p-3">{{ session('status') }}</div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="text-red-600 text-xs font-semibold bg-red-50 border border-red-100 rounded-lg p-3">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Edit Invoice</h2>
                        <p class="text-sm text-gray-500 mt-1">Perbarui data invoice/pesanan: {{ $order->invoice_id }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('orders.invoice', $order->invoice_id) }}" target="_blank" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs px-3.5 py-2 rounded-xl font-bold transition-colors">Lihat Invoice</a>
                        <a href="{{ route('admin.orders.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs px-3.5 py-2 rounded-xl font-bold transition-colors">Kembali</a>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.orders.update_details', $order) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-3 border-b border-gray-100 pb-2">Data Invoice</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">No. Invoice <span class="text-red-500">*</span></label>
                                <input type="text" name="invoice_id" required value="{{ old('invoice_id', $order->invoice_id) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Invoice <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="invoice_date" required value="{{ old('invoice_date', $order->created_at->format('Y-m-d\TH:i')) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Status <span class="text-red-500">*</span></label>
                                <select name="status" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    @foreach(['pending'=>'Pending','processing'=>'Processing','active'=>'Active','suspended'=>'Suspended','cancelled'=>'Cancelled'] as $val=>$label)
                                        <option value="{{ $val }}" @selected(old('status', $order->status)===$val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Metode Pembayaran</label>
                                <select name="payment_method" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    <option value="">-- Pilih metode --</option>
                                    @foreach(['Midtrans','Transfer Bank','QRIS','Tunai','Manual'] as $m)
                                        <option value="{{ $m }}" @selected(old('payment_method', $order->payment_method)===$m)>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">ID Pembayaran / Referensi</label>
                                <input type="text" name="payment_id" value="{{ old('payment_id', $order->payment_id) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Payment URL</label>
                                <input type="text" name="payment_url" value="{{ old('payment_url', $order->payment_url) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-3 border-b border-gray-100 pb-2">Data Pelanggan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Pemesan <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name', $order->customer_name) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="customer_email" required value="{{ old('customer_email', $order->customer_email) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor WhatsApp</label>
                                <input type="text" name="customer_whatsapp" value="{{ old('customer_whatsapp', $order->customer_whatsapp) }}" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Masa Aktif Sampai</label>
                                <input type="date" name="expires_at" value="{{ old('expires_at', optional($order->expires_at)->toDateString()) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-3 border-b border-gray-100 pb-2">Layanan / Produk</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Item Layanan <span class="text-red-500">*</span></label>
                                <select name="item_code" id="edit-item-code" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    @foreach($catalog as $item)
                                        <option value="{{ $item['code'] }}" data-price="{{ $item['price'] }}" @selected(old('item_code', $order->item_code)===$item['code'])>{{ $item['name'] }}</option>
                                    @endforeach
                                    @if(!$catalog->firstWhere('code', $order->item_code))
                                        <option value="{{ $order->item_code }}" data-price="{{ $order->price }}" selected>{{ $order->item_name }} (custom)</option>
                                    @endif
                                </select>
                                <p class="text-[11px] text-gray-500 mt-1">Nama item mengikuti pilihan katalog; harga bisa disesuaikan manual.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" id="edit-price" required min="0" value="{{ old('price', $order->price) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL Layanan (Akses Client)</label>
                                <input type="url" name="service_url" value="{{ old('service_url', $order->service_url) }}" placeholder="https://namamadrasah.mincity.my.id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-gray-900 mb-3 border-b border-gray-100 pb-2">Data RDM / Subdomain</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Subdomain</label>
                                <input type="text" name="subdomain" value="{{ old('subdomain', $order->subdomain) }}" placeholder="namamadrasah.mincity.my.id" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Token RDM</label>
                                <input type="text" name="rdm_token" value="{{ old('rdm_token', $order->rdm_token) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NSM</label>
                                <input type="text" name="nsm" value="{{ old('nsm', $order->nsm) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NPSN</label>
                                <input type="text" name="npsn" value="{{ old('npsn', $order->npsn) }}" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jenjang</label>
                                <select name="jenjang" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none bg-white">
                                    <option value="">-- Pilih jenjang --</option>
                                    @foreach(['RA' => 'RA (Raudhatul Athfal)', 'MI' => 'MI (Madrasah Ibtidaiyah)', 'MTs' => 'MTs (Madrasah Tsanawiyah)', 'MA' => 'MA (Madrasah Aliyah)'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('jenjang', $order->jenjang) === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 justify-end pt-2 border-t border-gray-100">
                        <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-800">Batal</a>
                        <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-gray-900 hover:bg-black text-white">Simpan Perubahan Invoice</button>
                    </div>
                </form>
            </div>
        </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sel = document.getElementById('edit-item-code');
    const price = document.getElementById('edit-price');
    if (!sel || !price) return;
    sel.addEventListener('change', function() {
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.dataset.price) price.value = opt.dataset.price;
    });
});
</script>
@endpush
