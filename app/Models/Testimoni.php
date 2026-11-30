<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Testimoni extends Model
{
    public const CACHE_LANDING_KEY = 'sesitemu.testimoni_landing';

    public const CACHE_MENUNGGU_KEY = 'sesitemu.admin_testimoni_menunggu_count';

    public const BATAS_TAMPIL_LANDING = 20;

    /**
     * @var array<string, string>
     */
    public const STATUS_TERSEDIA = [
        'menunggu' => 'Menunggu Moderasi',
        'disetujui' => 'Tayang',
        'disembunyikan' => 'Disembunyikan',
    ];

    /**
     * @var array<string, string>
     */
    public const SUMBER_TERSEDIA = [
        'client' => 'Client',
        'admin' => 'Input Admin',
    ];

    protected $table = 'testimoni';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pengguna_id',
        'undangan_id',
        'tema_id',
        'nama_tampilan',
        'keterangan',
        'rating',
        'isi',
        'status',
        'unggulan',
        'sumber',
        'disetujui_pada',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pengguna_id' => 'integer',
            'undangan_id' => 'integer',
            'tema_id' => 'integer',
            'rating' => 'integer',
            'unggulan' => 'boolean',
            'disetujui_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(static function (): void {
            self::bersihkanCache();
        });

        static::deleted(static function (): void {
            self::bersihkanCache();
        });
    }

    public static function bersihkanCache(): void
    {
        Cache::forget(self::CACHE_LANDING_KEY);
        Cache::forget(self::CACHE_MENUNGGU_KEY);
    }

    /**
     * Mengambil data testimoni tayang dan ringkasan rating dalam bentuk array murni
     * agar aman terhadap kebijakan deserialisasi cache Laravel 13.
     *
     * @return array{
     *     items: list<array{
     *         id: int,
     *         nama_tampilan: string,
     *         inisial: string,
     *         keterangan: ?string,
     *         nama_tema: ?string,
     *         rating: int,
     *         isi: string,
     *         unggulan: bool,
     *         tanggal_label: ?string
     *     }>,
     *     total_tayang: int,
     *     rata_rating: float
     * }
     */
    public static function daftarLandingTercache(): array
    {
        $tercache = Cache::remember(
            self::CACHE_LANDING_KEY,
            now()->addHours(2),
            static fn (): array => self::susunPayloadLanding()
        );

        if (! is_array($tercache) || ! isset($tercache['items'], $tercache['total_tayang'], $tercache['rata_rating'])) {
            Cache::forget(self::CACHE_LANDING_KEY);

            return self::susunPayloadLanding();
        }

        return $tercache;
    }

    /**
     * @return array{
     *     items: list<array{
     *         id: int,
     *         nama_tampilan: string,
     *         inisial: string,
     *         keterangan: ?string,
     *         nama_tema: ?string,
     *         rating: int,
     *         isi: string,
     *         unggulan: bool,
     *         tanggal_label: ?string
     *     }>,
     *     total_tayang: int,
     *     rata_rating: float
     * }
     */
    private static function susunPayloadLanding(): array
    {
        $ringkasan = DB::table('testimoni')
            ->where('status', 'disetujui')
            ->selectRaw('COUNT(*) as total_tayang, AVG(rating) as rata_rating')
            ->first();

        $totalTayang = (int) ($ringkasan->total_tayang ?? 0);
        if ($totalTayang === 0) {
            return [
                'items' => [],
                'total_tayang' => 0,
                'rata_rating' => 0.0,
            ];
        }

        $baris = DB::table('testimoni')
            ->leftJoin('tema', 'tema.id', '=', 'testimoni.tema_id')
            ->where('testimoni.status', 'disetujui')
            ->orderByDesc('testimoni.unggulan')
            ->orderByDesc('testimoni.disetujui_pada')
            ->orderByDesc('testimoni.id')
            ->limit(self::BATAS_TAMPIL_LANDING)
            ->get([
                'testimoni.id',
                'testimoni.nama_tampilan',
                'testimoni.keterangan',
                'testimoni.rating',
                'testimoni.isi',
                'testimoni.unggulan',
                'testimoni.disetujui_pada',
                'testimoni.created_at',
                'tema.nama_tema',
            ]);

        $items = [];
        foreach ($baris as $row) {
            $waktuTampil = $row->disetujui_pada ?: $row->created_at;
            $tanggalLabel = null;
            if (is_string($waktuTampil) && $waktuTampil !== '') {
                try {
                    $tanggalLabel = Carbon::parse($waktuTampil)->locale('id')->translatedFormat('M Y');
                } catch (\Throwable) {
                    $tanggalLabel = null;
                }
            }

            $nama = trim((string) $row->nama_tampilan);
            $keterangan = trim((string) ($row->keterangan ?? ''));
            $namaTema = trim((string) ($row->nama_tema ?? ''));

            $items[] = [
                'id' => (int) $row->id,
                'nama_tampilan' => $nama,
                'inisial' => self::inisialDariNama($nama),
                'keterangan' => $keterangan !== '' ? $keterangan : null,
                'nama_tema' => $namaTema !== '' ? $namaTema : null,
                'rating' => max(1, min(5, (int) $row->rating)),
                'isi' => trim((string) $row->isi),
                'unggulan' => (bool) $row->unggulan,
                'tanggal_label' => $tanggalLabel,
            ];
        }

        return [
            'items' => $items,
            'total_tayang' => $totalTayang,
            'rata_rating' => round((float) ($ringkasan->rata_rating ?? 5.0), 1),
        ];
    }

    public static function inisialDariNama(string $nama): string
    {
        $bersih = preg_replace('/[&\/,\.\-_]+/', ' ', trim($nama)) ?? '';
        $bagian = preg_split('/\s+/', trim($bersih)) ?: [];
        $kata = array_values(array_filter(
            $bagian,
            static fn (string $item): bool => $item !== '' && mb_strtolower($item) !== 'dan'
        ));

        if (count($kata) >= 2) {
            return mb_strtoupper(mb_substr($kata[0], 0, 1).mb_substr($kata[1], 0, 1));
        }

        if (count($kata) === 1) {
            return mb_strtoupper(mb_substr($kata[0], 0, 2));
        }

        return 'ST';
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function undangan(): BelongsTo
    {
        return $this->belongsTo(Undangan::class, 'undangan_id');
    }

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class, 'tema_id');
    }

    public function labelStatus(): string
    {
        return self::STATUS_TERSEDIA[$this->status] ?? ucfirst($this->status);
    }

    public function labelSumber(): string
    {
        return self::SUMBER_TERSEDIA[$this->sumber] ?? ucfirst($this->sumber);
    }

    public function inisialNama(): string
    {
        return self::inisialDariNama((string) $this->nama_tampilan);
    }
}
