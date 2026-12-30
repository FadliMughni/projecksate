<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>@yield('judul') | Admin Pak Endang</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('css/warung.css') }}?v={{ filemtime(public_path('css/warung.css')) }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
<header class="atas">
  <a class="merek" href="{{ route('admin.laporan') }}">Admin <span>Pak Endang</span></a>
  <nav aria-label="Admin">
    <a href="{{ route('admin.laporan') }}" @if(request()->routeIs('admin.laporan')) aria-current="page" @endif>Laporan</a>
    <a href="{{ route('admin.menu') }}" @if(request()->routeIs('admin.menu')) aria-current="page" @endif>Menu</a>
    <a href="{{ route('admin.pengaturan') }}" @if(request()->routeIs('admin.pengaturan')) aria-current="page" @endif>Pengaturan</a>
    <form method="post" action="{{ route('admin.keluar') }}">@csrf<button>Keluar</button></form>
  </nav>
</header>
<main>
  @if (session('ok'))<p class="sukses" role="status">{{ session('ok') }}</p>@endif
  @if ($errors->any())<p class="galat" role="alert">{{ $errors->first() }}</p>@endif
  @yield('isi')
</main>
@stack('skrip')
</body>
</html>
