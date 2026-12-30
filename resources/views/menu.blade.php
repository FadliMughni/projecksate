@extends('layout')
@use('App\Support\Rupiah')
@section('isi')
<section class="pembuka">
  <div class="kata">
    <h1>Sate Maranggi Pak Endang</h1>
    <p>Pilih menunya, isi nama, lalu kirim pesanan ke WhatsApp. Totalnya sudah dihitungkan.</p>
    <a class="tombol merah" href="#menu">Pilih menu</a>
  </div>
  @include('partials.adegan')
</section>

<section class="menu" id="menu">
  <h2>Menu</h2>
  <div class="kartu-kartu">
    @forelse ($products as $p)
      <article class="kartu" data-id="{{ $p->id }}" data-nama="{{ $p->name }}" data-harga="{{ $p->price }}">
        <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" width="480" height="340">
        <div class="isi">
          <h3>{{ $p->name }}</h3>
          @if ($p->description)<p>{{ $p->description }}</p>@endif
          <div class="bawah">
            <strong class="harga">{{ Rupiah::format($p->price) }}</strong>
            <button type="button" class="tombol kuning tambah" aria-label="Tambah {{ $p->name }}">Tambah</button>
            <div class="jumlah" hidden>
              <button type="button" class="kurang" aria-label="Kurangi {{ $p->name }}">&minus;</button>
              <output aria-live="polite">0</output>
              <button type="button" class="lebih" aria-label="Tambah {{ $p->name }}">+</button>
            </div>
          </div>
        </div>
      </article>
    @empty
      <p class="kosong">Menu sedang disiapkan. Silakan kembali sebentar lagi.</p>
    @endforelse
  </div>
</section>

<div class="bilah" id="bilah" hidden>
  <span><b id="bilah-jumlah"></b> <b id="bilah-total"></b></span>
  <button type="button" class="tombol kuning" id="buka">Lihat pesanan</button>
</div>

<dialog id="keranjang" aria-labelledby="judul-keranjang">
  <form method="post" action="{{ route('pesan') }}" id="form-pesan">
    @csrf
    <div class="kepala">
      <h2 id="judul-keranjang">Pesananmu</h2>
      <button type="button" class="tutup" id="tutup" aria-label="Tutup">&times;</button>
    </div>
    @if ($errors->any())<p class="galat" role="alert">{{ $errors->first() }}</p>@endif
    <ul id="daftar"></ul>
    <p class="total"><span>Total</span> <strong id="total"></strong></p>
    <label for="nama">Nama</label>
    <input id="nama" name="nama" required maxlength="60" autocomplete="name" value="{{ old('nama') }}">
    <label for="catatan">Catatan (boleh kosong)</label>
    <textarea id="catatan" name="catatan" rows="2" maxlength="300" placeholder="Contoh: sambalnya dipisah">{{ old('catatan') }}</textarea>
    <button class="tombol hijau penuh" id="kirim">Konfirmasi ke WhatsApp</button>
    <p class="kecil">Pembayaran diatur langsung dengan penjual di WhatsApp.</p>
  </form>
</dialog>
@endsection
@push('skrip')
<script src="{{ asset('js/keranjang.js') }}?v={{ filemtime(public_path('js/keranjang.js')) }}" data-galat="{{ $errors->any() ? 1 : 0 }}"></script>
@endpush
