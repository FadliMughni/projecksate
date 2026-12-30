<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function whatsapp(): string
    {
        return static::find('whatsapp')?->value ?: self::normalizePhone((string) config('warung.whatsapp'));
    }

    /** Ubah 0896-xxxx atau +62 896 xxxx menjadi 62896xxxx, format yang diminta wa.me. */
    public static function normalizePhone(string $nomor): string
    {
        $angka = preg_replace('/\D/', '', $nomor);

        return match (true) {
            str_starts_with($angka, '620') => '62'.substr($angka, 3),
            str_starts_with($angka, '0') => '62'.substr($angka, 1),
            str_starts_with($angka, '8') => '62'.$angka,
            default => $angka,
        };
    }

    /** 6289676911449 menjadi 0896-7691-1449. */
    public static function tampilPhone(string $nomor): string
    {
        return rtrim(preg_replace('/^62(\d{3})(\d{4})(\d*)$/', '0$1-$2-$3', $nomor), '-');
    }
}
