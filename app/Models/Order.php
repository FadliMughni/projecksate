<?php

namespace App\Models;

use App\Support\Rupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS = ['baru' => 'Baru', 'lunas' => 'Lunas', 'batal' => 'Batal'];

    protected $fillable = ['token', 'code', 'customer_name', 'note', 'total', 'status'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function whatsappUrl(): string
    {
        $baris = [
            'Halo Pak Endang, saya mau pesan:',
            '',
            ...$this->items->map(fn (OrderItem $i) => "- {$i->product_name} x {$i->qty} = ".Rupiah::format($i->subtotal)),
            '',
            '*Total: '.Rupiah::format($this->total).'*',
            '',
            "Nama: {$this->customer_name}",
        ];

        if ($this->note) {
            $baris[] = "Catatan: {$this->note}";
        }

        array_push($baris, "No. pesanan: {$this->code}", '', 'Mohon info cara pembayarannya ya. Terima kasih!');

        return 'https://wa.me/'.Setting::whatsapp().'?text='.rawurlencode(implode("\n", $baris));
    }
}
