@extends('layout')
@use('App\Support\Rupiah')
@section('judul', 'Pesanan '.$order->code)
@section('kelas', 'polos')
@section('isi')
<section class="struk">
  <h1>{{ session('buka_whatsapp') ? 'Membuka WhatsApp…' : 'Pesanan '.$order->customer_name }}</h1>
  <p>Kirim pesannya di WhatsApp supaya penjual menerima pesananmu.</p>
  <a class="tombol hijau penuh" id="wa" href="{{ $order->whatsappUrl() }}">Buka WhatsApp</a>
  <ul>
    @foreach ($order->items as $i)
      <li><span>{{ $i->product_name }} &times; {{ $i->qty }}</span> <b>{{ Rupiah::format($i->subtotal) }}</b></li>
    @endforeach
  </ul>
  <p class="total"><span>Total</span> <strong>{{ Rupiah::format($order->total) }}</strong></p>
  @if ($order->note)<p>Catatan: {{ $order->note }}</p>@endif
  <p class="kecil">No. pesanan {{ $order->code }}</p>
  <a href="{{ route('menu') }}#menu">Pesan lagi</a>
</section>
@endsection
@if (session('buka_whatsapp'))
@push('skrip')
<script>
{
  try { localStorage.removeItem('keranjang'); } catch { /* mode privat */ }
  setTimeout(() => { location.href = document.getElementById('wa').href; }, 900);
}
</script>
@endpush
@endif
