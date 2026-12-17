    <!-- Footer & Legal -->
    <footer id="kontak" class="bg-gray-900 text-white pt-16 pb-10 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-5">
                        <img src="{{ \App\Models\Setting::logoUrl() }}" onerror="this.onerror=null; this.src='https://placehold.co/180x54/ffffff/16a34a?text=Mincity+Cloud'" alt="Mincity Cloud" class="h-12 w-auto object-contain bg-white rounded-xl p-1.5 shadow-sm">
                        <div>
                            <span class="block text-lg font-extrabold text-white">Mincity Cloud</span>
                            <span class="block text-xs text-brand-400 font-semibold">https://mincity.my.id</span>
                        </div>
                    </div>
                    <p class="text-white/70 text-sm mb-6 max-w-md leading-relaxed">
                        Penyedia layanan Cloud Hosting Rapor Digital Madrasah (RDM), pengembangan website madrasah, dan produk digital pembelajaran resmi. Dikelola secara profesional oleh <strong class="text-gray-200">{{ config('mincity.brand.owner') }}</strong>
                    </p>
                </div>

                <div>
                    <h4 class="text-base font-bold text-white mb-5">Hubungi Kami</h4>
                    <ul class="space-y-3.5 text-sm text-white/70">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-globe mt-1 text-brand-500"></i>
                            <span>{{ config('mincity.brand.url') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope mt-1 text-brand-500"></i>
                            <span>{{ config('mincity.brand.email') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-brands fa-whatsapp mt-1 text-brand-500"></i>
                            <span>{{ config('mincity.brand.whatsapp_display') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-brand-500"></i>
                            <span>{{ config('mincity.brand.address') }}</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-base font-bold text-white mb-5">Kebijakan &amp; Legal</h4>
                    <ul class="space-y-3 text-sm text-white/70">
                        <li><button type="button" onclick="openPolicy('tnc')" class="hover:text-brand-400 transition-colors text-left">Syarat &amp; Ketentuan</button></li>
                        <li><button type="button" onclick="openPolicy('privacy')" class="hover:text-brand-400 transition-colors text-left">Kebijakan Privasi</button></li>
                        <li><button type="button" onclick="openPolicy('refund')" class="hover:text-brand-400 transition-colors text-left">Kebijakan Refund</button></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-white/55">
                <p>&copy; {{ date('Y') }} Mincity Cloud (mincity.my.id). All rights reserved.</p>
                <a href="{{ route('admin.login') }}" class="text-white/55 hover:text-gray-300 transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-lock"></i> <span>Admin Panel</span>
                </a>
            </div>
        </div>
    </footer>
