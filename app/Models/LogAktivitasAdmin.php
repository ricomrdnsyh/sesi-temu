<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;

class LogAktivitasAdmin extends Model
{
    protected $table = 'log_aktivitas_admin';

    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'aksi',
        'entitas',
        'entitas_id',
        'ringkasan',
        'metadata',
        'ip_address',
        'created_at',
    ];

    /**
     * @var array<string, string>
     */
    public const ENTITAS_TERSEDIA = [
        'transaksi' => 'Transaksi',
        'undangan' => 'Undangan',
        'tema' => 'Katalog Tema',
        'promo' => 'Promo & Voucher',
        'musik' => 'Musik Latar',
        'pengguna' => 'Pengguna',
        'pengaturan' => 'Pengaturan',
        'profil' => 'Profil Admin',
        'buku_tamu' => 'Buku Tamu',
        'testimoni' => 'Testimoni',
    ];

    protected function casts(): array
    {
        return [
            'entitas_id' => 'integer',
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'admin_id');
    }

    /**
     * Mencatat aktivitas admin secara aman tanpa menggagalkan alur utama.
     *
     * @param  array<string, mixed>|null  $metadata
     */
    public static function catat(
        string $aksi,
        string $entitas,
        string $ringkasan,
        ?int $entitasId = null,
        ?array $metadata = null,
        ?Pengguna $admin = null
    ): ?self {
        try {
            $pelaku = $admin ?? auth()->user();

            return self::create([
                'admin_id' => $pelaku?->id,
                'aksi' => mb_substr(trim($aksi), 0, 60),
                'entitas' => mb_substr(trim($entitas), 0, 50),
                'entitas_id' => $entitasId,
                'ringkasan' => mb_substr($ringkasan, 0, 255),
                'metadata' => $metadata,
                'ip_address' => request()?->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat log aktivitas admin.', [
                'aksi' => $aksi,
                'entitas' => $entitas,
                'pesan' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function labelEntitas(): string
    {
        return self::ENTITAS_TERSEDIA[$this->entitas] ?? ucfirst(str_replace('_', ' ', $this->entitas));
    }

    public function labelAksi(): string
    {
        return match ($this->aksi) {
            'verifikasi' => 'Verifikasi Lunas',
            'tolak' => 'Tolak Bayar',
            'perpanjang' => 'Perpanjang',
            'aktifkan' => 'Aktifkan',
            'nonaktifkan' => 'Nonaktifkan',
            'bersihkan' => 'Bersihkan Storage',
            'diskon_massal' => 'Diskon Massal',
            'reset_diskon' => 'Reset Diskon',
            'ganti_sandi' => 'Ganti Sandi',
            'impersonate' => 'Masuk Client',
            'buat' => 'Tambah Data',
            'ubah' => 'Perbarui Data',
            'hapus' => 'Hapus Data',
            'setujui' => 'Setujui Tayang',
            'sembunyikan' => 'Sembunyikan',
            'unggulan' => 'Ubah Unggulan',
            default => ucfirst(str_replace('_', ' ', $this->aksi)),
        };
    }

    public function badgeAksiClass(): string
    {
        return match ($this->aksi) {
            'verifikasi', 'aktifkan', 'perpanjang', 'buat', 'setujui' => 'bg-sage/15 text-sage',
            'tolak', 'hapus' => 'bg-rose-100 text-rose-700',
            'nonaktifkan', 'reset_diskon', 'bersihkan', 'sembunyikan' => 'bg-amber-100 text-amber-800',
            'impersonate', 'unggulan' => 'bg-sky-100 text-sky-800',
            default => 'bg-charcoal/10 text-charcoal/80',
        };
    }
}
