<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BuatAdmin extends Command
{
    protected $signature = 'admin:buat';

    protected $description = 'Buat akun admin, atau ganti kata sandi admin yang sudah ada';

    public function handle(): int
    {
        $data = [
            'email' => strtolower(trim((string) $this->ask('Email admin'))),
            'password' => (string) $this->secret('Kata sandi baru (minimal 8 karakter, tidak terlihat saat diketik)'),
        ];

        $cek = Validator::make($data, ['email' => 'required|email', 'password' => 'required|min:8']);

        if ($cek->fails()) {
            foreach ($cek->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $data['email']], ['name' => 'Admin', 'password' => $data['password']]);
        $this->info('Akun admin siap. Masuk lewat alamat /admin/login');

        return self::SUCCESS;
    }
}
