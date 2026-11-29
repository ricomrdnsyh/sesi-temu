<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class TamuUndangan extends Model
{
    protected $table = 'tamu_undangan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'undangan_id',
        'kode_tamu',
        'nama_tamu',
        'nomor_wa',
        'kategori_tamu_id',
        'dikirim_pada',
        'dibuka_pada',
        'terakhir_dibuka_pada',
        'jumlah_dibuka',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dikirim_pada' => 'datetime',
            'dibuka_pada' => 'datetime',
            'terakhir_dibuka_pada' => 'datetime',
            'jumlah_dibuka' => 'integer',
        ];
    }

    public function undangan(): BelongsTo
    {
        return $this->belongsTo(Undangan::class, 'undangan_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriTamu::class, 'kategori_tamu_id');
    }

    public static function buatKodeUnik(): string
    {
        do {
            $kode = bin2hex(random_bytes(5));
        } while (self::where('kode_tamu', $kode)->exists());

        return $kode;
    }

    /**
     * Membuat banyak kode tamu unik sekaligus dalam 1-2 kueri batch untuk impor skala besar.
     *
     * @return list<string>
     */
    public static function buatBanyakKodeUnik(int $jumlah): array
    {
        if ($jumlah <= 0) {
            return [];
        }

        $terkumpul = [];

        while (count($terkumpul) < $jumlah) {
            $kurang = $jumlah - count($terkumpul);
            $kandidat = [];

            while (count($kandidat) < $kurang) {
                $kode = bin2hex(random_bytes(5));
                if (! isset($terkumpul[$kode])) {
                    $kandidat[$kode] = true;
                }
            }

            $daftarKandidat = array_keys($kandidat);
            $sudahAda = [];

            foreach (array_chunk($daftarKandidat, 500) as $potongan) {
                $terpakai = self::whereIn('kode_tamu', $potongan)
                    ->pluck('kode_tamu')
                    ->all();
                foreach ($terpakai as $kodeLama) {
                    $sudahAda[(string) $kodeLama] = true;
                }
            }

            foreach ($daftarKandidat as $kode) {
                if (! isset($sudahAda[$kode])) {
                    $terkumpul[$kode] = true;
                }
            }
        }

        return array_keys($terkumpul);
    }

    /**
     * Normalisasi nomor WhatsApp ke format digit internasional (628xxxx).
     */
    public static function normalisasiNomorWa(?string $nomor): ?string
    {
        $hanyaAngka = preg_replace('/\D+/', '', (string) $nomor);
        if (! is_string($hanyaAngka) || $hanyaAngka === '') {
            return null;
        }

        if (str_starts_with($hanyaAngka, '0')) {
            $hanyaAngka = '62'.substr($hanyaAngka, 1);
        } elseif (str_starts_with($hanyaAngka, '8')) {
            $hanyaAngka = '62'.$hanyaAngka;
        }

        if (strlen($hanyaAngka) < 8 || strlen($hanyaAngka) > 16) {
            return null;
        }

        return $hanyaAngka;
    }

    public function sudahDikirim(): bool
    {
        return $this->dikirim_pada !== null;
    }

    public function sudahDibuka(): bool
    {
        return $this->dibuka_pada !== null;
    }

    public function catatkanDibuka(): void
    {
        $sekarang = now();
        $waktuSql = $sekarang->format('Y-m-d H:i:s');
        $waktuQuoted = $this->getConnection()->getPdo()->quote($waktuSql);

        self::whereKey($this->id)->update([
            'dibuka_pada' => DB::raw("COALESCE(dibuka_pada, {$waktuQuoted})"),
            'terakhir_dibuka_pada' => $waktuSql,
            'jumlah_dibuka' => DB::raw('COALESCE(jumlah_dibuka, 0) + 1'),
            'updated_at' => $waktuSql,
        ]);

        if ($this->dibuka_pada === null) {
            $this->dibuka_pada = $sekarang;
        }

        $this->terakhir_dibuka_pada = $sekarang;
        $this->jumlah_dibuka = ((int) $this->jumlah_dibuka) + 1;
        $this->syncOriginalAttributes(['dibuka_pada', 'terakhir_dibuka_pada', 'jumlah_dibuka']);
    }
}
