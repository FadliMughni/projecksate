<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('admin.menu', ['products' => Product::orderBy('id')->get()]);
    }

    public function simpan(Request $request)
    {
        $product = Product::create($this->data($request));

        return back()->with('ok', "{$product->name} ditambahkan ke menu.");
    }

    public function ubah(Request $request, Product $product)
    {
        $product->update($this->data($request));

        return back()->with('ok', "{$product->name} sudah disimpan.");
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'description' => 'nullable|string|max:120',
            'price' => 'required|integer|min:0|max:10000000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama menu belum diisi.',
            'price.*' => 'Harga harus berupa angka tanpa titik, misalnya 23000.',
            'foto.*' => 'Foto harus JPG, PNG, atau WebP dengan ukuran paling besar 2 MB.',
        ]);
        unset($data['foto']);
        $data['is_active'] = $request->boolean('is_active');

        if ($foto = $request->file('foto')) {
            // Disimpan di database karena berkas di hosting gratis hilang saat server dimulai ulang.
            $nama = $foto->hashName();
            Foto::create(['nama' => $nama, 'mime' => $foto->getMimeType(), 'isi' => base64_encode($foto->getContent())]);
            $data['image'] = "foto/{$nama}";
        }

        return $data;
    }
}
