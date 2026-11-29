<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminProfilController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        /** @var Pengguna $admin */
        $admin = $request->user();

        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $tervalidasi = $request->validateWithBag('profilAdmin', [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($admin->id)],
            'nomor_wa' => ['nullable', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
        ]);

        $admin->update([
            'nama' => trim($tervalidasi['nama']),
            'email' => $tervalidasi['email'],
            'nomor_wa' => Pengguna::normalisasiNomorWa($tervalidasi['nomor_wa'] ?? null),
        ]);

        LogAktivitasAdmin::catat(
            'ubah',
            'profil',
            "Memperbarui profil akun admin ({$admin->nama} — {$admin->email})",
            $admin->id
        );

        return back()->with('sukses', 'Profil akun administrator berhasil diperbarui.');
    }

    public function updateSandi(Request $request): RedirectResponse
    {
        /** @var Pengguna $admin */
        $admin = $request->user();

        $tervalidasi = $request->validateWithBag('sandiAdmin', [
            'sandi_saat_ini' => ['required', 'string'],
            'sandi_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'sandi_saat_ini.required' => 'Kata sandi saat ini wajib diisi.',
            'sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'sandi_baru.min' => 'Kata sandi baru minimal 8 karakter.',
            'sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($tervalidasi['sandi_saat_ini'], $admin->kata_sandi)) {
            return back()
                ->withErrors(['sandi_saat_ini' => 'Kata sandi saat ini tidak sesuai.'], 'sandiAdmin');
        }

        $admin->update([
            'kata_sandi' => $tervalidasi['sandi_baru'],
        ]);

        $request->session()->regenerate();

        LogAktivitasAdmin::catat(
            'ganti_sandi',
            'profil',
            "Mengganti kata sandi akun admin ({$admin->email})",
            $admin->id
        );

        return back()->with('sukses', 'Kata sandi akun administrator berhasil diperbarui.');
    }
}
