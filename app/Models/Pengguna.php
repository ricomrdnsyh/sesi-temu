<?php

namespace App\Models;

use Database\Factories\PenggunaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    /** @use HasFactory<PenggunaFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'nomor_wa',
        'kata_sandi',
        'peran',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
        ];
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            set: static fn (?string $nilai): ?string => $nilai === null ? null : strtolower(trim($nilai)),
        );
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function undangan(): HasMany
    {
        return $this->hasMany(Undangan::class, 'pengguna_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pengguna_id')->latest();
    }

    public function transaksiDiverifikasi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'diverifikasi_oleh');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitasAdmin::class, 'admin_id');
    }

    public function testimoni(): HasOne
    {
        return $this->hasOne(Testimoni::class, 'pengguna_id');
    }

    /**
     * Daftar undangan milik pengguna yang sudah aktif atau memiliki transaksi lunas
     * sehingga memenuhi syarat untuk mengirim testimoni.
     *
     * @return EloquentCollection<int, Undangan>
     */
    public function daftarUndanganLayakTestimoni(): EloquentCollection
    {
        return $this->undangan()
            ->where(static function ($q): void {
                $q->where('status_publikasi', true)
                    ->orWhereHas('transaksi', static fn ($t) => $t->where('status', 'lunas'));
            })
            ->with('tema:id,nama_tema')
            ->latest()
            ->get();
    }

    public function bolehKirimTestimoni(): bool
    {
        return $this->undangan()
            ->where(static function ($q): void {
                $q->where('status_publikasi', true)
                    ->orWhereHas('transaksi', static fn ($t) => $t->where('status', 'lunas'));
            })
            ->exists();
    }

    public function adalahAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function adalahClient(): bool
    {
        return $this->peran === 'client';
    }

    public function inisialNama(): string
    {
        $bagian = preg_split('/\s+/', trim((string) $this->nama)) ?: [];
        $kata = array_values(array_filter($bagian, static fn (string $item): bool => $item !== ''));

        if (count($kata) >= 2) {
            return mb_strtoupper(mb_substr($kata[0], 0, 1).mb_substr($kata[1], 0, 1));
        }

        if (count($kata) === 1) {
            return mb_strtoupper(mb_substr($kata[0], 0, 2));
        }

        return 'ST';
    }

    public static function normalisasiNomorWa(?string $nomorWa): ?string
    {
        $bersih = preg_replace('/[^0-9]/', '', (string) ($nomorWa ?? ''));
        if (! is_string($bersih) || $bersih === '') {
            return null;
        }

        if (str_starts_with($bersih, '0')) {
            $bersih = '62'.substr($bersih, 1);
        } elseif (str_starts_with($bersih, '8')) {
            $bersih = '62'.$bersih;
        }

        return substr($bersih, 0, 16);
    }
}
