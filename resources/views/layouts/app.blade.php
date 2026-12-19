<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('mincity.brand.name') . ' (mincity.my.id) - Hosting RDM & Edukasi Madrasah')</title>
    <meta name="description" content="Layanan Cloud Hosting RDM Kemenag (*.mincity.my.id), pembuatan website madrasah, dan produk edukasi digital resmi.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['DM Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        /* SB UI Kit Pro inspired palette */
                        brand: { 50:'#eef2ff',100:'#dae7ff',200:'#b6ceff',500:'#0061f2',600:'#0052cc',700:'#0042a6',900:'#212832' },
                        accent:{ 100:'#e0f7f0',200:'#b3ebd8',500:'#00ac69',600:'#008e57' },
                        sb: {
                            blue: '#0061f2',
                            indigo: '#5800e8',
                            purple: '#6900c7',
                            pink: '#e30059',
                            red: '#e81500',
                            orange: '#f76400',
                            yellow: '#f4a100',
                            green: '#00ac69',
                            teal: '#00ba94',
                            cyan: '#00cfd5',
                            dark: '#212832'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --sb-primary: #0061f2;
            --sb-secondary: #6900c7;
            --sb-teal: #00ac69;
            --sb-cyan: #00cfd5;
            --sb-dark: #212832;
            --sb-light: #f2f6fc;
        }
        html, body { overflow-x: hidden; }
        .glass-nav { background: rgba(255,255,255,0.96); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-bottom: 1px solid rgba(33,40,50,0.08); }
        .gradient-text { background: linear-gradient(135deg, #0061f2 0%, #6900c7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* SB UI Kit Pro inspired layered background */
        .app-bg {
            background-color: #e9eef7;
            background-image:
                radial-gradient(900px 420px at 5% 0%, rgba(0,97,242,0.16), transparent 60%),
                radial-gradient(700px 380px at 95% 10%, rgba(105,0,199,0.12), transparent 60%),
                radial-gradient(700px 360px at 50% 100%, rgba(0,172,105,0.10), transparent 60%),
                linear-gradient(180deg, #f2f6fc 0%, #e3eaf6 100%);
            position: relative;
        }
        .app-bg::before,
        .app-bg::after {
            content: "";
            position: fixed;
            z-index: 0;
            pointer-events: none;
            border-radius: 9999px;
        }
        .app-bg::before {
            width: 340px; height: 340px;
            top: 110px; left: -80px;
            background: radial-gradient(circle at 30% 30%, rgba(0,207,213,0.18), rgba(0,207,213,0.02) 72%);
        }
        .app-bg::after {
            width: 420px; height: 420px;
            bottom: 60px; right: -100px;
            background: radial-gradient(circle at 30% 30%, rgba(0,97,242,0.14), rgba(0,97,242,0.02) 72%);
        }
        main, nav, footer, #toast-notification { position: relative; z-index: 1; }
        .surface-4d {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
        }
        .card-4d {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.1);
            transform: translateY(0);
            transition: transform .2s ease-in-out, box-shadow .2s ease-in-out;
        }
        .card-4d:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 2rem 0 rgba(33, 40, 50, 0.2);
        }
        .retro-stripe {
            background-image: linear-gradient(90deg, #0061f2 0 25%, #00ac69 25% 50%, #00cfd5 50% 75%, #6900c7 75% 100%);
        }
    </style>
    @stack('head')
</head>
<body class="font-sans text-gray-800 app-bg antialiased selection:bg-brand-500 selection:text-white overflow-x-hidden flex flex-col min-h-screen">
    @include('partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.modals')
    @include('partials.wa-widget')

    <div id="toast-notification" class="fixed bottom-6 left-6 z-[80] bg-gray-900 text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-xl flex items-center gap-2 transform translate-y-16 opacity-0 transition-all duration-300 pointer-events-none">
        <i class="fa-solid fa-circle-check text-brand-400"></i>
        <span id="toast-message">Berhasil disalin!</span>
    </div>

    <script>
        window.MINCITY = {
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            isLoggedIn: @json((bool) session('client')),
            client: @json(session('client')),
            routes: {
                home: @json(route('home')),
                orderStore: @json(route('orders.store')),
                ordersFinish: @json(route('orders.finish')),
                clientLogin: @json(route('client.login')),
                clientDashboard: @json(route('client.dashboard')),
                adminLogin: @json(route('admin.login.submit')),
            },
            brand: @json(config('mincity.brand')),
            midtrans: {
                enabled: @json(filled(config('midtrans.client_key'))),
                clientKey: @json(config('midtrans.client_key')),
                isProduction: @json((bool) config('midtrans.is_production')),
            },
            catalog: @json(collect(config('mincity.packages'))->concat(config('mincity.products'))->keyBy('code')),
            flash: {
                status: @json(session('status')),
                error: @json(isset($errors) ? $errors->first() : null),
                showAuth: @json((bool) session('show_auth')),
                openCheckout: @json((bool) session('open_checkout')),
            }
        };
    </script>
    @if(filled(config('midtrans.client_key')))
        <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    @stack('scripts')
</body>
</html>
