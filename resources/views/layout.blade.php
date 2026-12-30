<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Sate Maranggi Pak Endang')</title>
<meta name="description" content="Pesan sate maranggi dan nasi dari Sate Maranggi Pak Endang, Wanasari, Cibitung, langsung lewat WhatsApp.">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('css/warung.css') }}?v={{ filemtime(public_path('css/warung.css')) }}">
</head>
<body class="@yield('kelas')">
<header class="atas">
  <a class="merek" href="{{ route('menu') }}">Sate Maranggi <span>Pak Endang</span></a>
  <nav aria-label="Utama">
    <a href="{{ route('menu') }}#menu" @if(request()->routeIs('menu')) aria-current="page" @endif>Menu</a>
    <a href="{{ route('kontak') }}" @if(request()->routeIs('kontak')) aria-current="page" @endif>Kontak</a>
  </nav>
</header>
<main>@yield('isi')</main>
<footer>
  <div>
    <strong>Sate Maranggi Pak Endang</strong>
    <p>{{ config('warung.alamat') }}</p>
  </div>
  <p><a href="{{ route('kontak') }}">Kontak dan lokasi</a><a href="{{ route('login') }}">Masuk admin</a></p>
</footer>
@stack('skrip')
</body>
</html>
