<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manager Gudang | @yield('title', 'Dashboard')</title>

  <!-- Bootstrap / AdminLTE CSS -->
  <link rel="stylesheet" href="{{ asset('templates/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('templates/dist/css/adminlte.min.css') }}">
    <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('templates/dist/css/adminlte.min.css') }}
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  {{-- Navbar --}}
  @include('layouts.gudang.navbar')

  {{-- Sidebar --}}
  @include('layouts.gudang.sidebar')

  <!-- Content Wrapper -->
  <div class="content-wrapper">
      <section class="content pt-3">
          @yield('content')
      </section>
  </div>

  {{-- Footer --}}
  <footer class="main-footer text-center small">
      <strong>&copy; {{ date('Y') }} Stockify | Manager Gudang.</strong>
  </footer>
</div>

<!-- JS -->
<script src="{{ asset('templates/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('templates/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('templates/dist/js/adminlte.js') }}"></script>
@yield('scripts')
</body>
</html>
