@extends('layout')
@section('judul', 'Masuk admin')
@section('kelas', 'polos')
@section('isi')
<section class="struk">
  <h1>Masuk admin</h1>
  @if ($errors->any())<p class="galat" role="alert">{{ $errors->first() }}</p>@endif
  <form method="post" action="{{ route('login') }}">
    @csrf
    <label for="email">Email</label>
    <input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email') }}">
    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <label class="centang"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>
    <button class="tombol merah penuh">Masuk</button>
  </form>
</section>
@endsection
