<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);
        $rentang = [$dari->startOfDay(), $sampai->endOfDay()];

        // Hanya pesanan lunas yang dihitung sebagai penjualan.
        $lunas = Order::whereBetween('created_at', $rentang)->where('status', 'lunas');
        $perTanggal = (clone $lunas)
            ->selectRaw('date(created_at) as tanggal, sum(total) as total, count(*) as jumlah')
            ->groupBy('tanggal')->get()->keyBy('tanggal');

        $harian = [];
        for ($hari = $dari; $hari <= $sampai; $hari = $hari->addDay()) {
            $data = $perTanggal->get($hari->toDateString());
            $harian[] = ['tanggal' => $hari, 'total' => (int) $data?->total, 'jumlah' => (int) $data?->jumlah];
        }

        $status = $request->query('status');
        $status = is_string($status) && isset(Order::STATUS[$status]) ? $status : null;

        return view('admin.laporan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'harian' => $harian,
            'omzet' => array_sum(array_column($harian, 'total')),
            'jumlahLunas' => array_sum(array_column($harian, 'jumlah')),
            'jumlahBaru' => Order::whereBetween('created_at', $rentang)->where('status', 'baru')->count(),
            'perMenu' => OrderItem::whereIn('order_id', (clone $lunas)->select('id'))
                ->selectRaw('product_name, sum(qty) as qty, sum(subtotal) as total')
                ->groupBy('product_name')->orderByDesc('total')->get(),
            'status' => $status,
            'orders' => Order::with('items')->whereBetween('created_at', $rentang)
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function status(Request $request, Order $order)
    {
        $order->update($request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUS))]]));

        return back()->with('ok', "Pesanan {$order->code} ditandai ".Order::STATUS[$order->status].'.');
    }

    public function unduh(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return response()->streamDownload(function () use ($dari, $sampai) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // supaya Excel membaca huruf dengan benar
            $tulis = fn (array $baris) => fputcsv($file, $baris, ';', '"', '');
            $tulis(['No. pesanan', 'Tanggal', 'Nama', 'Pesanan', 'Catatan', 'Total', 'Status']);

            Order::with('items')->whereBetween('created_at', [$dari->startOfDay(), $sampai->endOfDay()])
                ->lazyById(200)
                ->each(fn (Order $o) => $tulis([
                    $o->code,
                    $o->created_at->format('Y-m-d H:i'),
                    $this->amanUntukExcel($o->customer_name),
                    $this->amanUntukExcel($o->items->map(fn ($i) => "{$i->product_name} x {$i->qty}")->join(', ')),
                    $this->amanUntukExcel((string) $o->note),
                    $o->total,
                    Order::STATUS[$o->status],
                ]));
            fclose($file);
        }, "laporan-{$dari->toDateString()}-sampai-{$sampai->toDateString()}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Isian pembeli yang diawali = + - @ bisa dijalankan Excel sebagai rumus. */
    private function amanUntukExcel(string $teks): string
    {
        return preg_match('/^\s*[=+\-@]/', $teks) ? "'".$teks : $teks;
    }

    /** @return array{CarbonImmutable, CarbonImmutable} */
    private function periode(Request $request): array
    {
        $data = $request->validate([
            'dari' => 'nullable|date_format:Y-m-d',
            'sampai' => 'nullable|date_format:Y-m-d',
        ]);

        $sampai = CarbonImmutable::parse($data['sampai'] ?? 'today')->startOfDay();
        $dari = isset($data['dari']) ? CarbonImmutable::parse($data['dari'])->startOfDay() : $sampai->subDays(6);

        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        // Batasi satu tahun supaya halaman tetap ringan.
        return [$dari->max($sampai->subDays(365)), $sampai];
    }
}
