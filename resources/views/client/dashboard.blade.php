@extends('layouts.app')
@section('title', 'Client Area - Mincity Cloud')

@section('content')
<div class="pt-28 pb-16 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-8">
        <div id="admin-sidebar" class="w-full lg:w-72 shrink-0 transition-all duration-300">
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 overflow-hidden lg:sticky lg:top-28">
                <div class="p-6 bg-brand-600 text-white text-center relative">
                    <button type="button" onclick="toggleAdminSidebar()" class="absolute top-3 right-3 text-brand-100 hover:text-white" title="Sembunyikan sidebar">
                        <i class="fa-solid fa-angles-left"></i>
                    </button>
                    <div class="w-16 h-16 bg-white rounded-full mx-auto mb-3 flex items-center justify-center shadow-inner">
                        <i class="fa-solid fa-user text-2xl text-brand-600"></i>
                    </div>
                    <h3 class="font-bold text-lg truncate">{{ $client['name'] }}</h3>
                    <p class="text-brand-100 text-xs truncate mt-0.5">{{ $client['email'] }}</p>
                </div>
                <div class="p-4 space-y-1.5">
                    <div class="w-full text-left px-4 py-3 bg-brand-50 text-brand-700 font-semibold text-sm rounded-xl flex items-center gap-3">
                        <i class="fa-solid fa-file-invoice-dollar w-5"></i> Riwayat Tagihan
                    </div>
                    <hr class="my-2 border-gray-100">
                    <form method="POST" action="{{ route('client.logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 font-semibold text-sm rounded-xl flex items-center gap-3 transition-colors">
                            <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div id="admin-sidebar-collapsed" class="hidden shrink-0">
            <button type="button" onclick="toggleAdminSidebar()" class="bg-white border border-gray-200 rounded-xl p-3 shadow-xs text-gray-700 hover:bg-gray-50" title="Tampilkan sidebar">
                <i class="fa-solid fa-angles-right"></i>
            </button>
        </div>
        <div class="flex-1">
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Riwayat Transaksi Anda</h2>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('client.dashboard') }}" class="text-gray-700 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors">
                            <i class="fa-solid fa-rotate-right mr-1"></i> Refresh
                        </a>
                        <a href="{{ route('home') }}#layanan" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-xl font-semibold text-xs flex items-center gap-1.5 transition-colors">
                            <i class="fa-solid fa-plus"></i> Pesan Baru
                        </a>
                    </div>
                </div>

                @if($orders->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-receipt text-2xl text-gray-400"></i>
                        </div>
                        <h3 class="text-base font-bold text-gray-900">Belum ada transaksi</h3>
                        <p class="text-sm text-gray-500 mt-1">Silakan pilih paket layanan RDM atau produk digital untuk memulai.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($orders as $tx)
                            <div class="bg-white border border-gray-200/80 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-brand-50 flex items-center justify-center shrink-0"><i class="fa-solid fa-box-open text-brand-600 text-lg"></i></div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm sm:text-base">{{ $tx->item_name }}</h4>
                                        <p class="text-xs text-gray-500 mb-2">ID: {{ $tx->invoice_id }} &bull; {{ $tx->created_at->format('d M Y, H:i') }}</p>
                                        @if($tx->subdomain || $tx->nsm)
                                            <div class="text-[11px] text-gray-600 mb-2 bg-gray-50 px-2.5 py-1.5 rounded-lg border border-gray-100">
                                                @if($tx->subdomain)<div>Domain: <strong class="text-brand-700">{{ $tx->subdomain }}</strong></div>@endif
                                                @if($tx->nsm)<div>NSM: {{ $tx->nsm }} &bull; NPSN: {{ $tx->npsn ?? '-' }}</div>@endif
                                            </div>
                                        @endif
                                        @if($tx->status === 'pending')
                                            <span class="inline-block bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-clock mr-1"></i> Menunggu Pembayaran</span>
                                        @elseif($tx->status === 'processing')
                                            <span class="inline-block bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-gear fa-spin mr-1"></i> Sedang Diproses Admin</span>
                                        @elseif($tx->status === 'active')
                                            <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-check-double mr-1"></i> Layanan Aktif / Selesai</span>
                                        @elseif($tx->status === 'suspended')
                                            <span class="inline-block bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-circle-pause mr-1"></i> Layanan Ditangguhkan (Suspend)</span>
                                        @elseif($tx->status === 'cancelled')
                                            <span class="inline-block bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-ban mr-1"></i> Layanan Dibatalkan</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex flex-col sm:items-end gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                                    <span class="font-extrabold text-brand-600 text-base sm:text-lg">{{ $tx->formatted_price }}</span>
                                    <div class="flex gap-2 flex-wrap sm:justify-end">
                                        @if($tx->status === 'pending')
                                            @if($tx->payment_url && $tx->payment_url !== '#')
                                                <a href="{{ $tx->payment_url }}" target="_blank" rel="noopener" class="text-xs bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-black transition-colors font-semibold">Bayar (Midtrans)</a>
                                            @else
                                                <a href="{{ $tx->whatsapp_confirm_url }}" target="_blank" rel="noopener" class="text-xs bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-black transition-colors font-semibold"><i class="fa-brands fa-whatsapp mr-1"></i> Konfirmasi Bayar</a>
                                            @endif
                                        @endif
                                        @if($tx->status === 'active' && $tx->service_url)
                                            <a href="{{ $tx->normalized_service_url }}" target="_blank" rel="noopener" class="text-xs bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-700 transition-colors font-semibold"><i class="fa-solid fa-link mr-1"></i> Akses Layanan</a>
                                        @endif
                                        <a href="{{ route('orders.invoice', $tx->invoice_id) }}" target="_blank" class="text-xs border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors font-semibold"><i class="fa-solid fa-print mr-1"></i> Invoice</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
