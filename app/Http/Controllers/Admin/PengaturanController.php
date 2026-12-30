<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PengaturanController extends Controller
{
    public function form()
    {
        return view('admin.pengaturan', ['whatsapp' => Setting::whatsapp()]);
    }

    public function whatsapp(Request $request)
    {
        $nomor = Setting::normalizePhone((string) $request->validate(['whatsapp' => 'required|string|max:30'])['whatsapp']);

        if (! preg_match('/^628\d{7,12}$/', $nomor)) {
            throw ValidationException::withMessages(['whatsapp' => 'Nomor tidak dikenali. Contoh: 0812-3456-7890.']);
        }

        Setting::updateOrCreate(['key' => 'whatsapp'], ['value' => $nomor]);

        return back()->with('ok', 'Pesanan sekarang dikirim ke '.Setting::tampilPhone($nomor).'.');
    }

    public function sandi(Request $request)
    {
        $data = $request->validate([
            'sandi_lama' => 'required|current_password',
            'sandi_baru' => 'required|string|min:8|confirmed',
        ], [
            'sandi_lama.*' => 'Kata sandi lama tidak cocok.',
            'sandi_baru.confirmed' => 'Ulangi kata sandi baru dengan tulisan yang sama.',
            'sandi_baru.*' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $request->user()->update(['password' => $data['sandi_baru']]);
        Auth::login($request->user());

        return back()->with('ok', 'Kata sandi sudah diganti.');
    }
}
