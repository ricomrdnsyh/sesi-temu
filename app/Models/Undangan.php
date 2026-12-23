<?php

namespace App\Models;

use App\Support\MediaPublik;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Undangan extends Model
{
    protected $table = 'undangan';

    public const CACHE_PUBLIK_PREFIX = 'sesitemu.undangan_publik:';

    public const CACHE_PUBLIK_TTL_DETIK = 300;

    public const MAKS_FOTO_HITUNG_MUNDUR = 4;

    protected static function booted(): void
    {
        static::saved(static function (Undangan $undangan): void {
            self::lupakanCachePublik($undangan->slug);
            $slugLama = $undangan->getOriginal('slug');
            if (is_string($slugLama) && $slugLama !== '' && $slugLama !== $undangan->slug) {
                self::lupakanCachePublik($slugLama);
            }
        });

        static::deleted(static function (Undangan $undangan): void {
            self::lupakanCachePublik($undangan->slug);
        });
    }

    public static function kunciCachePublik(string $slug): string
    {
        return self::CACHE_PUBLIK_PREFIX . strtolower(trim($slug));
    }

    public static function lupakanCachePublik(?string $slug): void
    {
        $bersih = strtolower(trim((string) $slug));
        if ($bersih === '') {
            return;
        }

        Cache::forget(self::CACHE_PUBLIK_PREFIX . $bersih);
    }

    public static function lupakanCachePublikBerdasarkanId(int $undanganId): void
    {
        if ($undanganId <= 0) {
            return;
        }

        $slug = DB::table('undangan')->where('id', $undanganId)->value('slug');
        if (is_string($slug) && $slug !== '') {
            self::lupakanCachePublik($slug);
        }
    }

    /**
     * Memuat undangan publik beserta relasi utamanya dari cache Redis per slug.
     * Hanya undangan aktif (terpublikasi & belum kedaluwarsa) yang disimpan di cache.
     */
    public static function muatPublikTercache(string $slug, int $batasUcapan = 25): ?self
    {
        $kunci = self::kunciCachePublik($slug);
        $tersimpan = Cache::get($kunci);

        if (is_array($tersimpan) && isset($tersimpan['undangan']) && is_array($tersimpan['undangan'])) {
            /** @var self|null $undangan */
            $undangan = self::hydrate([$tersimpan['undangan']])->first();
            if ($undangan !== null) {
                $tema = isset($tersimpan['tema']) && is_array($tersimpan['tema'])
                    ? Tema::hydrate([$tersimpan['tema']])->first()
                    : null;

                $undangan->setRelation('tema', $tema);
                $undangan->setRelation('daftarAcara', AcaraUndangan::hydrate($tersimpan['acara'] ?? []));
                $undangan->setRelation('daftarGaleri', GaleriUndangan::hydrate($tersimpan['galeri'] ?? []));
                $undangan->setRelation('daftarAmplop', AmplopDigital::hydrate($tersimpan['amplop'] ?? []));
                $undangan->setRelation('bukuTamu', BukuTamu::hydrate($tersimpan['buku_tamu'] ?? []));
                $undangan->setAttribute('buku_tamu_count', (int) ($tersimpan['buku_tamu_count'] ?? 0));

                return $undangan;
            }
        }

        $undangan = self::with('tema')
            ->where('slug', $slug)
            ->first();

        if ($undangan === null) {
            return null;
        }

        if ($undangan->sudahKedaluwarsa() || ! $undangan->status_publikasi) {
            return $undangan;
        }

        $undangan->load([
            'daftarAcara',
            'daftarGaleri',
            'daftarAmplop',
            'bukuTamu' => static fn($q) => $q->limit($batasUcapan),
        ])->loadCount('bukuTamu');

        Cache::put($kunci, [
            'undangan' => $undangan->getAttributes(),
            'tema' => $undangan->tema?->getAttributes(),
            'acara' => $undangan->daftarAcara->map(static fn(AcaraUndangan $item): array => $item->getAttributes())->all(),
            'galeri' => $undangan->daftarGaleri->map(static fn(GaleriUndangan $item): array => $item->getAttributes())->all(),
            'amplop' => $undangan->daftarAmplop->map(static fn(AmplopDigital $item): array => $item->getAttributes())->all(),
            'buku_tamu' => $undangan->bukuTamu->map(static fn(BukuTamu $item): array => $item->getAttributes())->all(),
            'buku_tamu_count' => (int) ($undangan->buku_tamu_count ?? 0),
        ], now()->addSeconds(self::CACHE_PUBLIK_TTL_DETIK));

        return $undangan;
    }

    /**
     * Daftar slug rute sistem yang tidak boleh dipakai sebagai slug undangan publik.
     *
     * @var list<string>
     */
    public const SLUG_TERCADANG = [
        'masuk',
        'daftar',
        'keluar',
        'dashboard',
        'admin',
        'demo',
        'cek-link',
        'up',
        'kebijakan-privasi',
        'syarat-ketentuan',
        'testimoni',
        'kembali-ke-admin',
        'kuitansi',
        'storage',
        'build',
        'musik',
        'logo',
        'aset-demo',
        'aset-tema',
    ];

    public static function adalahSlugTercadang(string $slug): bool
    {
        return in_array(strtolower(trim($slug)), self::SLUG_TERCADANG, true);
    }

    /**
     * Memastikan tautan eksternal hanya menggunakan skema http:// atau https://.
     */
    public static function urlAman(?string $url): ?string
    {
        $bersih = trim((string) $url);
        if ($bersih === '' || preg_match('/[\x00-\x1F\x7F<>"\']/', $bersih) === 1) {
            return null;
        }

        $bagian = parse_url($bersih);
        if (! is_array($bagian)) {
            return null;
        }

        $skema = strtolower((string) ($bagian['scheme'] ?? ''));
        $host = trim((string) ($bagian['host'] ?? ''));

        if (! in_array($skema, ['http', 'https'], true) || $host === '') {
            return null;
        }

        return $bersih;
    }

    /**
     * Daftar pilihan kombinasi desain font untuk halaman undangan.
     *
     * @var array<string, array{
     *     label: string,
     *     judul_css: string,
     *     isi_css: string,
     *     aksen_css: string,
     *     google_families: list<string>
     * }>
     */
    public const GAYA_FONT_TERSEDIA = [
        'bawaan' => [
            'label' => 'Bawaan Tema (Direkomendasikan)',
            'judul_css' => "'Cormorant Garamond', Georgia, serif",
            'isi_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Great Vibes', cursive",
            'google_families' => ['Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400', 'Great+Vibes', 'Poppins:wght@300;400;500;600;700'],
        ],
        'java_heritage' => [
            'label' => 'Cormorant Infant & Berkshire Swash (Java Heritage Keraton)',
            'judul_css' => "'Cormorant Infant', 'Playfair Display', Georgia, serif",
            'isi_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Berkshire Swash', 'Playfair Display', Georgia, serif",
            'google_families' => ['Cormorant+Infant:ital,wght@0,500;0,600;0,700;1,400;1,600', 'Berkshire+Swash', 'Playfair+Display:ital,wght@0,500;0,600;0,700;1,400', 'Poppins:wght@300;400;500;600;700'],
        ],
        'berkshire_adat' => [
            'label' => 'Berkshire Swash & Marcellus (Etnik Klasik TemuWaktu)',
            'judul_css' => "'Berkshire Swash', 'Marcellus', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Berkshire Swash', cursive",
            'google_families' => ['Berkshire+Swash', 'Marcellus', 'Plus+Jakarta+Sans:wght@400;500;600;700', 'Poppins:wght@400;500;600'],
        ],
        'editorial_gilda' => [
            'label' => 'Gilda Display & Inter (Editorial TemuWaktu)',
            'judul_css' => "'Gilda Display', Georgia, serif",
            'isi_css' => "'Inter', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Great Vibes', cursive",
            'google_families' => ['Gilda+Display', 'Inter:wght@300;400;500;600;700', 'Great+Vibes', 'Poppins:wght@400;500;600'],
        ],
        'kaligrafi_vibes' => [
            'label' => 'Cormorant Garamond & Great Vibes (Kaligrafi Romantis)',
            'judul_css' => "'Cormorant Garamond', Georgia, serif",
            'isi_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Great Vibes', cursive",
            'google_families' => ['Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400', 'Great+Vibes', 'Poppins:wght@300;400;500;600;700'],
        ],
        'ningrat_cinzel' => [
            'label' => 'Cinzel Decorative & Cormorant (Mewah & Ballroom)',
            'judul_css' => "'Cinzel Decorative', 'Cinzel', 'Cormorant Garamond', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Cormorant Garamond', Georgia, serif",
            'google_families' => ['Cinzel+Decorative:wght@700', 'Cinzel:wght@500;600;700', 'Cormorant+Garamond:ital,wght@0,500;0,600;1,400', 'Plus+Jakarta+Sans:wght@400;500;600;700', 'Poppins:wght@400;500;600'],
        ],
        'royal_playfair' => [
            'label' => 'Playfair Display & Alex Brush (Klasik Elegan)',
            'judul_css' => "'Playfair Display', Georgia, serif",
            'isi_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Alex Brush', 'Great Vibes', cursive",
            'google_families' => ['Playfair+Display:ital,wght@0,500;0,600;0,700;1,400', 'Alex+Brush', 'Great+Vibes', 'Poppins:wght@300;400;500;600;700'],
        ],
        'arabesque_amiri' => [
            'label' => 'Amiri & Aref Ruqaa (Anggun Islami)',
            'judul_css' => "'Amiri', 'Cormorant Garamond', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Aref Ruqaa', 'Amiri', Georgia, serif",
            'google_families' => ['Amiri:ital,wght@0,400;0,700;1,400', 'Aref+Ruqaa:wght@400;700', 'Cormorant+Garamond:wght@500;600;700', 'Plus+Jakarta+Sans:wght@400;500;600;700', 'Poppins:wght@400;500;600'],
        ],
        'modern_poppins' => [
            'label' => 'Poppins Clean (Minimalis Modern)',
            'judul_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'isi_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'google_families' => ['Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400'],
        ],
        'pinyon_cormorant' => [
            'label' => 'Cormorant Infant & Pinyon Script (Kaligrafi Ningrat)',
            'judul_css' => "'Cormorant Infant', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Pinyon Script', cursive",
            'google_families' => ['Cormorant+Infant:ital,wght@0,500;0,600;0,700;1,400;1,600', 'Pinyon+Script', 'Plus+Jakarta+Sans:wght@400;500;600;700'],
        ],
        'parisienne_bodoni' => [
            'label' => 'Bodoni Moda & Parisienne (Vogue Romantis)',
            'judul_css' => "'Bodoni Moda', Georgia, serif",
            'isi_css' => "'Montserrat', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Parisienne', cursive",
            'google_families' => ['Bodoni+Moda:ital,wght@0,500;0,600;0,700;1,400', 'Parisienne', 'Montserrat:wght@300;400;500;600;700'],
        ],
        'tangerine_garamond' => [
            'label' => 'EB Garamond & Tangerine (Klasik Sastra)',
            'judul_css' => "'EB Garamond', Georgia, serif",
            'isi_css' => "'Lato', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Tangerine', cursive",
            'google_families' => ['EB+Garamond:ital,wght@0,500;0,600;0,700;1,400', 'Tangerine:wght@400;700', 'Lato:wght@300;400;700'],
        ],
        'sacramento_lora' => [
            'label' => 'Lora & Sacramento (Hangat & Intimate)',
            'judul_css' => "'Lora', Georgia, serif",
            'isi_css' => "'Nunito Sans', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Sacramento', cursive",
            'google_families' => ['Lora:ital,wght@0,500;0,600;0,700;1,400', 'Sacramento', 'Nunito+Sans:wght@400;500;600;700'],
        ],
        'allura_baskerville' => [
            'label' => 'Libre Baskerville & Allura (Timeless Klasik)',
            'judul_css' => "'Libre Baskerville', Georgia, serif",
            'isi_css' => "'DM Sans', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Allura', cursive",
            'google_families' => ['Libre+Baskerville:ital,wght@0,400;0,700;1,400', 'Allura', 'DM+Sans:wght@400;500;600;700'],
        ],
        'dancing_prata' => [
            'label' => 'Prata & Dancing Script (Garden Ceria)',
            'judul_css' => "'Prata', Georgia, serif",
            'isi_css' => "'Quicksand', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Dancing Script', cursive",
            'google_families' => ['Prata', 'Dancing+Script:wght@500;600;700', 'Quicksand:wght@400;500;600;700'],
        ],
        'rouge_spectral' => [
            'label' => 'Spectral & Rouge Script (Rustic Puitis)',
            'judul_css' => "'Spectral', Georgia, serif",
            'isi_css' => "'Inter', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Rouge Script', cursive",
            'google_families' => ['Spectral:ital,wght@0,500;0,600;0,700;1,400', 'Rouge+Script', 'Inter:wght@300;400;500;600;700'],
        ],
        'lavishly_forum' => [
            'label' => 'Forum & Lavishly Yours (Klasik Romawi)',
            'judul_css' => "'Forum', Georgia, serif",
            'isi_css' => "'Raleway', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Lavishly Yours', cursive",
            'google_families' => ['Forum', 'Lavishly+Yours', 'Raleway:wght@300;400;500;600;700'],
        ],
        'italianno_cinzel' => [
            'label' => 'Cinzel & Italianno (Gala Istana)',
            'judul_css' => "'Cinzel', Georgia, serif",
            'isi_css' => "'Montserrat', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Italianno', cursive",
            'google_families' => ['Cinzel:wght@400;500;600;700', 'Italianno', 'Montserrat:wght@300;400;500;600;700'],
        ],
        'marcellus_parisienne' => [
            'label' => 'Marcellus & Parisienne (Elegan Minimalis)',
            'judul_css' => "'Marcellus', Georgia, serif",
            'isi_css' => "'Jost', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Parisienne', cursive",
            'google_families' => ['Marcellus', 'Parisienne', 'Jost:wght@300;400;500;600;700'],
        ],
        'yeseva_josefin' => [
            'label' => 'Yeseva One & Josefin Sans (Art Deco Chic)',
            'judul_css' => "'Yeseva One', Georgia, serif",
            'isi_css' => "'Josefin Sans', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Great Vibes', cursive",
            'google_families' => ['Yeseva+One', 'Josefin+Sans:wght@300;400;500;600;700', 'Great+Vibes'],
        ],
        'dm_serif_editorial' => [
            'label' => 'DM Serif Display & DM Sans (Editorial Kontemporer)',
            'judul_css' => "'DM Serif Display', Georgia, serif",
            'isi_css' => "'DM Sans', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Alex Brush', cursive",
            'google_families' => ['DM+Serif+Display:ital@0;1', 'DM+Sans:wght@400;500;600;700', 'Alex+Brush'],
        ],
        'fraunces_vintage' => [
            'label' => 'Fraunces & Satisfy (Vintage Estetik)',
            'judul_css' => "'Fraunces', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Satisfy', cursive",
            'google_families' => ['Fraunces:ital,wght@0,500;0,600;0,700;1,400', 'Satisfy', 'Plus+Jakarta+Sans:wght@400;500;600;700'],
        ],
        'abril_majalah' => [
            'label' => 'Abril Fatface & Sacramento (Majalah Bold)',
            'judul_css' => "'Abril Fatface', Georgia, serif",
            'isi_css' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Sacramento', cursive",
            'google_families' => ['Abril+Fatface', 'Sacramento', 'Poppins:wght@300;400;500;600;700'],
        ],
        'scheherazade_islami' => [
            'label' => 'Scheherazade New & Amiri (Klasik Timur Tengah)',
            'judul_css' => "'Scheherazade New', 'Amiri', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', 'Poppins', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Amiri', Georgia, serif",
            'google_families' => ['Scheherazade+New:wght@400;600;700', 'Amiri:ital,wght@0,400;0,700;1,400', 'Plus+Jakarta+Sans:wght@400;500;600;700'],
        ],
        'el_messiri_islami' => [
            'label' => 'El Messiri & Reem Kufi (Islami Modern)',
            'judul_css' => "'El Messiri', 'Amiri', Georgia, serif",
            'isi_css' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Reem Kufi', sans-serif",
            'google_families' => ['El+Messiri:wght@500;600;700', 'Reem+Kufi:wght@500;600;700', 'Plus+Jakarta+Sans:wght@400;500;600;700'],
        ],
        'jakarta_caveat' => [
            'label' => 'Plus Jakarta Sans & Caveat (Modern Santai)',
            'judul_css' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
            'isi_css' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Caveat', cursive",
            'google_families' => ['Plus+Jakarta+Sans:wght@400;500;600;700', 'Caveat:wght@500;600;700'],
        ],
        'montserrat_minimal' => [
            'label' => 'Montserrat & Inter (Minimalis Geometris)',
            'judul_css' => "'Montserrat', ui-sans-serif, system-ui, sans-serif",
            'isi_css' => "'Inter', ui-sans-serif, system-ui, sans-serif",
            'aksen_css' => "'Montserrat', ui-sans-serif, system-ui, sans-serif",
            'google_families' => ['Montserrat:wght@400;500;600;700', 'Inter:wght@300;400;500;600;700'],
        ],
    ];

    /**
     * Pemetaan font bawaan yang paling serasi untuk setiap tema.
     *
     * @var array<string, string>
     */
    public const FONT_BAWAAN_TEMA = [
        'classic-floral' => 'kaligrafi_vibes',
        'editorial-monokrom' => 'editorial_gilda',
        'korean-minimalist' => 'pinyon_cormorant',
        'noir-elegance' => 'ningrat_cinzel',
        'ivory-elegance' => 'royal_playfair',
        'burgundy-elegance' => 'pinyon_cormorant',
        'midnight-elegance' => 'royal_playfair',
        'emerald-elegance' => 'kaligrafi_vibes',
        'pearl-elegance' => 'marcellus_parisienne',
        'enchanted-floral' => 'pinyon_cormorant',
        'rose-floral' => 'kaligrafi_vibes',
        'azure-floral' => 'pinyon_cormorant',
        'sapphire-floral' => 'royal_playfair',
        'vintage-floral' => 'allura_baskerville',
        'golden-floral' => 'royal_playfair',
        'ruby-floral' => 'royal_playfair',
        'blossom-floral' => 'royal_playfair',
        'lavender-floral' => 'royal_playfair',
        'jawa-kedaton' => 'java_heritage',
        'jawa-emerald' => 'java_heritage',
        'jawa-maroon' => 'java_heritage',
        'jawa-pusaka' => 'pinyon_cormorant',
        'jawa-nila' => 'pinyon_cormorant',
        'jawa-tentrem' => 'allura_baskerville',
        'adat-betawi' => 'berkshire_adat',
        'sunda-kancana' => 'berkshire_adat',
        'bali-dewata' => 'italianno_cinzel',
        'melayu-serumpun' => 'royal_playfair',
        'palembang-ampera' => 'royal_playfair',
        'dayak-borneo' => 'royal_playfair',
        'islami-syari' => 'arabesque_amiri',
        'islamic-heavenly' => 'arabesque_amiri',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pengguna_id',
        'tema_id',
        'slug',
        'nama_panggilan_pria',
        'nama_lengkap_pria',
        'nama_ayah_pria',
        'nama_ibu_pria',
        'foto_pria',
        'nama_panggilan_wanita',
        'nama_lengkap_wanita',
        'nama_ayah_wanita',
        'nama_ibu_wanita',
        'foto_wanita',
        'kutipan_ayat',
        'musik_latar',
        'pengaturan',
        'status_publikasi',
        'berlaku_sampai',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pengaturan' => 'array',
            'status_publikasi' => 'boolean',
            'berlaku_sampai' => 'datetime',
        ];
    }

    /**
     * Daftar seluruh kunci sakelar tampil/sembunyi fitur pada editor undangan.
     *
     * @var list<string>
     */
    public const KUNCI_FITUR_AKTIF = [
        'ayat_pembuka',
        'hitung_mundur',
        'acara',
        'dress_code',
        'live_streaming',
        'cerita_cinta',
        'galeri',
        'amplop_digital',
        'doa_pengantin',
        'turut_mengundang',
    ];

    /**
     * @return array{
     *     gaya_font: string,
     *     tanpa_foto: bool,
     *     cerita_cinta: list<array{judul: string, tanggal: string, cerita: string}>,
     *     live_streaming: array{aktif: bool, platform: string, link: string},
     *     alamat_kado_fisik: string,
     *     fitur_aktif: array{
     *         ayat_pembuka: bool,
     *         hitung_mundur: bool,
     *         acara: bool,
     *         dress_code: bool,
     *         live_streaming: bool,
     *         cerita_cinta: bool,
     *         galeri: bool,
     *         amplop_digital: bool,
     *         buku_tamu: bool,
     *         doa_pengantin: bool,
     *         turut_mengundang: bool
     *     }
     * }
     */
    public static function pengaturanBawaan(): array
    {
        return [
            'gaya_font' => 'bawaan',
            'tanpa_foto' => false,
            'foto_sampul' => null,
            'foto_pembuka' => null,
            'foto_hitung_mundur' => [],
            'foto_penutup' => null,
            'musik_kustom' => null,
            'template_pesan_wa' => '',
            'hashtag' => '',
            'sosial_media' => [
                'instagram_pria' => '',
                'instagram_wanita' => '',
            ],
            'dress_code' => [
                'catatan' => '',
                'warna' => [],
            ],
            'turut_mengundang' => [
                'pihak_wanita' => '',
                'pihak_pria' => '',
            ],
            'cerita_cinta' => [],
            'live_streaming' => [
                'aktif' => false,
                'platform' => 'Instagram / YouTube',
                'link' => '',
            ],
            'alamat_kado_fisik' => '',
            'teks' => [],
            'fitur_aktif' => [
                'ayat_pembuka' => true,
                'hitung_mundur' => true,
                'acara' => true,
                'dress_code' => true,
                'live_streaming' => false,
                'cerita_cinta' => true,
                'galeri' => true,
                'amplop_digital' => true,
                'buku_tamu' => true,
                'doa_pengantin' => true,
                'turut_mengundang' => true,
            ],
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class, 'tema_id');
    }

    public function daftarAcara(): HasMany
    {
        return $this->hasMany(AcaraUndangan::class, 'undangan_id')
            ->orderBy('tanggal_acara')
            ->orderBy('waktu_mulai');
    }

    public function daftarGaleri(): HasMany
    {
        return $this->hasMany(GaleriUndangan::class, 'undangan_id')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function daftarAmplop(): HasMany
    {
        return $this->hasMany(AmplopDigital::class, 'undangan_id');
    }

    public function bukuTamu(): HasMany
    {
        return $this->hasMany(BukuTamu::class, 'undangan_id')->latest();
    }

    public function daftarTamu(): HasMany
    {
        return $this->hasMany(TamuUndangan::class, 'undangan_id')->latest();
    }

    public function daftarKategoriTamu(): HasMany
    {
        return $this->hasMany(KategoriTamu::class, 'undangan_id')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    /**
     * Membuat 5 kategori tamu bawaan sekali saja saat halaman Daftar Tamu pertama kali dibuka.
     * Dilindungi kunci baris dalam transaksi agar tidak terjadi duplikasi saat dibuka serentak.
     */
    public function pastikanKategoriTamuBawaan(): void
    {
        $pengaturan = is_array($this->pengaturan) ? $this->pengaturan : [];
        if (! empty($pengaturan['kategori_tamu_diinisialisasi'])) {
            return;
        }

        $pengaturanTerbaru = DB::transaction(function (): array {
            /** @var Undangan|null $terkunci */
            $terkunci = self::whereKey($this->id)->lockForUpdate()->first();
            if ($terkunci === null) {
                return is_array($this->pengaturan) ? $this->pengaturan : [];
            }

            $setelan = is_array($terkunci->pengaturan) ? $terkunci->pengaturan : [];
            if (! empty($setelan['kategori_tamu_diinisialisasi'])) {
                return $setelan;
            }

            if ($terkunci->daftarKategoriTamu()->doesntExist()) {
                $sekarang = now();
                $baris = [];
                foreach (KategoriTamu::KATEGORI_BAWAAN as $idx => $item) {
                    $baris[] = [
                        'undangan_id' => $terkunci->id,
                        'nama' => $item['nama'],
                        'warna' => $item['warna'],
                        'urutan' => $idx + 1,
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ];
                }
                KategoriTamu::insertOrIgnore($baris);
            }

            $setelan['kategori_tamu_diinisialisasi'] = true;
            $terkunci->pengaturan = $setelan;
            $terkunci->saveQuietly();

            return $setelan;
        });

        $this->pengaturan = $pengaturanTerbaru;
        $this->syncOriginalAttribute('pengaturan');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'undangan_id')->latest();
    }

    public function scopeAktifPublik(Builder $query): Builder
    {
        return $query->where('status_publikasi', true)
            ->where(static function (Builder $sub): void {
                $sub->whereNull('berlaku_sampai')
                    ->orWhere('berlaku_sampai', '>=', now());
            });
    }

    public function scopeKedaluwarsa(Builder $query): Builder
    {
        return $query->whereNotNull('berlaku_sampai')
            ->where('berlaku_sampai', '<', now());
    }

    public function scopeDraftMurni(Builder $query): Builder
    {
        return $query->where('status_publikasi', false)
            ->where(static function (Builder $sub): void {
                $sub->whereNull('berlaku_sampai')
                    ->orWhere('berlaku_sampai', '>=', now());
            });
    }

    public function sudahKedaluwarsa(): bool
    {
        return $this->berlaku_sampai !== null && $this->berlaku_sampai->isPast();
    }

    public function sudahAktifPublik(): bool
    {
        return $this->status_publikasi && ! $this->sudahKedaluwarsa();
    }

    public function statusKode(): string
    {
        if ($this->sudahKedaluwarsa()) {
            return 'kedaluwarsa';
        }

        if ($this->status_publikasi) {
            return 'aktif';
        }

        return 'draft';
    }

    public function memilikiTransaksiTerkunci(): bool
    {
        $statusTerkunci = ['menunggu_verifikasi', 'lunas'];

        if ($this->relationLoaded('transaksi')) {
            return $this->transaksi->contains(
                static fn(Transaksi $transaksi): bool => in_array($transaksi->status, $statusTerkunci, true)
            );
        }

        return $this->transaksi()
            ->whereIn('status', $statusTerkunci)
            ->exists();
    }

    public function transaksiMenungguVerifikasi(): ?Transaksi
    {
        if ($this->relationLoaded('transaksi')) {
            return $this->transaksi->firstWhere('status', 'menunggu_verifikasi');
        }

        return $this->transaksi()
            ->where('status', 'menunggu_verifikasi')
            ->first();
    }

    public function bolehAjukanPembayaran(): bool
    {
        return ! $this->sudahAktifPublik()
            && $this->transaksiMenungguVerifikasi() === null;
    }

    public function temaTerkunciUntukClient(): bool
    {
        return $this->sudahAktifPublik()
            || $this->transaksiMenungguVerifikasi() !== null;
    }

    public function bolehGantiTemaOleh(?Pengguna $pengguna): bool
    {
        if ($pengguna !== null && $pengguna->adalahAdmin()) {
            return true;
        }

        return ! $this->temaTerkunciUntukClient();
    }

    public function alasanTemaTerkunci(): ?string
    {
        if ($this->sudahAktifPublik()) {
            return 'Tema undangan yang sudah aktif dikunci otomatis. Hubungi Admin jika ingin mengganti atau upgrade tema.';
        }

        if ($this->transaksiMenungguVerifikasi() !== null) {
            return 'Tema sedang dikunci sementara karena bukti pembayaran Anda sedang menunggu verifikasi Admin.';
        }

        return null;
    }

    public function bolehDihapusClient(): bool
    {
        return ! $this->status_publikasi
            && ! $this->sudahKedaluwarsa()
            && ! $this->memilikiTransaksiTerkunci();
    }

    public function acaraTerdekat(): ?AcaraUndangan
    {
        $daftar = $this->relationLoaded('daftarAcara')
            ? $this->daftarAcara
            : $this->daftarAcara()->get();

        if ($daftar->isEmpty()) {
            return null;
        }

        $hariIni = now()->startOfDay();

        return $daftar->first(
            static fn(AcaraUndangan $acara): bool => $acara->tanggal_acara !== null
                && $acara->tanggal_acara->copy()->startOfDay()->greaterThanOrEqualTo($hariIni)
        ) ?? $daftar->first();
    }

    /**
     * Ringkasan progres kelengkapan isi undangan secara dinamis mengikuti sakelar fitur aktif
     * dan mode tanpa foto (fitur yang dimatikan otomatis tidak mengurangi persentase).
     *
     * @return array{
     *     terpenuhi: int,
     *     total: int,
     *     persen: int,
     *     butir: list<array{kode: string, label: string, selesai: bool, tab: string}>
     * }
     */
    public function ringkasanKelengkapan(): array
    {
        $tanpaFoto = $this->modeTanpaFoto();
        $butir = [];

        if (! $tanpaFoto) {
            $butir[] = [
                'kode' => 'sampul',
                'label' => 'Sampul',
                'selesai' => filled($this->urlFotoSampulKhususDashboard()),
                'tab' => 'tema',
            ];
        }

        $mempelaiAda = trim((string) $this->nama_lengkap_pria) !== ''
            && trim((string) $this->nama_lengkap_wanita) !== '';
        $butir[] = [
            'kode' => 'mempelai',
            'label' => 'Mempelai',
            'selesai' => $mempelaiAda,
            'tab' => 'mempelai',
        ];

        if ($this->fiturAktif('acara')) {
            $acaraAda = $this->relationLoaded('daftarAcara')
                ? $this->daftarAcara->isNotEmpty()
                : $this->daftarAcara()->exists();
            $butir[] = [
                'kode' => 'acara',
                'label' => 'Acara',
                'selesai' => $acaraAda,
                'tab' => 'acara',
            ];
        }

        if ($this->fiturAktif('cerita_cinta')) {
            $ceritaAda = collect((array) data_get($this->pengaturan, 'cerita_cinta', []))
                ->contains(static fn($item): bool => is_array($item) && (
                    trim((string) ($item['judul'] ?? '')) !== ''
                    || trim((string) ($item['cerita'] ?? '')) !== ''
                ));
            $butir[] = [
                'kode' => 'cerita',
                'label' => 'Cerita',
                'selesai' => $ceritaAda,
                'tab' => 'cerita',
            ];
        }

        if ($this->fiturAktif('galeri') && ! $tanpaFoto) {
            $galeriAda = $this->relationLoaded('daftarGaleri')
                ? $this->daftarGaleri->isNotEmpty()
                : $this->daftarGaleri()->exists();
            $butir[] = [
                'kode' => 'galeri',
                'label' => 'Galeri',
                'selesai' => $galeriAda,
                'tab' => 'galeri',
            ];
        }

        if ($this->fiturAktif('amplop_digital')) {
            $amplopAda = ($this->relationLoaded('daftarAmplop')
                ? $this->daftarAmplop->isNotEmpty()
                : $this->daftarAmplop()->exists())
                || trim((string) data_get($this->pengaturan, 'alamat_kado_fisik', '')) !== '';
            $butir[] = [
                'kode' => 'amplop',
                'label' => 'Amplop',
                'selesai' => $amplopAda,
                'tab' => 'amplop',
            ];
        }

        if ($this->fiturAktif('live_streaming')) {
            $liveAda = trim((string) data_get($this->pengaturan, 'live_streaming.link', '')) !== '';
            $butir[] = [
                'kode' => 'live_streaming',
                'label' => 'Live',
                'selesai' => $liveAda,
                'tab' => 'live_streaming',
            ];
        }

        $terpenuhi = collect($butir)->where('selesai', true)->count();
        $total = max(1, count($butir));

        return [
            'terpenuhi' => $terpenuhi,
            'total' => $total,
            'persen' => (int) round(($terpenuhi / $total) * 100),
            'butir' => $butir,
        ];
    }

    public function bolehDipratinjauOleh(?Pengguna $pengguna): bool
    {
        if (! $pengguna) {
            return false;
        }

        return $pengguna->adalahAdmin() || $pengguna->id === $this->pengguna_id;
    }

    public function fiturAktif(string $fitur): bool
    {
        $fiturAktif = $this->pengaturan['fitur_aktif'] ?? [];

        if ($fitur === 'live_streaming') {
            if (array_key_exists('live_streaming', $fiturAktif)) {
                return (bool) $fiturAktif['live_streaming'];
            }

            return (bool) data_get($this->pengaturan, 'live_streaming.aktif', false);
        }

        return (bool) ($fiturAktif[$fitur] ?? true);
    }

    public function teksKustom(string $kunci, string $bawaan = ''): string
    {
        $nilai = trim((string) data_get($this->pengaturan, "teks.{$kunci}", ''));

        return $nilai !== '' ? $nilai : $bawaan;
    }

    /**
     * Daftar teks bawaan sesuai tema aktif undangan untuk mengisi nilai awal kolom editor
     * sekaligus menjaga agar nilai bawaan tidak menimpa tema lain saat berganti tema.
     *
     * @return array<string, string>
     */
    public function teksBawaanTema(): array
    {
        $slugTema = $this->tema?->slug ?? 'classic-floral';
        $tanpaFoto = $this->modeTanpaFoto();

        $umum = [
            'sampul_judul' => 'The Wedding Of',
            'sampul_tombol' => 'Buka Undangan',
            'sampul_sapaan' => 'Kepada Yth. Bapak/Ibu/Saudara/i',
            'sampul_catatan' => 'Mohon maaf apabila ada kesalahan penulisan nama/gelar',
            'judul_mempelai' => 'Mempelai Berbahagia',
            'pengantar_mempelai' => 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:',
            'label_pria' => 'Putra Pertama dari',
            'label_wanita' => 'Putri Kedua dari',
            'judul_hitung_mundur' => 'Save The Date',
            'pengantar_hitung_mundur' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
            'judul_acara' => 'Rangkaian Acara',
            'judul_cerita' => 'Cerita Cinta',
            'judul_galeri' => 'Potret Kebahagiaan',
            'judul_amplop' => 'Amplop Digital',
            'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan kado terindah bagi kami. Namun apabila ingin memberikan tanda kasih, dapat disalurkan melalui:',
            'judul_buku_tamu' => 'RSVP & Wishes',
            'judul_turut_mengundang' => 'Turut Mengundang',
            'judul_penutup' => 'Terima Kasih',
            'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu.',
            'label_penutup' => 'Kami Yang Berbahagia',
        ];

        $khususTema = match ($slugTema) {
            'jawa-kedaton', 'jawa-emerald', 'jawa-maroon', 'jawa-pusaka', 'jawa-nila' => [
                'sampul_judul' => 'The Wedding of',
                'judul_mempelai' => 'We Are Getting Married!',
                'pengantar_mempelai' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:',
                'pengantar_hitung_mundur' => 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
                'judul_cerita' => 'Our Love Story',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:',
                'judul_penutup' => '',
                'ucapan_penutup' => 'Atas kehadiran dan doa restu yang Bapak/Ibu/Saudara/i berikan, kami ucapkan terima kasih. Semoga Allah SWT senantiasa melimpahkan rahmat dan berkah-Nya kepada kita semua.',
                'label_penutup' => 'Kami Yang Berbahagia,',
            ],
            'sunda-kancana' => [
                'sampul_judul' => $tanpaFoto ? 'The Wedding Of' : 'Sampurasun • Walimatul Ursy',
                'pengantar_mempelai' => 'Kalayan nyuhunkeun rido sareng rahmat Gusti Nu Maha Suci, sim kuring nyanggakeun pangulem nikah:',
                'label_pria' => 'Putra Pertama ti',
                'label_wanita' => 'Putri Kedua ti',
                'pengantar_hitung_mundur' => 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu Bapa/Ibu/Saderek mangrupikeun kado pangsaena. Bilih kersa ngintun tanda kasih, mangga tiasa liwat:',
                'judul_penutup' => 'Hatur Nuhun',
                'ucapan_penutup' => 'Mugia kahadiran sareng doa restu Bapa/Ibu/Saderek ngajantenkeun amal soleh sareng kabagjaan kangge rumah tangga sim kuring.',
            ],
            'adat-betawi' => [
                'sampul_judul' => 'Pernikahan Adat Betawi',
                'judul_mempelai' => 'We Are Getting Married!',
                'pengantar_mempelai' => 'Dengan penuh syukur dan kebahagiaan, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri upacara akad nikah serta palang pintu pernikahan putra-putri kami:',
                'pengantar_hitung_mundur' => 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.',
                'judul_acara' => 'Rangkaian Acara',
                'judul_cerita' => 'Hikayat Cinta Kami',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan kado terindah bagi kami. Namun apabila ingin memberikan tanda kasih, dapat melalui:',
                'judul_penutup' => 'Terima Kasih',
                'ucapan_penutup' => 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami menghaturkan banyak terima kasih. Semoga kebahagiaan dan keberkahan senantiasa menyertai kita semua.',
                'label_penutup' => 'Kami Yang Berbahagia',
            ],
            'bali-dewata' => [
                'sampul_judul' => 'Pernikahan Adat Bali',
                'judul_mempelai' => 'The Wedding of',
                'pengantar_mempelai' => 'Atas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa / Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i pada upacara pernikahan putra-putri kami:',
                'pengantar_hitung_mundur' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
                'judul_acara' => 'Rangkaian Acara',
                'judul_cerita' => 'Kisah Cinta Kami',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Apabila berkenan memberikan tanda kasih, dapat disalurkan melalui:',
                'judul_penutup' => 'Matur Suksma',
                'ucapan_penutup' => 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami sekeluarga menghaturkan terima kasih. Om Shanti, Shanti, Shanti Om.',
                'label_penutup' => 'Kami Yang Berbahagia',
            ],
            'melayu-serumpun' => [
                'sampul_judul' => 'The Wedding of',
                'judul_mempelai' => 'Walimatul Ursy',
                'pengantar_mempelai' => 'Dengan memohon rahmat dan ridho Allah SWT, serta menjunjung adat bersendi syarak, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri akad nikah dan majlis bersanding putra-putri kami:',
                'pengantar_hitung_mundur' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
                'judul_acara' => 'Aturcara Majlis',
                'judul_cerita' => 'Hikayat Cinta Serumpun',
                'judul_galeri' => 'Galeri Pelaminan',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Namun apabila berkenan menyampaikan tanda kasih, dapat melalui:',
                'judul_penutup' => 'Terima Kasih',
                'ucapan_penutup' => 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami sekeluarga menghaturkan setinggi-tinggi terima kasih. Wassalamu’alaikum Warahmatullahi Wabarakatuh.',
                'label_penutup' => 'Kami Yang Berbahagia',
            ],
            'islami-syari' => [
                'sampul_judul' => 'Walimatul Ursy',
                'judul_mempelai' => 'Mempelai Pengantin',
                'pengantar_mempelai' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan akad nikah & walimatul ursy putra-putri kami:',
                'pengantar_hitung_mundur' => 'Merupakan kehormatan dan keberkahan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
                'judul_acara' => 'Jadwal Akad & Walimah',
                'judul_cerita' => 'Kisah Pertemuan',
                'judul_galeri' => 'Momen Terindah',
                'judul_amplop' => 'Hadiah Pernikahan',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'judul_penutup' => 'Jazakumullahu Khairan',
                'ucapan_penutup' => 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami ucapkan terima kasih. Wassalamu’alaikum Warahmatullahi Wabarakatuh.',
            ],
            'islamic-heavenly' => [
                'sampul_judul' => 'Walimatul Ursy',
                'judul_mempelai' => 'Mempelai Pengantin',
                'pengantar_mempelai' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan akad nikah & walimatul ursy putra-putri kami:',
                'pengantar_hitung_mundur' => 'Merupakan kehormatan dan keberkahan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.',
                'judul_acara' => 'Jadwal Akad & Walimah',
                'judul_cerita' => 'Kisah Pertemuan',
                'judul_galeri' => 'Momen Terindah',
                'judul_amplop' => 'Hadiah Pernikahan',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'judul_penutup' => 'Jazakumullahu Khairan',
                'ucapan_penutup' => 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami ucapkan terima kasih. Wassalamu’alaikum Warahmatullahi Wabarakatuh.',
            ],
            'editorial-monokrom' => [
                'sampul_judul' => 'The Editorial Invitation',
                'judul_mempelai' => 'THE COUPLE',
                'pengantar_mempelai' => '',
                'pengantar_hitung_mundur' => '',
                'judul_acara' => 'EXHIBITION PASS',
                'judul_cerita' => 'Kisah Kami',
                'judul_galeri' => 'Editorial Galeri',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Namun apabila bermaksud memberikan tanda kasih secara digital, dapat melalui akses di bawah ini:',
                'judul_buku_tamu' => 'RSVP & Notes',
                'judul_penutup' => '',
                'ucapan_penutup' => 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.',
            ],
            'korean-minimalist' => [
                'sampul_judul' => 'The Wedding of',
                'judul_galeri' => 'Galeri Kebahagiaan',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah bagi kami. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.',
            ],
            'noir-elegance' => [
                'sampul_judul' => 'The Grand Celebration',
                'judul_galeri' => 'Galeri Kebahagiaan',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.',
            ],
            'ivory-elegance' => [
                'sampul_judul' => 'The Royal Wedding',
                'judul_galeri' => 'Galeri Kebahagiaan',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.',
            ],
            'burgundy-elegance' => [
                'sampul_judul' => 'The Wedding of',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.',
            ],
            'midnight-elegance' => [
                'sampul_judul' => 'The Wedding of',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.',
            ],
            'emerald-elegance' => [
                'sampul_judul' => 'The Wedding of',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.',
            ],
            'pearl-elegance' => [
                'sampul_judul' => 'The Wedding of',
                'judul_galeri' => 'Our Gallery',
                'pengantar_amplop' => 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.',
            ],
            'enchanted-floral' => [
                'sampul_judul' => 'The Wedding Of',
                'pengantar_hitung_mundur' => 'Merupakan kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir pada rangkaian acara berikut:',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan hadiah terindah bagi kami. Namun apabila ingin memberikan tanda kasih, dapat disalurkan melalui:',
                'ucapan_penutup' => 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami menghaturkan terima kasih yang sebesar-besarnya.',
            ],
            'rose-floral' => [
                'sampul_judul' => 'The Wedding Of',
                'pengantar_hitung_mundur' => 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Namun apabila bermaksud memberikan tanda kasih, dapat disampaikan melalui:',
                'ucapan_penutup' => 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami mengucapkan terima kasih yang tulus dari lubuk hati terdalam.',
            ],
            'azure-floral' => [
                'sampul_judul' => 'The Wedding Of',
                'pengantar_hitung_mundur' => 'Dengan penuh sukacita, kami mengundang Bapak/Ibu/Saudara/i untuk berbagi kebahagiaan di hari pernikahan kami:',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i merupakan anugerah terindah bagi kami. Namun apabila bermaksud menyampaikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami menghaturkan terima kasih yang tulus dan mendalam.',
            ],
            'sapphire-floral' => [
                'sampul_judul' => 'The Wedding Of',
                'pengantar_hitung_mundur' => 'Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir pada hari istimewa kami:',
                'pengantar_amplop' => 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui:',
                'ucapan_penutup' => 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami mengucapkan terima kasih yang setulus-tulusnya.',
            ],
            default => [
                'pengantar_hitung_mundur' => 'Dengan penuh suka cita, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri momen bahagia kami:',
            ],
        };

        return array_merge($umum, $khususTema);
    }

    /**
     * Rasio aspek & bentuk bingkai foto sesuai template tema aktif untuk
     * cropper interaktif dan petunjuk unggah foto di editor dashboard.
     *
     * @return array<string, array{rasio: float, label: string, bentuk: string}>
     */
    public function rasioFotoTema(): array
    {
        $slugTema = $this->tema?->slug ?? 'classic-floral';

        $mempelai = match ($slugTema) {
            'jawa-kedaton', 'jawa-emerald' => ['rasio' => round(176 / 288, 4), 'label' => 'Potret Kapsul (11:18)', 'bentuk' => 'pill'],
            'jawa-maroon', 'jawa-pusaka' => ['rasio' => round(4 / 4.8, 4), 'label' => '5:6 Editorial', 'bentuk' => 'rect'],
            'jawa-nila' => ['rasio' => round(4 / 4.8, 4), 'label' => '5:6 Cameo Nila', 'bentuk' => 'arch'],
            'adat-betawi' => ['rasio' => round(4 / 4.6, 4), 'label' => 'Potret Lengkung Betawi', 'bentuk' => 'arch'],
            'editorial-monokrom' => ['rasio' => 0.75, 'label' => '3:4 Editorial', 'bentuk' => 'rect'],
            'korean-minimalist' => ['rasio' => 0.8, 'label' => '4:5 Studio Portrait', 'bentuk' => 'rect'],
            'islami-syari' => ['rasio' => 0.8, 'label' => '4:5 Mihrab', 'bentuk' => 'arch'],
            'islamic-heavenly' => ['rasio' => round(4 / 4.35, 4), 'label' => 'Potret (~11:12)', 'bentuk' => 'rect'],
            'noir-elegance' => ['rasio' => round(4 / 4.3, 4), 'label' => 'Potret (~11:12)', 'bentuk' => 'rect'],
            'ivory-elegance' => ['rasio' => round(4 / 4.8, 4), 'label' => '5:6 Lengkung', 'bentuk' => 'arch'],
            'burgundy-elegance' => ['rasio' => round(3 / 3.6, 4), 'label' => '5:6 Velvet', 'bentuk' => 'rect'],
            'midnight-elegance' => ['rasio' => round(3 / 3.85, 4), 'label' => 'Oval Starlight', 'bentuk' => 'pill'],
            'emerald-elegance' => ['rasio' => round(3 / 3.75, 4), 'label' => 'Oktagon Zamrud', 'bentuk' => 'rect'],
            'pearl-elegance' => ['rasio' => round(3 / 3.8, 4), 'label' => 'Lengkung Mutiara', 'bentuk' => 'arch'],
            'sunda-kancana' => ['rasio' => round(780 / 1043, 4), 'label' => '3:4 Lengkung', 'bentuk' => 'arch'],
            'bali-dewata' => ['rasio' => 0.75, 'label' => '3:4 Kori Agung', 'bentuk' => 'arch'],
            'melayu-serumpun' => ['rasio' => 0.75, 'label' => '3:4 Tingkap Melayu', 'bentuk' => 'arch'],
            default => ['rasio' => round(780 / 960, 4), 'label' => '4:5 Lengkung', 'bentuk' => 'arch'],
        };

        $pembuka = match ($slugTema) {
            'jawa-kedaton', 'jawa-emerald' => ['rasio' => round(4 / 4.2, 4), 'label' => 'Hampir Kotak (~1:1)', 'bentuk' => 'rect'],
            'jawa-maroon', 'jawa-pusaka' => ['rasio' => round(4 / 3.5, 4), 'label' => 'Editorial (~8:7)', 'bentuk' => 'rect'],
            'jawa-nila' => ['rasio' => 1.6, 'label' => '16:10 Porselen', 'bentuk' => 'rect'],
            'bali-dewata' => ['rasio' => 1.6, 'label' => '16:10 Lontar Bali', 'bentuk' => 'rect'],
            'melayu-serumpun' => ['rasio' => 1.6, 'label' => '16:10 Balai Melayu', 'bentuk' => 'rect'],
            'adat-betawi' => ['rasio' => 1.0, 'label' => '1:1 Medali Bulat', 'bentuk' => 'rect'],
            'editorial-monokrom' => ['rasio' => round(4 / 3, 4), 'label' => '4:3 Editorial', 'bentuk' => 'rect'],
            'noir-elegance', 'burgundy-elegance', 'emerald-elegance', 'pearl-elegance', 'korean-minimalist' => ['rasio' => 0.8, 'label' => '4:5 Potret', 'bentuk' => 'rect'],
            'midnight-elegance' => ['rasio' => 0.8, 'label' => '4:5 Kapsul', 'bentuk' => 'pill'],
            'islamic-heavenly' => ['rasio' => round(4 / 4.6, 4), 'label' => 'Potret (~7:8)', 'bentuk' => 'rect'],
            'sunda-kancana' => ['rasio' => 0.8, 'label' => '4:5 Kapsul', 'bentuk' => 'pill'],
            'classic-floral' => ['rasio' => 0.8, 'label' => '4:5 Polaroid', 'bentuk' => 'rect'],
            default => ['rasio' => 0.8, 'label' => '4:5 Lengkung', 'bentuk' => 'arch'],
        };

        $cerita = match ($slugTema) {
            'rose-floral', 'azure-floral', 'sapphire-floral', 'jawa-kedaton', 'jawa-emerald', 'jawa-maroon', 'jawa-pusaka', 'jawa-nila', 'islami-syari' => ['rasio' => round(4 / 3, 4), 'label' => '4:3 Cerita', 'bentuk' => 'rect'],
            default => ['rasio' => 1.6, 'label' => '16:10 Cerita', 'bentuk' => 'rect'],
        };

        $penutup = match ($slugTema) {
            'jawa-kedaton', 'jawa-emerald' => ['rasio' => round(4 / 4.5, 4), 'label' => 'Potret Lengkung', 'bentuk' => 'arch'],
            'jawa-maroon', 'jawa-pusaka', 'jawa-nila' => ['rasio' => round(16 / 11, 4), 'label' => '16:11 Panoramik', 'bentuk' => 'rect'],
            'adat-betawi' => ['rasio' => round(4 / 4.4, 4), 'label' => 'Potret Lengkung Betawi', 'bentuk' => 'arch'],
            'bali-dewata' => ['rasio' => 0.75, 'label' => '3:4 Lengkung Padma', 'bentuk' => 'arch'],
            'melayu-serumpun' => ['rasio' => 0.75, 'label' => '3:4 Lengkung Balai', 'bentuk' => 'arch'],
            'editorial-monokrom', 'korean-minimalist' => ['rasio' => 0.8, 'label' => '4:5 Editorial', 'bentuk' => 'rect'],
            'noir-elegance', 'ivory-elegance', 'burgundy-elegance', 'midnight-elegance', 'emerald-elegance', 'pearl-elegance' => ['rasio' => 0.75, 'label' => '3:4 Penutup', 'bentuk' => 'rect'],
            'classic-floral', 'enchanted-floral', 'rose-floral', 'azure-floral', 'sapphire-floral' => ['rasio' => round(780 / 960, 4), 'label' => '4:5 Lengkung', 'bentuk' => 'arch'],
            default => ['rasio' => 0.8, 'label' => '4:5 Lengkung', 'bentuk' => 'arch'],
        };

        $urutanGaleri = $this->relationLoaded('daftarGaleri')
            ? $this->daftarGaleri->count()
            : $this->daftarGaleri()->count();
        $slotGaleri = $urutanGaleri % 10;
        $galeri = match ($slotGaleri) {
            0, 6 => ['rasio' => 1.6, 'label' => '16:10 Galeri Utama', 'bentuk' => 'rect'],
            3 => ['rasio' => round(4 / 3, 4), 'label' => '4:3 Galeri', 'bentuk' => 'rect'],
            7, 8 => ['rasio' => 1.0, 'label' => '1:1 Galeri', 'bentuk' => 'rect'],
            default => ['rasio' => 0.8, 'label' => '4:5 Galeri', 'bentuk' => 'rect'],
        };

        $hitungMundur = match ($slugTema) {
            'islami-syari', 'islamic-heavenly' => ['rasio' => 1.5, 'label' => '3:2 Hitung Mundur', 'bentuk' => 'rect'],
            default => ['rasio' => round(4 / 3, 4), 'label' => '4:3 Hitung Mundur', 'bentuk' => 'rect'],
        };

        return [
            'foto_sampul' => ['rasio' => round(9 / 16, 4), 'label' => '9:16 Sampul Penuh', 'bentuk' => 'rect'],
            'foto_pembuka' => $pembuka,
            'foto_hitung_mundur' => $hitungMundur,
            'foto_pria' => $mempelai,
            'foto_wanita' => $mempelai,
            'foto_cerita' => $cerita,
            'foto_galeri' => $galeri,
            'foto_penutup' => $penutup,
        ];
    }

    /**
     * @param  array{judul?: string, arab?: string, latin?: string, isi?: string}  $bawaan
     * @return array{judul: string, arab: string, latin: string, isi: string}
     */
    public function doaPengantin(array $bawaan = []): array
    {
        $teks = (array) data_get($this->pengaturan, 'teks', []);
        $dikustom = ! empty($teks['doa_kustom']);

        return [
            'judul' => trim((string) ($teks['doa_judul'] ?? '')) ?: (string) ($bawaan['judul'] ?? 'Doa Untuk Pengantin'),
            'arab' => $dikustom ? trim((string) ($teks['doa_arab'] ?? '')) : (string) ($bawaan['arab'] ?? 'بَارَكَ اللّٰهُ لَكَ وَبَارَكَ عَلَيْكَ وَجَمَعَ بَيْنَكُمَا فِي خَيْرٍ'),
            'latin' => $dikustom ? trim((string) ($teks['doa_latin'] ?? '')) : (string) ($bawaan['latin'] ?? 'Baarakallahu laka wa baaraka ‘alaika wa jama‘a bainakuma fii khair.'),
            'isi' => trim((string) ($teks['doa_isi'] ?? '')) ?: (string) ($bawaan['isi'] ?? 'Semoga Allah memberkahimu di waktu bahagia dan memberkahimu di waktu susah, serta semoga Allah mempersatukan kalian berdua dalam kebaikan. (HR. Abu Daud)'),
        ];
    }

    public function modeTanpaFoto(): bool
    {
        return (bool) ($this->pengaturan['tanpa_foto'] ?? false);
    }

    public function kodeGayaFontTerpilih(): string
    {
        $kode = (string) ($this->pengaturan['gaya_font'] ?? 'bawaan');

        if (! array_key_exists($kode, self::GAYA_FONT_TERSEDIA)) {
            return 'bawaan';
        }

        return $kode;
    }

    /**
     * Resolusi kombinasi tipografi aktif untuk halaman undangan (preset khusus atau bawaan tema).
     *
     * @return array{
     *     kode: string,
     *     label: string,
     *     judul_css: string,
     *     isi_css: string,
     *     aksen_css: string,
     *     google_fonts_url: string
     * }
     */
    public function resolusiGayaFont(?string $kodeOverride = null): array
    {
        $kodeDipilih = $kodeOverride ?: $this->kodeGayaFontTerpilih();

        if ($kodeDipilih === 'bawaan' || ! array_key_exists($kodeDipilih, self::GAYA_FONT_TERSEDIA)) {
            $slugTema = $this->tema?->slug ?? 'classic-floral';
            $kodeEfektif = self::FONT_BAWAAN_TEMA[$slugTema] ?? 'kaligrafi_vibes';
        } else {
            $kodeEfektif = $kodeDipilih;
        }

        $preset = self::GAYA_FONT_TERSEDIA[$kodeEfektif] ?? self::GAYA_FONT_TERSEDIA['kaligrafi_vibes'];
        $queryKeluarga = collect($preset['google_families'])
            ->unique()
            ->map(static fn(string $family): string => 'family=' . $family)
            ->implode('&');

        return [
            'kode' => $kodeEfektif,
            'label' => $preset['label'],
            'judul_css' => $preset['judul_css'],
            'isi_css' => $preset['isi_css'],
            'aksen_css' => $preset['aksen_css'],
            'google_fonts_url' => 'https://fonts.googleapis.com/css2?' . $queryKeluarga . '&display=swap',
        ];
    }

    public function inisialPria(): string
    {
        $nama = trim((string) $this->nama_panggilan_pria);

        return $nama !== '' ? Str::upper(Str::substr($nama, 0, 1)) : 'P';
    }

    public function inisialWanita(): string
    {
        $nama = trim((string) $this->nama_panggilan_wanita);

        return $nama !== '' ? Str::upper(Str::substr($nama, 0, 1)) : 'W';
    }

    public function inisialMempelai(): string
    {
        return $this->inisialPria() . ' & ' . $this->inisialWanita();
    }

    public function urlFotoPria(): ?string
    {
        return $this->resolveUrlMedia($this->foto_pria);
    }

    public function urlFotoWanita(): ?string
    {
        return $this->resolveUrlMedia($this->foto_wanita);
    }

    public function urlFotoSampul(): ?string
    {
        if ($this->modeTanpaFoto()) {
            return null;
        }

        $fotoSampul = data_get($this->pengaturan, 'foto_sampul');
        if (is_string($fotoSampul) && $fotoSampul !== '') {
            return $this->resolveUrlMedia($fotoSampul);
        }

        $galeriPertama = $this->relationLoaded('daftarGaleri')
            ? $this->daftarGaleri->first()
            : $this->daftarGaleri()->first();
        if ($galeriPertama) {
            return $galeriPertama->urlFoto();
        }

        return $this->urlFotoPria() ?? $this->urlFotoWanita();
    }

    public function urlFotoSampulKhususDashboard(): ?string
    {
        $fotoSampul = data_get($this->pengaturan, 'foto_sampul');

        return (is_string($fotoSampul) && $fotoSampul !== '')
            ? $this->resolveUrlMedia($fotoSampul)
            : null;
    }

    public function urlFotoPembuka(): ?string
    {
        if ($this->modeTanpaFoto()) {
            return null;
        }

        $fotoPembuka = data_get($this->pengaturan, 'foto_pembuka');
        if (is_string($fotoPembuka) && $fotoPembuka !== '') {
            return $this->resolveUrlMedia($fotoPembuka);
        }

        return $this->urlFotoSampul();
    }

    public function urlFotoPembukaKhususDashboard(): ?string
    {
        $fotoPembuka = data_get($this->pengaturan, 'foto_pembuka');

        return (is_string($fotoPembuka) && $fotoPembuka !== '')
            ? $this->resolveUrlMedia($fotoPembuka)
            : null;
    }

    /**
     * @return list<string>
     */
    public function daftarPathFotoHitungMundur(): array
    {
        $mentah = data_get($this->pengaturan, 'foto_hitung_mundur');

        if (is_string($mentah)) {
            $jalur = trim($mentah);

            return $jalur !== '' ? [$jalur] : [];
        }

        if (! is_array($mentah)) {
            return [];
        }

        $hasil = [];
        foreach ($mentah as $item) {
            if (! is_string($item)) {
                continue;
            }
            $jalur = trim($item);
            if ($jalur !== '' && ! in_array($jalur, $hasil, true)) {
                $hasil[] = $jalur;
            }
            if (count($hasil) >= self::MAKS_FOTO_HITUNG_MUNDUR) {
                break;
            }
        }

        return $hasil;
    }

    /**
     * @return list<string>
     */
    public function daftarUrlFotoHitungMundur(): array
    {
        if ($this->modeTanpaFoto()) {
            return [];
        }

        $urls = [];
        foreach ($this->daftarPathFotoHitungMundur() as $jalur) {
            $url = $this->resolveUrlMedia($jalur);
            if (is_string($url) && $url !== '') {
                $urls[] = $url;
            }
        }

        return $urls;
    }

    /**
     * @return list<array{path: string, url: string}>
     */
    public function daftarFotoHitungMundurKhususDashboard(): array
    {
        $daftar = [];
        foreach ($this->daftarPathFotoHitungMundur() as $jalur) {
            $url = $this->resolveUrlMedia($jalur);
            if (is_string($url) && $url !== '') {
                $daftar[] = [
                    'path' => $jalur,
                    'url' => $url,
                ];
            }
        }

        return $daftar;
    }

    public function urlFotoHitungMundur(): ?string
    {
        return $this->daftarUrlFotoHitungMundur()[0] ?? null;
    }

    public function urlFotoHitungMundurKhususDashboard(): ?string
    {
        return $this->daftarFotoHitungMundurKhususDashboard()[0]['url'] ?? null;
    }

    public function urlFotoPenutup(): ?string
    {
        if ($this->modeTanpaFoto()) {
            return null;
        }

        $fotoPenutup = data_get($this->pengaturan, 'foto_penutup');
        if (is_string($fotoPenutup) && $fotoPenutup !== '') {
            return $this->resolveUrlMedia($fotoPenutup);
        }

        return $this->urlFotoSampul();
    }

    public function urlFotoPenutupKhususDashboard(): ?string
    {
        $fotoPenutup = data_get($this->pengaturan, 'foto_penutup');

        return (is_string($fotoPenutup) && $fotoPenutup !== '')
            ? $this->resolveUrlMedia($fotoPenutup)
            : null;
    }

    /**
     * Latar belakang saat undangan dibuka selalu menggunakan bawaan tema.
     */
    public function urlFotoLatarCustom(): ?string
    {
        return null;
    }

    /**
     * @return array{path: string, nama: string}|null
     */
    public function musikKustom(): ?array
    {
        $data = data_get($this->pengaturan, 'musik_kustom');
        if (! is_array($data)) {
            return null;
        }

        $path = is_string($data['path'] ?? null) ? trim($data['path']) : '';
        if ($path === '') {
            return null;
        }

        $nama = is_string($data['nama'] ?? null) && trim($data['nama']) !== ''
            ? trim($data['nama'])
            : basename($path);

        return [
            'path' => $path,
            'nama' => $nama,
        ];
    }

    public function urlMusikKustom(): ?string
    {
        $musik = $this->musikKustom();

        return $musik ? $this->resolveUrlMedia($musik['path']) : null;
    }

    public function pakaiMusikKustom(): bool
    {
        $musik = $this->musikKustom();

        return $musik !== null && $this->musik_latar === $musik['path'];
    }

    public function hashtagBawaan(): string
    {
        return '#' . Str::studly($this->nama_panggilan_pria . ' ' . $this->nama_panggilan_wanita) . 'Together';
    }

    public function hashtagPasangan(): string
    {
        $custom = trim((string) data_get($this->pengaturan, 'hashtag', ''));
        if ($custom !== '') {
            $tanpaPagar = ltrim($custom, '# ');
            if ($tanpaPagar !== '') {
                return '#' . $tanpaPagar;
            }
        }

        return $this->hashtagBawaan();
    }

    public static function bersihkanUsernameInstagram(?string $nilai): string
    {
        $teks = trim((string) $nilai);
        if ($teks === '') {
            return '';
        }

        $teks = preg_replace('#^https?://(www\.)?instagram\.com/#i', '', $teks) ?? $teks;
        $teks = explode('?', $teks)[0];
        $teks = ltrim($teks, " \t\n\r\0\x0B/@");
        $teks = explode('/', $teks)[0];

        return preg_replace('/[^A-Za-z0-9._]/', '', $teks) ?? '';
    }

    public function instagramPria(): string
    {
        return self::bersihkanUsernameInstagram((string) data_get($this->pengaturan, 'sosial_media.instagram_pria', ''));
    }

    public function instagramWanita(): string
    {
        return self::bersihkanUsernameInstagram((string) data_get($this->pengaturan, 'sosial_media.instagram_wanita', ''));
    }

    public function dressCodeCatatan(): string
    {
        return trim((string) data_get($this->pengaturan, 'dress_code.catatan', ''));
    }

    /**
     * @return list<string>
     */
    public function dressCodeWarna(): array
    {
        $mentah = (array) data_get($this->pengaturan, 'dress_code.warna', []);
        $bersih = [];

        foreach ($mentah as $hex) {
            $kode = strtoupper(trim((string) $hex));
            if (preg_match('/^#[0-9A-F]{6}$/', $kode) === 1 && ! in_array($kode, $bersih, true)) {
                $bersih[] = $kode;
            }
            if (count($bersih) >= 5) {
                break;
            }
        }

        return $bersih;
    }

    /**
     * Daftar preset pesan undangan WhatsApp per gaya / agama dengan kode {nama} dan {link}.
     *
     * @return list<array{kode: string, label: string, isi: string}>
     */
    public function daftarPresetPesanWa(): array
    {
        $pria = trim((string) $this->nama_panggilan_pria) ?: 'Mempelai Pria';
        $wanita = trim((string) $this->nama_panggilan_wanita) ?: 'Mempelai Wanita';
        $mempelai = "{$pria} & {$wanita}";

        return [
            [
                'kode' => 'formal',
                'label' => 'Formal',
                'isi' => "Kepada Yth. *{nama}*,\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:\n\n*{$mempelai}*\n\nInformasi lengkap acara dapat diakses melalui tautan berikut:\n\n{link}\n\nMerupakan suatu kehormatan apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.",
            ],
            [
                'kode' => 'islam',
                'label' => 'Islam',
                'isi' => "*Assalamualaikum Warahmatullahi Wabarakatuh*\n\nKepada Yth. Bapak/Ibu/Saudara/i\n*{nama}*\n\nTanpa mengurangi rasa hormat, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:\n\n*{$mempelai}*\n\nDetail acara dapat dilihat pada tautan berikut:\n\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.\n\n_Jazakumullah Khairan Katsiran._\n*Wassalamualaikum Warahmatullahi Wabarakatuh.*",
            ],
            [
                'kode' => 'kristen',
                'label' => 'Kristen / Protestan',
                'isi' => "*Shalom, Salam Sejahtera*\n\nKepada Yth. Bapak/Ibu/Saudara/i\n*{nama}*\n\nDengan penuh sukacita dan syukur kepada Tuhan, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:\n\n*{$mempelai}*\n\nInformasi lengkap acara dapat diakses melalui tautan berikut:\n\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.\n\n_Tuhan Yesus Memberkati._",
            ],
            [
                'kode' => 'katolik',
                'label' => 'Katolik',
                'isi' => "*Salam Damai Sejahtera dalam Kasih Kristus*\n\nKepada Yth. Bapak/Ibu/Saudara/i\n*{nama}*\n\nDengan mengucap syukur atas kasih karunia Tuhan, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:\n\n*{$mempelai}*\n\nInformasi lengkap acara dapat diakses melalui tautan berikut:\n\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu.\n\n_Terima kasih. Berkah Dalem._",
            ],
            [
                'kode' => 'hindu',
                'label' => 'Hindu',
                'isi' => "*Om Swastyastu*\n\nKepada Yth. Bapak/Ibu/Saudara/i\n*{nama}*\n\nAtas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa / Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i pada upacara pernikahan kami:\n\n*{$mempelai}*\n\nInformasi lengkap acara dapat diakses melalui tautan berikut:\n\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.\n\n*Om Shanti, Shanti, Shanti Om*",
            ],
            [
                'kode' => 'buddha',
                'label' => 'Buddha',
                'isi' => "*Namo Buddhaya*\n\nKepada Yth. Bapak/Ibu/Saudara/i\n*{nama}*\n\nDengan penuh rasa syukur dan kebahagiaan, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:\n\n*{$mempelai}*\n\nInformasi lengkap acara dapat diakses melalui tautan berikut:\n\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu.\n\n_Semoga semua makhluk berbahagia. Sadhu, Sadhu, Sadhu._",
            ],
            [
                'kode' => 'english',
                'label' => 'English',
                'isi' => "Dear *{nama}*,\n\nWith joyful hearts, we warmly invite you to celebrate our wedding day:\n\n*{$mempelai}*\n\nPlease find the full event details and RSVP through your personal invitation link below:\n\n{link}\n\nYour presence and warm blessings would mean the world to us. We look forward to celebrating this special moment with you.\n\n_With love,_\n*{$mempelai}*",
            ],
        ];
    }

    public function kodePresetPesanWaBawaan(): string
    {
        return 'formal';
    }

    public function templatePesanWaBawaan(): string
    {
        $kodeDefault = $this->kodePresetPesanWaBawaan();
        foreach ($this->daftarPresetPesanWa() as $preset) {
            if ($preset['kode'] === $kodeDefault) {
                return $preset['isi'];
            }
        }

        return $this->daftarPresetPesanWa()[0]['isi'];
    }

    public function templatePesanWa(): string
    {
        $kustom = trim((string) data_get($this->pengaturan, 'template_pesan_wa', ''));

        return $kustom !== '' ? $kustom : $this->templatePesanWaBawaan();
    }

    /**
     * @return list<string>
     */
    public function turutMengundangWanita(): array
    {
        return $this->pecahBarisTeks((string) data_get($this->pengaturan, 'turut_mengundang.pihak_wanita', ''));
    }

    /**
     * @return list<string>
     */
    public function turutMengundangPria(): array
    {
        return $this->pecahBarisTeks((string) data_get($this->pengaturan, 'turut_mengundang.pihak_pria', ''));
    }

    /**
     * @return list<string>
     */
    private function pecahBarisTeks(string $teks): array
    {
        $hasil = [];
        foreach (preg_split('/\r\n|\r|\n/', $teks) ?: [] as $baris) {
            $bersih = trim($baris);
            if ($bersih !== '') {
                $hasil[] = $bersih;
            }
        }

        return $hasil;
    }

    private function resolveUrlMedia(?string $path): ?string
    {
        return MediaPublik::url($path);
    }
}
