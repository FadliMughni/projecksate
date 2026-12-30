@extends('layout')
@section('judul', 'Kontak dan lokasi | Sate Maranggi Pak Endang')
@section('isi')
@php($wa = App\Models\Setting::whatsapp())
<section class="kontak">
  <div class="info">
    <h1>Mampir ke warung</h1>
    <address>{{ config('warung.alamat') }}</address>
    <p>WhatsApp <a href="https://wa.me/{{ $wa }}">{{ App\Models\Setting::tampilPhone($wa) }}</a></p>
    <div class="aksi">
      <a class="tombol merah" href="{{ config('warung.maps_url') }}" target="_blank" rel="noopener">Buka di Google Maps</a>
      <a class="tombol hijau" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">Chat WhatsApp</a>
    </div>
  </div>
  <a class="gambar" href="{{ config('warung.maps_url') }}" target="_blank" rel="noopener" aria-label="Buka lokasi di Google Maps">@include('partials.warung')</a>
</section>
<section class="peta">
  <h2>Lokasi di peta</h2>
  <iframe title="Peta lokasi Sate Maranggi Pak Endang" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
    src="https://maps.google.com/maps?q={{ config('warung.lat') }},{{ config('warung.lng') }}&amp;z=17&amp;hl=id&amp;output=embed"></iframe>
</section>
@endsection
