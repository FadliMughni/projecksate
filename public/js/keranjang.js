{
  const KUNCI = 'keranjang';
  const adaGalat = document.currentScript.dataset.galat === '1';
  const $ = (id) => document.getElementById(id);
  const rupiah = (n) => 'Rp' + n.toLocaleString('id-ID');
  const kartu = new Map([...document.querySelectorAll('.kartu')].map((el) => [el.dataset.id, el]));
  const dialog = $('keranjang');

  let isi = {};
  const muat = () => {
    try {
      const simpanan = JSON.parse(localStorage.getItem(KUNCI)) || {};
      // Buang menu yang sudah tidak dijual.
      isi = Object.fromEntries(Object.entries(simpanan).filter(([id, n]) => kartu.has(id) && Number.isInteger(n) && n > 0 && n <= 99));
    } catch { isi = {}; }
  };

  const ubah = (id, selisih) => {
    const n = Math.min(99, (isi[id] || 0) + selisih);
    if (n > 0) isi[id] = n; else delete isi[id];
    try { localStorage.setItem(KUNCI, JSON.stringify(isi)); } catch { /* mode privat */ }
    tampil();
  };

  const tombol = (teks, label, aksi) => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = teks; b.setAttribute('aria-label', label);
    b.addEventListener('click', aksi);
    return b;
  };

  const tampil = () => {
    let total = 0, jumlah = 0;
    const baris = [];
    for (const [id, el] of kartu) {
      const n = isi[id] || 0;
      el.querySelector('.tambah').hidden = n > 0;
      el.querySelector('.jumlah').hidden = n === 0;
      el.querySelector('output').textContent = n;
      if (!n) continue;

      const sub = n * Number(el.dataset.harga);
      total += sub; jumlah += n;
      const li = document.createElement('li');
      const nama = document.createElement('span');
      nama.textContent = el.dataset.nama;
      const harga = document.createElement('b');
      harga.textContent = rupiah(sub);
      const atur = document.createElement('div');
      atur.className = 'jumlah';
      const angka = document.createElement('output');
      angka.textContent = n;
      atur.append(tombol('−', 'Kurangi ' + el.dataset.nama, () => ubah(id, -1)), angka, tombol('+', 'Tambah ' + el.dataset.nama, () => ubah(id, 1)));
      const input = document.createElement('input');
      input.type = 'hidden'; input.name = `items[${id}]`; input.value = n;
      li.append(nama, atur, harga, input);
      baris.push(li);
    }
    $('daftar').replaceChildren(...baris);
    $('total').textContent = $('bilah-total').textContent = rupiah(total);
    $('bilah-jumlah').textContent = `${jumlah} porsi`;
    $('bilah').hidden = jumlah === 0;
    document.body.classList.toggle('ada-bilah', jumlah > 0);
    if (!jumlah && dialog.open) dialog.close();
  };

  for (const [id, el] of kartu) {
    el.querySelector('.tambah').addEventListener('click', () => { ubah(id, 1); el.querySelector('.lebih').focus(); });
    el.querySelector('.lebih').addEventListener('click', () => ubah(id, 1));
    el.querySelector('.kurang').addEventListener('click', () => ubah(id, -1));
  }
  $('buka').addEventListener('click', () => dialog.showModal());
  $('tutup').addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
  $('form-pesan').addEventListener('submit', () => { $('kirim').disabled = true; $('kirim').textContent = 'Menyimpan pesanan…'; });

  // Tombol "kembali" di browser bisa memunculkan halaman lama: segarkan isinya.
  addEventListener('pageshow', () => {
    $('kirim').disabled = false; $('kirim').textContent = 'Konfirmasi ke WhatsApp';
    muat(); tampil();
    if (adaGalat && Object.keys(isi).length && !dialog.open) dialog.showModal();
  });
}
