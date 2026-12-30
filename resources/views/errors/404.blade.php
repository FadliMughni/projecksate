@extends('layout')
@section('judul', 'Halaman tidak ditemukan')
@section('kelas', 'polos')
@section('isi')
<section class="struk"><h1>Halaman tidak ditemukan</h1><p>Alamatnya mungkin salah ketik atau sudah tidak dipakai.</p><a class="tombol merah" href="{{ route('menu') }}#menu">Ke menu</a></section>
@endsection
