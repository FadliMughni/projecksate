@extends('layout')
@section('judul', 'Halaman kedaluwarsa')
@section('kelas', 'polos')
@section('isi')
<section class="struk"><h1>Halaman kedaluwarsa</h1><p>Halaman terlalu lama terbuka. Kembali ke menu, pesananmu masih tersimpan.</p><a class="tombol merah" href="{{ route('menu') }}#menu">Ke menu</a></section>
@endsection
