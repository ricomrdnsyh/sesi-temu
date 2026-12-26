<?php

namespace App\Models;

use App\Support\MediaPublik;
use App\Support\PengaturanSesiTemu;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Tema extends Model
{
    public const CACHE_AKTIF_KEY = 'sesitemu.tema_aktif';

    /** @var array<string, string>|null */
    private static ?array $memoLokasiView = null;

    protected $table = 'tema';

    protected static function booted(): void
    {
        $bersihkanCacheTema = static function (Tema $tema): void {
            Cache::forget(self::CACHE_AKTIF_KEY);

            $daftarSlug = DB::table('undangan')
                ->where('tema_id', $tema->id)
                ->pluck('slug');

            foreach ($daftarSlug as $slug) {
                Undangan::lupakanCachePublik((string) $slug);
            }
        };

        static::saved($bersihkanCacheTema);
        static::deleted($bersihkanCacheTema);
    }

    /**
     * Daftar seluruh tema aktif terurut, disimpan di cache dan otomatis dibersihkan saat ada perubahan.
     *
     * @return EloquentCollection<int, Tema>
     */
    public static function daftarAktifTercache(): EloquentCollection
    {
        $baris = Cache::remember(
            self::CACHE_AKTIF_KEY,
            now()->addHours(2),
            static fn(): array => DB::table('tema')
                ->where('aktif', true)
                ->orderBy('id')
                ->get()
                ->map(static fn(object $row): array => (array) $row)
                ->all()
        );

        if (! is_array($baris)) {
            Cache::forget(self::CACHE_AKTIF_KEY);

            return self::where('aktif', true)->orderBy('id')->get();
        }

        return self::hydrate($baris);
    }

    /**
     * Daftar kategori gaya tema undangan yang tersedia pada katalog.
     *
     * @var array<string, string>
     */
    public const KATEGORI_TERSEDIA = [
        'adat' => 'Adat',
        'islami' => 'Islami',
        'floral' => 'Floral',
        'elegan' => 'Elegan',
        'minimalist' => 'Minimalist',
    ];

    /**
     * Harga saran bawaan (Rupiah) saat tema baru dibuat tanpa nominal khusus.
     */
    public const HARGA_BAWAAN = 59000;

    /**
     * Biaya tambahan jasa bantu input & tata letak Admin untuk Paket Terima Beres.
     */
    public const BIAYA_JASA_TERIMA_BERES = 50000;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama_tema',
        'slug',
        'kategori',
        'harga',
        'diskon_tipe',
        'diskon_nilai',
        'lokasi_view',
        'gambar_pratinjau',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'diskon_nilai' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function undangan(): HasMany
    {
        return $this->hasMany(Undangan::class, 'tema_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'tema_id');
    }

    public function kategoriKode(): string
    {
        $nilai = strtolower(trim((string) ($this->kategori ?: 'minimalist')));

        $normalisasi = match ($nilai) {
            'luxury' => 'elegan',
            'motion' => 'floral',
            'modern', 'minimalis' => 'minimalist',
            default => $nilai,
        };

        return array_key_exists($normalisasi, self::KATEGORI_TERSEDIA) ? $normalisasi : 'minimalist';
    }

    public function kategoriLabel(): string
    {
        return self::KATEGORI_TERSEDIA[$this->kategoriKode()];
    }

    /**
     * Menghitung ringkasan jumlah tema dan harga mulai per kategori gaya.
     *
     * @param  EloquentCollection<int, Tema>|Collection<int, Tema>  $daftarTema
     * @return Collection<string, array{kode: string, label: string, jumlah: int, harga_mulai: int}>
     */
    public static function ringkasanKategori(EloquentCollection|Collection $daftarTema): Collection
    {
        return collect(self::KATEGORI_TERSEDIA)->map(function (string $label, string $kode) use ($daftarTema): array {
            $temaKategori = $daftarTema->filter(fn(Tema $tema): bool => $tema->kategoriKode() === $kode);
            $hargaMinimal = $temaKategori->min(fn(Tema $tema): int => $tema->hargaNominal());

            return [
                'kode' => $kode,
                'label' => $label,
                'jumlah' => $temaKategori->count(),
                'harga_mulai' => $hargaMinimal ?? self::HARGA_BAWAAN,
            ];
        });
    }

    /**
     * Metadata tampilan badge dan ringkasan gaya per kategori tema.
     *
     * @return array{
     *     kode: string,
     *     label: string,
     *     ringkasan: string,
     *     badge_class: string,
     *     chip_class: string,
     *     card_ring: string
     * }
     */
    public function infoKategori(): array
    {
        $kode = $this->kategoriKode();

        $daftar = [
            'adat' => [
                'kode' => 'adat',
                'label' => 'Adat',
                'ringkasan' => 'Budaya & Adat Nusantara',
                'badge_class' => 'bg-champagne text-charcoal ring-1 ring-white/40 shadow-xs',
                'chip_class' => 'bg-champagne/15 text-[#7A5B22] ring-1 ring-champagne/40',
                'card_ring' => 'ring-1 ring-champagne/45',
            ],
            'islami' => [
                'kode' => 'islami',
                'label' => 'Islami',
                'ringkasan' => 'Syar\'i & Penuh Makna',
                'badge_class' => 'bg-[#184D47] text-white ring-1 ring-white/30 shadow-xs',
                'chip_class' => 'bg-[#184D47]/10 text-[#184D47] ring-1 ring-[#184D47]/25',
                'card_ring' => 'ring-1 ring-champagne/35',
            ],
            'floral' => [
                'kode' => 'floral',
                'label' => 'Floral',
                'ringkasan' => 'Taman & Nuansa Bunga',
                'badge_class' => 'bg-sage text-white ring-1 ring-white/30 shadow-xs',
                'chip_class' => 'bg-sage/10 text-sage ring-1 ring-sage/25',
                'card_ring' => 'ring-1 ring-champagne/35',
            ],
            'elegan' => [
                'kode' => 'elegan',
                'label' => 'Elegan',
                'ringkasan' => 'Klasik & Berkelas',
                'badge_class' => 'bg-charcoal text-champagne ring-1 ring-champagne/55 shadow-xs',
                'chip_class' => 'bg-charcoal text-champagne ring-1 ring-champagne/45',
                'card_ring' => 'ring-1 ring-champagne/55',
            ],
            'minimalist' => [
                'kode' => 'minimalist',
                'label' => 'Minimalist',
                'ringkasan' => 'Bersih & Estetik',
                'badge_class' => 'bg-zinc-800 text-white ring-1 ring-white/25 shadow-xs',
                'chip_class' => 'bg-zinc-100 text-zinc-700 ring-1 ring-zinc-300/70',
                'card_ring' => 'ring-1 ring-champagne/30',
            ],
        ];

        return $daftar[$kode];
    }

    public function hargaAsliNominal(): int
    {
        return (int) ($this->harga ?? self::HARGA_BAWAAN);
    }

    public function hargaAsliFormatted(): string
    {
        return self::formatRupiah($this->hargaAsliNominal());
    }

    public function diskonTipe(): ?string
    {
        return in_array($this->diskon_tipe, ['nominal', 'persen'], true) ? $this->diskon_tipe : null;
    }

    public function diskonNilai(): int
    {
        return max(0, (int) ($this->diskon_nilai ?? 0));
    }

    public function potonganDiskonNominal(): int
    {
        $hargaAsli = $this->hargaAsliNominal();
        $tipe = $this->diskonTipe();
        $nilai = $this->diskonNilai();

        if ($hargaAsli <= 0 || $tipe === null || $nilai <= 0) {
            return 0;
        }

        if ($tipe === 'persen') {
            return min($hargaAsli, intdiv($hargaAsli * min(100, $nilai), 100));
        }

        return min($hargaAsli, $nilai);
    }

    public function adaDiskon(): bool
    {
        return $this->potonganDiskonNominal() > 0;
    }

    public function persenDiskon(): int
    {
        $hargaAsli = $this->hargaAsliNominal();
        if ($hargaAsli <= 0 || ! $this->adaDiskon()) {
            return 0;
        }

        return (int) round(($this->potonganDiskonNominal() / $hargaAsli) * 100);
    }

    public function labelBadgeDiskon(): ?string
    {
        if (! $this->adaDiskon()) {
            return null;
        }

        if ($this->diskonTipe() === 'persen') {
            return 'Diskon ' . min(100, $this->diskonNilai()) . '%';
        }

        return 'Hemat ' . self::formatRupiah($this->potonganDiskonNominal());
    }

    public function hargaNominal(): int
    {
        return max(0, $this->hargaAsliNominal() - $this->potonganDiskonNominal());
    }

    public function hargaFormatted(): string
    {
        return self::formatRupiah($this->hargaNominal());
    }

    public function hargaTerimaBeresFormatted(): string
    {
        return self::formatRupiah($this->hargaNominal() + PengaturanSesiTemu::biayaTerimaBeres());
    }

    public static function formatRupiah(int $nominal): string
    {
        return 'Rp ' . number_format($nominal, 0, ',', '.');
    }

    /**
     * Ringkasan desain tipografi, nuansa, dan dukungan Mode Tanpa Foto (TF) per tema.
     *
     * @return array{
     *     font_label: string,
     *     deskripsi: string,
     *     dukungan_tf: bool,
     *     warna_aksen: string
     * }
     */
    public function infoDesain(): array
    {
        $katalog = [
            'classic-floral' => [
                'font_label' => 'Cormorant Garamond + Great Vibes',
                'deskripsi' => 'Taman istana Eropa klasik dengan gerbang marmer, wisteria ungu pastel, mawar blush, hydrangea biru lembut, dan aksen kaligrafi.',
                'dukungan_tf' => true,
                'warna_aksen' => '#3D5242',
            ],
            'editorial-monokrom' => [
                'font_label' => 'Gilda Display + Inter Editorial',
                'deskripsi' => 'Tata letak majalah editorial modern minimalis dengan tipografi high-fashion dan grid bersih.',
                'dukungan_tf' => true,
                'warna_aksen' => '#18181B',
            ],
            'korean-minimalist' => [
                'font_label' => 'Cormorant Garamond + Plus Jakarta Sans',
                'deskripsi' => 'Undangan modern bergaya studio wedding Seoul dengan latar milk cream, cahaya pagi lembut, kalender mini, dan tipografi tipis yang bersih.',
                'dukungan_tf' => true,
                'warna_aksen' => '#7D6E68',
            ],
            'noir-elegance' => [
                'font_label' => 'Cinzel Royal + Cormorant Garamond',
                'deskripsi' => 'Nuansa ballroom malam gelap eksklusif berpadu kilau emas sampanye dan monogram mewah.',
                'dukungan_tf' => true,
                'warna_aksen' => '#D4AF37',
            ],
            'ivory-elegance' => [
                'font_label' => 'Playfair Display + Great Vibes',
                'deskripsi' => 'Kemewahan klasik bernuansa ivory mutiara dengan bingkai lengkung katedral dan aksen perunggu.',
                'dukungan_tf' => true,
                'warna_aksen' => '#9E7B4F',
            ],
            'burgundy-elegance' => [
                'font_label' => 'Cormorant Garamond + Great Vibes',
                'deskripsi' => 'Kemewahan beludru merah anggur tua berpadu emas sampanye, lencana mahkota, dan sutra gading hangat.',
                'dukungan_tf' => true,
                'warna_aksen' => '#7A2136',
            ],
            'midnight-elegance' => [
                'font_label' => 'Playfair Display + Great Vibes',
                'deskripsi' => 'Kemewahan ballroom biru malam midnight navy berpadu kilau perak platinum, cahaya bintang, dan aksen sampanye.',
                'dukungan_tf' => true,
                'warna_aksen' => '#1B3463',
            ],
            'emerald-elegance' => [
                'font_label' => 'Cormorant Garamond + Great Vibes',
                'deskripsi' => 'Kemewahan konservatori hijau zamrud beludru berpadu kilau emas sampanye, bingkai oktagon zamrud, dan anggrek putih.',
                'dukungan_tf' => true,
                'warna_aksen' => '#0F352A',
            ],
            'pearl-elegance' => [
                'font_label' => 'Marcellus + Parisienne',
                'deskripsi' => 'Kemewahan modern bernuansa marmer putih mutiara, perak platinum, butiran mutiara berkilau, dan aksen slate editorial.',
                'dukungan_tf' => true,
                'warna_aksen' => '#2D3646',
            ],
            'enchanted-floral' => [
                'font_label' => 'Cormorant Garamond + Great Vibes Motion',
                'deskripsi' => 'Taman konservatori berkabut celadon dengan paviliun kaca, angsa di danau, merak biru, dan bunga hibiscus merah muda.',
                'dukungan_tf' => true,
                'warna_aksen' => '#C95A82',
            ],
            'rose-floral' => [
                'font_label' => 'Cormorant Garamond + Great Vibes Motion',
                'deskripsi' => 'Istana mawar bergaya dongeng bernuansa dusty rose & blush pink dengan taman peony rimbun, bingkai emas bertakik, dan kupu-kupu.',
                'dukungan_tf' => true,
                'warna_aksen' => '#B84A6D',
            ],
            'azure-floral' => [
                'font_label' => 'Cormorant Infant + Pinyon Script Motion',
                'deskripsi' => 'Kastil dongeng bernuansa ungu periwinkle & twilight lavender dengan sakura blush, hydrangea biru-ungu, lengkung gotik perak, dan merak kembar.',
                'dukungan_tf' => true,
                'warna_aksen' => '#7365A3',
            ],
            'sapphire-floral' => [
                'font_label' => 'Playfair Display + Alex Brush Motion',
                'deskripsi' => 'Alun-alun air mancur klasik Eropa bergaya Toile de Jouy biru porselen dengan mawar biru safir, mawar gading, lengkung barok perak, dan merak.',
                'dukungan_tf' => true,
                'warna_aksen' => '#3A6799',
            ],
            'vintage-floral' => [
                'font_label' => 'Libre Baskerville + Allura Motion',
                'deskripsi' => 'Konservatori rumah kaca Victoria bergaya ukiran sepia klasik dengan peoni dusty mauve, poppy aprikot, anggrek putih, dedaunan zaitun, dan kupu-kupu.',
                'dukungan_tf' => true,
                'warna_aksen' => '#C67342',
            ],
            'golden-floral' => [
                'font_label' => 'Playfair Display + Sunlit Gold Motion',
                'deskripsi' => 'Taman istana pegunungan Eropa bermandikan cahaya mentari pagi dengan mawar kuning lembut, sulur zamrud, bingkai oval emas, dan aksen merak champagne.',
                'dukungan_tf' => true,
                'warna_aksen' => '#D4A843',
            ],
            'ruby-floral' => [
                'font_label' => 'Playfair Display + Glamour Burgundy Motion',
                'deskripsi' => 'Taman air mancur lengkung marmer putih berhiaskan anggrek merah muda, mawar merah ruby, aksen beludru burgundy, bingkai oval champagne, dan ornamen merak emas.',
                'dukungan_tf' => true,
                'warna_aksen' => '#8B1E3B',
            ],
            'blossom-floral' => [
                'font_label' => 'Playfair Display + Secret Garden Motion',
                'deskripsi' => 'Taman rahasia gerbang pintu kaca putih bermandikan cahaya pagi dengan pilar marmer spiral, mawar putih, lili, peony pastel blush, air mancur batu, dan kupu-kupu pastel.',
                'dukungan_tf' => true,
                'warna_aksen' => '#C97A8F',
            ],
            'lavender-floral' => [
                'font_label' => 'Playfair Display + Wisteria Dreams Motion',
                'deskripsi' => 'Taman air mancur lengkung marmer putih bermandikan cahaya krem pagi dengan juntaian wisteria ungu pastel, anggrek plum, mawar lavender, dan kupu-kupu lilac.',
                'dukungan_tf' => true,
                'warna_aksen' => '#8A4E99',
            ],
            'palembang-ampera' => [
                'font_label' => 'Playfair Display + Songket Palembang Motion',
                'deskripsi' => 'Keagungan adat Palembang dengan Rumah Limas, siluet Jembatan Ampera, rumbai tumpal Songket emas, peony marun, bingkai oval emas, dan nuansa gading hangat.',
                'dukungan_tf' => true,
                'warna_aksen' => '#8B1D2C',
            ],
            'dayak-borneo' => [
                'font_label' => 'Playfair Display + Rumah Betang Borneo Motion',
                'deskripsi' => 'Keagungan adat Dayak Kalimantan dengan Rumah Betang, perisai Talawang hitam-emas, ukiran Kalalawit, bulu Enggang, bunga tropis Borneo, dan nuansa gading berkabut.',
                'dukungan_tf' => true,
                'warna_aksen' => '#9E2A2B',
            ],
            'jawa-kedaton' => [
                'font_label' => 'Berkshire Swash + Marcellus',
                'deskripsi' => 'Keagungan keraton Jawa dalam balutan krem keemasan, dengan joglo, wayang kulit, dan batik Kawung yang elegan.',
                'dukungan_tf' => true,
                'warna_aksen' => '#BFA15F',
            ],
            'jawa-emerald' => [
                'font_label' => 'Pinyon Script + Cormorant Infant',
                'deskripsi' => 'Kemewahan adat Jawa hijau zamrud dengan gerbang ukiran emas dan siluet wayang Arjuna, tenang sekaligus berwibawa.',
                'dukungan_tf' => true,
                'warna_aksen' => '#0C2B22',
            ],
            'jawa-maroon' => [
                'font_label' => 'Pinyon Script + Cormorant Infant',
                'deskripsi' => 'Pendopo Joglo beratap marun berpadu bunga mawar dan ornamen emas, hangat, anggun, dan penuh makna.',
                'dukungan_tf' => true,
                'warna_aksen' => '#4A1120',
            ],
            'jawa-pusaka' => [
                'font_label' => 'Pinyon Script + Cormorant Infant',
                'deskripsi' => 'Sketsa pegunungan Jawa dan pendopo Joglo monokrom berpadu wayang kulit, gunungan emas, dan bingkai oval pusaka yang khidmat.',
                'dukungan_tf' => true,
                'warna_aksen' => '#18181B',
            ],
            'jawa-nila' => [
                'font_label' => 'Pinyon Script + Cormorant Infant',
                'deskripsi' => 'Gerbang gebyok biru nila yang membuka lanskap Joglo porselen bergaya Toile de Jouy, palem merah muda, dan bingkai keraton yang anggun.',
                'dukungan_tf' => true,
                'warna_aksen' => '#2A415E',
            ],
            'jawa-tentrem' => [
                'font_label' => 'Libre Baskerville + Allura',
                'deskripsi' => 'Sketsa pegunungan dan pendopo Joglo bergaya Toile de Jouy sepia-gading berpadu flora botani crimson, bingkai kartus bertakik, dan nuansa hutan Jawa yang teduh.',
                'dukungan_tf' => true,
                'warna_aksen' => '#7A1D26',
            ],
            'adat-betawi' => [
                'font_label' => 'Berkshire Swash + Marcellus',
                'deskripsi' => 'Kemeriahan adat Betawi Jakarta dengan Rumah Kebaya, ukiran Gigi Balang, dan warna-warna ceria yang hangat.',
                'dukungan_tf' => true,
                'warna_aksen' => '#8F3B19',
            ],
            'sunda-kancana' => [
                'font_label' => 'Berkshire Swash + Marcellus',
                'deskripsi' => 'Pesona adat Sunda priangan dengan mahkota siger emas, motif Julang Ngapak, dan rumah panggung khas Parahyangan.',
                'dukungan_tf' => true,
                'warna_aksen' => '#8B2635',
            ],
            'bali-dewata' => [
                'font_label' => 'Cinzel + Italianno',
                'deskripsi' => 'Keagungan adat Bali dengan gerbang Candi Bentar, Pura Meru bertingkat, penjor prada emas, dan anggrek ungu bernuansa plum-lilac yang sakral.',
                'dukungan_tf' => true,
                'warna_aksen' => '#5C3450',
            ],
            'melayu-serumpun' => [
                'font_label' => 'Playfair Display + Alex Brush',
                'deskripsi' => 'Keanggunan adat Melayu Riau dengan Rumah Selaso Jatuh Kembar beratap Selembayung emas, tenun Songket Pucuk Rebung, lengkung balai gading, dan semarak bunga tropis Nusantara.',
                'dukungan_tf' => true,
                'warna_aksen' => '#6E1F14',
            ],
            'islami-syari' => [
                'font_label' => 'Amiri Kaligrafi + Cormorant',
                'deskripsi' => 'Desain santun bernuansa hijau zamrud dan lengkung mihrab, ramah mode privasi tanpa foto.',
                'dukungan_tf' => true,
                'warna_aksen' => '#184D47',
            ],
            'islamic-heavenly' => [
                'font_label' => 'Amiri + Gilda Display Motion',
                'deskripsi' => 'Nuansa malam safir surgawi berhias bintang berkilau, lengkung bulan sabit, dan arabesque.',
                'dukungan_tf' => true,
                'warna_aksen' => '#D9B664',
            ],
        ];

        return $katalog[$this->slug] ?? [
            'font_label' => 'Cormorant Garamond + Poppins',
            'deskripsi' => 'Animasi sampul interaktif, pilihan font custom, musik latar, RSVP, dan mode tanpa foto.',
            'dukungan_tf' => true,
            'warna_aksen' => '#4B6358',
        ];
    }

    public function urlGambarPratinjau(): ?string
    {
        return MediaPublik::url($this->gambar_pratinjau);
    }

    /**
     * Daftar kurasi lagu latar populer bawaan platform yang disesuaikan per karakter tema.
     *
     * @return list<array{judul: string, artis: string, path_file: string, kategori: string, urutan: int}>
     */
    public static function katalogMusikBawaan(): array
    {
        return [
            [
                'judul' => 'Penjaga Hati',
                'artis' => 'Nadhif Basalamah',
                'path_file' => 'musik/penjaga-hati.mp3',
                'kategori' => 'Pop Romantis & Floral',
                'urutan' => 1,
            ],
            [
                'judul' => 'A Thousand Years',
                'artis' => 'Christina Perri',
                'path_file' => 'musik/a-thousand-years.mp3',
                'kategori' => 'Botanical & Garden',
                'urutan' => 2,
            ],
            [
                'judul' => 'Until I Found You',
                'artis' => 'Stephen Sanchez',
                'path_file' => 'musik/until-i-found-you.mp3',
                'kategori' => 'Modern & Editorial',
                'urutan' => 3,
            ],
            [
                'judul' => "Can't Help Falling in Love (Grand Piano)",
                'artis' => 'Romantic Ballroom Cover',
                'path_file' => 'musik/cant-help-falling-in-love.mp3',
                'kategori' => 'Elegan & Gala',
                'urutan' => 4,
            ],
            [
                'judul' => 'Beautiful in White',
                'artis' => 'Shane Filan',
                'path_file' => 'musik/beautiful-in-white.mp3',
                'kategori' => 'Klasik & Royal',
                'urutan' => 5,
            ],
            [
                'judul' => 'Lagu Pernikahan Kita',
                'artis' => 'Arsy Widianto & Tiara Andini',
                'path_file' => 'musik/lagu-pernikahan-kita.mp3',
                'kategori' => 'Pop Romantis Indonesia',
                'urutan' => 6,
            ],
            [
                'judul' => 'Sinarengan',
                'artis' => 'Denny Caknan feat. Bella Bonita',
                'path_file' => 'musik/sinarengan-denny-caknan.mp3',
                'kategori' => 'Adat Jawa Modern',
                'urutan' => 7,
            ],
            [
                'judul' => 'Cundamani (Keroncong)',
                'artis' => 'Denny Caknan',
                'path_file' => 'musik/cundamani-keroncong.mp3',
                'kategori' => 'Adat Jawa Modern',
                'urutan' => 8,
            ],
            [
                'judul' => 'Widodari (Wedding Instrumental)',
                'artis' => 'Denny Caknan',
                'path_file' => 'musik/widodari-wedding-instrumental.mp3',
                'kategori' => 'Adat Jawa Modern',
                'urutan' => 9,
            ],
            [
                'judul' => 'Sampe Tuwek',
                'artis' => 'Denny Caknan',
                'path_file' => 'musik/sampe-tuwek-denny-caknan.mp3',
                'kategori' => 'Adat Jawa Modern',
                'urutan' => 10,
            ],
            [
                'judul' => 'Puspita Kang Manis Ayu',
                'artis' => 'Adat Jawa Romantis',
                'path_file' => 'musik/puspita-kang-manis-ayu.mp3',
                'kategori' => 'Adat Jawa Modern',
                'urutan' => 11,
            ],
            [
                'judul' => 'Pujaningsih',
                'artis' => 'Niken Salindry',
                'path_file' => 'musik/niken-salindry-pujaningsih.mp3',
                'kategori' => 'Adat Jawa Klasik',
                'urutan' => 12,
            ],
            [
                'judul' => 'Gending Temanten Kebo Giro',
                'artis' => 'Karawitan Adat Jawa',
                'path_file' => 'musik/gamelan-lembut.mp3',
                'kategori' => 'Adat Jawa Klasik',
                'urutan' => 13,
            ],
            [
                'judul' => 'Degung Sabilulungan',
                'artis' => 'Kacapi Suling Priangan',
                'path_file' => 'musik/degung-sabilulungan.mp3',
                'kategori' => 'Adat Sunda',
                'urutan' => 14,
            ],
            [
                'judul' => 'Sacred of Instrument (Musik Bali)',
                'artis' => 'Instrumental Adat Bali',
                'path_file' => 'musik/sacred-of-instrument-bali.mp3',
                'kategori' => 'Adat Bali',
                'urutan' => 15,
            ],
            [
                'judul' => 'Zapin Melayu (Instrumental)',
                'artis' => 'Pakngah feat. Mohd Fauzi',
                'path_file' => 'musik/zapin-melayu-instrumental.mp3',
                'kategori' => 'Adat Melayu',
                'urutan' => 16,
            ],
            [
                'judul' => 'Pagar Pengantin (Adat Palembang)',
                'artis' => 'Instrumental Adat Palembang',
                'path_file' => 'musik/palembang-pagar-pengantin.mp3',
                'kategori' => 'Adat Palembang',
                'urutan' => 17,
            ],
            [
                'judul' => 'Tabayang (Adat Dayak)',
                'artis' => 'Purnawandi Wawan',
                'path_file' => 'musik/purnawandi-wawan-tabayang.mp3',
                'kategori' => 'Adat Dayak',
                'urutan' => 18,
            ],
            [
                'judul' => 'Instrumen Adat Betawi',
                'artis' => 'Instrumental Tradisional Betawi',
                'path_file' => 'musik/betawi-kembang-instrumental.mp3',
                'kategori' => 'Adat Betawi',
                'urutan' => 19,
            ],
            [
                'judul' => 'Barakallahu Lakuma',
                'artis' => 'Maher Zain',
                'path_file' => 'musik/barakallahu-lakuma.mp3',
                'kategori' => 'Islami & Walimah',
                'urutan' => 20,
            ],
            [
                'judul' => "Rahmatun Lil'Alameen",
                'artis' => 'Maher Zain',
                'path_file' => 'musik/rahmatun-lil-alameen.mp3',
                'kategori' => 'Islami & Syahdu',
                'urutan' => 21,
            ],
            [
                'judul' => 'Sapphire Islamic (Oud & Ney Instrumental)',
                'artis' => 'Instrumental Timur Tengah',
                'path_file' => 'musik/islamic-heavenly-instrumental.mp3',
                'kategori' => 'Islami & Syahdu',
                'urutan' => 22,
            ],
            [
                'judul' => 'Wedding Nasheed',
                'artis' => 'Muhammad Al Muqit',
                'path_file' => 'musik/wedding-nasheed-muhammad-al-muqit.mp3',
                'kategori' => 'Islami & Walimah',
                'urutan' => 23,
            ],
        ];
    }

    /**
     * Lagu latar bawaan yang paling selaras untuk masing-masing slug tema.
     */
    public static function musikBawaanUntukSlug(?string $slug): string
    {
        return match ($slug) {
            'classic-floral' => 'musik/penjaga-hati.mp3',
            'enchanted-floral' => 'musik/a-thousand-years.mp3',
            'rose-floral' => 'musik/beautiful-in-white.mp3',
            'azure-floral' => 'musik/a-thousand-years.mp3',
            'sapphire-floral' => 'musik/cant-help-falling-in-love.mp3',
            'vintage-floral' => 'musik/until-i-found-you.mp3',
            'golden-floral' => 'musik/beautiful-in-white.mp3',
            'ruby-floral' => 'musik/a-thousand-years.mp3',
            'blossom-floral' => 'musik/beautiful-in-white.mp3',
            'lavender-floral' => 'musik/a-thousand-years.mp3',
            'editorial-monokrom' => 'musik/until-i-found-you.mp3',
            'korean-minimalist' => 'musik/penjaga-hati.mp3',
            'noir-elegance' => 'musik/cant-help-falling-in-love.mp3',
            'ivory-elegance' => 'musik/beautiful-in-white.mp3',
            'burgundy-elegance' => 'musik/a-thousand-years.mp3',
            'midnight-elegance' => 'musik/cant-help-falling-in-love.mp3',
            'emerald-elegance' => 'musik/beautiful-in-white.mp3',
            'pearl-elegance' => 'musik/until-i-found-you.mp3',
            'jawa-kedaton' => 'musik/gamelan-lembut.mp3',
            'jawa-emerald' => 'musik/widodari-wedding-instrumental.mp3',
            'jawa-maroon' => 'musik/cundamani-keroncong.mp3',
            'jawa-pusaka' => 'musik/sinarengan-denny-caknan.mp3',
            'jawa-nila' => 'musik/puspita-kang-manis-ayu.mp3',
            'jawa-tentrem' => 'musik/niken-salindry-pujaningsih.mp3',
            'adat-betawi' => 'musik/betawi-kembang-instrumental.mp3',
            'sunda-kancana' => 'musik/degung-sabilulungan.mp3',
            'bali-dewata' => 'musik/sacred-of-instrument-bali.mp3',
            'melayu-serumpun' => 'musik/zapin-melayu-instrumental.mp3',
            'palembang-ampera' => 'musik/palembang-pagar-pengantin.mp3',
            'dayak-borneo' => 'musik/purnawandi-wawan-tabayang.mp3',
            'islami-syari' => 'musik/wedding-nasheed-muhammad-al-muqit.mp3',
            'islamic-heavenly' => 'musik/islamic-heavenly-instrumental.mp3',
            default => 'musik/penjaga-hati.mp3',
        };
    }

    /**
     * Warna chrome browser HP (address bar Chrome/Android, status bar & overscroll Safari iOS)
     * agar menyatu dengan palet masing-masing tema undangan.
     */
    public static function warnaBrowserUntukSlug(?string $slug): string
    {
        return match ($slug) {
            'jawa-nila' => '#1D2F47',
            'jawa-tentrem' => '#1D2919',
            'jawa-pusaka' => '#141416',
            'jawa-maroon' => '#4A1120',
            'jawa-emerald' => '#0C2B22',
            'jawa-kedaton', 'adat-jawa' => '#2B180F',
            'adat-betawi' => '#762D12',
            'sunda-kancana', 'sunda-heritage' => '#4A1717',
            'bali-dewata' => '#2B1526',
            'melayu-serumpun' => '#54160D',
            'palembang-ampera' => '#FAF4E8',
            'dayak-borneo' => '#1D1713',
            'islami-syari' => '#0E3A36',
            'islamic-heavenly' => '#091322',
            'noir-elegance' => '#0B0B0F',
            'ivory-elegance' => '#FBF8F3',
            'burgundy-elegance' => '#260910',
            'midnight-elegance' => '#0A1428',
            'emerald-elegance' => '#0B2A22',
            'pearl-elegance' => '#F7F9FC',
            'classic-floral' => '#2C3D31',
            'enchanted-floral' => '#1D3B37',
            'rose-floral' => '#431D2C',
            'azure-floral' => '#352F5C',
            'sapphire-floral' => '#1E3752',
            'vintage-floral' => '#4E372A',
            'golden-floral' => '#F3DF9F',
            'ruby-floral' => '#5C1124',
            'blossom-floral' => '#FAF6F0',
            'lavender-floral' => '#FAF5FC',
            'editorial-monokrom' => '#141418',
            'korean-minimalist' => '#FDFBF7',
            default => '#1D2F47',
        };
    }

    /**
     * Menentukan apakah warna browser tema tergolong gelap untuk status bar iOS.
     */
    public static function statusBarBrowserGelap(?string $slug): bool
    {
        return ! in_array($slug, ['ivory-elegance', 'pearl-elegance', 'korean-minimalist', 'golden-floral', 'blossom-floral', 'lavender-floral', 'palembang-ampera'], true);
    }

    /**
     * Token visual palet poster sampul bergaya triple-phone yang tersinkronisasi dengan tema undangan.
     *
     * @return array{
     *     latar_css: string,
     *     lantai_hex: string,
     *     layar_kiri_bg: string,
     *     layar_kiri_teks: string,
     *     kotak_countdown_bg: string,
     *     kotak_countdown_teks: string,
     *     tombol_kiri_bg: string,
     *     tombol_kiri_teks: string,
     *     kartu_arch_bg: string,
     *     kartu_arch_teks: string,
     *     tengah_scrim: string,
     *     tengah_teks: string,
     *     tengah_aksen: string,
     *     kanan_bg: string,
     *     kanan_teks: string,
     *     tanggal_pendek: string,
     *     tagline: string,
     *     gelap: bool,
     *     editorial: bool,
     *     islami: bool
     * }
     */
    public function infoPoster(): array
    {
        $palet = [
            'classic-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #59725F 0%, #374B3C 54%, #1E2C22 100%)',
                'lantai_hex' => '#F3F0E8',
                'layar_kiri_bg' => 'linear-gradient(180deg, #465D4C 0%, #2B3B2F 100%)',
                'layar_kiri_teks' => '#FAF8F4',
                'kotak_countdown_bg' => '#FAF8F4',
                'kotak_countdown_teks' => '#2C3D31',
                'tombol_kiri_bg' => '#FAF8F4',
                'tombol_kiri_teks' => '#2C3D31',
                'kartu_arch_bg' => '#FAF8F4',
                'kartu_arch_teks' => '#233027',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(250,248,244,0.92) 30%, rgba(250,248,244,0.48) 74%, rgba(250,248,244,0.02) 100%)',
                'tengah_teks' => '#233027',
                'tengah_aksen' => '#A95F73',
                'kanan_bg' => '#FAF8F4',
                'kanan_teks' => '#233027',
                'tanggal_pendek' => '24 · 10 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'editorial-monokrom' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #3A3D45 0%, #22242A 54%, #111114 100%)',
                'lantai_hex' => '#F2EFE9',
                'layar_kiri_bg' => 'linear-gradient(180deg, #18181B 0%, #09090B 100%)',
                'layar_kiri_teks' => '#FAF9F6',
                'kotak_countdown_bg' => '#0D0D10',
                'kotak_countdown_teks' => '#FAF9F6',
                'tombol_kiri_bg' => '#FAF9F6',
                'tombol_kiri_teks' => '#18181B',
                'kartu_arch_bg' => '#FFFFFF',
                'kartu_arch_teks' => '#18181B',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(12,12,15,0.82) 0%, rgba(12,12,15,0.32) 38%, rgba(10,10,13,0.92) 100%)',
                'tengah_teks' => '#FAF9F6',
                'tengah_aksen' => '#E4E4E7',
                'kanan_bg' => '#FAF9F6',
                'kanan_teks' => '#18181B',
                'tanggal_pendek' => '07 · 11 · 26',
                'tagline' => 'The Wedding Edition',
                'gelap' => true,
                'editorial' => true,
                'islami' => false,
            ],
            'korean-minimalist' => [
                'latar_css' => 'radial-gradient(circle at 50% 40%, #8C7C73 0%, #63554E 54%, #3D332E 100%)',
                'lantai_hex' => '#F6F1EA',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #FDFBF7 55%, #F5EFE7 100%)',
                'layar_kiri_teks' => '#2C2624',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#2C2624',
                'tombol_kiri_bg' => '#2C2624',
                'tombol_kiri_teks' => '#FDFBF7',
                'kartu_arch_bg' => '#FFFFFF',
                'kartu_arch_teks' => '#2C2624',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(253,251,247,0.90) 30%, rgba(246,241,234,0.46) 74%, rgba(246,241,234,0.04) 100%)',
                'tengah_teks' => '#2C2624',
                'tengah_aksen' => '#8A7870',
                'kanan_bg' => '#FDFBF7',
                'kanan_teks' => '#2C2624',
                'tanggal_pendek' => '20 · 03 · 27',
                'tagline' => 'Seoul Studio Lookbook',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'noir-elegance' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #322E3D 0%, #16151E 54%, #09090D 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #16151B 0%, #0B0B0F 100%)',
                'layar_kiri_teks' => '#F5EFE6',
                'kotak_countdown_bg' => '#222029',
                'kotak_countdown_teks' => '#F3E5AB',
                'tombol_kiri_bg' => '#D4AF37',
                'tombol_kiri_teks' => '#0D0D10',
                'kartu_arch_bg' => '#1B1A22',
                'kartu_arch_teks' => '#F5EFE6',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(11,11,15,0.84) 32%, rgba(11,11,15,0.42) 76%, rgba(11,11,15,0.02) 100%)',
                'tengah_teks' => '#FAF2DB',
                'tengah_aksen' => '#D4AF37',
                'kanan_bg' => '#121217',
                'kanan_teks' => '#F5EFE6',
                'tanggal_pendek' => '08 · 11 · 26',
                'tagline' => 'The Grand Celebration',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'ivory-elegance' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #8C7151 0%, #634D34 54%, #3B2E25 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #7B603F 0%, #58432B 100%)',
                'layar_kiri_teks' => '#FAF6EE',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#3B2E25',
                'tombol_kiri_bg' => '#FFFFFF',
                'tombol_kiri_teks' => '#58432B',
                'kartu_arch_bg' => '#FFFFFF',
                'kartu_arch_teks' => '#3B2E25',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(251,248,243,0.90) 30%, rgba(251,248,243,0.45) 75%, rgba(251,248,243,0.02) 100%)',
                'tengah_teks' => '#3B2E25',
                'tengah_aksen' => '#9E7B4F',
                'kanan_bg' => '#FBF8F3',
                'kanan_teks' => '#3B2E25',
                'tanggal_pendek' => '15 · 11 · 26',
                'tagline' => 'The Royal Wedding',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'burgundy-elegance' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #6A1B2E 0%, #3E0F1B 54%, #1D070C 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #4A1220 0%, #260910 100%)',
                'layar_kiri_teks' => '#FBF6F0',
                'kotak_countdown_bg' => '#3E101C',
                'kotak_countdown_teks' => '#F5E6C4',
                'tombol_kiri_bg' => '#E6C88C',
                'tombol_kiri_teks' => '#260910',
                'kartu_arch_bg' => '#350D17',
                'kartu_arch_teks' => '#FBF6F0',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(38,9,16,0.84) 32%, rgba(38,9,16,0.42) 76%, rgba(38,9,16,0.02) 100%)',
                'tengah_teks' => '#FBF6F0',
                'tengah_aksen' => '#E6C88C',
                'kanan_bg' => '#260910',
                'kanan_teks' => '#FBF6F0',
                'tanggal_pendek' => '12 · 12 · 26',
                'tagline' => 'The Velvet Gala',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'midnight-elegance' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #1D3563 0%, #0E1D3A 54%, #060D1C 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #132445 0%, #060D1C 100%)',
                'layar_kiri_teks' => '#F2F6FC',
                'kotak_countdown_bg' => '#101F3C',
                'kotak_countdown_teks' => '#DCE6F5',
                'tombol_kiri_bg' => '#DCE6F5',
                'tombol_kiri_teks' => '#060D1C',
                'kartu_arch_bg' => '#0E1C36',
                'kartu_arch_teks' => '#F2F6FC',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(6,13,28,0.84) 32%, rgba(6,13,28,0.42) 76%, rgba(6,13,28,0.02) 100%)',
                'tengah_teks' => '#F2F6FC',
                'tengah_aksen' => '#DCE6F5',
                'kanan_bg' => '#0A1428',
                'kanan_teks' => '#F2F6FC',
                'tanggal_pendek' => '20 · 02 · 27',
                'tagline' => 'The Starlight Gala',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'emerald-elegance' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #1B5242 0%, #0E3127 54%, #061813 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #133F33 0%, #071D17 100%)',
                'layar_kiri_teks' => '#F6F8F5',
                'kotak_countdown_bg' => '#103429',
                'kotak_countdown_teks' => '#F4E4BC',
                'tombol_kiri_bg' => '#E5C98B',
                'tombol_kiri_teks' => '#071D17',
                'kartu_arch_bg' => '#0E3127',
                'kartu_arch_teks' => '#F6F8F5',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(7,29,23,0.84) 32%, rgba(7,29,23,0.42) 76%, rgba(7,29,23,0.02) 100%)',
                'tengah_teks' => '#F6F8F5',
                'tengah_aksen' => '#E5C98B',
                'kanan_bg' => '#0B2A22',
                'kanan_teks' => '#F6F8F5',
                'tanggal_pendek' => '27 · 02 · 27',
                'tagline' => 'The Emerald Conservatory',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'pearl-elegance' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #525E70 0%, #2D3646 54%, #161B24 100%)',
                'lantai_hex' => '#EEF2F7',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #EEF2F7 100%)',
                'layar_kiri_teks' => '#1E2530',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#1E2530',
                'tombol_kiri_bg' => '#1E2530',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#FFFFFF',
                'kartu_arch_teks' => '#1E2530',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,255,255,0.92) 30%, rgba(244,247,251,0.48) 75%, rgba(244,247,251,0.04) 100%)',
                'tengah_teks' => '#1E2530',
                'tengah_aksen' => '#556173',
                'kanan_bg' => '#F7F9FC',
                'kanan_teks' => '#1E2530',
                'tanggal_pendek' => '06 · 03 · 27',
                'tagline' => 'The Pearl Atelier',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'enchanted-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #34605A 0%, #1F413D 54%, #122826 100%)',
                'lantai_hex' => '#EFF5F2',
                'layar_kiri_bg' => 'linear-gradient(180deg, #E8F2EE 0%, #F6FAF8 100%)',
                'layar_kiri_teks' => '#1D3834',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#1D3834',
                'tombol_kiri_bg' => '#C95A82',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#F7FBF9',
                'kartu_arch_teks' => '#1D3834',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(246,250,248,0.88) 28%, rgba(246,250,248,0.42) 68%, rgba(246,250,248,0.05) 100%)',
                'tengah_teks' => '#1D3834',
                'tengah_aksen' => '#C95A82',
                'kanan_bg' => '#E5F0EC',
                'kanan_teks' => '#1D3834',
                'tanggal_pendek' => '11 · 12 · 26',
                'tagline' => 'Enchanted Floral',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'rose-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #75394F 0%, #4E2233 54%, #2B101B 100%)',
                'lantai_hex' => '#FBF3F5',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FBF3F5 0%, #F4E4EA 100%)',
                'layar_kiri_teks' => '#431D2C',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#431D2C',
                'tombol_kiri_bg' => '#B84A6D',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#FBF3F5',
                'kartu_arch_teks' => '#431D2C',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(251,243,245,0.88) 28%, rgba(251,243,245,0.42) 68%, rgba(251,243,245,0.05) 100%)',
                'tengah_teks' => '#431D2C',
                'tengah_aksen' => '#B84A6D',
                'kanan_bg' => '#F6E8ED',
                'kanan_teks' => '#431D2C',
                'tanggal_pendek' => '16 · 01 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'azure-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #675C96 0%, #443C72 54%, #241F42 100%)',
                'lantai_hex' => '#F8F6FB',
                'layar_kiri_bg' => 'linear-gradient(180deg, #F8F6FB 0%, #ECE7F6 100%)',
                'layar_kiri_teks' => '#352F5C',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#352F5C',
                'tombol_kiri_bg' => '#7365A3',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#F8F6FB',
                'kartu_arch_teks' => '#352F5C',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(248,246,251,0.88) 28%, rgba(248,246,251,0.42) 68%, rgba(248,246,251,0.05) 100%)',
                'tengah_teks' => '#352F5C',
                'tengah_aksen' => '#7365A3',
                'kanan_bg' => '#EFEAF7',
                'kanan_teks' => '#352F5C',
                'tanggal_pendek' => '24 · 01 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'sapphire-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #487099 0%, #274666 54%, #132436 100%)',
                'lantai_hex' => '#F6F9FB',
                'layar_kiri_bg' => 'linear-gradient(180deg, #F6F9FB 0%, #E7EFF5 100%)',
                'layar_kiri_teks' => '#1E3752',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#1E3752',
                'tombol_kiri_bg' => '#3A6799',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#F6F9FB',
                'kartu_arch_teks' => '#1E3752',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(246,249,251,0.88) 28%, rgba(246,249,251,0.42) 68%, rgba(246,249,251,0.05) 100%)',
                'tengah_teks' => '#1E3752',
                'tengah_aksen' => '#3A6799',
                'kanan_bg' => '#EBF2F7',
                'kanan_teks' => '#1E3752',
                'tanggal_pendek' => '07 · 02 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'vintage-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #8E6954 0%, #5B4031 54%, #312118 100%)',
                'lantai_hex' => '#FAF6F0',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FAF6F0 0%, #EFE5D8 100%)',
                'layar_kiri_teks' => '#4E372A',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#4E372A',
                'tombol_kiri_bg' => '#C67342',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#FAF6F0',
                'kartu_arch_teks' => '#4E372A',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(250,246,240,0.90) 28%, rgba(250,246,240,0.44) 68%, rgba(250,246,240,0.05) 100%)',
                'tengah_teks' => '#4E372A',
                'tengah_aksen' => '#C67342',
                'kanan_bg' => '#F3EAE0',
                'kanan_teks' => '#4E372A',
                'tanggal_pendek' => '21 · 02 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'golden-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #F7E8BA 0%, #EBD185 56%, #DEC06A 100%)',
                'lantai_hex' => '#FFFDF6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FFFDF6 0%, #F7E8BA 100%)',
                'layar_kiri_teks' => '#4E3912',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#4E3912',
                'tombol_kiri_bg' => '#C2922B',
                'tombol_kiri_teks' => '#FFFDF6',
                'kartu_arch_bg' => '#FFFDF6',
                'kartu_arch_teks' => '#4E3912',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,253,246,0.92) 28%, rgba(251,246,230,0.48) 68%, rgba(251,246,230,0.05) 100%)',
                'tengah_teks' => '#4E3912',
                'tengah_aksen' => '#C2922B',
                'kanan_bg' => '#FAF1D4',
                'kanan_teks' => '#4E3912',
                'tanggal_pendek' => '07 · 03 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'ruby-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #8B1E3B 0%, #5C1124 54%, #320712 100%)',
                'lantai_hex' => '#FCF6F8',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FFF9FB 0%, #F4DEE6 100%)',
                'layar_kiri_teks' => '#4A1221',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#4A1221',
                'tombol_kiri_bg' => '#8B1E3B',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#FFF9FB',
                'kartu_arch_teks' => '#4A1221',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,249,251,0.92) 28%, rgba(252,246,248,0.46) 68%, rgba(252,246,248,0.05) 100%)',
                'tengah_teks' => '#4A1221',
                'tengah_aksen' => '#8B1E3B',
                'kanan_bg' => '#F4DEE6',
                'kanan_teks' => '#4A1221',
                'tanggal_pendek' => '18 · 04 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'blossom-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #C6A998 0%, #9F8578 54%, #7A6358 100%)',
                'lantai_hex' => '#FAF6F0',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #F4ECE3 100%)',
                'layar_kiri_teks' => '#4A3F38',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#4A3F38',
                'tombol_kiri_bg' => '#C97A8F',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#FFFFFF',
                'kartu_arch_teks' => '#4A3F38',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,255,255,0.92) 28%, rgba(250,246,240,0.46) 68%, rgba(250,246,240,0.05) 100%)',
                'tengah_teks' => '#4A3F38',
                'tengah_aksen' => '#C97A8F',
                'kanan_bg' => '#F4ECE3',
                'kanan_teks' => '#4A3F38',
                'tanggal_pendek' => '25 · 04 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'lavender-floral' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #9B74A8 0%, #744985 54%, #4D2A5C 100%)',
                'lantai_hex' => '#FAF5FC',
                'layar_kiri_bg' => 'linear-gradient(180deg, #FDFBFE 0%, #F1E7F6 100%)',
                'layar_kiri_teks' => '#3B2046',
                'kotak_countdown_bg' => '#FFFFFF',
                'kotak_countdown_teks' => '#3B2046',
                'tombol_kiri_bg' => '#8A4E99',
                'tombol_kiri_teks' => '#FFFFFF',
                'kartu_arch_bg' => '#FFFFFF',
                'kartu_arch_teks' => '#3B2046',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,253,255,0.92) 28%, rgba(250,245,252,0.46) 68%, rgba(250,245,252,0.05) 100%)',
                'tengah_teks' => '#3B2046',
                'tengah_aksen' => '#8A4E99',
                'kanan_bg' => '#F1E7F6',
                'kanan_teks' => '#3B2046',
                'tanggal_pendek' => '02 · 05 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'palembang-ampera' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #821828 0%, #560E1A 54%, #2E050C 100%)',
                'lantai_hex' => '#F7EFE0',
                'layar_kiri_bg' => 'linear-gradient(180deg, #4A0B15 0%, #32060D 100%)',
                'layar_kiri_teks' => '#FFF8E8',
                'kotak_countdown_bg' => '#2A050B',
                'kotak_countdown_teks' => '#F8E3A0',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F8E3A0 0%, #DCA83E 100%)',
                'tombol_kiri_teks' => '#360710',
                'kartu_arch_bg' => '#FFFDF9',
                'kartu_arch_teks' => '#4A121C',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,253,248,0.92) 28%, rgba(250,244,232,0.46) 68%, rgba(250,244,232,0.05) 100%)',
                'tengah_teks' => '#4A121C',
                'tengah_aksen' => '#C89B3C',
                'kanan_bg' => '#4A0B15',
                'kanan_teks' => '#FFF8E8',
                'tanggal_pendek' => '09 · 05 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'dayak-borneo' => [
                'latar_css' => 'radial-gradient(circle at 50% 38%, #3A2C21 0%, #231A14 54%, #120E0B 100%)',
                'lantai_hex' => '#F6EFE2',
                'layar_kiri_bg' => 'linear-gradient(180deg, #1D1713 0%, #14100D 100%)',
                'layar_kiri_teks' => '#FBF5E8',
                'kotak_countdown_bg' => '#140F0C',
                'kotak_countdown_teks' => '#F5DE98',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F5DE98 0%, #D4A13B 100%)',
                'tombol_kiri_teks' => '#1F1711',
                'kartu_arch_bg' => '#FFFDF9',
                'kartu_arch_teks' => '#261C16',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(255,253,248,0.92) 28%, rgba(247,241,229,0.46) 68%, rgba(247,241,229,0.05) 100%)',
                'tengah_teks' => '#261C16',
                'tengah_aksen' => '#C69738',
                'kanan_bg' => '#1D1713',
                'kanan_teks' => '#FBF5E8',
                'tanggal_pendek' => '16 · 05 · 27',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'jawa-kedaton' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #7D5337 0%, #472A1C 52%, #1E110A 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #472A1C 0%, #2B180F 100%)',
                'layar_kiri_teks' => '#FFFAF5',
                'kotak_countdown_bg' => '#D7BB83',
                'kotak_countdown_teks' => '#2B180F',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #ECD298 0%, #C79F4B 100%)',
                'tombol_kiri_teks' => '#24130A',
                'kartu_arch_bg' => '#FFFAF5',
                'kartu_arch_teks' => '#2B180F',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(20,10,5,0.58) 0%, rgba(20,10,5,0.08) 20%, rgba(20,10,5,0.0) 44%, rgba(24,12,6,0.16) 56%, rgba(22,11,6,0.88) 76%, rgba(16,8,4,0.98) 100%)',
                'tengah_teks' => '#FFFBF4',
                'tengah_aksen' => '#E5C98B',
                'kanan_bg' => '#FFFAF5',
                'kanan_teks' => '#2B180F',
                'tanggal_pendek' => '28 · 12 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'jawa-emerald' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #2E5A4C 0%, #12362B 52%, #071914 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #0E3429 0%, #071D17 100%)',
                'layar_kiri_teks' => '#FAF6EC',
                'kotak_countdown_bg' => '#D4B46A',
                'kotak_countdown_teks' => '#0C2B22',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F0DA9B 0%, #C9A24B 100%)',
                'tombol_kiri_teks' => '#0A221B',
                'kartu_arch_bg' => '#FAF6EC',
                'kartu_arch_teks' => '#0C2B22',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(8,28,22,0.58) 0%, rgba(8,28,22,0.10) 20%, rgba(8,28,22,0.0) 44%, rgba(8,28,22,0.18) 56%, rgba(8,28,22,0.88) 76%, rgba(6,20,16,0.98) 100%)',
                'tengah_teks' => '#FAF6EC',
                'tengah_aksen' => '#E5C987',
                'kanan_bg' => '#FAF6EC',
                'kanan_teks' => '#0C2B22',
                'tanggal_pendek' => '30 · 12 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'jawa-maroon' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #7D2339 0%, #4A1120 52%, #1E050C 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #4A1120 0%, #260710 100%)',
                'layar_kiri_teks' => '#FCF7F1',
                'kotak_countdown_bg' => '#E5C57B',
                'kotak_countdown_teks' => '#380C18',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F4DFAA 0%, #CFA654 100%)',
                'tombol_kiri_teks' => '#2A0812',
                'kartu_arch_bg' => '#FCF7F1',
                'kartu_arch_teks' => '#380C18',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(38,7,16,0.48) 0%, rgba(38,7,16,0.06) 22%, rgba(38,7,16,0.0) 48%, rgba(38,7,16,0.22) 64%, rgba(32,6,13,0.88) 82%, rgba(22,4,9,0.97) 100%)',
                'tengah_teks' => '#4A1120',
                'tengah_aksen' => '#E5C57B',
                'kanan_bg' => '#FCF7F1',
                'kanan_teks' => '#380C18',
                'tanggal_pendek' => '21 · 11 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'jawa-pusaka' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #2C2C32 0%, #18181B 52%, #0C0C0E 100%)',
                'lantai_hex' => '#ECEAE4',
                'layar_kiri_bg' => 'linear-gradient(180deg, #1E1E24 0%, #111113 100%)',
                'layar_kiri_teks' => '#F5F3EC',
                'kotak_countdown_bg' => '#D4AF37',
                'kotak_countdown_teks' => '#141416',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F5E3A8 0%, #D4AF37 100%)',
                'tombol_kiri_teks' => '#141416',
                'kartu_arch_bg' => '#F8F7F4',
                'kartu_arch_teks' => '#18181B',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(17,17,19,0.42) 0%, rgba(17,17,19,0.08) 22%, rgba(17,17,19,0.0) 48%, rgba(17,17,19,0.24) 64%, rgba(17,17,19,0.86) 82%, rgba(10,10,12,0.96) 100%)',
                'tengah_teks' => '#FAF8F2',
                'tengah_aksen' => '#D4AF37',
                'kanan_bg' => '#F8F7F4',
                'kanan_teks' => '#18181B',
                'tanggal_pendek' => '28 · 11 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'jawa-nila' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #476487 0%, #263B56 54%, #132133 100%)',
                'lantai_hex' => '#EDF4F9',
                'layar_kiri_bg' => 'linear-gradient(180deg, #273E5A 0%, #17273B 100%)',
                'layar_kiri_teks' => '#F4F8FB',
                'kotak_countdown_bg' => '#D9A7AE',
                'kotak_countdown_teks' => '#1D2F47',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F7FAFD 0%, #DCE7F2 100%)',
                'tombol_kiri_teks' => '#1D2F47',
                'kartu_arch_bg' => '#F6F9FC',
                'kartu_arch_teks' => '#1D2F47',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(29,47,71,0.34) 0%, rgba(29,47,71,0.06) 22%, rgba(29,47,71,0.0) 48%, rgba(29,47,71,0.18) 66%, rgba(29,47,71,0.78) 84%, rgba(19,33,51,0.92) 100%)',
                'tengah_teks' => '#1D2F47',
                'tengah_aksen' => '#C4838E',
                'kanan_bg' => '#F6F9FC',
                'kanan_teks' => '#1D2F47',
                'tanggal_pendek' => '19 · 12 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'jawa-tentrem' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #495E40 0%, #293823 54%, #141D11 100%)',
                'lantai_hex' => '#F5EFE2',
                'layar_kiri_bg' => 'linear-gradient(180deg, #2B3B25 0%, #182315 100%)',
                'layar_kiri_teks' => '#FAF4E6',
                'kotak_countdown_bg' => '#FAF4E6',
                'kotak_countdown_teks' => '#24321F',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #8B2330 0%, #63151E 100%)',
                'tombol_kiri_teks' => '#FAF4E6',
                'kartu_arch_bg' => '#FCF8EE',
                'kartu_arch_teks' => '#24321F',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(36,50,31,0.30) 0%, rgba(36,50,31,0.06) 22%, rgba(36,50,31,0.0) 48%, rgba(36,50,31,0.18) 66%, rgba(36,50,31,0.76) 84%, rgba(20,29,17,0.92) 100%)',
                'tengah_teks' => '#24321F',
                'tengah_aksen' => '#7A1D26',
                'kanan_bg' => '#FCF8EE',
                'kanan_teks' => '#24321F',
                'tanggal_pendek' => '26 · 12 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => false,
                'editorial' => false,
                'islami' => false,
            ],
            'adat-betawi' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #C05A2B 0%, #8C3B18 52%, #471A09 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #98401A 0%, #5F240D 100%)',
                'layar_kiri_teks' => '#FCF8EE',
                'kotak_countdown_bg' => '#F5D984',
                'kotak_countdown_teks' => '#5F240D',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F5D984 0%, #DAA638 100%)',
                'tombol_kiri_teks' => '#4E1C0A',
                'kartu_arch_bg' => '#FCF8EE',
                'kartu_arch_teks' => '#4E1C0A',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(118,45,18,0.28) 0%, rgba(118,45,18,0.04) 24%, rgba(118,45,18,0.0) 52%, rgba(118,45,18,0.34) 74%, rgba(92,34,12,0.90) 90%, rgba(69,24,8,0.98) 100%)',
                'tengah_teks' => '#762D12',
                'tengah_aksen' => '#DAA638',
                'kanan_bg' => '#FCF8EE',
                'kanan_teks' => '#4E1C0A',
                'tanggal_pendek' => '14 · 11 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'sunda-kancana' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #922D3C 0%, #581822 52%, #290A10 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #5A1E1E 0%, #3E1212 100%)',
                'layar_kiri_teks' => '#FAF4E8',
                'kotak_countdown_bg' => '#E7C87D',
                'kotak_countdown_teks' => '#3B1414',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #E4C578 0%, #B88B32 100%)',
                'tombol_kiri_teks' => '#351010',
                'kartu_arch_bg' => '#FFFBF4',
                'kartu_arch_teks' => '#4A2020',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(40,12,14,0.72) 0%, rgba(40,12,14,0.12) 22%, rgba(40,12,14,0.0) 46%, rgba(40,12,14,0.18) 58%, rgba(40,12,14,0.90) 78%, rgba(28,8,10,0.98) 100%)',
                'tengah_teks' => '#FFFDF8',
                'tengah_aksen' => '#E7C87D',
                'kanan_bg' => '#FAF4E8',
                'kanan_teks' => '#4A2020',
                'tanggal_pendek' => '19 · 12 · 26',
                'tagline' => 'The Wedding Of',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'bali-dewata' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #6E3E61 0%, #44223B 54%, #1F0E1B 100%)',
                'lantai_hex' => '#F6EFF5',
                'layar_kiri_bg' => 'linear-gradient(180deg, #4B2542 0%, #2B1526 100%)',
                'layar_kiri_teks' => '#FBF6FA',
                'kotak_countdown_bg' => '#E8CE82',
                'kotak_countdown_teks' => '#2B1526',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F0DA96 0%, #C9A043 100%)',
                'tombol_kiri_teks' => '#2B1526',
                'kartu_arch_bg' => '#FBF6FA',
                'kartu_arch_teks' => '#3A1C33',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(43,21,38,0.44) 0%, rgba(43,21,38,0.08) 22%, rgba(43,21,38,0.0) 48%, rgba(43,21,38,0.22) 66%, rgba(43,21,38,0.86) 84%, rgba(27,12,24,0.96) 100%)',
                'tengah_teks' => '#FFFBF5',
                'tengah_aksen' => '#E8CE82',
                'kanan_bg' => '#FBF6FA',
                'kanan_teks' => '#3A1C33',
                'tanggal_pendek' => '18 · 12 · 26',
                'tagline' => 'Pernikahan Adat Bali',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'melayu-serumpun' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #8A2C1D 0%, #5B1910 54%, #2B0905 100%)',
                'lantai_hex' => '#F6EFE2',
                'layar_kiri_bg' => 'linear-gradient(180deg, #6E1F14 0%, #44110A 100%)',
                'layar_kiri_teks' => '#FCF8F0',
                'kotak_countdown_bg' => '#F0CF7B',
                'kotak_countdown_teks' => '#44110A',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F3D98B 0%, #C9962E 100%)',
                'tombol_kiri_teks' => '#380D07',
                'kartu_arch_bg' => '#FCF8F0',
                'kartu_arch_teks' => '#54160D',
                'tengah_scrim' => 'linear-gradient(180deg, rgba(84,22,13,0.28) 0%, rgba(84,22,13,0.04) 24%, rgba(84,22,13,0.0) 52%, rgba(84,22,13,0.34) 74%, rgba(68,17,10,0.90) 90%, rgba(43,9,5,0.98) 100%)',
                'tengah_teks' => '#54160D',
                'tengah_aksen' => '#C9962E',
                'kanan_bg' => '#FCF8F0',
                'kanan_teks' => '#54160D',
                'tanggal_pendek' => '21 · 11 · 26',
                'tagline' => 'Pernikahan Adat Melayu',
                'gelap' => true,
                'editorial' => false,
                'islami' => false,
            ],
            'islami-syari' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #1C5D55 0%, #0E3A36 54%, #071E1C 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #0E3A36 0%, #08221F 100%)',
                'layar_kiri_teks' => '#F7FBF8',
                'kotak_countdown_bg' => '#E5C982',
                'kotak_countdown_teks' => '#092623',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #EFE0B4 0%, #C5A059 100%)',
                'tombol_kiri_teks' => '#092623',
                'kartu_arch_bg' => '#FCFEFD',
                'kartu_arch_teks' => '#0E3A36',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(244,250,246,0.92) 28%, rgba(244,250,246,0.48) 72%, rgba(244,250,246,0.02) 100%)',
                'tengah_teks' => '#FFFDF8',
                'tengah_aksen' => '#E6D19C',
                'kanan_bg' => '#F7FBF8',
                'kanan_teks' => '#0E3A36',
                'tanggal_pendek' => '26 · 12 · 26',
                'tagline' => 'Walimatul Ursy',
                'gelap' => true,
                'editorial' => false,
                'islami' => true,
            ],
            'islamic-heavenly' => [
                'latar_css' => 'radial-gradient(circle at 50% 42%, #24406B 0%, #102038 52%, #060D18 100%)',
                'lantai_hex' => '#F3EEE6',
                'layar_kiri_bg' => 'linear-gradient(180deg, #13263E 0%, #091322 100%)',
                'layar_kiri_teks' => '#E6EEF8',
                'kotak_countdown_bg' => '#18304F',
                'kotak_countdown_teks' => '#F3E5AB',
                'tombol_kiri_bg' => 'linear-gradient(135deg, #F3E5AB 0%, #D9B664 100%)',
                'tombol_kiri_teks' => '#091322',
                'kartu_arch_bg' => '#12243B',
                'kartu_arch_teks' => '#E6EEF8',
                'tengah_scrim' => 'radial-gradient(ellipse at center, rgba(14,27,42,0.82) 32%, rgba(14,27,42,0.40) 74%, rgba(14,27,42,0.02) 100%)',
                'tengah_teks' => '#FAF3DE',
                'tengah_aksen' => '#D9B664',
                'kanan_bg' => '#0D1B2E',
                'kanan_teks' => '#E6EEF8',
                'tanggal_pendek' => '27 · 12 · 26',
                'tagline' => 'Walimatul Ursy',
                'gelap' => true,
                'editorial' => false,
                'islami' => true,
            ],
        ];

        return $palet[$this->slug] ?? $palet['classic-floral'];
    }

    /**
     * Memindai seluruh file Blade titik-masuk tema yang valid di resources/views/tema/
     * (mengecualikan direktori partials/ dan berkas parsial berawalan "_").
     *
     * @return array<string, string>
     */
    public static function daftarLokasiViewTersedia(): array
    {
        if (self::$memoLokasiView !== null) {
            return self::$memoLokasiView;
        }

        $direktori = resource_path('views/tema');
        if (! File::isDirectory($direktori)) {
            return self::$memoLokasiView = [];
        }

        $daftar = [];
        foreach (File::allFiles($direktori) as $berkas) {
            $relatif = str_replace(['\\', '/'], '/', $berkas->getRelativePathname());
            if (! Str::endsWith($relatif, '.blade.php')) {
                continue;
            }

            $namaBerkas = basename($relatif);
            if (str_starts_with($namaBerkas, '_') || str_contains('/' . $relatif, '/partials/')) {
                continue;
            }

            $tanpaEkstensi = Str::beforeLast($relatif, '.blade.php');
            $viewDot = 'tema.' . str_replace('/', '.', $tanpaEkstensi);

            $segmenLabel = Str::endsWith($tanpaEkstensi, '/index')
                ? Str::beforeLast($tanpaEkstensi, '/index')
                : $tanpaEkstensi;

            $label = Str::of($segmenLabel)
                ->replace(['/', '-', '_'], ' ')
                ->title()
                ->value();

            $daftar[$viewDot] = "{$label} ({$viewDot})";
        }

        ksort($daftar);

        return self::$memoLokasiView = $daftar;
    }
}
