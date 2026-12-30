<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Siapkan extends Command
{
    protected $signature = 'warung:siapkan';

    protected $description = 'Siapkan tabel, menu awal, dan admin pertama saat server hosting menyala';

    public function handle(): int
    {
        // Beberapa server bisa menyala bersamaan; biarkan satu yang bekerja, yang lain menunggu.
        $kunci = DB::getDriverName() === 'pgsql';
        $kunci && DB::select('select pg_advisory_lock(823451)');

        try {
            if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
                return self::FAILURE;
            }
            $this->call('db:seed', ['--force' => true]);
            $this->buatAdmin();
        } finally {
            $kunci && DB::select('select pg_advisory_unlock(823451)');
        }

        return self::SUCCESS;
    }

    private function buatAdmin(): void
    {
        $data = config('warung.admin');
        $data['email'] = strtolower(trim((string) $data['email']));

        if (Validator::make($data, ['email' => 'required|email', 'sandi' => 'required|string|min:8'])->fails()) {
            $this->warn('Admin belum dibuat: isi ADMIN_EMAIL dan ADMIN_PASSWORD (minimal 8 karakter).');

            return;
        }

        // Kata sandi yang sudah diganti lewat halaman admin tidak ditimpa.
        User::firstOrCreate(['email' => $data['email']], ['name' => 'Admin', 'password' => $data['sandi']]);
    }
}
