    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass-nav shadow-xs transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ \App\Models\Setting::logoUrl() }}" onerror="this.onerror=null; this.src='https://placehold.co/180x54/ffffff/16a34a?text=Mincity+Cloud'" alt="Mincity Cloud" class="h-11 sm:h-12 w-auto object-contain rounded-lg">
                    <div class="hidden sm:block border-l border-gray-200 pl-3">
                        <span class="block text-sm font-extrabold text-[#212832] leading-none">Mincity Cloud</span>
                        <span class="block text-[11px] font-semibold text-brand-600 mt-0.5">mincity.my.id</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-7" id="desktop-nav-links">
                    <a href="{{ route('home') }}#keunggulan" class="text-sm text-gray-600 hover:text-brand-600 font-semibold transition-colors">Keunggulan</a>
                    <a href="{{ route('home') }}#layanan" class="text-sm text-gray-600 hover:text-brand-600 font-semibold transition-colors">Hosting RDM</a>
                    <a href="{{ route('home') }}#portal-madrasah" class="text-sm text-gray-600 hover:text-brand-600 font-semibold transition-colors">Portal Madrasah</a>
                    <a href="{{ route('home') }}#produk" class="text-sm text-gray-600 hover:text-brand-600 font-semibold transition-colors">Produk Digital</a>
                    <a href="{{ route('home') }}#kontak" class="text-sm text-gray-600 hover:text-brand-600 font-semibold transition-colors">Kontak</a>
                    @if(session('client'))
                        <a href="{{ route('client.dashboard') }}" class="bg-brand-600 hover:bg-brand-700 text-white text-sm px-5 py-2.5 rounded-full font-semibold transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            <span>Dashboard</span> <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                        </a>
                    @else
                        <button id="btn-nav-client" onclick="openAuthModal()" class="bg-brand-600 hover:bg-brand-700 text-white text-sm px-5 py-2.5 rounded-full font-semibold transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            <span>Client Area</span> <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                        </button>
                    @endif
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Toggle Menu" class="text-gray-700 hover:text-brand-600 hover:bg-gray-100 rounded-xl focus:outline-none p-2.5 transition-colors">
                        <i id="mobile-menu-icon" class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-xl">
            <div class="px-4 pt-3 pb-6 space-y-1.5">
                <a href="{{ route('home') }}#keunggulan" onclick="toggleMobileMenu(true)" class="block px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-brand-50 hover:text-brand-600 rounded-xl">Keunggulan</a>
                <a href="{{ route('home') }}#layanan" onclick="toggleMobileMenu(true)" class="block px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-brand-50 hover:text-brand-600 rounded-xl">Hosting RDM</a>
                <a href="{{ route('home') }}#portal-madrasah" onclick="toggleMobileMenu(true)" class="block px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-brand-50 hover:text-brand-600 rounded-xl">Portal Madrasah</a>
                <a href="{{ route('home') }}#produk" onclick="toggleMobileMenu(true)" class="block px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-brand-50 hover:text-brand-600 rounded-xl">Produk Digital</a>
                <a href="{{ route('home') }}#kontak" onclick="toggleMobileMenu(true)" class="block px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-brand-50 hover:text-brand-600 rounded-xl">Kontak</a>
                <div class="pt-2">
                    @if(session('client'))
                        <a href="{{ route('client.dashboard') }}" class="w-full bg-brand-600 hover:bg-brand-700 text-white px-4 py-3 rounded-xl text-sm font-bold shadow-md flex items-center justify-center gap-2">
                            <span>Dashboard</span> <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                        </a>
                    @else
                        <button onclick="openAuthModal(); toggleMobileMenu(true);" class="w-full bg-brand-600 hover:bg-brand-700 text-white px-4 py-3 rounded-xl text-sm font-bold shadow-md flex items-center justify-center gap-2">
                            <span>Client Area</span> <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </nav>
