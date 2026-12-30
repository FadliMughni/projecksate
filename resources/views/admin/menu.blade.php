@extends('admin.layout')
@section('judul', 'Menu')
@section('isi')
<h1>Menu dan harga</h1>
<div class="daftar-menu">
  @foreach ($products as $p)
    <form class="panel" method="post" enctype="multipart/form-data" action="{{ route('admin.menu.ubah', $p) }}">
      @csrf @method('PUT')
      <img src="{{ $p->imageUrl() }}" alt="">
      @include('admin.isian-menu', ['p' => $p])
      <button class="tombol kuning">Simpan {{ $p->name }}</button>
    </form>
  @endforeach
  <form class="panel" method="post" enctype="multipart/form-data" action="{{ route('admin.menu.simpan') }}">
    @csrf
    <h2>Tambah menu baru</h2>
    @include('admin.isian-menu', ['p' => null])
    <button class="tombol hijau">Tambahkan</button>
  </form>
</div>
@endsection
