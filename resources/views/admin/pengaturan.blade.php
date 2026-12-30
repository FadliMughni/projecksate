@extends('admin.layout')
@section('judul', 'Pengaturan')
@section('isi')
<h1>Pengaturan</h1>
<div class="daftar-menu">
  <form class="panel" method="post" action="{{ route('admin.whatsapp') }}">
    @csrf @method('PUT')
    <h2>WhatsApp penjual</h2>
    <p>Semua pesanan dikirim ke nomor ini.</p>
    <label for="whatsapp">Nomor WhatsApp</label>
    <input id="whatsapp" name="whatsapp" inputmode="tel" required value="{{ old('whatsapp', App\Models\Setting::tampilPhone($whatsapp)) }}">
    <button class="tombol hijau">Simpan nomor</button>
  </form>
  <form class="panel" method="post" action="{{ route('admin.sandi') }}">
    @csrf @method('PUT')
    <h2>Ganti kata sandi</h2>
    <label for="lama">Kata sandi lama</label><input id="lama" name="sandi_lama" type="password" required autocomplete="current-password">
    <label for="baru">Kata sandi baru</label><input id="baru" name="sandi_baru" type="password" minlength="8" required autocomplete="new-password">
    <label for="ulang">Ulangi kata sandi baru</label><input id="ulang" name="sandi_baru_confirmation" type="password" minlength="8" required autocomplete="new-password">
    <button class="tombol kuning">Ganti kata sandi</button>
  </form>
</div>
@endsection
