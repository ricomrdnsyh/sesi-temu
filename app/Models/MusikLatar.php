<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MusikLatar extends Model
{
    public const CACHE_AKTIF_KEY = 'sesitemu.musik_latar_aktif';

    protected $table = 'musik_latar';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'judul',
        'artis',
        'path_file',
        'kategori',
        'aktif',
        'urutan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(static function (): void {
            Cache::forget(self::CACHE_AKTIF_KEY);
        });
        static::deleted(static function (): void {
            Cache::forget(self::CACHE_AKTIF_KEY);
        });
    }

    public function undangan(): HasMany
    {
        return $this->hasMany(Undangan::class, 'musik_latar', 'path_file');
    }

    /**
     * @return EloquentCollection<int, self>
     */
    public static function daftarAktifTercache(): EloquentCollection
    {
        $baris = Cache::remember(
            self::CACHE_AKTIF_KEY,
            now()->addHours(6),
            static fn (): array => DB::table('musik_latar')
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderBy('judul')
                ->get()
                ->map(static fn (object $row): array => (array) $row)
                ->all()
        );

        if (! is_array($baris)) {
            Cache::forget(self::CACHE_AKTIF_KEY);

            return self::query()
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderBy('judul')
                ->get();
        }

        return self::hydrate($baris);
    }

    public function urlAudio(): string
    {
        return asset($this->path_file);
    }
}
