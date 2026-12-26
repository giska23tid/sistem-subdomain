<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InformasiAkunController extends Controller
{
    // MENAMPILKAN INFORMASI AKUN OPD
    public function index()
    {
        $user = auth()->user();

        return view('opd.informasi-akun', compact('user'));
    }

    // MENGUBAH PASSWORD AKUN OPD
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => [
                'required',
                'current_password'
            ],
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama yang kamu masukkan tidak sesuai.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user = auth()->user();

        $user->password = $request->password_baru;
        $user->save();

        return redirect()
            ->route('opd.informasi-akun')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
