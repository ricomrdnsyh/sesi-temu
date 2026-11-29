<?php

namespace App\Models;

use App\Support\PengaturanSesiTemu;
use Illuminate\Database\Eloquent\Model;

class PengaturanPlatform extends Model
{
    protected $table = 'pengaturan_platform';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kunci',
        'nilai',
        'keterangan',
    ];

    protected static function booted(): void
    {
        static::saved(static fn (): null => tap(null, static fn () => PengaturanSesiTemu::bersihkanCache()));
        static::deleted(static fn (): null => tap(null, static fn () => PengaturanSesiTemu::bersihkanCache()));
    }
}
