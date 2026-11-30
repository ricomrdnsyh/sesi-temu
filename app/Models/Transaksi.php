<?php

namespace App\Models;

use App\Support\MediaPublik;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class Transaksi extends Model
{
    public const CACHE_ANTREAN_KEY = 'sesitemu.admin_menunggu_verifikasi_count';

    protected $table = 'transaksi';

    protected static function booted(): void
    {
        static::saved(static function (): void {
            Cache::forget(self::CACHE_ANTREAN_KEY);
        });

        static::deleted(static function (): void {
            Cache::forget(self::CACHE_ANTREAN_KEY);
        });
    }

    /**
     * @var array<string, string>
     */
    public const PAKET_TERSEDIA = [
        'mandiri' => 'Paket Mandiri (Input Sendiri)',
        'terima_beres' => 'Paket Terima Beres (Dibantu Admin)',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUS_TERSEDIA = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas & Aktif',
        'ditolak' => 'Ditolak',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_invoice',
        'undangan_id',
        'pengguna_id',
        'tema_id',
        'promo_id',
        'paket',
        'harga_tema',
        'biaya_jasa',
        'potongan_promo',
        'total_bayar',
        'status',
        'bukti_pembayaran',
        'catatan_admin',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_tema' => 'integer',
            'biaya_jasa' => 'integer',
            'potongan_promo' => 'integer',
            'total_bayar' => 'integer',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function undangan(): BelongsTo
    {
        return $this->belongsTo(Undangan::class, 'undangan_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class, 'tema_id');
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class, 'promo_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diverifikasi_oleh');
    }

    public function labelPaket(): string
    {
        return self::PAKET_TERSEDIA[$this->paket] ?? ucfirst($this->paket);
    }

    public function labelStatus(): string
    {
        return self::STATUS_TERSEDIA[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function urlBukti(): ?string
    {
        return MediaPublik::url($this->bukti_pembayaran);
    }

    public function urlKuitansiPublik(): ?string
    {
        if ($this->status !== 'lunas') {
            return null;
        }

        return URL::signedRoute('transaksi.kuitansi-publik', ['transaksi' => $this->id]);
    }

    public function urlVerifikasiKuitansi(): ?string
    {
        if ($this->status !== 'lunas') {
            return null;
        }

        return URL::signedRoute('transaksi.verifikasi-kuitansi', ['transaksi' => $this->id]);
    }

    public function kodeVerifikasiDokumen(): string
    {
        $payload = implode('|', [
            (string) $this->id,
            (string) $this->kode_invoice,
            (string) $this->total_bayar,
            (string) ($this->diverifikasi_pada?->timestamp ?? $this->created_at?->timestamp ?? 0),
        ]);
        $hash = strtoupper(substr(hash_hmac('sha256', $payload, (string) config('app.key')), 0, 12));

        return substr($hash, 0, 4).'-'.substr($hash, 4, 4).'-'.substr($hash, 8, 4);
    }

    public function emailTersamarkan(): string
    {
        $email = trim((string) ($this->pengguna?->email ?? ''));
        if ($email === '' || ! str_contains($email, '@')) {
            return '-';
        }

        [$lokal, $domain] = explode('@', $email, 2);
        $tampilAwal = mb_strlen($lokal) <= 2 ? mb_substr($lokal, 0, 1) : mb_substr($lokal, 0, 2);

        return $tampilAwal.'***@'.$domain;
    }

    public function nomorWaTersamarkan(): string
    {
        $digit = preg_replace('/\D+/', '', (string) ($this->pengguna?->nomor_wa ?? '')) ?? '';
        if ($digit === '') {
            return '-';
        }

        if (str_starts_with($digit, '0')) {
            $digit = '62'.substr($digit, 1);
        }

        if (strlen($digit) <= 6) {
            return '+'.substr($digit, 0, 2).'••••';
        }

        return '+'.substr($digit, 0, 5).'••••'.substr($digit, -3);
    }
}
