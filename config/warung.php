<?php

return [
    'nama' => 'Sate Maranggi Pak Endang',

    // Dipakai kalau nomor belum diatur lewat Admin > Pengaturan.
    'whatsapp' => env('WARUNG_WHATSAPP', '6289676911449'),

    // Akun admin pertama, dibuat otomatis di hosting tanpa terminal.
    'admin' => ['email' => env('ADMIN_EMAIL'), 'sandi' => env('ADMIN_PASSWORD')],

    'alamat' => 'Perum Jl. Regensi 1, Wanasari, Kec. Cibitung, Kabupaten Bekasi, Jawa Barat 17521',
    'maps_url' => 'https://maps.app.goo.gl/zb9vCCzXVZ1peLL36',
    'lat' => -6.2375997,
    'lng' => 107.0894136,
];
