    <!-- Floating WhatsApp Chatbot Widget -->
    <div class="fixed bottom-5 right-5 z-50 flex flex-col items-end">
        <div id="wa-chat-window" class="hidden w-[calc(100vw-2.5rem)] sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 mb-3 overflow-hidden transition-all duration-300 transform origin-bottom-right scale-95 opacity-0">
            <div class="bg-brand-600 p-4 text-white flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center relative">
                        <i class="fa-brands fa-whatsapp text-2xl"></i>
                        <span class="w-2.5 h-2.5 bg-green-300 rounded-full absolute bottom-0 right-0 border-2 border-brand-600"></span>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">CS Mincity Cloud</h4>
                        <p class="text-[11px] text-brand-100">Online &bull; Support RDM &amp; Web</p>
                    </div>
                </div>
                <button onclick="toggleWaChat()" aria-label="Tutup Chat" class="text-white/80 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-4 bg-gray-50 space-y-3 max-h-72 overflow-y-auto">
                <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-xs border border-gray-100 text-xs text-gray-700 leading-relaxed">
                    Assalamu'alaikum! 👋 Selamat datang di <strong>Mincity Cloud (mincity.my.id)</strong>. Ada yang bisa kami bantu terkait Hosting RDM atau Website Madrasah?
                </div>
                <div class="space-y-1.5 pt-1">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-1">Pilih Topik Cepat:</p>
                    <button type="button" onclick="sendWaMessage('Assalamu\'alaikum Admin Mincity Cloud, saya ingin konsultasi mengenai Paket Hosting RDM (*.mincity.my.id).')" class="w-full text-left text-xs bg-white hover:bg-brand-50 text-brand-700 border border-brand-200 px-3 py-2 rounded-xl font-medium transition-colors flex items-center justify-between">
                        <span>🚀 Tanya Paket Hosting RDM</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </button>
                    <button type="button" onclick="sendWaMessage('Assalamu\'alaikum Admin Mincity Cloud, saya butuh bantuan aktivasi Token RDM & Subdomain.')" class="w-full text-left text-xs bg-white hover:bg-brand-50 text-brand-700 border border-brand-200 px-3 py-2 rounded-xl font-medium transition-colors flex items-center justify-between">
                        <span>🔑 Bantuan Token / Aktivasi RDM</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </button>
                    <button type="button" onclick="sendWaMessage('Assalamu\'alaikum Admin Mincity Cloud, saya tertarik memesan pembuatan Website Madrasah.')" class="w-full text-left text-xs bg-white hover:bg-brand-50 text-brand-700 border border-brand-200 px-3 py-2 rounded-xl font-medium transition-colors flex items-center justify-between">
                        <span>🌐 Pembuatan Website Madrasah</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            <form onsubmit="handleCustomWaChat(event)" class="p-3 bg-white border-t border-gray-100 flex items-center gap-2">
                <input type="text" id="wa-custom-input" placeholder="Ketik pesan ke WA Admin..." required class="flex-1 text-xs px-3 py-2.5 bg-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-brand-500">
                <button type="submit" aria-label="Kirim ke WhatsApp" class="bg-brand-600 hover:bg-brand-700 text-white w-9 h-9 rounded-xl flex items-center justify-center shrink-0 transition-colors shadow-xs">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                </button>
            </form>
        </div>

        <button onclick="toggleWaChat()" aria-label="Chat WhatsApp Admin" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-3 rounded-full shadow-xl hover:shadow-2xl transition-all transform hover:scale-105 flex items-center gap-2 relative">
            <i class="fa-brands fa-whatsapp text-xl"></i>
            <span class="text-xs font-bold hidden sm:inline">Chat Admin</span>
            <span class="w-2.5 h-2.5 bg-red-500 rounded-full animate-ping absolute top-0 right-0"></span>
            <span class="w-2.5 h-2.5 bg-red-500 rounded-full absolute top-0 right-0"></span>
        </button>
    </div>
