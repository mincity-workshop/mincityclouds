            <div id="admin-sidebar" class="w-full lg:w-72 shrink-0 transition-all duration-300">
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200 overflow-hidden lg:sticky lg:top-28">
                    <div class="p-6 bg-gray-900 text-white text-center relative">
                        <button type="button" onclick="toggleAdminSidebar()" class="absolute top-3 right-3 text-gray-400 hover:text-white" title="Sembunyikan sidebar">
                            <i class="fa-solid fa-angles-left"></i>
                        </button>
                        <div class="w-16 h-16 bg-white rounded-full mx-auto mb-3 flex items-center justify-center shadow-inner">
                            <i class="fa-solid fa-shield-halved text-2xl text-gray-900"></i>
                        </div>
                        <h3 class="font-bold text-lg">Admin Panel</h3>
                        <p class="text-gray-400 text-xs mt-0.5">Mincity Cloud (mincity.my.id)</p>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <a href="{{ route('admin.orders.index') }}" class="w-full text-left px-4 py-3 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-100 text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-50 font-semibold' }} text-sm rounded-xl flex items-center gap-3">
                            <i class="fa-solid fa-list-check w-5"></i> Semua Transaksi
                        </a>
                        <a href="{{ route('admin.finance.index') }}" class="w-full text-left px-4 py-3 {{ request()->routeIs('admin.finance.*') ? 'bg-gray-100 text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-50 font-semibold' }} text-sm rounded-xl flex items-center gap-3">
                            <i class="fa-solid fa-coins w-5"></i> Keuangan
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="w-full text-left px-4 py-3 {{ request()->routeIs('admin.settings.*') ? 'bg-gray-100 text-gray-900 font-bold' : 'text-gray-700 hover:bg-gray-50 font-semibold' }} text-sm rounded-xl flex items-center gap-3">
                            <i class="fa-solid fa-gear w-5"></i> Pengaturan
                        </a>
                        <hr class="my-2 border-gray-100">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 font-semibold text-sm rounded-xl flex items-center gap-3 transition-colors">
                                <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar Admin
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
