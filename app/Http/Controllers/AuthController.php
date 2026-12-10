<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Registrasi akun OPD
     */
    public function registerOpd(Request $request)
    {
        $validated = $request->validate([
            'nama_instansi' => [
                'required',
                'string',
                'max:200',
            ],
            'nama_penanggung_jawab' => [
                'required',
                'string',
                'max:150',
            ],
            'nip' => [
                'required',
                'string',
                'max:30',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            $opd = Opd::create([
                'nama_opd' => $validated['nama_instansi'],
                'nama_penanggung_jawab' =>
                    $validated['nama_penanggung_jawab'],
                'nip' => $validated['nip'],
                'email' => $validated['email'],
            ]);

            User::create([
                'name' => $validated['nama_penanggung_jawab'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'opd',
                'opd_id' => $opd->id,
            ]);
        });

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil. Silakan login menggunakan email dan password.'
            );
    }


    /**
     * Registrasi akun Petugas Diskominfotik
     *
     * Metode tetap dipertahankan untuk kebutuhan
     * pembuatan akun oleh pihak berwenang.
     */
    public function registerPetugas(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:150',
            ],
            'nip' => [
                'required',
                'string',
                'max:30',
                'unique:users,nip',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'nip.unique' => 'NIP tersebut sudah terdaftar.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        User::create([
            'name' => $validated['nama'],
            'nip' => $validated['nip'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'petugas',
            'opd_id' => null,
        ]);

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran akun petugas berhasil.'
            );
    }


    /**
     * Login gabungan OPD dan Petugas Diskominfotik
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],
            'password' => [
                'required',
                'string',
            ],
        ]);

        // Memeriksa email dan password
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang Anda masukkan salah.',
                ])
                ->onlyInput('email');
        }

        // Mengambil akun yang berhasil login
        $user = Auth::user();

        // Mengarahkan berdasarkan role akun
        if ($user->role === 'opd') {
            $request->session()->regenerate();

            return redirect()->route('prototype.opd');
        }

        if ($user->role === 'petugas') {
            $request->session()->regenerate();

            return redirect()->route('prototype.petugas');
        }

        // Logout jika role tidak dikenali
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()
            ->withErrors([
                'email' => 'Akun tidak memiliki hak akses yang sesuai.',
            ])
            ->onlyInput('email');
    }


    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
