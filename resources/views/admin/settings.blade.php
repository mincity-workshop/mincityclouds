@extends('layouts.admin')
@section('title', 'Pengaturan - Mincity Cloud')
@section('page_title', 'Pengaturan')
@section('page_subtitle', 'Atur logo dan identitas yang tampil di invoice/website')
@section('page_icon', 'fa-gear')

@section('content')
        <div class="space-y-6">
            @if(session('status'))
                <div class="text-emerald-700 text-sm font-semibold bg-emerald-50 border border-emerald-100 rounded-xl p-3">{{ session('status') }}</div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="text-red-600 text-xs font-semibold bg-red-50 border border-red-100 rounded-lg p-3">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Pengaturan Perusahaan</h2>
                <p class="text-sm text-gray-500 mb-6">Atur logo perusahaan yang akan ditampilkan pada invoice.</p>

                <div class="mb-6">
                    <p class="text-xs font-bold text-gray-700 uppercase mb-2">Logo Saat Ini</p>
                    <div class="inline-flex items-center justify-center bg-gray-50 border border-gray-200 rounded-xl p-4">
                        <img src="{{ $logoUrl }}" alt="Logo Perusahaan" class="h-16 w-auto object-contain">
                    </div>
                    @if($companyLogo)
                        <p class="text-xs text-gray-500 mt-2">File: {{ $companyLogo }}</p>
                    @else
                        <p class="text-xs text-gray-500 mt-2">Menggunakan logo default.</p>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-4 max-w-xl">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Upload Logo Baru</label>
                        <input type="file" name="company_logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="w-full text-sm border border-gray-300 rounded-xl px-3 py-2.5 bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold">
                        <p class="text-[11px] text-gray-500 mt-1">Format: PNG/JPG/WEBP/SVG. Maks 2MB. Logo ini akan tampil di invoice.</p>
                    </div>
                    <button type="submit" class="bg-gray-900 hover:bg-black text-white font-bold px-5 py-2.5 rounded-xl text-sm transition-colors">
                        Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
@endsection
