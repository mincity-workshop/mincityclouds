    <!-- Modal Overlay -->
    <div id="modal-overlay" class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs z-[60] hidden opacity-0 transition-opacity duration-300"></div>

    <!-- Auth / Login Modal (Client) -->
    <div id="auth-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 pointer-events-none">
        <div class="w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden pointer-events-auto transform scale-95 opacity-0 transition-all duration-300 modal-card">
            <div class="p-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="text-base font-bold text-gray-900">Masuk / Daftar Client</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-full w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-6">
                <p class="text-xs text-gray-600 mb-5 leading-relaxed">Masukkan nama madrasah / pribadi dan email aktif untuk mengakses Client Area atau memesan layanan.</p>
                <form id="auth-form" method="POST" action="{{ route('client.login') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="intended" id="auth-intended" value="">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Nama Instansi / Pribadi <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="auth-name" required value="{{ old('name', session('client.name')) }}" placeholder="Contoh: MTsN 1 Bulukumba" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Email Aktif <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="auth-email" required value="{{ old('email', session('client.email')) }}" placeholder="operator@madrasah.sch.id" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Nomor WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="whatsapp" id="auth-whatsapp" required value="{{ old('whatsapp', session('client.whatsapp')) }}" placeholder="Contoh: 08xxxxxxxxxx" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <p class="text-[11px] text-gray-500 mt-1">Wajib. Dipakai untuk konfirmasi dan pengingat masa aktif layanan RDM.</p>
                    </div>
                    <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl text-sm transition-all shadow-md">
                        Lanjutkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div id="checkout-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 pointer-events-none">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl max-h-[90vh] flex flex-col overflow-hidden pointer-events-auto transform scale-95 opacity-0 transition-all duration-300 modal-card">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
                <h3 class="text-base font-bold text-gray-900">Form Pemesanan Layanan</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-full w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-6 overflow-y-auto no-scrollbar">
                <form id="checkout-form" onsubmit="submitOrder(event)" class="space-y-4">
                    <input type="hidden" id="checkout-item-code" value="">
                    <div class="bg-brand-50 p-4 rounded-xl border border-brand-200 flex justify-between items-center gap-3">
                        <div>
                            <p class="text-[11px] text-brand-700 font-bold uppercase tracking-wider">Produk / Layanan</p>
                            <p id="checkout-item-name" class="font-bold text-gray-900 text-sm sm:text-base">-</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[11px] text-brand-700 font-bold uppercase tracking-wider">Total Harga</p>
                            <p id="checkout-item-price" class="font-extrabold text-brand-600 text-base sm:text-lg">-</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Pemesan</label>
                            <input type="text" id="checkout-name" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email</label>
                            <input type="email" id="checkout-email" required class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" id="checkout-whatsapp" required placeholder="Contoh: 08xxxxxxxxxx" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <p class="text-[11px] text-gray-500 mt-1">Wajib untuk notifikasi pesanan dan pengingat masa aktif RDM (2 pekan sebelum berakhir).</p>
                    </div>

                    <!-- Input Khusus RDM -->
                    <div id="rdm-fields" class="space-y-4 hidden pt-3 border-t border-gray-100">
                        <div class="bg-amber-50 p-3 rounded-xl border border-amber-200 text-xs text-amber-800 flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
                            <span>Data Subdomain, NSM, NPSN, dan Token RDM wajib diisi untuk instalasi otomatis RDM madrasah Anda.</span>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Subdomain RDM <span class="text-red-500">*</span></label>
                            <div class="flex rounded-xl overflow-hidden border border-gray-300 focus-within:ring-2 focus-within:ring-brand-500">
                                <input type="text" id="input-subdomain" placeholder="mtsn1bulukumba" oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9-]/g, '')" class="w-full px-3.5 py-2.5 text-sm outline-none">
                                <span class="inline-flex items-center px-3 bg-gray-100 text-gray-700 font-bold text-xs border-l border-gray-300 select-none shrink-0">
                                    .mincity.my.id
                                </span>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NSM <span class="text-red-500">*</span></label>
                                <input type="text" id="input-nsm" placeholder="111273020001" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NPSN <span class="text-red-500">*</span></label>
                                <input type="text" id="input-npsn" placeholder="60721234" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Token RDM Kemenag <span class="text-red-500">*</span></label>
                            <input type="text" id="input-token" placeholder="Masukkan Token RDM dari portal Kemenag" class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        </div>
                    </div>

                    <div id="checkout-error" class="hidden text-red-600 text-xs font-semibold bg-red-50 border border-red-100 rounded-lg p-2.5"></div>

                    <button type="submit" id="checkout-submit-btn" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3.5 rounded-xl text-sm transition-all shadow-md flex items-center justify-center gap-2 mt-2">
                        <span>Lanjutkan Pembayaran</span> <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <div id="payment-loading" class="hidden flex-col items-center justify-center py-12 text-center">
                    <div class="w-12 h-12 border-4 border-brand-200 border-t-brand-600 rounded-full animate-spin mb-4"></div>
                    <p class="font-bold text-gray-800 text-sm">Memproses Pesanan Anda...</p>
                </div>

                <div id="payment-success" class="hidden flex-col items-center justify-center py-6 text-center">
                    <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-2xl mb-4"><i class="fa-solid fa-check"></i></div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">Pesanan Berhasil Dibuat</h4>
                    <p id="success-invoice-id" class="text-xs font-mono text-gray-500 mb-5">ID: -</p>
                    <a id="pay-link-btn" href="#" target="_blank" class="bg-brand-600 hover:bg-brand-700 text-white font-bold px-6 py-3 rounded-xl text-sm shadow-md inline-flex items-center gap-2 mb-3">
                        <span>Buka Link Pembayaran</span> <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    </a>
                    <a href="{{ route('client.dashboard') }}" class="text-brand-600 font-semibold text-xs hover:underline">Lihat Status di Client Area</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Policy & Legal Modal -->
    <div id="policy-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 pointer-events-none">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl max-h-[85vh] flex flex-col overflow-hidden pointer-events-auto transform scale-95 opacity-0 transition-all duration-300 modal-card">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
                <h3 id="policy-modal-title" class="text-base font-bold text-gray-900">Kebijakan Layanan</h3>
                <button onclick="closeModals()" class="text-gray-400 hover:text-gray-600 bg-white border border-gray-200 rounded-full w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div id="policy-modal-content" class="p-6 overflow-y-auto text-sm text-gray-600 space-y-4 leading-relaxed"></div>
            <div class="p-4 border-t border-gray-100 bg-gray-50 text-right shrink-0">
                <button onclick="closeModals()" class="bg-gray-900 hover:bg-black text-white px-5 py-2 rounded-xl text-xs font-bold transition-colors">Tutup</button>
            </div>
        </div>
    </div>
