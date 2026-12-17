@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden lg:mx-4 xl:mx-8 lg:mt-4 lg:rounded-3xl surface-4d ring-1 ring-white/10" style="background: linear-gradient(135deg, #0061f2 0%, #6900c7 100%);">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-white rounded-full filter blur-3xl opacity-10 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-cyan-300 rounded-full filter blur-3xl opacity-20 pointer-events-none"></div>
        <div class="absolute top-24 left-1/3 w-28 h-28 bg-yellow-200 rounded-full filter blur-2xl opacity-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-white/15 text-white font-semibold text-xs sm:text-sm mb-6 border border-white/25 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-[#00cfd5] animate-pulse"></span>
                    <span>Partner IT & Cloud Resmi Madrasah &bull; mincity.my.id</span>
                </div>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.15] mb-6">
                    Solusi Cloud Hosting RDM &amp; <br class="hidden sm:block" />
                    <span class="text-[#bfe3ff]">Infrastruktur Digital Madrasah</span>
                </h1>
                <p class="text-base sm:text-lg lg:text-xl text-white/85 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Mincity Cloud menyediakan layanan server hosting super cepat untuk Rapor Digital Madrasah (RDM) berbasis subdomain <strong class="text-white">*.mincity.my.id</strong> serta produk edukasi digital siap pakai.
                </p>
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="#layanan" class="w-full sm:w-auto bg-white hover:bg-gray-50 text-brand-700 px-8 py-3.5 rounded-full font-bold text-base transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                        Lihat Paket Hosting RDM
                    </a>
                    <a href="#produk" class="w-full sm:w-auto bg-transparent hover:bg-white/10 text-white border border-white/50 px-8 py-3.5 rounded-full font-bold text-base transition-all shadow-xs hover:shadow-md text-center flex items-center justify-center gap-2">
                        <i class="fa-solid fa-shop text-brand-600"></i> Katalog Produk Digital
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Rekap Lembaga -->
    <section class="py-12 sm:py-14 border-y border-gray-100 lg:mx-4 xl:mx-8 lg:mt-6 lg:rounded-3xl surface-4d ring-1 ring-black/5 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-brand-600 font-bold tracking-wider uppercase text-xs">Dipercaya Madrasah</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#212832] mt-2 mb-3">Lembaga yang Menggunakan Mincity Cloud</h2>
                <p class="text-sm sm:text-base text-gray-600">Rekap lembaga aktif yang telah menggunakan layanan hosting RDM Mincity Cloud.</p>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 max-w-5xl mx-auto">
                <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 text-center card-4d">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-red-50 border border-red-100 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-child-reaching text-red-500"></i>
                    </div>
                    <p class="text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $jenjangCounts['RA'] ?? 0 }}</p>
                    <p class="text-sm font-semibold text-gray-700 mt-1">RA</p>
                    <p class="text-[11px] text-gray-500 mt-1">Raudhatul Athfal</p>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 text-center card-4d">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-school text-brand-600"></i>
                    </div>
                    <p class="text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $jenjangCounts['MI'] ?? 0 }}</p>
                    <p class="text-sm font-semibold text-gray-700 mt-1">MI</p>
                    <p class="text-[11px] text-gray-500 mt-1">Madrasah Ibtidaiyah</p>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 text-center card-4d">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-building-columns text-amber-500"></i>
                    </div>
                    <p class="text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $jenjangCounts['MTs'] ?? 0 }}</p>
                    <p class="text-sm font-semibold text-gray-700 mt-1">MTs</p>
                    <p class="text-[11px] text-gray-500 mt-1">Madrasah Tsanawiyah</p>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-5 sm:p-6 text-center card-4d">
                    <div class="w-11 h-11 mx-auto rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-user-graduate text-emerald-600"></i>
                    </div>
                    <p class="text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $jenjangCounts['MA'] ?? 0 }}</p>
                    <p class="text-sm font-semibold text-gray-700 mt-1">MA</p>
                    <p class="text-[11px] text-gray-500 mt-1">Madrasah Aliyah</p>
                </div>
            </div>
            <p class="text-center text-xs text-gray-500 mt-5">Total <span class="font-semibold text-gray-800">{{ $totalLembaga ?? 0 }}</span> lembaga aktif dilayani.</p>
        </div>
    </section>

    <!-- Portal Madrasah Aktif -->
    <section id="portal-madrasah" class="py-16 sm:py-20 border-t border-gray-100 lg:mx-4 xl:mx-8 lg:mt-6 lg:rounded-3xl surface-4d ring-1 ring-black/5 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-10">
                <div class="max-w-2xl">
                    <span class="text-brand-600 font-bold tracking-wider uppercase text-xs">Portal Madrasah</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#212832] mt-2 mb-3">Portal Madrasah Aktif</h2>
                    <p class="text-sm sm:text-base text-gray-600">Daftar madrasah yang sudah aktif menggunakan layanan Mincity Cloud, dikelompokkan per jenjang. Klik untuk langsung mengakses layanan madrasah.</p>
                </div>
                <div class="w-full lg:w-80">
                    <label for="portal-search" class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Cari Madrasah</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input id="portal-search" type="text" placeholder="Nama / subdomain / NSM..." oninput="filterPortalMadrasah()" class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-200 focus:border-brand-500 outline-none">
                    </div>
                </div>
            </div>

            @if($portalLinks->isEmpty())
                <div class="bg-[#f2f6fc] border border-gray-200 rounded-2xl p-8 text-center">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-white border border-gray-200 flex items-center justify-center mb-3 shadow-sm">
                        <i class="fa-solid fa-building-circle-check text-brand-600 text-xl"></i>
                    </div>
                    <p class="font-bold text-gray-800">Belum ada portal madrasah aktif</p>
                    <p class="text-sm text-gray-500 mt-1">Portal akan tampil otomatis ketika layanan madrasah berstatus aktif.</p>
                </div>
            @else
                @php
                    $colorMap = [
                        'red' => ['bg' => 'bg-red-50', 'border' => 'border-red-100', 'icon' => 'text-red-500', 'badge' => 'bg-red-100 text-red-700', 'soft' => 'bg-red-50 text-red-700 border-red-100'],
                        'blue' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-100', 'icon' => 'text-brand-600', 'badge' => 'bg-blue-100 text-brand-700', 'soft' => 'bg-blue-50 text-brand-700 border-blue-100'],
                        'amber' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'icon' => 'text-amber-500', 'badge' => 'bg-amber-100 text-amber-700', 'soft' => 'bg-amber-50 text-amber-700 border-amber-100'],
                        'emerald' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'icon' => 'text-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-700', 'soft' => 'bg-emerald-50 text-emerald-700 border-emerald-100'],
                        'gray' => ['bg' => 'bg-gray-50', 'border' => 'border-gray-200', 'icon' => 'text-gray-600', 'badge' => 'bg-gray-200 text-gray-700', 'soft' => 'bg-gray-100 text-gray-700 border-gray-200'],
                    ];
                @endphp
                <div class="space-y-8">
                    @foreach($portalGroups as $group)
                        @php $c = $colorMap[$group['color']] ?? $colorMap['gray']; @endphp
                        <div class="portal-category" data-category="{{ $group['key'] }}">
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl {{ $c['bg'] }} border {{ $c['border'] }} flex items-center justify-center">
                                        <i class="fa-solid {{ $group['icon'] }} {{ $c['icon'] }}"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg sm:text-xl font-extrabold text-[#212832]">{{ $group['label'] }}</h3>
                                        <p class="text-xs text-gray-500">Portal layanan {{ $group['key'] }} yang berstatus aktif</p>
                                    </div>
                                </div>
                                <span class="portal-category-count inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $c['badge'] }}" data-total="{{ $group['items']->count() }}">{{ $group['items']->count() }} madrasah</span>
                            </div>

                            @if($group['items']->isEmpty())
                                <div class="portal-category-empty-static bg-[#f8fbff] border border-dashed border-gray-200 rounded-2xl p-5 text-sm text-gray-500">
                                    Belum ada madrasah {{ $group['key'] }} yang berstatus aktif.
                                </div>
                            @else
                                <div class="portal-category-grid grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                                    @foreach($group['items'] as $portal)
                                        <a href="{{ $portal['url'] }}" target="_blank" rel="noopener noreferrer" class="portal-madrasah-card group bg-[#f8fbff] border border-gray-200 rounded-2xl p-5 card-4d hover:border-blue-200 block" data-search="{{ strtolower(($portal['name'] ?? '') . ' ' . ($portal['host'] ?? '') . ' ' . ($portal['nsm'] ?? '') . ' ' . ($portal['jenjang'] ?? '')) }}" data-category="{{ $group['key'] }}">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex items-start gap-3 min-w-0">
                                                    <div class="w-11 h-11 rounded-xl {{ $c['bg'] }} {{ $c['icon'] }} border {{ $c['border'] }} flex items-center justify-center shrink-0">
                                                        <i class="fa-solid {{ $group['icon'] }}"></i>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-gray-900 leading-snug break-words group-hover:text-brand-700">{{ $portal['name'] }}</p>
                                                        <p class="text-xs text-gray-500 mt-1 break-all">{{ $portal['host'] ?: $portal['url'] }}</p>
                                                    </div>
                                                </div>
                                                <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 shrink-0">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                                </span>
                                            </div>
                                            <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px]">
                                                <span class="px-2.5 py-1 rounded-full {{ $c['soft'] }} font-semibold border">{{ $group['key'] }}</span>
                                                @if(!empty($portal['nsm']))
                                                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 font-medium">NSM: {{ $portal['nsm'] }}</span>
                                                @endif
                                            </div>
                                            <div class="mt-4 pt-3 border-t border-gray-200 flex items-center justify-between text-sm">
                                                <span class="text-brand-600 font-semibold">Buka Portal</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-brand-600 text-xs"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                                <p class="portal-category-empty hidden text-sm text-gray-500 mt-3 italic">Tidak ada madrasah {{ $group['key'] }} yang cocok dengan pencarian.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
                <p id="portal-madrasah-empty" class="hidden text-center text-sm text-gray-500 mt-6">Tidak ada madrasah yang cocok dengan pencarian.</p>
            @endif
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section id="keunggulan" class="py-16 sm:py-20 border-t border-gray-100 lg:mx-4 xl:mx-8 lg:mt-6 lg:rounded-3xl surface-4d ring-1 ring-black/5 bg-[#f2f6fc]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-brand-600 font-bold tracking-wider uppercase text-xs">Keunggulan Infrastruktur</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#212832] mt-2 mb-3">Mengapa Memilih Mincity Cloud?</h2>
                <p class="text-sm sm:text-base text-gray-600">Dirancang secara spesifik untuk kelancaran pengisian nilai RDM dan administrasi digital madrasah.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <div class="p-7 bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-5">
                        <i class="fa-solid fa-bolt text-xl text-brand-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Server NVMe Super Cepat</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Infrastruktur cloud modern memastikan aplikasi RDM Anda dapat diakses serentak oleh seluruh guru tanpa lemot saat masa input rapor.</p>
                </div>
                <div class="p-7 bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-5">
                        <i class="fa-solid fa-shield-halved text-xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Keamanan &amp; Daily Backup</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Database nilai siswa dan data madrasah dilindungi SSL aktif serta dicadangkan otomatis setiap hari untuk mencegah kehilangan data.</p>
                </div>
                <div class="p-7 bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-5">
                        <i class="fa-solid fa-headset text-xl text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Support Teknis Khusus RDM</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Tim teknis kami menguasai seluk-beluk RDM Kemenag dan siap mendampingi dari proses setup token, sinkronisasi, hingga kirim nilai.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Hosting RDM -->
    <section id="layanan" class="py-16 sm:py-24 border-t border-gray-100 lg:mx-4 xl:mx-8 lg:mt-6 lg:rounded-3xl surface-4d ring-1 ring-black/5 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-brand-600 font-bold tracking-wider uppercase text-xs">Layanan Utama</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#212832] mt-2 mb-3">Paket Hosting RDM &amp; Website</h2>
                <p class="text-sm sm:text-base text-gray-600">Harga transparan per tahun tanpa biaya tersembunyi, dilengkapi subdomain gratis <strong class="text-gray-800">namamadrasah.mincity.my.id</strong>.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl mx-auto items-stretch">
                @foreach($packages as $pkg)
                    @if($pkg['featured'])
                        <div class="bg-brand-600 rounded-3xl border-2 border-brand-500 p-7 sm:p-8 flex flex-col justify-between relative overflow-hidden card-4d">
                            <div class="absolute top-0 right-0 bg-accent-600 text-white text-[11px] font-extrabold px-4 py-1.5 rounded-bl-2xl uppercase tracking-wider shadow-sm">Paling Diminati</div>
                            <div class="relative z-10">
                                <div class="inline-block px-3 py-1 rounded-full bg-brand-700 text-brand-100 text-xs font-bold mb-4">{{ $pkg['tier'] }}</div>
                                <h3 class="text-xl font-bold text-white mb-1">{{ $pkg['label'] }}</h3>
                                <p class="text-brand-100 text-sm mb-6">{{ $pkg['description'] }}</p>
                                <div class="mb-6 pb-6 border-b border-brand-500">
                                    <span class="text-3xl sm:text-4xl font-extrabold text-white">{{ $pkg['price_display'] }}</span>
                                    <span class="text-brand-100 font-medium text-sm"> {{ $pkg['price_suffix'] }}</span>
                                </div>
                                <ul class="space-y-3.5 mb-8 text-sm">
                                    @foreach($pkg['features'] as $f)
                                        <li class="flex items-start text-white"><i class="fa-solid fa-circle-check text-brand-200 mr-3 mt-0.5"></i> <span>{!! $f !!}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <button onclick="requestPurchase('{{ $pkg['code'] }}')" class="w-full bg-white text-brand-700 hover:bg-blue-50 py-3.5 rounded-xl font-extrabold text-sm transition-colors shadow-md relative z-10">
                                {{ $pkg['cta'] }}
                            </button>
                        </div>
                    @else
                        <div class="bg-white rounded-3xl border border-gray-100 p-7 sm:p-8 flex flex-col justify-between card-4d">
                            <div>
                                <div class="inline-block px-3 py-1 rounded-full {{ ($pkg['tier'] === 'Profil & PPDB') ? 'bg-accent-100 text-accent-600' : 'bg-gray-200/80 text-gray-700' }} text-xs font-bold mb-4">{{ $pkg['tier'] }}</div>
                                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $pkg['label'] }}</h3>
                                <p class="text-gray-500 text-sm mb-6">{{ $pkg['description'] }}</p>
                                <div class="mb-6 pb-6 border-b border-gray-200">
                                    @if(!empty($pkg['price_note']))
                                        <span class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $pkg['price_display'] }}</span>
                                        <span class="text-gray-500 font-medium block mt-1 text-xs">{{ $pkg['price_note'] }}</span>
                                    @else
                                        <span class="text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $pkg['price_display'] }}</span>
                                        <span class="text-gray-500 font-medium text-sm"> {{ $pkg['price_suffix'] }}</span>
                                    @endif
                                </div>
                                <ul class="space-y-3.5 mb-8 text-sm">
                                    @foreach($pkg['features'] as $f)
                                        <li class="flex items-start text-gray-700"><i class="fa-solid fa-circle-check text-brand-500 mr-3 mt-0.5"></i> <span>{!! $f !!}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <button onclick="requestPurchase('{{ $pkg['code'] }}')" class="w-full bg-white text-brand-700 border-2 border-brand-600 hover:bg-brand-600 hover:text-white py-3.5 rounded-xl font-bold text-sm transition-colors shadow-xs">
                                {{ $pkg['cta'] }}
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Produk Digital -->
    <section id="produk" class="py-16 sm:py-20 border-t border-gray-100 lg:mx-4 xl:mx-8 lg:mt-6 lg:mb-6 lg:rounded-3xl surface-4d ring-1 ring-black/5 bg-[#f2f6fc]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <span class="text-brand-600 font-bold tracking-wider uppercase text-xs">Katalog Produk</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#212832] mt-2 mb-3">Produk Digital Pembelajaran</h2>
                <p class="text-sm sm:text-base text-gray-600">Perangkat ajar, modul interaktif, dan aplikasi pendukung administrasi Madrasah siap pakai.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $p)
                    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col justify-between card-4d">
                        <div>
                            <div class="h-44 bg-gradient-to-br {{ $p['bg'] }} flex items-center justify-center">
                                <i class="{{ $p['icon'] }} text-5xl {{ $p['icon_color'] }}"></i>
                            </div>
                            <div class="p-5">
                                <span class="inline-block text-[11px] font-bold {{ $p['category_color'] === 'orange' ? 'text-orange-700 bg-orange-100' : ($p['category_color'] === 'purple' ? 'text-purple-700 bg-purple-100' : ($p['category_color'] === 'emerald' ? 'text-emerald-700 bg-emerald-100' : 'text-blue-700 bg-blue-100')) }} px-2.5 py-0.5 rounded-full uppercase mb-2">{{ $p['category'] }}</span>
                                <h3 class="text-base font-bold text-gray-900 mb-1.5">{{ $p['name'] }}</h3>
                                <p class="text-gray-500 text-xs leading-relaxed">{{ $p['description'] }}</p>
                            </div>
                        </div>
                        <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-base font-extrabold text-brand-600">Rp {{ number_format($p['price'], 0, ',', '.') }}</span>
                            <button onclick="requestPurchase('{{ $p['code'] }}')" class="bg-gray-900 hover:bg-brand-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition-colors">Beli Produk</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
function filterPortalMadrasah() {
    const input = document.getElementById('portal-search');
    const cards = document.querySelectorAll('.portal-madrasah-card');
    const empty = document.getElementById('portal-madrasah-empty');
    const categories = document.querySelectorAll('.portal-category');
    if (!input) return;
    const q = input.value.toLowerCase().trim();
    let visible = 0;

    cards.forEach(card => {
        const hay = (card.dataset.search || '').toLowerCase();
        const show = !q || hay.includes(q);
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    categories.forEach(cat => {
        const catCards = cat.querySelectorAll('.portal-madrasah-card');
        const catVisible = Array.from(catCards).filter(c => c.style.display !== 'none').length;
        const count = cat.querySelector('.portal-category-count');
        const catEmpty = cat.querySelector('.portal-category-empty');
        if (count) {
            const total = count.dataset.total || count.textContent;
            count.textContent = q ? (catVisible + ' / ' + total + ' madrasah') : (total + ' madrasah');
        }
        if (catEmpty) catEmpty.classList.toggle('hidden', catVisible !== 0);
        // hide whole category when searching and no matches, but keep visible when not searching
        cat.style.display = (q && catCards.length > 0 && catVisible === 0) ? 'none' : '';
    });

    if (empty) empty.classList.toggle('hidden', visible !== 0);
}
</script>
@endpush
