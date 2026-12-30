@php($k = $p?->id ?? 'baru')
<div class="kolom">
  <div><label for="name-{{ $k }}">Nama</label><input id="name-{{ $k }}" name="name" required maxlength="60" value="{{ $p?->name }}"></div>
  <div><label for="price-{{ $k }}">Harga (Rp)</label><input id="price-{{ $k }}" name="price" type="number" inputmode="numeric" min="0" max="10000000" required value="{{ $p?->price }}"></div>
</div>
<label for="description-{{ $k }}">Keterangan</label><input id="description-{{ $k }}" name="description" maxlength="120" value="{{ $p?->description }}">
<label for="foto-{{ $k }}">Ganti gambar (JPG, PNG, atau WebP, paling besar 2 MB)</label><input id="foto-{{ $k }}" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
<label class="centang"><input type="checkbox" name="is_active" value="1" @checked($p?->is_active ?? true)> Tampilkan di website</label>
