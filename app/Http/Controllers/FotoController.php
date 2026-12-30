<?php

namespace App\Http\Controllers;

use App\Models\Foto;

class FotoController extends Controller
{
    public function __invoke(string $nama)
    {
        $foto = Foto::findOrFail($nama);

        // Nama berkas selalu baru saat foto diganti, jadi aman disimpan lama di cache.
        return response(base64_decode($foto->isi), 200, [
            'Content-Type' => $foto->mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
