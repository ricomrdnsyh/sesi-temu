<?php

namespace App\Models;

use App\Support\MediaPublik;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriUndangan extends Model
{
    protected $table = 'galeri_undangan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'undangan_id',
        'lokasi_foto',
        'keterangan',
        'urutan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(static function (GaleriUndangan $galeri): void {
            Undangan::lupakanCachePublikBerdasarkanId((int) $galeri->undangan_id);
        });

        static::deleted(function (GaleriUndangan $galeri): void {
            Undangan::lupakanCachePublikBerdasarkanId((int) $galeri->undangan_id);

            $path = trim((string) $galeri->lokasi_foto);
            if ($path === '' || Str::startsWith($path, ['http://', 'https://', 'aset-demo/', 'aset-tema/'])) {
                return;
            }

            $relatif = Str::startsWith($path, 'storage/') ? substr($path, 8) : ltrim($path, '/');
            if ($relatif !== '') {
                Storage::disk('public')->delete($relatif);
            }
        });
    }

    public function undangan(): BelongsTo
    {
        return $this->belongsTo(Undangan::class, 'undangan_id');
    }

    public function urlFoto(): string
    {
        return MediaPublik::url($this->lokasi_foto) ?? '';
    }
}
