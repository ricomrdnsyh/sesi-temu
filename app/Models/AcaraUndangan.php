<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcaraUndangan extends Model
{
    protected $table = 'acara_undangan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'undangan_id',
        'nama_acara',
        'tanggal_acara',
        'waktu_mulai',
        'waktu_selesai',
        'zona_waktu',
        'nama_tempat',
        'alamat_lengkap',
        'link_maps',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
        ];
    }

    /**
     * Pastikan tautan peta selalu memakai skema http/https yang aman (cegah javascript: XSS).
     */
    protected function linkMaps(): Attribute
    {
        return Attribute::make(
            get: static fn (?string $nilai): ?string => Undangan::urlAman($nilai),
            set: static fn (?string $nilai): ?string => Undangan::urlAman($nilai),
        );
    }

    protected static function booted(): void
    {
        static::saved(static function (AcaraUndangan $acara): void {
            Undangan::lupakanCachePublikBerdasarkanId((int) $acara->undangan_id);
        });

        static::deleted(static function (AcaraUndangan $acara): void {
            Undangan::lupakanCachePublikBerdasarkanId((int) $acara->undangan_id);
        });
    }

    public function undangan(): BelongsTo
    {
        return $this->belongsTo(Undangan::class, 'undangan_id');
    }
}
