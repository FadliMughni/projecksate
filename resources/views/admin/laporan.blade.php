@extends('admin.layout')
@use('App\Support\Rupiah')
@use('App\Models\Order')
@section('judul', 'Laporan penjualan')
@section('isi')
@php
  $kini = now()->toImmutable()->startOfDay();
  $pilihan = [
    'Hari ini' => [$kini, $kini],
    '7 hari' => [$kini->subDays(6), $kini],
    '30 hari' => [$kini->subDays(29), $kini],
    'Bulan ini' => [$kini->startOfMonth(), $kini],
  ];
  $periode = ['dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()];
  $puncak = max(1, ...array_column($harian, 'total'));
  $langkah = max(1, (int) ceil(count($harian) / 8));
@endphp
<h1>Laporan penjualan</h1>
<div class="saring">
  <div class="cepat">
    @foreach ($pilihan as $nama => [$a, $b])
      <a href="{{ route('admin.laporan', ['dari' => $a->toDateString(), 'sampai' => $b->toDateString()]) }}" @if($a->eq($dari) && $b->eq($sampai)) aria-current="true" @endif>{{ $nama }}</a>
    @endforeach
  </div>
  <form method="get">
    <label for="dari">Dari</label><input type="date" id="dari" name="dari" value="{{ $periode['dari'] }}">
    <label for="sampai">sampai</label><input type="date" id="sampai" name="sampai" value="{{ $periode['sampai'] }}">
    <button class="tombol kuning">Tampilkan</button>
  </form>
</div>

<dl class="angka">
  <div class="utama"><dt>Penjualan lunas</dt><dd>{{ Rupiah::format($omzet) }}</dd></div>
  <div><dt>Pesanan lunas</dt><dd>{{ $jumlahLunas }}</dd></div>
  <div><dt>Belum ditandai</dt><dd>{{ $jumlahBaru }}</dd></div>
</dl>

<div class="dua">
  <section class="panel">
    <h2>Penjualan per hari</h2>
    @if ($omzet)
      <p class="puncak">Tertinggi {{ Rupiah::format($puncak) }}</p>
      <div class="gulir"><div class="batang" style="min-width:{{ count($harian) * 7 }}px">
        @foreach ($harian as $n => $h)
          @php($ket = $h['tanggal']->translatedFormat('j M Y').': '.Rupiah::format($h['total']).', '.$h['jumlah'].' pesanan')
          <div class="hari" tabindex="0" role="img" aria-label="{{ $ket }}" data-ket="{{ $ket }}">
            <i style="height:{{ round($h['total'] / $puncak * 100, 2) }}%"></i>
            @if ($n % $langkah === 0)<small>{{ $h['tanggal']->translatedFormat('j M') }}</small>@endif
          </div>
        @endforeach
      </div></div>
      <details><summary>Lihat sebagai tabel</summary>
        <table><thead><tr><th>Tanggal</th><th>Pesanan</th><th>Penjualan</th></tr></thead><tbody>
          @foreach ($harian as $h)
            @if ($h['jumlah'])<tr><td>{{ $h['tanggal']->translatedFormat('j M Y') }}</td><td>{{ $h['jumlah'] }}</td><td>{{ Rupiah::format($h['total']) }}</td></tr>@endif
          @endforeach
        </tbody></table>
      </details>
    @else
      <p>Belum ada penjualan lunas pada periode ini. Tandai pesanan sebagai lunas setelah pembayarannya masuk.</p>
    @endif
  </section>
  <section class="panel">
    <h2>Menu terjual</h2>
    @if ($perMenu->isEmpty())<p>Belum ada.</p>@else
    <table><thead><tr><th>Menu</th><th>Porsi</th><th>Penjualan</th></tr></thead><tbody>
      @foreach ($perMenu as $m)<tr><td>{{ $m->product_name }}</td><td>{{ $m->qty }}</td><td>{{ Rupiah::format((int) $m->total) }}</td></tr>@endforeach
    </tbody></table>@endif
  </section>
</div>

<section class="panel">
  <div class="judul-baris">
    <h2>Pesanan</h2>
    <div class="cepat">
      @foreach (['' => 'Semua'] + Order::STATUS as $k => $nama)
        <a href="{{ route('admin.laporan', array_filter($periode + ['status' => $k])) }}" @if((string) $status === $k) aria-current="true" @endif>{{ $nama }}</a>
      @endforeach
    </div>
    <a class="tombol hijau" href="{{ route('admin.unduh', $periode) }}">Unduh untuk Excel</a>
  </div>
  @forelse ($orders as $o)
    <article class="pesanan">
      <div>
        <strong>{{ $o->customer_name }}</strong> <span class="cap {{ $o->status }}">{{ Order::STATUS[$o->status] }}</span>
        <small>{{ $o->created_at->translatedFormat('j M Y, H.i') }} &middot; {{ $o->code }}</small>
      </div>
      <div>{{ $o->items->map(fn ($i) => "{$i->product_name} × {$i->qty}")->join(', ') }}@if ($o->note)<small>Catatan: {{ $o->note }}</small>@endif</div>
      <b>{{ Rupiah::format($o->total) }}</b>
      <form method="post" action="{{ route('admin.status', $o) }}">
        @csrf @method('PATCH')
        @if ($o->status !== 'lunas')<button name="status" value="lunas" class="kecil-hijau">Tandai lunas</button>@endif
        @if ($o->status === 'baru')<button name="status" value="batal">Batalkan</button>@else<button name="status" value="baru">Kembalikan ke baru</button>@endif
      </form>
    </article>
  @empty
    <p>Tidak ada pesanan pada pilihan ini.</p>
  @endforelse
  @if ($orders->hasPages())
    <div class="halaman">
      @if ($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">Lebih baru</a>@endif
      <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
      @if ($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">Lebih lama</a>@endif
    </div>
  @endif
</section>
<div id="tip" hidden></div>
@endsection
@push('skrip')
<script>
{
  const tip = document.getElementById('tip');
  const tutup = () => { tip.hidden = true; };
  for (const el of document.querySelectorAll('.hari')) {
    const buka = () => {
      tip.textContent = el.dataset.ket; tip.hidden = false;
      const r = el.getBoundingClientRect(), t = tip.getBoundingClientRect();
      tip.style.left = Math.max(8, Math.min(innerWidth - t.width - 8, r.left + r.width / 2 - t.width / 2)) + 'px';
      tip.style.top = r.top - t.height - 6 + 'px';
    };
    el.addEventListener('pointerenter', buka); el.addEventListener('focus', buka);
    el.addEventListener('pointerleave', tutup); el.addEventListener('blur', tutup);
  }
  addEventListener('scroll', tutup, true);
}
</script>
@endpush
