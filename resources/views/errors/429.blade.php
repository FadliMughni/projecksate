@extends('layout')
@section('judul', 'Tunggu sebentar')
@section('kelas', 'polos')
@section('isi')
<section class="struk"><h1>Tunggu sebentar</h1><p>Terlalu banyak percobaan. Coba lagi satu menit lagi.</p><a class="tombol merah" href="{{ route('menu') }}#menu">Ke menu</a></section>
@endsection
