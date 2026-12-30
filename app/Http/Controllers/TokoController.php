<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TokoController extends Controller
{
    public function menu()
    {
        return view('menu', ['products' => Product::where('is_active', true)->orderBy('id')->get()]);
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function pesan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:60',
            'catatan' => 'nullable|string|max:300',
            'items' => 'required|array|max:50',
            'items.*' => 'required|integer|min:0|max:99',
        ], [
            'nama.required' => 'Nama belum diisi.',
            'items.required' => 'Pesanan masih kosong.',
            'items.*' => 'Jumlah pesanan harus antara 1 sampai 99.',
        ]);

        $jumlah = array_filter(array_map('intval', $data['items']));

        if (array_filter(array_keys($jumlah), fn ($id) => ! is_int($id) || $id < 1)) {
            throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak tersedia. Silakan pilih ulang.']);
        }

        // Harga selalu diambil dari database, bukan dari browser pembeli.
        $products = Product::where('is_active', true)->findMany(array_keys($jumlah));

        if (! $jumlah || $products->count() !== count($jumlah)) {
            throw ValidationException::withMessages([
                'items' => $jumlah ? 'Ada menu yang sudah tidak tersedia. Silakan pilih ulang.' : 'Pesanan masih kosong.',
            ]);
        }

        $items = $products->map(fn (Product $p) => [
            'product_id' => $p->id,
            'product_name' => $p->name,
            'price' => $p->price,
            'qty' => $jumlah[$p->id],
            'subtotal' => $p->price * $jumlah[$p->id],
        ]);

        $order = DB::transaction(function () use ($data, $items) {
            $order = Order::create([
                'token' => (string) Str::uuid(),
                'code' => 'SM-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'customer_name' => $data['nama'],
                'note' => $data['catatan'] ?? null,
                'total' => $items->sum('subtotal'),
                'status' => 'baru',
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        return redirect()->route('pesanan', $order->token)->with('buka_whatsapp', true);
    }

    public function pesanan(Order $order)
    {
        return view('pesanan', ['order' => $order->load('items')]);
    }
}
