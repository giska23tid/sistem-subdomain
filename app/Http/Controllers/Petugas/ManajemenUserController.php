<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class ManajemenUserController extends Controller
{
    /**
     * Menampilkan daftar akun OPD dan Petugas.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'petugas');

        if (!in_array($tab, ['opd', 'petugas'])) {
            $tab = 'petugas';
        }

        // Query akun berdasarkan tab yang dipilih
        $query = User::with('opd')
            ->where('role', $tab);

        // Pencarian akun
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search, $tab) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

                // Pencarian nama OPD
                if ($tab === 'opd') {
                    $q->orWhereHas('opd', function ($opdQuery) use ($search) {
                        $opdQuery->where(
                            'nama_opd',
                            'like',
                            "%{$search}%"
                        );
                    });
                }
            });
        }

        // Mengurutkan akun dari yang terbaru
        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Menghitung jumlah akun berdasarkan role
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalOpd = User::where('role', 'opd')->count();

        // Jumlah akun pada tab yang sedang dibuka
        $totalCount = $tab === 'opd'
            ? $totalOpd
            : $totalPetugas;

        return view('petugas.manajemen-user', compact(
            'users',
            'totalCount',
            'totalPetugas',
            'totalOpd',
            'tab'
        ));
    }

    /**
     * Menambahkan akun Petugas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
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
            'name.required' => 'Nama Petugas wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP tersebut sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        User::create([
            'name' => $validated['name'],
            'nip' => $validated['nip'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'petugas',
            'opd_id' => null,
        ]);

        return redirect()
            ->route('petugas.users', ['tab' => 'petugas'])
            ->with('success', 'Akun Petugas berhasil ditambahkan.');
    }

    /**
     * Mengubah informasi akun OPD.
     */
    public function updateOpd(Request $request, $id)
    {
        $user = User::where('role', 'opd')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'nip')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP tersebut sudah digunakan akun lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'nip' => $validated['nip'],
            'email' => $validated['email'],
        ]);

        return redirect()
            ->route('petugas.users', ['tab' => 'opd'])
            ->with('success', 'Informasi akun OPD berhasil diperbarui.');
    }

    /**
     * Mereset password akun OPD.
     */
    public function updateOpdPassword(Request $request, $id)
    {
        $user = User::where('role', 'opd')
            ->findOrFail($id);

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Password akan di-hash otomatis oleh cast pada model User
        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('petugas.users', ['tab' => 'opd'])
            ->with('success', 'Password akun OPD berhasil diperbarui.');
    }

    /**
     * Mengubah password akun Petugas.
     */
    public function updatePassword(Request $request, $id)
    {
        $user = User::where('role', 'petugas')
            ->findOrFail($id);

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('petugas.users', ['tab' => 'petugas'])
            ->with('success', 'Password Petugas berhasil diperbarui.');
    }

    /**
     * Menghapus akun Petugas.
     */
    public function destroy($id)
    {
        $user = User::where('role', 'petugas')
            ->findOrFail($id);

        // Mencegah Petugas menghapus akunnya sendiri
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('petugas.users', ['tab' => 'petugas'])
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        // Mencegah penghapusan akun Petugas terakhir
        $totalPetugas = User::where('role', 'petugas')->count();

        if ($totalPetugas <= 1) {
            return redirect()
                ->route('petugas.users', ['tab' => 'petugas'])
                ->with('error', 'Akun Petugas terakhir tidak dapat dihapus.');
        }

        try {
            $user->delete();

            return redirect()
                ->route('petugas.users', ['tab' => 'petugas'])
                ->with('success', 'Akun Petugas berhasil dihapus.');

        } catch (QueryException $e) {
            return redirect()
                ->route('petugas.users', ['tab' => 'petugas'])
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki data yang terkait.');
        }
    }
}
