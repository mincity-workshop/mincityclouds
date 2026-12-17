<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login Admin - Mincity Cloud</title>
  <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
  <style>
    .bg-login-image {
      background: linear-gradient(135deg, #4e73df 0%, #224abe 50%, #1cc88a 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100%;
    }
  </style>
</head>
<body class="bg-gradient-primary">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-6 d-none d-lg-block bg-login-image">
                <div class="text-center text-white p-5">
                  <div class="mb-4" style="font-size:4rem; line-height:1;"><i class="fas fa-cloud"></i></div>
                  <h2 class="font-weight-bold mb-2">Mincity Cloud</h2>
                  <p class="mb-0" style="color:rgba(255,255,255,.85);">Admin Panel untuk mengelola layanan, invoice, dan keuangan.</p>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Login Admin</h1>
                  </div>

                  @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                  @endif

                  <form class="user" method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="form-group">
                      <input type="email" name="email" value="{{ old('email', config('mincity.brand.email', 'admin@mincity.my.id')) }}" class="form-control form-control-user" placeholder="Email Admin" required>
                    </div>
                    <div class="form-group">
                      <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-user btn-block">
                      <i class="fas fa-sign-in-alt fa-sm mr-1"></i> Masuk Dashboard Admin
                    </button>
                  </form>
                  <hr>
                  <div class="text-center">
                    <a class="small" href="{{ route('home') }}"><i class="fas fa-arrow-left mr-1"></i>Kembali ke Website</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center text-white-50 small mb-4">Copyright &copy; Mincity Cloud {{ date('Y') }}</div>
      </div>
    </div>
  </div>

  <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>
</body>
</html>
