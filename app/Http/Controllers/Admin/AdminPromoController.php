<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminPromoController extends Controller
{
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));
        $query = Promo::latest();

        if ($pencarian !== '') {
            $query->where(static function ($sub) use ($pencarian): void {
                $sub->where('kode', 'like', "%{$pencarian}%")
                    ->orWhere('nama_promo', 'like', "%{$pencarian}%");
            });
        }

        $daftarPromo = $query->paginate(50)->withQueryString();

        return view('admin.promo.index', [
            'daftarPromo' => $daftarPromo,
            'pencarian' => $pencarian,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasiDataPromo($request);

        $promo = Promo::create([
            ...$data,
            'aktif' => true,
        ]);

        LogAktivitasAdmin::catat(
            'buat',
            'promo',
            "Membuat kode promo {$promo->kode} ({$promo->labelDiskon()})",
            $promo->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Kode promo {$promo->kode} berhasil dibuat.");
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $data = $this->validasiDataPromo($request, $promo);
        $promo->update($data);

        LogAktivitasAdmin::catat(
            'ubah',
            'promo',
            "Memperbarui kode promo {$promo->kode} ({$promo->labelDiskon()})",
            $promo->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Kode promo {$promo->kode} berhasil diperbarui.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validasiDataPromo(Request $request, ?Promo $promo = null): array
    {
        $kode = Str::upper(preg_replace('/\s+/', '', (string) $request->input('kode', '')) ?? '');
        $request->merge(['kode' => $kode]);

        $aturanKodeUnik = $promo !== null
            ? Rule::unique('promo', 'kode')->ignore($promo->id)
            : 'unique:promo,kode';

        $tervalidasi = $request->validate([
            'kode' => ['required', 'string', 'max:40', 'alpha_dash', $aturanKodeUnik],
            'nama_promo' => ['required', 'string', 'max:120'],
            'tipe_diskon' => ['required', Rule::in(['nominal', 'persen'])],
            'nilai_diskon' => ['required', 'integer', 'min:1', 'max:100000000'],
            'maksimal_diskon' => ['nullable', 'integer', 'min:1000', 'max:100000000'],
            'kuota' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'berlaku_mulai' => ['nullable', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:berlaku_mulai'],
        ], [
            'kode.required' => 'Kode voucher wajib diisi.',
            'kode.alpha_dash' => 'Kode voucher hanya boleh huruf, angka, garis bawah, atau tanda hubung.',
            'kode.unique' => 'Kode voucher sudah digunakan.',
            'berlaku_sampai.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);

        if ($tervalidasi['tipe_diskon'] === 'persen' && (int) $tervalidasi['nilai_diskon'] > 100) {
            throw ValidationException::withMessages([
                'nilai_diskon' => 'Diskon persentase maksimal 100%.',
            ]);
        }

        $kuota = isset($tervalidasi['kuota']) ? (int) $tervalidasi['kuota'] : null;
        if ($promo !== null && $kuota !== null && $kuota < (int) $promo->jumlah_terpakai) {
            throw ValidationException::withMessages([
                'kuota' => "Kuota tidak boleh lebih kecil dari jumlah yang sudah terpakai ({$promo->jumlah_terpakai}).",
            ]);
        }

        $berlakuMulai = $request->exists('berlaku_mulai')
            ? ($tervalidasi['berlaku_mulai'] ?? null)
            : $promo?->berlaku_mulai;

        return [
            'kode' => $tervalidasi['kode'],
            'nama_promo' => trim($tervalidasi['nama_promo']),
            'tipe_diskon' => $tervalidasi['tipe_diskon'],
            'nilai_diskon' => (int) $tervalidasi['nilai_diskon'],
            'maksimal_diskon' => $tervalidasi['tipe_diskon'] === 'persen' ? ($tervalidasi['maksimal_diskon'] ?? null) : null,
            'kuota' => $kuota,
            'berlaku_mulai' => $berlakuMulai,
            'berlaku_sampai' => $tervalidasi['berlaku_sampai'] ?? null,
        ];
    }

    public function toggle(Request $request, Promo $promo): RedirectResponse
    {
        $promo->update([
            'aktif' => ! $promo->aktif,
        ]);

        $status = $promo->aktif ? 'diaktifkan' : 'dinonaktifkan';

        LogAktivitasAdmin::catat(
            $promo->aktif ? 'aktifkan' : 'nonaktifkan',
            'promo',
            "Kode promo {$promo->kode} {$status}",
            $promo->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Kode promo {$promo->kode} berhasil {$status}.");
    }

    public function destroy(Request $request, Promo $promo): RedirectResponse
    {
        $jumlahDipakai = $promo->transaksi()->count();
        if ($jumlahDipakai > 0) {
            return back()->with(
                'error',
                "Kode promo {$promo->kode} tidak dapat dihapus karena sudah tercatat pada {$jumlahDipakai} transaksi. Silakan nonaktifkan saja agar tidak bisa dipakai lagi."
            );
        }

        $kode = $promo->kode;
        $promoId = $promo->id;
        $promo->delete();

        LogAktivitasAdmin::catat(
            'hapus',
            'promo',
            "Menghapus kode promo {$kode}",
            $promoId,
            null,
            $request->user()
        );

        return back()->with('sukses', "Kode promo {$kode} berhasil dihapus.");
    }
}
