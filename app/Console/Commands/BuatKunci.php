<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BuatKunci extends Command
{
    protected $signature = 'warung:kunci';

    protected $description = 'Buat APP_KEY hanya kalau belum ada, supaya aman dijalankan ulang';

    public function handle(): int
    {
        return config('app.key') ? self::SUCCESS : $this->call('key:generate', ['--force' => true]);
    }
}
