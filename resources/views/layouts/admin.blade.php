<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Mincity Cloud')</title>

    <!-- SB Admin 2 fonts/styles -->
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Tailwind for existing admin content utilities (preflight disabled to avoid Bootstrap conflicts) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: { preflight: false },
            theme: {
                extend: {
                    colors: {
                        brand: { 50:'#eef2ff',100:'#dae7ff',200:'#b6ceff',500:'#0061f2',600:'#0052cc',700:'#0042a6',900:'#212832' },
                        accent:{ 100:'#e0f7f0',200:'#b3ebd8',500:'#00ac69',600:'#008e57' }
                    }
                }
            }
        }
    </script>
    <style>
        /* small compatibility tweaks */
        .sidebar .sidebar-brand { text-transform: none; }
        .collapse-inner .collapse-item.active { color: #4e73df; font-weight: 700; }
        img { max-width: 100%; height: auto; }
        .table td, .table th { vertical-align: middle; }
        @media (max-width: 767.98px) {
            .container-fluid { padding-left: .85rem; padding-right: .85rem; }
            .card-body { padding: 1rem; }
            .topbar .navbar-nav .nav-item .nav-link { padding: 0 .5rem; }
            h1.h3 { font-size: 1.35rem; }
        }
    </style>
    @stack('head')
</head>
<body id="page-top">

  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.orders.index') }}">
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-cloud"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Mincity <sup>Admin</sup></div>
      </a>

      <hr class="sidebar-divider my-0">

      <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.orders.index') }}">
          <i class="fas fa-fw fa-list-check"></i>
          <span>Transaksi / Order</span></a>
      </li>

      <li class="nav-item {{ request()->routeIs('admin.finance.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.finance.index') }}">
          <i class="fas fa-fw fa-coins"></i>
          <span>Keuangan</span></a>
      </li>

      <hr class="sidebar-divider">

      <div class="sidebar-heading">
        Pengaturan
      </div>

      <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.settings.index') }}">
          <i class="fas fa-fw fa-cog"></i>
          <span>Pengaturan</span></a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}" target="_blank">
          <i class="fas fa-fw fa-globe"></i>
          <span>Lihat Website</span></a>
      </li>

      <hr class="sidebar-divider d-none d-md-block">

      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0">
            <span class="text-gray-600 small font-weight-bold">Mincity Cloud Admin Panel</span>
          </div>

          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ session('admin_name', 'Admin Mincity') }}</span>
                <span class="img-profile rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:2rem;height:2rem;">
                  <i class="fas fa-user fa-sm"></i>
                </span>
              </a>
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                  <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                  Pengaturan
                </a>
                <a class="dropdown-item" href="{{ route('home') }}" target="_blank">
                  <i class="fas fa-globe fa-sm fa-fw mr-2 text-gray-400"></i>
                  Lihat Website
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
              </div>
            </li>
          </ul>

        </nav>
        <!-- End of Topbar -->

        <div class="container-fluid">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
              <h1 class="h3 mb-1 text-gray-800">@yield('page_title', 'Dashboard Admin')</h1>
              <p class="mb-0 text-gray-600 small">@yield('page_subtitle', 'Kelola layanan Mincity Cloud')</p>
            </div>
            <div>@yield('page_actions')</div>
          </div>

          @yield('content')
        </div>

      </div>
      <!-- End of Main Content -->

      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright &copy; Mincity Cloud {{ date('Y') }}</span>
          </div>
        </div>
      </footer>

    </div>
  </div>

  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="logoutModalLabel">Keluar dari Admin?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Pilih "Logout" untuk mengakhiri sesi admin.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
          <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-primary">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>
  <script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) ?: time() }}"></script>
  @stack('scripts')
</body>
</html>
