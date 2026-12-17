@extends('layouts.app')

@section('title', 'Pembayaran Selesai - Mincity Cloud')

@section('content')
    <section class="pt-32 pb-20 min-h-screen bg-[#f2f6fc]">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-100 border border-emerald-200 flex items-center justify-center mb-5">
                <i class="fa-solid fa-check text-2xl text-emerald-600"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#212832] mb-3">Terima kasih!</h1>
            <p class="text-sm sm:text-base text-gray-600 mb-8">Pembayaran Anda sedang diproses. Status pesanan akan diperbarui otomatis setelah Midtrans mengirimkan notifikasi pembayaran.</p>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6 text-left">
                <p class="text-xs font-bold text-gray-500 uppercase mb-2">Langkah Selanjutnya</p>
                <ul class="space-y-2 text-sm text-gray-700 list-disc pl-5">
                    <li>Cek status pesanan dan invoice melalui Client Area.</li>
                    <li>Tim Mincity Cloud akan mengaktifkan layanan setelah pembayaran dikonfirmasi.</li>
                    <li>Untuk paket RDM, silakan siapkan token RDM Anda.</li>
                </ul>
            </div>
            <a href="{{ route('home') }}" class="inline-block bg-brand-600 hover:bg-brand-700 text-white font-bold px-7 py-3 rounded-xl transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </section>
@endsection
