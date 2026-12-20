<?php

namespace Tests\Feature;

use App\Models\AcaraUndangan;
use App\Models\GaleriUndangan;
use App\Models\Pengguna;
use App\Models\Tema;
use App\Models\Undangan;
use App\Support\DataTemaUndangan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TemaMotion3DTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan seluruh 9 tema memakai sampul fade halus (tanpa buka buku/belah pintu)
     * dan merender panggung 3D Diorama serta ornamen WebP valid.
     */
    public function test_semua_tema_merender_diorama_3d_fade_halus_dan_ornamen_valid(): void
    {
        $daftarTema = [
            [
                'slug' => 'jawa-kedaton',
                'lokasi_view' => 'tema.adat-jawa.index',
                'nama' => 'Jawa Kedaton',
                'kategori' => 'adat',
                'tier' => 'premium',
                'gaya' => 'keraton',
                'ornamen' => 'aset-tema/adat-jawa/gunungan-sogan.webp',
                'penandaGerak' => 'animasi-debu-emas',
            ],
            [
                'slug' => 'jawa-emerald',
                'nama' => 'Jawa Pandawa',
                'kategori' => 'adat',
                'tier' => 'eksklusif',
                'gaya' => 'emerald',
                'ornamen' => 'aset-tema/jawa-emerald/gunungan-emas.webp',
                'penandaGerak' => 'animasi-debu-emas',
            ],
            [
                'slug' => 'jawa-maroon',
                'nama' => 'Jawa Kusuma',
                'kategori' => 'adat',
                'tier' => 'eksklusif',
                'gaya' => 'maroon',
                'ornamen' => 'aset-tema/jawa-maroon/gunungan-maroon.webp',
                'penandaGerak' => 'animasi-debu-emas',
            ],
            [
                'slug' => 'adat-betawi',
                'nama' => 'Betawi Kembang',
                'kategori' => 'adat',
                'tier' => 'eksklusif',
                'gaya' => 'betawi',
                'ornamen' => 'aset-tema/adat-betawi/kembang-kelapa-crest.webp',
                'penandaGerak' => 'animasi-debu-emas',
            ],
            [
                'slug' => 'sunda-kancana',
                'lokasi_view' => 'tema.sunda-heritage.index',
                'nama' => 'Sunda Kancana',
                'kategori' => 'adat',
                'tier' => 'premium',
                'gaya' => 'priangan',
                'ornamen' => 'aset-tema/sunda-heritage/ornamen-siger.webp',
                'penandaGerak' => 'animasi-burung',
            ],
            [
                'slug' => 'islamic-heavenly',
                'nama' => 'Sapphire Islamic',
                'kategori' => 'islami',
                'tier' => 'eksklusif',
                'gaya' => 'celestial',
                'ornamen' => 'aset-tema/islamic-heavenly/ornamen-sabit.webp',
                'penandaGerak' => 'animasi-bintang-jatuh',
            ],
            [
                'slug' => 'islami-syari',
                'nama' => 'Emerald Islamic',
                'kategori' => 'islami',
                'tier' => 'basic',
                'gaya' => 'mihrab',
                'ornamen' => 'aset-tema/islami-syari/ornamen-arabesque.webp',
                'penandaGerak' => 'animasi-sinar',
            ],
            [
                'slug' => 'noir-elegance',
                'nama' => 'Noir Elegance',
                'kategori' => 'elegan',
                'tier' => 'eksklusif',
                'gaya' => 'artdeco',
                'ornamen' => 'aset-tema/luxury-noir/ornamen-emas.webp',
                'penandaGerak' => 'animasi-debu-emas',
            ],
            [
                'slug' => 'ivory-elegance',
                'nama' => 'Ivory Elegance',
                'kategori' => 'elegan',
                'tier' => 'premium',
                'gaya' => 'katedral',
                'ornamen' => 'aset-tema/royal-ivory/ornamen-katedral.webp',
                'penandaGerak' => 'animasi-sinar',
            ],
            [
                'slug' => 'enchanted-floral',
                'nama' => 'Enchanted Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'gaya' => 'enchanted',
                'ornamen' => 'aset-tema/enchanted-floral/ornamen-sudut.webp',
                'penandaGerak' => 'animasi-kelopak-3d',
            ],
            [
                'slug' => 'classic-floral',
                'nama' => 'Classic Floral',
                'kategori' => 'floral',
                'tier' => 'basic',
                'gaya' => 'klasik',
                'ornamen' => 'aset-tema/classic-floral/ornamen-sudut.webp',
                'penandaGerak' => 'animasi-kelopak-3d',
            ],
            [
                'slug' => 'editorial-monokrom',
                'nama' => 'Editorial Monokrom',
                'kategori' => 'modern',
                'tier' => 'premium',
                'gaya' => 'editorial',
                'ornamen' => 'aset-tema/editorial-monokrom/ornamen-bingkai.webp',
                'penandaGerak' => 'animasi-sinar',
            ],
        ];

        foreach ($daftarTema as $item) {
            $pathOrnamen = public_path($item['ornamen']);
            $this->assertFileExists($pathOrnamen);
            $this->assertGreaterThan(10000, filesize($pathOrnamen));

            Tema::create([
                'nama_tema' => $item['nama'],
                'slug' => $item['slug'],
                'kategori' => $item['kategori'],
                'tier' => $item['tier'],
                'lokasi_view' => $item['lokasi_view'] ?? 'tema.' . $item['slug'] . '.index',
                'aktif' => true,
            ]);

            $respon = $this->get('/demo/' . $item['slug'] . '?kanvas=1');
            $respon->assertOk()
                ->assertSee('panggung-3d', false)
                ->assertSee('kartu-3d', false)
                ->assertSee('animasi-ayun-3d', false)
                ->assertSee('data-panggung-3d', false)
                ->assertSee('data-diorama-3d="' . $item['tier'] . '"', false)
                ->assertSee('data-intro-pembuka="' . $item['slug'] . '"', false)
                ->assertSee('data-intro-keluar="fade-halus"', false)
                ->assertSee('data-intro-keluar-ms="1350"', false)
                ->assertSee('intro-seragam-panggung', false)
                ->assertSee('data-transisi-sampul="fade-halus"', false)
                ->assertSee('tirai-fade-halus', false)
                ->assertSee('data-autoscroll-dock', false)
                ->assertSee('data-scroll-scrub', false)
                ->assertSee('data-sinema-gsap=', false)
                ->assertSee('data-gsap="potret"', false)
                ->assertSee('data-lenis-prevent', false)
                ->assertSee('data-layout-mempelai="' . $item['gaya'] . '"', false)
                ->assertSee('data-layout-countdown="' . $item['gaya'] . '"', false)
                ->assertSee('data-layout-acara="' . $item['gaya'] . '"', false)
                ->assertSee('data-layout-penutup="' . $item['gaya'] . '"', false)
                ->assertSee('fx-slide-left', false)
                ->assertSee('fx-slide-right', false)
                ->assertSee('Buka Undangan', false)
                ->assertSee('We Are Getting Married!', false)
                ->assertSee('Save The Date', false)
                ->assertSee('Kami Yang Berbahagia', false)
                ->assertSee('--s2-dropdown-bg:', false)
                ->assertSee('--s2-option-selected-bg:', false)
                ->assertSee($item['ornamen'], false)
                ->assertSee($item['penandaGerak'], false);

            $konten = $respon->getContent();

            // Pastikan seluruh tema bebas dari animasi buka buku / belah pintu / lipat katedral
            $this->assertStringNotContainsString('panel-gerbang-kiri', $konten);
            $this->assertStringNotContainsString('panel-gerbang-kanan', $konten);
            $this->assertStringNotContainsString('lipat-katedral-3d', $konten);
            $this->assertStringNotContainsString('halaman-editorial-3d', $konten);
            $this->assertStringNotContainsString('rotateY(-108deg)', $konten);
            $this->assertStringNotContainsString('rotateY(-112deg)', $konten);
            $this->assertStringNotContainsString('rotateX(78deg)', $konten);

            $this->assertStringNotContainsString('&amp;bull;', $konten);
            $this->assertStringNotContainsString('&amp;amp;', $konten);
            $this->assertStringNotContainsString('rekeningTersalin ===  ?', $konten);

            if (preg_match('/<div[^>]+lg:w-\[(?:445|460)px\][^>]*>/', $konten, $cocokKolom)) {
                $this->assertStringNotContainsString('panggung-3d', $cocokKolom[0]);
            }

            if ($item['slug'] === 'jawa-kedaton') {
                $respon->assertSee('data-cerita-tumpuk', false)
                    ->assertSee('data-cerita-lembar', false)
                    ->assertSee('diorama-kamera-3d', false)
                    ->assertSee('intro-seragam-panggung', false)
                    ->assertSee('data-sinema-gsap="jawa"', false)
                    ->assertSee('data-gsap="potret"', false)
                    ->assertSee('data-lenis-prevent', false);

                // Mode embed (Studio Ganti Tema) tidak merender intro splash agar pergantian tema instan
                $this->get('/demo/' . $item['slug'] . '?kanvas=1&embed=1')
                    ->assertOk()
                    ->assertDontSee('class="intro-pembuka-tirai', false)
                    ->assertDontSee('intro-seragam-panggung', false);
            } elseif ($item['slug'] === 'jawa-maroon') {
                $respon->assertSee('data-pilar-mihrab', false)
                    ->assertSee('diorama-kamera-3d', false)
                    ->assertSee('intro-seragam-panggung', false)
                    ->assertSee('jawa-maroon-motion-hero.mp4', false)
                    ->assertSee('data-sinema-gsap="jawa"', false)
                    ->assertSee('data-gsap="potret"', false)
                    ->assertSee('data-lenis-prevent', false);

                $this->get('/demo/' . $item['slug'] . '?kanvas=1&embed=1')
                    ->assertOk()
                    ->assertDontSee('class="intro-pembuka-tirai', false)
                    ->assertDontSee('intro-seragam-panggung', false);
            } elseif ($item['slug'] === 'adat-betawi') {
                $respon->assertSee('adat-betawi-motion-hero.webm', false)
                    ->assertSee('adat-betawi-motion-hero.mp4', false)
                    ->assertSee('gigi-balang-betawi.webp', false)
                    ->assertSee('diorama-kamera-3d', false)
                    ->assertSee('intro-seragam-panggung', false)
                    ->assertSee('data-sinema-gsap="jawa"', false)
                    ->assertSee('data-gsap="potret"', false)
                    ->assertSee('data-lenis-prevent', false);

                $this->get('/demo/' . $item['slug'] . '?kanvas=1&embed=1')
                    ->assertOk()
                    ->assertDontSee('class="intro-pembuka-tirai', false)
                    ->assertDontSee('intro-seragam-panggung', false);
            } elseif ($item['slug'] === 'sunda-kancana') {
                $respon->assertSee('diorama-kamera-3d', false)
                    ->assertSee('rounded-t-[10.5rem]', false)
                    ->assertSee('sunda-motion-hero.mp4?v=4', false)
                    ->assertSee('data-start-at="0"', false)
                    ->assertSee('data-playback-rate="1.2"', false)
                    ->assertSee('data-reveal-at="20.4"', false)
                    ->assertSee('data-settled-at="22.8"', false)
                    ->assertSee('data-sinema-gsap="sunda"', false)
                    ->assertSee('data-gsap="potret"', false)
                    ->assertSee('data-gsap="garis"', false)
                    ->assertSee('data-lenis-prevent', false);
            } elseif ($item['tier'] === 'eksklusif' || $item['tier'] === 'premium') {
                $respon->assertSee('diorama-kamera-3d', false);
                if (! in_array($item['slug'], ['editorial-monokrom', 'noir-elegance'], true)) {
                    $respon->assertSee('rounded-t-[10.5rem]', false);
                }
            } else {
                $respon->assertSee('diorama-latar-basic', false)
                    ->assertSee('rounded-t-[10.5rem]', false);
            }
        }
    }

    /**
     * Memastikan flagship Adat Jawa Keraton memakai set aset Sogan ringkas (6 WebP + WebM/MP4 ringan),
     * merender seluruh 13 seksi termasuk fitur baru, serta aman pada Mode Tanpa Foto (TF).
     */
    public function test_flagship_adat_jawa_merender_10_aset_berlapis_13_seksi_dan_mode_tanpa_foto(): void
    {
        $asetWajib = [
            'aset-tema/adat-jawa/latar-joglo-sogan.webp',
            'aset-tema/adat-jawa/hero-poster.webp',
            'aset-tema/adat-jawa/gunungan-sogan.webp',
            'aset-tema/adat-jawa/daun-sudut-emas.webp',
            'aset-tema/adat-jawa/janur-sogan.webp',
            'aset-tema/adat-jawa/bunga-depan-sogan.webp',
            'aset-tema/adat-jawa/kawung-sogan.webp',
            'aset-tema/adat-jawa/jawa-sogan-web.webm',
            'aset-tema/adat-jawa/jawa-sogan-web.mp4',
        ];

        foreach ($asetWajib as $jalur) {
            $penuh = public_path($jalur);
            $this->assertFileExists($penuh);
            $this->assertGreaterThan(10000, filesize($penuh));
        }

        // Pastikan ukuran video hero ringan (< 2.5 MB) agar tetap cepat saat diakses banyak tamu serentak
        $this->assertLessThan(2500000, filesize(public_path('aset-tema/adat-jawa/jawa-sogan-web.webm')));
        $this->assertLessThan(2500000, filesize(public_path('aset-tema/adat-jawa/jawa-sogan-web.mp4')));

        Tema::create([
            'nama_tema' => 'Jawa Kedaton',
            'slug' => 'jawa-kedaton',
            'kategori' => 'adat',
            'tier' => 'premium',
            'lokasi_view' => 'tema.adat-jawa.index',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/jawa-kedaton?kanvas=1&to=Raden+Bagus');
        $respon->assertOk()
            ->assertSee('Raden Bagus', false)
            ->assertSee('Berkshire+Swash', false)
            ->assertDontSee('Pinyon+Script', false)
            ->assertSee('Cormorant+Infant', false)
            ->assertSee('data-respect-save-data="1"', false)
            ->assertSee('data-lazy-video="1"', false)
            ->assertSee('preload="metadata"', false)
            ->assertSee('type="video/webm"', false)
            ->assertSee('type="video/mp4"', false)
            ->assertSee('data-section-dress-code="keraton"', false)
            ->assertSee('data-section-doa-pengantin="keraton"', false)
            ->assertSee('data-section-turut-mengundang="keraton"', false)
            ->assertSee('Amplop Digital', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('Doa Untuk Pengantin', false)
            ->assertSee('Turut Mengundang', false)
            ->assertSee('satria.hadiningrat', false)
            ->assertSee('kinasih.kusumo', false);

        foreach ($asetWajib as $jalur) {
            $respon->assertSee($jalur, false);
        }

        // Mode Tanpa Foto (?tf=1) menyembunyikan foto mempelai & galeri tanpa merusak hero
        $this->get('/demo/jawa-kedaton?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('aset-tema/adat-jawa/jawa-sogan-web.webm', false)
            ->assertSee('Satria', false)
            ->assertSee('Kinasih', false)
            ->assertDontSee('mempelai-pria.webp', false)
            ->assertDontSee('mempelai-wanita.webp', false)
            ->assertDontSee('sampul-jawa.webp', false)
            ->assertDontSee('galeri-cincin-mawar.webp', false);
    }

    /**
     * Memastikan tema Jawa Emerald Wayang memiliki video dual-format ringan (WebM & MP4),
     * aset ornamen & demo WebP valid, seluruh seksi lengkap, serta aman pada Mode Tanpa Foto (?tf=1).
     */
    public function test_jawa_emerald_merender_video_terkompresi_dual_format_aset_dan_mode_tanpa_foto(): void
    {
        $pathWebm = public_path('aset-tema/jawa-emerald/jawa-emerald-motion-hero.webm');
        $pathMp4 = public_path('aset-tema/jawa-emerald/jawa-emerald-motion-hero.mp4');

        $this->assertFileExists($pathWebm);
        $this->assertFileExists($pathMp4);
        $this->assertGreaterThan(100_000, filesize($pathWebm));
        $this->assertLessThan(3_200_000, filesize($pathWebm));
        $this->assertGreaterThan(100_000, filesize($pathMp4));
        $this->assertLessThan(3_500_000, filesize($pathMp4));

        $asetWajib = [
            'aset-tema/jawa-emerald/hero-poster.webp',
            'aset-tema/jawa-emerald/latar-gerbang.webp',
            'aset-tema/jawa-emerald/latar-lembah.webp',
            'aset-tema/jawa-emerald/gunungan-emas.webp',
            'aset-tema/jawa-emerald/kawung-emerald.webp',
            'aset-tema/jawa-emerald/anggrek-sudut.webp',
            'aset-tema/jawa-emerald/bunga-anggrek-depan.webp',
            'aset-demo/tema-jawa-emerald.webp',
            'aset-demo/sampul-jawa-emerald.webp',
        ];

        foreach ($asetWajib as $jalur) {
            $penuh = public_path($jalur);
            $this->assertFileExists($penuh);
            $this->assertGreaterThan(10_000, filesize($penuh));
        }

        Tema::create([
            'nama_tema' => 'Jawa Pandawa',
            'slug' => 'jawa-emerald',
            'kategori' => 'adat',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.jawa-emerald.index',
            'gambar_pratinjau' => 'aset-demo/tema-jawa-emerald.webp',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/jawa-emerald?kanvas=1&to=Raden+Mas+Bima');
        $respon->assertOk()
            ->assertSee('Raden Mas Bima', false)
            ->assertSee('jawa-emerald-motion-hero.webm', false)
            ->assertSee('jawa-emerald-motion-hero.mp4', false)
            ->assertSee('type="video/webm"', false)
            ->assertSee('type="video/mp4"', false)
            ->assertSee('data-respect-save-data="1"', false)
            ->assertSee('data-reveal-at="11.8"', false)
            ->assertSee('data-section-pembuka="emerald"', false)
            ->assertSee('data-section-dress-code="emerald"', false)
            ->assertSee('data-section-doa-pengantin="emerald"', false)
            ->assertSee('data-section-turut-mengundang="emerald"', false)
            ->assertSee('data-alur-cerita', false)
            ->assertSee('aset-demo/galeri/jawa-emerald/galeri-10.webp', false)
            ->assertSee('Amplop Digital', false)
            ->assertSee('bagas.suryaningrat', false)
            ->assertSee('sekar.pusponegoro', false);

        // Mode Tanpa Foto (?tf=1) menyembunyikan foto mempelai & galeri tanpa merusak hero video
        $this->get('/demo/jawa-emerald?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('Bagas', false)
            ->assertSee('Sekar', false)
            ->assertSee('aset-tema/jawa-emerald/latar-gerbang.webp', false)
            ->assertSee('aset-tema/jawa-emerald/gunungan-emas.webp', false)
            ->assertDontSee('sampul-jawa-emerald.webp', false)
            ->assertDontSee('aset-demo/galeri/jawa-emerald/pria.webp', false)
            ->assertDontSee('aset-demo/galeri/jawa-emerald/wanita.webp', false);
    }

    /**
     * Memastikan tema Jawa Maroon Agung memiliki video hero dual-format ringan, seluruh aset WebP valid,
     * 13 seksi utuh (termasuk Laras Kisah Pilar Emas & mode hemat data), serta mode Tanpa Foto (?tf=1).
     */
    public function test_jawa_maroon_merender_video_terkompresi_dual_format_aset_dan_mode_tanpa_foto(): void
    {
        $pathWebm = public_path('aset-tema/jawa-maroon/jawa-maroon-motion-hero.webm');
        $pathMp4 = public_path('aset-tema/jawa-maroon/jawa-maroon-motion-hero.mp4');

        $this->assertFileExists($pathWebm);
        $this->assertFileExists($pathMp4);
        $this->assertGreaterThan(100_000, filesize($pathWebm));
        $this->assertLessThan(2_800_000, filesize($pathWebm));
        $this->assertGreaterThan(100_000, filesize($pathMp4));
        $this->assertLessThan(2_900_000, filesize($pathMp4));

        $asetWajib = [
            'aset-tema/jawa-maroon/hero-poster.webp',
            'aset-tema/jawa-maroon/latar-pendopo-maroon.webp',
            'aset-tema/jawa-maroon/gunungan-maroon.webp',
            'aset-tema/jawa-maroon/truntum-maroon.webp',
            'aset-tema/jawa-maroon/batik-maroon-bg.webp',
            'aset-tema/jawa-maroon/anggrek-sudut-maroon.webp',
            'aset-demo/tema-jawa-maroon.webp',
            'aset-demo/sampul-jawa-maroon.webp',
            'aset-demo/galeri/jawa-maroon/pria.webp',
            'aset-demo/galeri/jawa-maroon/wanita.webp',
            'aset-demo/galeri/jawa-maroon/galeri-10.webp',
        ];

        foreach ($asetWajib as $jalur) {
            $penuh = public_path($jalur);
            $this->assertFileExists($penuh);
            $this->assertGreaterThan(10_000, filesize($penuh));
        }

        Tema::create([
            'nama_tema' => 'Jawa Kusuma',
            'slug' => 'jawa-maroon',
            'kategori' => 'adat',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.jawa-maroon.index',
            'gambar_pratinjau' => 'aset-demo/tema-jawa-maroon.webp',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/jawa-maroon?kanvas=1&to=Raden+Mas+Prabu');
        $respon->assertOk()
            ->assertSee('Raden Mas Prabu', false)
            ->assertSee('jawa-maroon-motion-hero.webm', false)
            ->assertSee('jawa-maroon-motion-hero.mp4', false)
            ->assertSee('truntum-maroon.webp', false)
            ->assertSee('anggrek-sudut-maroon.webp', false)
            ->assertSee('aset-demo/galeri/jawa-maroon/galeri-10.webp', false)
            ->assertDontSee('aset-demo/galeri/adat-jawa/', false)
            ->assertDontSee('aset-tema/adat-jawa/', false)
            ->assertSee('type="video/webm"', false)
            ->assertSee('type="video/mp4"', false)
            ->assertSee('data-respect-save-data="1"', false)
            ->assertSee('data-lazy-video="1"', false)
            ->assertSee('preload="metadata"', false)
            ->assertSee('data-reveal-at="11.5"', false)
            ->assertSee('data-section-pembuka="maroon"', false)
            ->assertSee('data-layout-mempelai="maroon"', false)
            ->assertSee('data-layout-countdown="maroon"', false)
            ->assertSee('data-layout-acara="maroon"', false)
            ->assertSee('data-section-dress-code="maroon"', false)
            ->assertSee('data-layout-cerita="maroon"', false)
            ->assertSee('data-pilar-mihrab', false)
            ->assertSee('data-layout-galeri="maroon"', false)
            ->assertSee('data-section-doa-pengantin="maroon"', false)
            ->assertSee('data-section-turut-mengundang="maroon"', false)
            ->assertSee('data-layout-penutup="maroon"', false)
            ->assertSee('Amplop Digital', false)
            ->assertSee('prabu.danendra', false)
            ->assertSee('kirana.laraswati', false);

        // Mode Tanpa Foto (?tf=1) menyembunyikan foto mempelai & galeri tanpa merusak hero video
        $this->get('/demo/jawa-maroon?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('Prabu', false)
            ->assertSee('Kirana', false)
            ->assertSee('aset-tema/jawa-maroon/latar-pendopo-maroon.webp', false)
            ->assertSee('aset-tema/jawa-maroon/gunungan-maroon.webp', false)
            ->assertDontSee('sampul-jawa-maroon.webp', false)
            ->assertDontSee('aset-demo/galeri/jawa-maroon/pria.webp', false)
            ->assertDontSee('aset-demo/galeri/jawa-maroon/wanita.webp', false);
    }

    /**
     * Memastikan tema Adat Betawi Kebaya memiliki video dual-format ringan, seluruh aset original Betawi valid
     * tanpa mengambil aset tema adat lain, 13 seksi utuh, serta aman pada mode Tanpa Foto (?tf=1).
     */
    public function test_adat_betawi_merender_video_terkompresi_dual_format_aset_dan_mode_tanpa_foto(): void
    {
        $pathWebm = public_path('aset-tema/adat-betawi/adat-betawi-motion-hero.webm');
        $pathMp4 = public_path('aset-tema/adat-betawi/adat-betawi-motion-hero.mp4');

        $this->assertFileExists($pathWebm);
        $this->assertFileExists($pathMp4);
        $this->assertGreaterThan(100_000, filesize($pathWebm));
        $this->assertLessThan(2_500_000, filesize($pathWebm));
        $this->assertGreaterThan(100_000, filesize($pathMp4));
        $this->assertLessThan(2_800_000, filesize($pathMp4));

        $asetWajib = [
            'aset-tema/adat-betawi/hero-poster.webp',
            'aset-tema/adat-betawi/latar-rumah-kebaya.webp',
            'aset-tema/adat-betawi/gigi-balang-betawi.webp',
            'aset-tema/adat-betawi/batik-pucuk-rebung.webp',
            'aset-tema/adat-betawi/kembang-kelapa-crest.webp',
            'aset-tema/adat-betawi/ornamen-sudut-betawi.webp',
            'aset-demo/tema-adat-betawi.webp',
            'aset-demo/sampul-adat-betawi.webp',
            'aset-demo/galeri/adat-betawi/pria.webp',
            'aset-demo/galeri/adat-betawi/wanita.webp',
            'aset-demo/galeri/adat-betawi/galeri-10.webp',
        ];

        foreach ($asetWajib as $jalur) {
            $penuh = public_path($jalur);
            $this->assertFileExists($penuh);
            $this->assertGreaterThan(10_000, filesize($penuh));
        }

        Tema::create([
            'nama_tema' => 'Betawi Kembang',
            'slug' => 'adat-betawi',
            'kategori' => 'adat',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.adat-betawi.index',
            'gambar_pratinjau' => 'aset-demo/tema-adat-betawi.webp',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/adat-betawi?kanvas=1&to=Bang+Udin');
        $respon->assertOk()
            ->assertSee('Bang Udin', false)
            ->assertSee('adat-betawi-motion-hero.webm', false)
            ->assertSee('adat-betawi-motion-hero.mp4', false)
            ->assertSee('gigi-balang-betawi.webp', false)
            ->assertSee('kembang-kelapa-crest.webp', false)
            ->assertSee('aset-demo/galeri/adat-betawi/galeri-10.webp', false)
            ->assertDontSee('aset-tema/adat-jawa/', false)
            ->assertDontSee('aset-tema/jawa-emerald/', false)
            ->assertDontSee('aset-tema/jawa-maroon/', false)
            ->assertDontSee('aset-tema/sunda-heritage/', false)
            ->assertDontSee('aset-tema/islami-syari/', false)
            ->assertDontSee('barakallahu-lakuma.mp3', false)
            ->assertDontSee('Walimatul Ursy', false)
            ->assertSee('lagu-pernikahan-kita.mp3', false)
            ->assertSee('type="video/webm"', false)
            ->assertSee('type="video/mp4"', false)
            ->assertSee('data-respect-save-data="1"', false)
            ->assertSee('data-lazy-video="1"', false)
            ->assertSee('preload="metadata"', false)
            ->assertSee('data-reveal-at="15.2"', false)
            ->assertSee('data-section-pembuka="betawi"', false)
            ->assertSee('data-layout-mempelai="betawi"', false)
            ->assertSee('data-layout-countdown="betawi"', false)
            ->assertSee('data-layout-acara="betawi"', false)
            ->assertSee('data-section-dress-code="betawi"', false)
            ->assertSee('data-layout-cerita="betawi"', false)
            ->assertSee('data-layout-galeri="betawi"', false)
            ->assertSee('data-section-doa-pengantin="betawi"', false)
            ->assertSee('data-section-turut-mengundang="betawi"', false)
            ->assertSee('data-layout-penutup="betawi"', false)
            ->assertSee('Amplop Digital', false)
            ->assertSee('farhan.mahendra', false)
            ->assertSee('salma.kartika', false);

        // Pastikan aset demo Betawi tidak menyalin satu pun gambar tema islami-syari
        $this->assertNotSame(
            hash_file('sha256', public_path('aset-demo/sampul-adat-betawi.webp')),
            hash_file('sha256', public_path('aset-demo/sampul-islami.webp'))
        );
        $this->assertNotSame(
            hash_file('sha256', public_path('aset-demo/galeri/adat-betawi/pria.webp')),
            hash_file('sha256', public_path('aset-demo/galeri/islami-syari/pria.webp'))
        );
        $this->assertNotSame(
            hash_file('sha256', public_path('aset-demo/galeri/adat-betawi/wanita.webp')),
            hash_file('sha256', public_path('aset-demo/galeri/islami-syari/wanita.webp'))
        );

        // Mode Tanpa Foto (?tf=1)
        $this->get('/demo/adat-betawi?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('Farhan', false)
            ->assertSee('Salma', false)
            ->assertSee('aset-tema/adat-betawi/latar-rumah-kebaya.webp', false)
            ->assertSee('aset-tema/adat-betawi/kembang-kelapa-crest.webp', false)
            ->assertDontSee('sampul-adat-betawi.webp', false)
            ->assertDontSee('aset-demo/galeri/adat-betawi/pria.webp', false)
            ->assertDontSee('aset-demo/galeri/adat-betawi/wanita.webp', false);
    }

    /**
     * Memastikan client dapat menyimpan Instagram mempelai, Dress Code, dan Turut Mengundang
     * melalui dashboard dan tampil utuh pada halaman undangan publik.
     */
    public function test_dashboard_menyimpan_instagram_dress_code_dan_turut_mengundang_dan_tampil_di_publik(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = Tema::create([
            'nama_tema' => 'Jawa Kedaton',
            'slug' => 'jawa-kedaton',
            'kategori' => 'adat',
            'tier' => 'premium',
            'lokasi_view' => 'tema.adat-jawa.index',
            'aktif' => true,
        ]);

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'akmal-aisyah-keraton',
            'nama_panggilan_pria' => 'Akmal',
            'nama_lengkap_pria' => 'Akmal Wirawan',
            'nama_panggilan_wanita' => 'Aisyah',
            'nama_lengkap_wanita' => 'Aisyah Paramita',
            'pengaturan' => Undangan::pengaturanBawaan(),
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(3),
        ]);

        AcaraUndangan::create([
            'undangan_id' => $undangan->id,
            'nama_acara' => 'Akad Nikah',
            'tanggal_acara' => now()->addDays(20)->toDateString(),
            'waktu_mulai' => '08:00:00',
            'waktu_selesai' => '10:00:00',
            'zona_waktu' => 'WIB',
            'nama_tempat' => 'Pendopo Keraton',
            'alamat_lengkap' => 'Yogyakarta',
        ]);

        // Simpan Instagram di tab mempelai (menguji sanitasi @ dan URL)
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'mempelai',
                'nama_panggilan_pria' => 'Akmal',
                'nama_lengkap_pria' => 'Akmal Wirawan',
                'nama_panggilan_wanita' => 'Aisyah',
                'nama_lengkap_wanita' => 'Aisyah Paramita',
                'instagram_pria' => 'https://instagram.com/akmal_keraton/?hl=id',
                'instagram_wanita' => '@aisyah.jawa',
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHasNoErrors();

        // Simpan Dress Code & Turut Mengundang di tab cerita_streaming
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'cerita_streaming',
                'dress_code_disertakan' => '1',
                'dress_code_catatan' => 'Busana batik sogan dan kebaya krem.',
                'dress_code_warna' => ['#472a1c', '#d7bb83', '#fffaf5'],
                'turut_mengundang_wanita' => "Keluarga Besar Bpk. Suryono\nKeluarga Ndalem Timur",
                'turut_mengundang_pria' => "Keluarga Besar Bpk. Darmawan\nTrah Mataram",
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHasNoErrors();

        $undangan->refresh();
        $this->assertSame('akmal_keraton', $undangan->instagramPria());
        $this->assertSame('aisyah.jawa', $undangan->instagramWanita());
        $this->assertSame('Busana batik sogan dan kebaya krem.', $undangan->dressCodeCatatan());
        $this->assertSame(['#472A1C', '#D7BB83', '#FFFAF5'], $undangan->dressCodeWarna());
        $this->assertSame(['Keluarga Besar Bpk. Suryono', 'Keluarga Ndalem Timur'], $undangan->turutMengundangWanita());
        $this->assertSame(['Keluarga Besar Bpk. Darmawan', 'Trah Mataram'], $undangan->turutMengundangPria());

        // Verifikasi tampil di halaman undangan publik
        $this->get('/akmal-aisyah-keraton?to=Tamu+VIP')
            ->assertOk()
            ->assertSee('https://instagram.com/akmal_keraton', false)
            ->assertSee('https://instagram.com/aisyah.jawa', false)
            ->assertSee('Busana batik sogan dan kebaya krem.')
            ->assertSee('#472A1C', false)
            ->assertSee('#D7BB83', false)
            ->assertSee('Keluarga Ndalem Timur')
            ->assertSee('Trah Mataram');
    }

    /**
     * Memastikan user dapat mengustomisasi foto sampul depan, pembuka, penutup,
     * dan foto per-bab cerita cinta + hashtag dari dashboard, latar undangan selalu
     * memakai bawaan tema, seluruh foto kustom disembunyikan saat Mode Tanpa Foto,
     * serta bisa dihapus bersih.
     */
    public function test_dashboard_kustomisasi_foto_lengkap_dan_foto_bab_cerita_serta_aman_mode_tanpa_foto(): void
    {
        Storage::fake('public');

        $client = Pengguna::factory()->create(['peran' => 'client']);
        $temaJawa = Tema::create([
            'nama_tema' => 'Jawa Kedaton',
            'slug' => 'jawa-kedaton',
            'kategori' => 'adat',
            'tier' => 'premium',
            'lokasi_view' => 'tema.adat-jawa.index',
            'aktif' => true,
        ]);

        $temaSunda = Tema::create([
            'nama_tema' => 'Sunda Kancana',
            'slug' => 'sunda-kancana',
            'kategori' => 'adat',
            'tier' => 'premium',
            'lokasi_view' => 'tema.sunda-heritage.index',
            'aktif' => true,
        ]);

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $temaJawa->id,
            'slug' => 'kustom-foto-lengkap',
            'nama_panggilan_pria' => 'Dimas',
            'nama_lengkap_pria' => 'Dimas Prasetya',
            'nama_panggilan_wanita' => 'Laras',
            'nama_lengkap_wanita' => 'Larasati Ningrum',
            'pengaturan' => Undangan::pengaturanBawaan(),
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(3),
        ]);

        AcaraUndangan::create([
            'undangan_id' => $undangan->id,
            'nama_acara' => 'Akad Nikah',
            'tanggal_acara' => now()->addDays(15)->toDateString(),
            'waktu_mulai' => '09:00:00',
            'waktu_selesai' => '11:00:00',
            'zona_waktu' => 'WIB',
            'nama_tempat' => 'Pendopo Agung',
            'alamat_lengkap' => 'Surakarta',
        ]);

        // 0. Halaman kelola hanya menampilkan unggahan Foto Sampul Depan (tanpa sampul latar custom)
        //    dan menyediakan unggahan khusus multi-foto Slideshow Hitung Mundur
        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola?tab=tema")
            ->assertOk()
            ->assertSee('Foto Sampul Depan')
            ->assertSee('name="foto_sampul"', false)
            ->assertDontSee('name="foto_latar_tema"', false)
            ->assertSee('Foto Slideshow Hitung Mundur')
            ->assertSee('name="foto_hitung_mundur[]"', false)
            ->assertSee('4:3 Hitung Mundur');

        // 0b. Jika hanya ada foto di Galeri (tanpa Foto Hitung Mundur), banner Hitung Mundur tidak mencuri dari Galeri
        GaleriUndangan::create([
            'undangan_id' => $undangan->id,
            'lokasi_foto' => 'undangan/galeri-uji-khusus.webp',
            'keterangan' => 'Foto Galeri Uji',
            'urutan' => 1,
        ]);
        $undangan->load('daftarGaleri');
        $this->assertTrue(DataTemaUndangan::siapkan($undangan)['fotoGaleriSlideshow']->isEmpty());
        $this->get('/kustom-foto-lengkap')
            ->assertOk()
            ->assertDontSee('alt="Momen Bahagia Dimas & Laras"', false);

        // 1. Upload foto sampul depan, pembuka, 3 foto slideshow hitung mundur, penutup + hashtag
        //    (foto_latar_tema diabaikan karena latar selalu bawaan)
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'semua',
                'nama_panggilan_pria' => 'Dimas',
                'nama_lengkap_pria' => 'Dimas Prasetya',
                'nama_panggilan_wanita' => 'Laras',
                'nama_lengkap_wanita' => 'Larasati Ningrum',
                'hashtag' => 'DimasLarasSelamanya',
                'foto_sampul' => UploadedFile::fake()->image('sampul.jpg', 900, 1200),
                'foto_pembuka' => UploadedFile::fake()->image('pembuka.jpg', 900, 1200),
                'foto_hitung_mundur_disertakan' => '1',
                'foto_hitung_mundur_items' => [
                    ['path' => '', 'file' => UploadedFile::fake()->image('hitung-mundur-1.jpg', 1200, 900)],
                    ['path' => '', 'file' => UploadedFile::fake()->image('hitung-mundur-2.jpg', 1200, 900)],
                    ['path' => '', 'file' => UploadedFile::fake()->image('hitung-mundur-3.jpg', 1200, 900)],
                ],
                'foto_penutup' => UploadedFile::fake()->image('penutup.jpg', 900, 1200),
                'foto_latar_tema' => UploadedFile::fake()->image('latar.jpg', 1000, 1400),
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHasNoErrors();

        // 2. Upload foto per-bab pada tab Cerita Cinta
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'cerita_streaming',
                'cerita_cinta' => [
                    [
                        'judul' => 'Awal Jumpa',
                        'tanggal' => '2022',
                        'cerita' => 'Bertemu pertama kali di kota pelajar.',
                        'foto_file' => UploadedFile::fake()->image('bab-1.jpg', 800, 600),
                    ],
                ],
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHasNoErrors();

        $undangan->refresh();

        $pathSampul = $undangan->pengaturan['foto_sampul'] ?? null;
        $pathPembuka = $undangan->pengaturan['foto_pembuka'] ?? null;
        $daftarPathHitungMundur = $undangan->daftarPathFotoHitungMundur();
        $pathPenutup = $undangan->pengaturan['foto_penutup'] ?? null;
        $pathBab = $undangan->pengaturan['cerita_cinta'][0]['foto'] ?? null;

        $this->assertNotEmpty($pathSampul);
        $this->assertNotEmpty($pathPembuka);
        $this->assertCount(3, $daftarPathHitungMundur);
        $this->assertNotEmpty($pathPenutup);
        $this->assertNull($undangan->pengaturan['foto_latar_tema'] ?? null);
        $this->assertNull($undangan->urlFotoLatarCustom());
        $this->assertNotEmpty($pathBab);
        $this->assertSame('#DimasLarasSelamanya', $undangan->hashtagPasangan());

        Storage::disk('public')->assertExists($pathSampul);
        Storage::disk('public')->assertExists($pathPembuka);
        foreach ($daftarPathHitungMundur as $pathHm) {
            Storage::disk('public')->assertExists($pathHm);
        }
        Storage::disk('public')->assertExists($pathPenutup);
        Storage::disk('public')->assertExists($pathBab);

        // 3. Verifikasi seluruh foto custom & slideshow 3 foto muncul di tema flagship Adat Jawa
        $this->get('/kustom-foto-lengkap')
            ->assertOk()
            ->assertSee($pathSampul, false)
            ->assertSee($pathPembuka, false)
            ->assertSee($daftarPathHitungMundur[0], false)
            ->assertSee($daftarPathHitungMundur[1], false)
            ->assertSee($daftarPathHitungMundur[2], false)
            ->assertSee('jumlah: 3', false)
            ->assertSee($pathPenutup, false)
            ->assertSee($pathBab, false)
            ->assertSee('#DimasLarasSelamanya', false);

        // 4. Verifikasi juga tampil bergantian pada tema lain (Sunda Heritage)
        $undangan->update(['tema_id' => $temaSunda->id]);
        $this->get('/kustom-foto-lengkap')
            ->assertOk()
            ->assertSee($pathSampul, false)
            ->assertSee($pathPembuka, false)
            ->assertSee($daftarPathHitungMundur[0], false)
            ->assertSee($daftarPathHitungMundur[1], false)
            ->assertSee($daftarPathHitungMundur[2], false)
            ->assertSee('jumlah: 3', false)
            ->assertSee($pathPenutup, false)
            ->assertSee($pathBab, false)
            ->assertSee('#DimasLarasSelamanya', false);

        // 4b. Jika fitur Hitung Mundur dimatikan, seluruh foto slideshow hitung mundur ikut disembunyikan
        $pengaturanNonaktif = $undangan->pengaturan;
        $pengaturanNonaktif['fitur_aktif']['hitung_mundur'] = false;
        $undangan->update(['tema_id' => $temaJawa->id, 'pengaturan' => $pengaturanNonaktif]);
        $this->get('/kustom-foto-lengkap')
            ->assertOk()
            ->assertDontSee($daftarPathHitungMundur[0], false)
            ->assertDontSee($daftarPathHitungMundur[1], false)
            ->assertDontSee($daftarPathHitungMundur[2], false);

        // 5. Mode Tanpa Foto aktif -> seluruh foto kustom disembunyikan dengan aman
        $pengaturanTf = $undangan->pengaturan;
        $pengaturanTf['fitur_aktif']['hitung_mundur'] = true;
        $pengaturanTf['tanpa_foto'] = true;
        $undangan->update(['tema_id' => $temaJawa->id, 'pengaturan' => $pengaturanTf]);

        $this->get('/kustom-foto-lengkap')
            ->assertOk()
            ->assertDontSee($pathSampul, false)
            ->assertDontSee($pathPembuka, false)
            ->assertDontSee($daftarPathHitungMundur[0], false)
            ->assertDontSee($daftarPathHitungMundur[1], false)
            ->assertDontSee($daftarPathHitungMundur[2], false)
            ->assertDontSee($pathPenutup, false)
            ->assertDontSee($pathBab, false);

        // 5b. Urutkan ulang & hapus 1 foto slideshow -> foto terhapus hilang dari storage, 2 foto tersisa tetap terurut
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'semua',
                'nama_panggilan_pria' => 'Dimas',
                'nama_lengkap_pria' => 'Dimas Prasetya',
                'nama_panggilan_wanita' => 'Laras',
                'nama_lengkap_wanita' => 'Larasati Ningrum',
                'foto_hitung_mundur_disertakan' => '1',
                'foto_hitung_mundur_items' => [
                    ['path' => $daftarPathHitungMundur[2]],
                    ['path' => $daftarPathHitungMundur[0]],
                ],
            ])
            ->assertSessionHasNoErrors();

        $undangan->refresh();
        $this->assertSame(
            [$daftarPathHitungMundur[2], $daftarPathHitungMundur[0]],
            $undangan->daftarPathFotoHitungMundur()
        );
        Storage::disk('public')->assertMissing($daftarPathHitungMundur[1]);
        Storage::disk('public')->assertExists($daftarPathHitungMundur[0]);
        Storage::disk('public')->assertExists($daftarPathHitungMundur[2]);

        // 6. Hapus foto pembuka, seluruh slideshow hitung mundur, penutup, dan foto bab cerita dari dashboard
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'semua',
                'nama_panggilan_pria' => 'Dimas',
                'nama_lengkap_pria' => 'Dimas Prasetya',
                'nama_panggilan_wanita' => 'Laras',
                'nama_lengkap_wanita' => 'Larasati Ningrum',
                'hapus_foto_pembuka' => '1',
                'foto_hitung_mundur_disertakan' => '1',
                'foto_hitung_mundur_items' => [],
                'hapus_foto_penutup' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'cerita_streaming',
                'cerita_cinta' => [
                    [
                        'judul' => 'Awal Jumpa',
                        'tanggal' => '2022',
                        'cerita' => 'Bertemu pertama kali di kota pelajar.',
                        'foto' => $pathBab,
                        'hapus_foto' => '1',
                    ],
                ],
            ])
            ->assertSessionHasNoErrors();

        $undangan->refresh();
        $this->assertNull($undangan->pengaturan['foto_pembuka'] ?? null);
        $this->assertSame([], $undangan->daftarPathFotoHitungMundur());
        $this->assertNull($undangan->pengaturan['foto_penutup'] ?? null);
        $this->assertNull($undangan->pengaturan['cerita_cinta'][0]['foto'] ?? null);

        Storage::disk('public')->assertMissing($pathPembuka);
        foreach ($daftarPathHitungMundur as $pathHm) {
            Storage::disk('public')->assertMissing($pathHm);
        }
        Storage::disk('public')->assertMissing($pathPenutup);
        Storage::disk('public')->assertMissing($pathBab);
    }

    /**
     * Memastikan seluruh 9 tema sudah memiliki arsitektur mandiri (tidak lagi berbagi kerangka tunggal)
     * serta aset WebP berlapis khusus Gelombang 2 tersedia dan dirender pada halaman demonya.
     */
    public function test_seluruh_9_tema_mandiri_dan_aset_diorama_gelombang_2_valid(): void
    {
        $asetGelombang2 = [
            'sunda-kancana' => [
                'aset-tema/sunda-heritage/gapura-priangan.webp',
            ],
            'islamic-heavenly' => [
                'aset-tema/islamic-heavenly/gerbang-mihrab.webp',
                'aset-tema/islamic-heavenly/lentera-fanous.webp',
            ],
            'luxury-noir' => [
                'aset-tema/luxury-noir/bingkai-artdeco.webp',
            ],
            'enchanted-floral' => [
                'aset-tema/enchanted-floral/daun-kanopi.webp',
            ],
        ];

        $semuaSlug = [
            'adat-jawa',
            'sunda-heritage',
            'islamic-heavenly',
            'luxury-noir',
            'enchanted-floral',
            'royal-ivory',
            'editorial-monokrom',
            'islami-syari',
            'classic-floral',
        ];

        foreach ($semuaSlug as $slug) {
            $kontenIndex = file_get_contents(resource_path("views/tema/{$slug}/index.blade.php"));
            $this->assertNotFalse($kontenIndex);
            $this->assertStringNotContainsString(
                'komponen-undangan.kerangka-tema',
                $kontenIndex,
                "Tema {$slug} seharusnya sudah mandiri dan tidak memakai kerangka-tema tunggal."
            );
        }

        foreach ($asetGelombang2 as $slug => $daftarJalur) {
            Tema::firstOrCreate(
                ['slug' => $slug],
                [
                    'nama_tema' => ucwords(str_replace('-', ' ', $slug)),
                    'kategori' => 'elegan',
                    'tier' => $slug === 'sunda-kancana' ? 'premium' : 'eksklusif',
                    'lokasi_view' => $slug === 'sunda-kancana' ? 'tema.sunda-heritage.index' : "tema.{$slug}.index",
                    'aktif' => true,
                ]
            );

            $respon = $this->get("/demo/{$slug}?kanvas=1")->assertOk();

            foreach ($daftarJalur as $jalur) {
                $penuh = public_path($jalur);
                $this->assertFileExists($penuh);
                $this->assertGreaterThan(20000, filesize($penuh));
                $respon->assertSee($jalur, false);
            }
        }
    }

    /**
     * Memastikan tema Islami Syar'i merender video motion hero Alhambra, overlay Mihrab sinkron,
     * seksi konten lengkap (slideshow, amplop buka-tutup, doa pengantin), aman pada Mode Tanpa Foto,
     * serta menampilkan poster hero-poster.webp pada katalog beranda.
     */
    public function test_islami_syari_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $this->assertFileExists(public_path('aset-tema/islami-syari/islami-syari-motion-hero.mp4'));
        $this->assertFileExists(public_path('aset-tema/islami-syari/hero-poster.webp'));

        Tema::create([
            'nama_tema' => 'Emerald Islamic',
            'slug' => 'islami-syari',
            'kategori' => 'islami',
            'tier' => 'basic',
            'harga' => 59000,
            'lokasi_view' => 'tema.islami-syari.index',
            'aktif' => true,
        ]);

        $this->get('/demo/islami-syari?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/islami-syari/islami-syari-motion-hero.mp4', false)
            ->assertSee('data-start-at="0.15"', false)
            ->assertSee('data-playback-rate="1.2"', false)
            ->assertSee('data-reveal-at="20.2"', false)
            ->assertSee('data-settled-at="22.8"', false)
            ->assertSee('putarUlangVideoHero()', false)
            ->assertSee('data-slideshow-syari', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('data-section-doa-pengantin="mihrab"', false)
            ->assertSee('Doa Untuk Pengantin', false)
            ->assertSee('RSVP &amp; Wishes', false)
            ->assertSee('data-galeri-kolase-syari', false)
            ->assertSee('aspect-[16/10]', false)
            ->assertSee('Jazakumullahu Khairan', false);

        $this->get('/demo/islami-syari?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('aset-tema/islami-syari/islami-syari-motion-hero.mp4', false)
            ->assertSee('aset-tema/islami-syari/latar-utama.webp', false)
            ->assertDontSee('sampul-islami.webp', false)
            ->assertDontSee('data-slideshow-syari', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('aset-tema/islami-syari/hero-poster.webp', false);
    }

    /**
     * Memastikan tema Islamic Heavenly merender video motion hero Celestial Night,
     * overlay bingkai safir sinkron, seksi konten lengkap (slideshow, amplop buka-tutup,
     * doa pengantin, galeri kolase bervariasi rasio), aman Mode Tanpa Foto, serta poster katalog.
     */
    public function test_islamic_heavenly_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $this->assertFileExists(public_path('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.mp4'));
        $this->assertFileExists(public_path('aset-tema/islamic-heavenly/hero-poster.webp'));

        Tema::create([
            'nama_tema' => 'Sapphire Islamic',
            'slug' => 'islamic-heavenly',
            'kategori' => 'islami',
            'tier' => 'eksklusif',
            'harga' => 119000,
            'lokasi_view' => 'tema.islamic-heavenly.index',
            'aktif' => true,
        ]);

        $responHeavenly = $this->get('/demo/islamic-heavenly?kanvas=1')
            ->assertOk()
            ->assertSee('intro-seragam-panggung', false)
            ->assertSee('data-intro-keluar="fade-halus"', false)
            ->assertSee('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.mp4', false)
            ->assertSee('data-start-at="0"', false)
            ->assertSee('data-playback-rate="1.05"', false)
            ->assertSee('data-reveal-at="16.8"', false)
            ->assertSee('data-settled-at="19.8"', false)
            ->assertSee('putarUlangVideoHero()', false)
            ->assertSee('data-slideshow-heavenly', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('data-section-doa-pengantin="celestial"', false)
            ->assertSee('Doa Untuk Pengantin', false)
            ->assertSee('RSVP &amp; Wishes', false)
            ->assertSee('data-galeri-kolase-heavenly', false)
            ->assertSee('aspect-[16/10]', false)
            ->assertSee('Jazakumullahu Khairan', false);

        // Pastikan urutan seksi selaras Islami Syar'i: Mempelai -> Slideshow -> Save The Date -> Jadwal
        $htmlHeavenly = $responHeavenly->getContent();
        $posMempelai = strpos($htmlHeavenly, 'data-layout-mempelai="celestial"');
        $posSlideshow = strpos($htmlHeavenly, 'data-slideshow-heavenly');
        $posCountdown = strpos($htmlHeavenly, 'data-layout-countdown="celestial"');
        $posAcara = strpos($htmlHeavenly, 'data-layout-acara="celestial"');
        $this->assertNotFalse($posMempelai);
        $this->assertNotFalse($posSlideshow);
        $this->assertNotFalse($posCountdown);
        $this->assertNotFalse($posAcara);
        $this->assertLessThan($posSlideshow, $posMempelai);
        $this->assertLessThan($posCountdown, $posSlideshow);
        $this->assertLessThan($posAcara, $posCountdown);

        $this->get('/demo/islamic-heavenly?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.mp4', false)
            ->assertSee('aset-tema/islamic-heavenly/latar-utama.webp', false)
            ->assertDontSee('sampul-islamic-heavenly.webp', false)
            ->assertDontSee('data-slideshow-heavenly', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('aset-tema/islamic-heavenly/hero-poster.webp', false);
    }

    /**
     * Tema Editorial Monokrom menampilkan slideshow foto monokrom transisi tepat di atas countdown
     * dan otomatis menyembunyikannya pada Mode Tanpa Foto (?tf=1).
     */
    public function test_editorial_monokrom_memiliki_slideshow_di_atas_countdown(): void
    {
        Tema::create([
            'nama_tema' => 'Editorial Monokrom',
            'slug' => 'editorial-monokrom',
            'kategori' => 'modern',
            'tier' => 'premium',
            'harga' => 79000,
            'lokasi_view' => 'tema.editorial-monokrom.index',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/editorial-monokrom?kanvas=1')
            ->assertOk()
            ->assertSee('tirai-shutter-editorial', false)
            ->assertSee('ed-tirai-foto', false)
            ->assertSee('ed-marquee-kanan', false)
            ->assertSee('modeWarnaEditorial', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('data-slideshow-editorial', false)
            ->assertSee('data-indeks-editorial', false)
            ->assertSee('data-masthead-lengket', false)
            ->assertSee('data-horizontal-editorial', false)
            ->assertSee('data-lookbook-cerita="editorial"', false)
            ->assertSee('data-lookbook-galeri="editorial"', false)
            ->assertSee('data-section-doa-pengantin="editorial"', false)
            ->assertSee('Doa Untuk Pengantin', false)
            ->assertSee('data-section-turut-mengundang="editorial"', false);

        $html = $respon->getContent();

        // Pastikan Contact Sheet galeri (x-show="modeContactSheet") tidak menjebak foto dengan data-gsap saat tersembunyi
        // serta tirai foto langsung terbuka (ed-terbuka) agar tidak tampil hitam kosong saat diklik
        $this->assertMatchesRegularExpression(
            '/x-show="modeContactSheet"[\s\S]*?ed-tirai-foto\s+ed-terbuka/',
            $html
        );
        if (preg_match('/<div[^>]+x-show="modeContactSheet"[^>]*>([\s\S]*?)<\/section>/', $html, $blokContactSheet)) {
            $this->assertStringNotContainsString('data-gsap="potret"', $blokContactSheet[1]);
        }
        $respon->assertSee('modeContactSheet = !modeContactSheet; window.SesiTemuSinema?.refresh', false);

        $posMempelai = strpos($html, 'data-layout-mempelai="editorial"');
        $posSlideshow = strpos($html, 'data-slideshow-editorial');
        $posCountdown = strpos($html, 'data-layout-countdown="editorial"');
        $posRsvp = strpos($html, 'id="buku-tamu"');
        $posDoa = strpos($html, 'data-section-doa-pengantin="editorial"');
        $posTurut = strpos($html, 'data-section-turut-mengundang="editorial"');
        $posPenutup = strpos($html, 'data-layout-penutup="editorial"');

        $this->assertNotFalse($posMempelai);
        $this->assertNotFalse($posSlideshow);
        $this->assertNotFalse($posCountdown);
        $this->assertNotFalse($posRsvp);
        $this->assertNotFalse($posDoa);
        $this->assertNotFalse($posTurut);
        $this->assertNotFalse($posPenutup);
        $this->assertLessThan($posSlideshow, $posMempelai);
        $this->assertLessThan($posCountdown, $posSlideshow);
        $this->assertLessThan($posDoa, $posRsvp);
        $this->assertLessThan($posTurut, $posDoa);
        $this->assertLessThan($posPenutup, $posTurut);

        $this->get('/demo/editorial-monokrom?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('data-slideshow-editorial', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-mockup-iphone="2"', false)
            ->assertSee('data-dynamic-island="true"', false)
            ->assertSee('aset-tema/editorial-monokrom/sampul-mockup.webp', false)
            ->assertSee('aset-tema/korean-minimalist/sampul-mockup.webp', false)
            ->assertSee('aset-tema/korean-minimalist/hero-mockup.webp', false)
            ->assertSee('35MM B&amp;W', false);
    }

    /**
     * Setiap tema memiliki lagu latar bawaan yang berbeda sesuai karakternya dan seluruh file MP3 berisi audio nyata.
     */
    public function test_setiap_tema_memiliki_musik_latar_kurasi_nyata_yang_sesuai_karakter_tema(): void
    {
        foreach (Tema::katalogMusikBawaan() as $musik) {
            $pathPenuh = public_path($musik['path_file']);
            $this->assertFileExists($pathPenuh, "File audio {$musik['path_file']} wajib tersedia.");
            $this->assertGreaterThan(500000, filesize($pathPenuh), "File audio {$musik['path_file']} wajib berisi audio utuh (>500 KB).");
        }

        $petaEkspektasi = [
            'classic-floral' => 'musik/penjaga-hati.mp3',
            'enchanted-floral' => 'musik/a-thousand-years.mp3',
            'editorial-monokrom' => 'musik/until-i-found-you.mp3',
            'noir-elegance' => 'musik/cant-help-falling-in-love.mp3',
            'ivory-elegance' => 'musik/beautiful-in-white.mp3',
            'jawa-kedaton' => 'musik/gamelan-lembut.mp3',
            'jawa-emerald' => 'musik/widodari-wedding-instrumental.mp3',
            'jawa-maroon' => 'musik/cundamani-keroncong.mp3',
            'jawa-pusaka' => 'musik/sinarengan-denny-caknan.mp3',
            'jawa-tentrem' => 'musik/niken-salindry-pujaningsih.mp3',
            'sunda-kancana' => 'musik/degung-sabilulungan.mp3',
            'bali-dewata' => 'musik/sacred-of-instrument-bali.mp3',
            'melayu-serumpun' => 'musik/zapin-melayu-instrumental.mp3',
            'islami-syari' => 'musik/wedding-nasheed-muhammad-al-muqit.mp3',
            'islamic-heavenly' => 'musik/islamic-heavenly-instrumental.mp3',
        ];

        foreach ($petaEkspektasi as $slug => $jalurMusik) {
            $lokasiView = match ($slug) {
                'jawa-kedaton' => 'tema.adat-jawa.index',
                'sunda-kancana' => 'tema.sunda-heritage.index',
                'noir-elegance' => 'tema.luxury-noir.index',
                'ivory-elegance' => 'tema.royal-ivory.index',
                default => "tema.{$slug}.index",
            };
            Tema::create([
                'nama_tema' => ucwords(str_replace('-', ' ', $slug)),
                'slug' => $slug,
                'kategori' => 'modern',
                'tier' => 'premium',
                'harga' => 79000,
                'lokasi_view' => $lokasiView,
                'aktif' => true,
            ]);

            $this->assertSame($jalurMusik, Tema::musikBawaanUntukSlug($slug));

            $this->get("/demo/{$slug}?kanvas=1")
                ->assertOk()
                ->assertSee($jalurMusik, false)
                ->assertSee('x-ref="pemutarAudio"', false);
        }
    }

    /**
     * Tema Classic Floral merender video motion hero Taman Istana Eropa 20 detik,
     * poster katalog triple-phone, slideshow foto di atas countdown, amplop buka-tutup,
     * galeri kolase bervariasi rasio, ornamen bunga pendukung, doa pengantin, turut mengundang, dan aman Mode Tanpa Foto.
     */
    public function test_classic_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $this->assertFileExists(public_path('aset-tema/classic-floral/classic-floral-motion-hero.mp4'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/classic-floral-motion-hero.webm'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/hero-poster.webp'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/bingkai-bunga-mempelai.webp'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/bunga-depan-penutup.webp'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/garland-bunga-klasik.webp'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/wisteria-gantung.webp'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/mahkota-klasik.webp'));
        $this->assertFileExists(public_path('aset-tema/classic-floral/kupu-kupu-pastel.webp'));

        Tema::create([
            'nama_tema' => 'Classic Floral',
            'slug' => 'classic-floral',
            'kategori' => 'floral',
            'tier' => 'basic',
            'harga' => 59000,
            'lokasi_view' => 'tema.classic-floral.index',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/classic-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/classic-floral/classic-floral-motion-hero.mp4', false)
            ->assertSee('aset-tema/classic-floral/bingkai-bunga-mempelai.webp', false)
            ->assertSee('aset-tema/classic-floral/bunga-depan-penutup.webp', false)
            ->assertSee('aset-tema/classic-floral/garland-bunga-klasik.webp', false)
            ->assertSee('aset-tema/classic-floral/wisteria-gantung.webp', false)
            ->assertSee('aset-tema/classic-floral/mahkota-klasik.webp', false)
            ->assertSee('aset-tema/classic-floral/kupu-kupu-pastel.webp', false)
            ->assertSee('data-start-at="0"', false)
            ->assertSee('data-playback-rate="1"', false)
            ->assertSee('data-reveal-at="10.8"', false)
            ->assertSee('data-settled-at="15.0"', false)
            ->assertSee('putarUlangVideoHero()', false)
            ->assertSee('data-slideshow-classic', false)
            ->assertSee('data-acara-paviliun-classic', false)
            ->assertSee('data-cerita-herbarium-classic', false)
            ->assertSee('M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z', false)
            ->assertSee('data-galeri-kolase-classic', false)
            ->assertSee('aspect-[16/10]', false)
            ->assertSee('aspect-[3/4]', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('RSVP &amp; Wishes', false)
            ->assertSee('data-section-doa-pengantin="klasik"', false)
            ->assertSee('Doa Untuk Pengantin', false)
            ->assertSee('data-section-turut-mengundang="klasik"', false);

        $html = $respon->getContent();
        $posMempelai = strpos($html, 'data-layout-mempelai="klasik"');
        $posSlideshow = strpos($html, 'data-slideshow-classic');
        $posCountdown = strpos($html, 'data-layout-countdown="klasik"');
        $posAcara = strpos($html, 'data-layout-acara="klasik"');
        $posRsvp = strpos($html, 'id="buku-tamu"');
        $posDoa = strpos($html, 'data-section-doa-pengantin="klasik"');
        $posTurut = strpos($html, 'data-section-turut-mengundang="klasik"');
        $posPenutup = strpos($html, 'data-layout-penutup="klasik"');

        $this->assertNotFalse($posMempelai);
        $this->assertNotFalse($posSlideshow);
        $this->assertNotFalse($posCountdown);
        $this->assertNotFalse($posAcara);
        $this->assertNotFalse($posRsvp);
        $this->assertNotFalse($posDoa);
        $this->assertNotFalse($posTurut);
        $this->assertNotFalse($posPenutup);
        $this->assertLessThan($posSlideshow, $posMempelai);
        $this->assertLessThan($posCountdown, $posSlideshow);
        $this->assertLessThan($posAcara, $posCountdown);
        $this->assertLessThan($posDoa, $posRsvp);
        $this->assertLessThan($posTurut, $posDoa);
        $this->assertLessThan($posPenutup, $posTurut);

        $this->get('/demo/classic-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('aset-tema/classic-floral/classic-floral-motion-hero.mp4', false)
            ->assertDontSee('data-slideshow-classic', false)
            ->assertDontSee('sampul-classic-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-mockup-iphone="2"', false)
            ->assertSee('aset-tema/classic-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/classic-floral/mahkota-klasik.webp', false)
            ->assertSee('aset-tema/classic-floral/sampul-mockup.webp', false);
    }

    /**
     * Tema Enchanted Floral merender video motion hero taman paviliun kaca,
     * poster katalog dual-phone, susunan seksi seragam (Mempelai -> Slideshow -> Save The Date -> Acara -> ... -> RSVP -> Doa -> Turut -> Penutup),
     * amplop buka-tutup, hamparan bunga penutup di atas footer, serta aman pada Mode Tanpa Foto.
     */
    public function test_enchanted_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/enchanted-floral-motion-hero.mp4'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/hero-poster.webp'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/bingkai-enchanted-mempelai.webp'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/garland-enchanted.webp'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/bunga-depan-penutup.webp'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/daun-kanopi.webp'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/mahkota-enchanted.webp'));
        $this->assertFileExists(public_path('aset-tema/enchanted-floral/ornamen-sudut.webp'));

        Tema::create([
            'nama_tema' => 'Enchanted Floral',
            'slug' => 'enchanted-floral',
            'kategori' => 'floral',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.enchanted-floral.index',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/enchanted-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/enchanted-floral/enchanted-floral-motion-hero.mp4', false)
            ->assertSee('aset-tema/enchanted-floral/bingkai-enchanted-mempelai.webp', false)
            ->assertSee('aset-tema/enchanted-floral/garland-enchanted.webp', false)
            ->assertSee('aset-tema/enchanted-floral/bunga-depan-penutup.webp', false)
            ->assertSee('aset-tema/enchanted-floral/daun-kanopi.webp', false)
            ->assertSee('aset-tema/enchanted-floral/mahkota-enchanted.webp', false)
            ->assertSee('data-start-at="0"', false)
            ->assertSee('data-playback-rate="1"', false)
            ->assertSee('data-reveal-at="9.8"', false)
            ->assertSee('data-settled-at="12.5"', false)
            ->assertSee('putarUlangVideoHero()', false)
            ->assertSee('data-slideshow-enchanted', false)
            ->assertSee('data-acara-paviliun-enchanted', false)
            ->assertSee('data-cerita-herbarium-enchanted', false)
            ->assertSee('data-galeri-kolase-enchanted', false)
            ->assertSee('M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z', false)
            ->assertSee('aspect-[16/10]', false)
            ->assertSee('aspect-[3/4]', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('RSVP &amp; Wishes', false)
            ->assertSee('data-section-doa-pengantin="enchanted"', false)
            ->assertSee('Doa Untuk Pengantin', false)
            ->assertSee('data-section-turut-mengundang="enchanted"', false);

        $html = $respon->getContent();
        $posMempelai = strpos($html, 'data-layout-mempelai="enchanted"');
        $posSlideshow = strpos($html, 'data-slideshow-enchanted');
        $posCountdown = strpos($html, 'data-layout-countdown="enchanted"');
        $posAcara = strpos($html, 'data-layout-acara="enchanted"');
        $posRsvp = strpos($html, 'id="buku-tamu"');
        $posDoa = strpos($html, 'data-section-doa-pengantin="enchanted"');
        $posTurut = strpos($html, 'data-section-turut-mengundang="enchanted"');
        $posPenutup = strpos($html, 'data-layout-penutup="enchanted"');

        $this->assertNotFalse($posMempelai);
        $this->assertNotFalse($posSlideshow);
        $this->assertNotFalse($posCountdown);
        $this->assertNotFalse($posAcara);
        $this->assertNotFalse($posRsvp);
        $this->assertNotFalse($posDoa);
        $this->assertNotFalse($posTurut);
        $this->assertNotFalse($posPenutup);
        $this->assertLessThan($posSlideshow, $posMempelai);
        $this->assertLessThan($posCountdown, $posSlideshow);
        $this->assertLessThan($posAcara, $posCountdown);
        $this->assertLessThan($posDoa, $posRsvp);
        $this->assertLessThan($posTurut, $posDoa);
        $this->assertLessThan($posPenutup, $posTurut);

        $this->get('/demo/enchanted-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('aset-tema/enchanted-floral/enchanted-floral-motion-hero.mp4', false)
            ->assertSee('aset-tema/enchanted-floral/bunga-depan-penutup.webp', false)
            ->assertDontSee('data-slideshow-enchanted', false)
            ->assertDontSee('sampul-enchanted-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('aset-tema/enchanted-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/enchanted-floral/mahkota-enchanted.webp', false)
            ->assertSee('aset-tema/enchanted-floral/sampul-mockup.webp', false);
    }

    public function test_rose_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $this->assertFileExists(public_path('aset-tema/rose-floral/hero-video.mp4'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/hero-video.webm'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/hero-poster.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/sampul-mockup.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/mahkota-rose.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/garland-rose.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/bingkai-rose-sampul.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/bingkai-rose-mempelai.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/bunga-sudut-rose.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/bunga-penutup-rose.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/kupu-rose.webp'));
        $this->assertFileExists(public_path('aset-tema/rose-floral/latar-hero-polos.webp'));
        $this->assertFileExists(public_path('aset-demo/sampul-rose-floral.webp'));
        $this->assertFileExists(public_path('aset-demo/galeri/rose-floral/pria.webp'));
        $this->assertFileExists(public_path('aset-demo/galeri/rose-floral/wanita.webp'));
        $this->assertFileExists(public_path('aset-demo/galeri/rose-floral/galeri-09.webp'));
        $this->assertFileExists(public_path('aset-demo/galeri/rose-floral/galeri-10.webp'));

        Tema::updateOrCreate(
            ['slug' => 'rose-floral'],
            [
                'nama_tema' => 'Rose Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.rose-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-rose-floral.webp',
                'aktif' => true,
            ],
        );

        $respon = $this->get('/demo/rose-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/rose-floral/hero-video.mp4', false)
            ->assertSee('aset-tema/rose-floral/hero-video.webm', false)
            ->assertSee('aset-tema/rose-floral/mahkota-rose.webp', false)
            ->assertSee('aset-tema/rose-floral/garland-rose.webp', false)
            ->assertSee('aset-tema/rose-floral/bingkai-rose-sampul.webp', false)
            ->assertSee('aset-tema/rose-floral/bingkai-rose-mempelai.webp', false)
            ->assertSee('aset-tema/rose-floral/bunga-penutup-rose.webp', false)
            ->assertSee('aset-tema/rose-floral/kupu-rose.webp', false)
            ->assertSee('data-start-at="0"', false)
            ->assertSee('data-reveal-at="8.2"', false)
            ->assertSee('data-settled-at="10.8"', false)
            ->assertSee('putarUlangVideoHero()', false)
            ->assertSee('data-slideshow-rose', false)
            ->assertSee('data-acara-chateau-rose', false)
            ->assertSee('data-cerita-rose-floral', false)
            ->assertSee('data-galeri-kolase-rose', false)
            ->assertSee('Buka Amplop Digital', false)
            ->assertSee('RSVP &amp; Wishes', false)
            ->assertSee('data-section-doa-pengantin="rose"', false)
            ->assertSee('data-section-turut-mengundang="rose"', false)
            ->assertSee('Alvaro', false)
            ->assertSee('Maura', false);

        $html = $respon->getContent();
        $posMempelai = strpos($html, 'data-layout-mempelai="rose"');
        $posSlideshow = strpos($html, 'data-slideshow-rose');
        $posCountdown = strpos($html, 'data-layout-countdown="rose"');
        $posAcara = strpos($html, 'data-layout-acara="rose"');
        $posRsvp = strpos($html, 'id="buku-tamu"');
        $posDoa = strpos($html, 'data-section-doa-pengantin="rose"');
        $posTurut = strpos($html, 'data-section-turut-mengundang="rose"');
        $posPenutup = strpos($html, 'data-layout-penutup="rose"');

        $this->assertNotFalse($posMempelai);
        $this->assertNotFalse($posSlideshow);
        $this->assertNotFalse($posCountdown);
        $this->assertNotFalse($posAcara);
        $this->assertNotFalse($posRsvp);
        $this->assertNotFalse($posDoa);
        $this->assertNotFalse($posTurut);
        $this->assertNotFalse($posPenutup);
        $this->assertLessThan($posSlideshow, $posMempelai);
        $this->assertLessThan($posCountdown, $posSlideshow);
        $this->assertLessThan($posAcara, $posCountdown);
        $this->assertLessThan($posDoa, $posRsvp);
        $this->assertLessThan($posTurut, $posDoa);
        $this->assertLessThan($posPenutup, $posTurut);

        $this->get('/demo/rose-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertSee('aset-tema/rose-floral/hero-video.mp4', false)
            ->assertSee('aset-tema/rose-floral/bunga-penutup-rose.webp', false)
            ->assertDontSee('data-slideshow-rose', false)
            ->assertDontSee('sampul-rose-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('aset-tema/rose-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/rose-floral/mahkota-rose.webp', false)
            ->assertSee('aset-tema/rose-floral/sampul-mockup.webp', false);
    }

    /**
     * Memastikan kedua tema kategori Elegan (luxury-noir & royal-ivory) memiliki urutan seksi,
     * slideshow transisi, laci Amplop Digital interaktif, Doa Untuk Pengantin, dan showcase poster
     * yang seragam dengan tema kategori lainnya.
     */
    public function test_kategori_elegan_luxury_noir_dan_royal_ivory_memiliki_urutan_seksi_dan_fitur_seragam(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $kasusElegan = [
            'noir-elegance' => [
                'gaya' => 'artdeco',
                'nav' => 'noir',
                'slideshow' => 'data-slideshow-noir',
                'sampul' => 'sampul-luxury.webp',
            ],
            'ivory-elegance' => [
                'gaya' => 'katedral',
                'nav' => 'ivory',
                'slideshow' => 'data-slideshow-royal',
                'sampul' => 'sampul-royal.webp',
            ],
            'burgundy-elegance' => [
                'gaya' => 'velvet',
                'nav' => 'burgundy',
                'slideshow' => 'data-slideshow-burgundy',
                'sampul' => 'sampul-burgundy.webp',
            ],
            'midnight-elegance' => [
                'gaya' => 'starlight',
                'nav' => 'midnight',
                'slideshow' => 'data-slideshow-midnight',
                'sampul' => 'sampul-midnight.webp',
            ],
            'emerald-elegance' => [
                'gaya' => 'emerald',
                'nav' => 'emerald',
                'slideshow' => 'data-slideshow-emerald',
                'sampul' => 'sampul-emerald.webp',
            ],
            'pearl-elegance' => [
                'gaya' => 'pearl',
                'nav' => 'pearl',
                'slideshow' => 'data-slideshow-pearl',
                'sampul' => 'sampul-pearl.webp',
            ],
        ];

        $semuaHashFotoElegan = [];

        foreach ($kasusElegan as $slug => $meta) {
            $gaya = $meta['gaya'];
            $nav = $meta['nav'];
            $respon = $this->get("/demo/{$slug}?kanvas=1");
            $respon->assertOk()
                ->assertSee('tirai-gulir-atas', false)
                ->assertSee("data-selendang-transisi=\"{$nav}\"", false)
                ->assertSee('data-kartu-tumpuk', false)
                ->assertSee("data-nav-elegan=\"{$nav}\"", false)
                ->assertSee('max-w-[388px]', false)
                ->assertSee('grid-cols-6', false)
                ->assertSee('bottom-[4.65rem]', false)
                ->assertDontSee('right-[4.35rem]', false)
                ->assertSee("data-galeri-reel-elegan=\"{$nav}\"", false)
                ->assertSee("data-penutup-sinematik-elegan=\"{$nav}\"", false)
                ->assertSee('Mode Geser', false)
                ->assertSee('Lihat Semua', false)
                ->assertDontSee('rounded-t-[4rem]', false)
                ->assertDontSee('rounded-t-[6rem]', false)
                ->assertSee($meta['slideshow'], false)
                ->assertSee('Buka Amplop Digital', false)
                ->assertSee('Doa Untuk Pengantin', false)
                ->assertSee('Turut Mengundang', false)
                ->assertSee("data-section-dress-code=\"{$gaya}\"", false)
                ->assertSee("data-section-doa-pengantin=\"{$gaya}\"", false)
                ->assertSee("data-section-turut-mengundang=\"{$gaya}\"", false);

            // Pastikan seluruh aset foto mempelai & 10 foto galeri tema Elegan ada, berukuran memadai, dan bebas duplikat
            $folderAset = match ($slug) {
                'noir-elegance' => 'luxury-noir',
                'ivory-elegance' => 'royal-ivory',
                default => $slug,
            };
            $daftarFileFoto = [
                "aset-demo/{$meta['sampul']}",
                "aset-demo/tema-{$folderAset}.webp",
                "aset-demo/galeri/{$folderAset}/pria.webp",
                "aset-demo/galeri/{$folderAset}/wanita.webp",
            ];
            for ($no = 1; $no <= 10; $no++) {
                $daftarFileFoto[] = sprintf('aset-demo/galeri/%s/galeri-%02d.webp', $folderAset, $no);
            }
            foreach ($daftarFileFoto as $relPath) {
                $fullPath = public_path($relPath);
                $this->assertFileExists($fullPath, "Aset {$relPath} wajib tersedia.");
                $this->assertGreaterThan(12000, filesize($fullPath), "Aset {$relPath} terlalu kecil.");
                $hash = md5_file($fullPath);
                $this->assertNotFalse($hash);
                $this->assertArrayNotHasKey($hash, $semuaHashFotoElegan, "Duplikasi file foto terdeteksi antara {$relPath} dan " . ($semuaHashFotoElegan[$hash] ?? ''));
                $semuaHashFotoElegan[$hash] = $relPath;
            }

            $html = $respon->getContent();
            $posMempelai = strpos($html, "data-layout-mempelai=\"{$gaya}\"");
            $posSlideshow = strpos($html, $meta['slideshow']);
            $posCountdown = strpos($html, "data-layout-countdown=\"{$gaya}\"");
            $posAcara = strpos($html, "data-layout-acara=\"{$gaya}\"");
            $posDressCode = strpos($html, "data-section-dress-code=\"{$gaya}\"");
            $posCerita = strpos($html, "data-layout-cerita=\"{$gaya}\"");
            $posGaleri = strpos($html, "data-layout-galeri=\"{$gaya}\"");
            $posAmplop = strpos($html, 'Buka Amplop Digital');
            $posRsvp = strpos($html, 'id="buku-tamu"');
            $posDoa = strpos($html, "data-section-doa-pengantin=\"{$gaya}\"");
            $posTurut = strpos($html, "data-section-turut-mengundang=\"{$gaya}\"");
            $posPenutup = strpos($html, "data-layout-penutup=\"{$gaya}\"");

            $this->assertNotFalse($posMempelai);
            $this->assertNotFalse($posSlideshow);
            $this->assertNotFalse($posCountdown);
            $this->assertNotFalse($posAcara);
            $this->assertNotFalse($posDressCode);
            $this->assertNotFalse($posCerita);
            $this->assertNotFalse($posGaleri);
            $this->assertNotFalse($posAmplop);
            $this->assertNotFalse($posRsvp);
            $this->assertNotFalse($posDoa);
            $this->assertNotFalse($posTurut);
            $this->assertNotFalse($posPenutup);

            $this->assertLessThan($posSlideshow, $posMempelai);
            $this->assertLessThan($posCountdown, $posSlideshow);
            $this->assertLessThan($posAcara, $posCountdown);
            $this->assertLessThan($posDressCode, $posAcara);
            $this->assertLessThan($posCerita, $posDressCode);
            $this->assertLessThan($posGaleri, $posCerita);
            $this->assertLessThan($posAmplop, $posGaleri);
            $this->assertLessThan($posRsvp, $posAmplop);
            $this->assertLessThan($posDoa, $posRsvp);
            $this->assertLessThan($posTurut, $posDoa);
            $this->assertLessThan($posPenutup, $posTurut);

            $this->get("/demo/{$slug}?kanvas=1&tf=1")
                ->assertOk()
                ->assertDontSee($meta['slideshow'], false)
                ->assertDontSee($meta['sampul'], false);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('data-mockup-iphone="2"', false)
            ->assertSee('data-iphone-frame="hero"', false)
            ->assertSee('data-iphone-frame="interior"', false)
            ->assertSee('aset-tema/luxury-noir/bingkai-artdeco.webp', false)
            ->assertSee('aset-tema/royal-ivory/ornamen-katedral.webp', false)
            ->assertSee('aset-tema/burgundy-elegance/ornamen-crest.webp', false)
            ->assertSee('aset-tema/midnight-elegance/ornamen-crest.webp', false)
            ->assertSee('aset-tema/emerald-elegance/ornamen-crest.webp', false)
            ->assertSee('aset-tema/pearl-elegance/ornamen-crest.webp', false);
    }

    public function test_jawa_tentrem_merender_video_aset_musik_dan_mode_tanpa_foto(): void
    {
        $daftarFileWajib = [
            'aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.mp4',
            'aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.webm',
            'aset-tema/jawa-tentrem/hero-poster.webp',
            'aset-tema/jawa-tentrem/hero-akhir-hd.webp',
            'aset-tema/jawa-tentrem/latar-tentrem.webp',
            'aset-tema/jawa-tentrem/gunungan-tentrem.webp',
            'aset-tema/jawa-tentrem/bunga-sudut-tentrem.webp',
            'aset-tema/jawa-tentrem/bunga-bawah-tentrem.webp',
            'aset-tema/jawa-tentrem/joglo-ukir-tentrem.webp',
            'aset-tema/jawa-tentrem/ukiran-pembatas-tentrem.webp',
            'aset-tema/jawa-tentrem/sudut-ukiran-tentrem.webp',
            'aset-tema/jawa-tentrem/lis-tentrem.webp',
            'aset-tema/jawa-tentrem/batik-tentrem-gelap.webp',
            'aset-tema/jawa-tentrem/batik-tentrem-terang.webp',
            'aset-demo/tema-jawa-tentrem.webp',
            'aset-demo/sampul-jawa-tentrem.webp',
            'aset-demo/galeri/jawa-tentrem/pria.webp',
            'aset-demo/galeri/jawa-tentrem/wanita.webp',
            'musik/niken-salindry-pujaningsih.mp3',
        ];

        foreach ($daftarFileWajib as $jalur) {
            $this->assertFileExists(public_path($jalur), "Aset Jawa Tentrem {$jalur} wajib ada.");
        }

        Tema::create([
            'nama_tema' => 'Jawa Tentrem',
            'slug' => 'jawa-tentrem',
            'kategori' => 'adat',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.jawa-tentrem.index',
            'gambar_pratinjau' => 'aset-demo/tema-jawa-tentrem.webp',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/jawa-tentrem?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.mp4', false)
            ->assertSee('aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.webm', false)
            ->assertSee('aset-tema/jawa-tentrem/gunungan-tentrem.webp', false)
            ->assertSee('aset-tema/jawa-tentrem/bunga-bawah-tentrem.webp', false)
            ->assertSee('aset-tema/jawa-tentrem/joglo-ukir-tentrem.webp', false)
            ->assertSee('aset-demo/galeri/jawa-tentrem/pria.webp', false)
            ->assertSee('aset-demo/galeri/jawa-tentrem/wanita.webp', false)
            ->assertSee('musik/niken-salindry-pujaningsih.mp3', false)
            ->assertSee('Raka', false)
            ->assertSee('Kinanti', false)
            ->assertSee('data-section-pembuka="tentrem"', false)
            ->assertSee('data-layout-mempelai="tentrem"', false)
            ->assertSee('data-layout-countdown="tentrem"', false)
            ->assertSee('data-layout-acara="tentrem"', false)
            ->assertSee('data-layout-cerita="tentrem"', false)
            ->assertSee('data-layout-galeri="tentrem"', false)
            ->assertSee('data-layout-penutup="tentrem"', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-section-pembuka="tentrem"'),
            strpos($html, 'data-layout-mempelai="tentrem"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="tentrem"'),
            strpos($html, 'data-layout-acara="tentrem"'),
            strpos($html, 'data-section-dress-code="tentrem"'),
            strpos($html, 'data-layout-cerita="tentrem"'),
            strpos($html, 'data-layout-galeri="tentrem"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="tentrem"'),
            strpos($html, 'data-section-turut-mengundang="tentrem"'),
            strpos($html, 'data-layout-penutup="tentrem"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Jawa Tentrem.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/jawa-tentrem?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/jawa-tentrem/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-jawa-tentrem.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Jawa Tentrem', false)
            ->assertSee('aset-tema/jawa-tentrem/hero-poster.webp', false)
            ->assertSee('aset-tema/jawa-tentrem/sampul-mockup.webp', false);
    }

    public function test_bali_dewata_merender_video_aset_musik_dan_mode_tanpa_foto(): void
    {
        $daftarFileWajib = [
            'aset-tema/bali-dewata/bali-dewata-motion-hero.mp4',
            'aset-tema/bali-dewata/bali-dewata-motion-hero.webm',
            'aset-tema/bali-dewata/hero-poster.webp',
            'aset-tema/bali-dewata/hero-akhir-hd.webp',
            'aset-tema/bali-dewata/latar-bali.webp',
            'aset-tema/bali-dewata/pura-meru-bali.webp',
            'aset-tema/bali-dewata/anggrek-sudut-bali.webp',
            'aset-tema/bali-dewata/anggrek-bawah-bali.webp',
            'aset-tema/bali-dewata/candi-ukir-bali.webp',
            'aset-tema/bali-dewata/ukiran-pembatas-bali.webp',
            'aset-tema/bali-dewata/sudut-ukiran-bali.webp',
            'aset-tema/bali-dewata/lis-bali.webp',
            'aset-tema/bali-dewata/songket-bali-gelap.webp',
            'aset-tema/bali-dewata/songket-bali-terang.webp',
            'aset-demo/tema-bali-dewata.webp',
            'aset-demo/sampul-bali-dewata.webp',
            'aset-demo/galeri/bali-dewata/pria.webp',
            'aset-demo/galeri/bali-dewata/wanita.webp',
            'musik/sacred-of-instrument-bali.mp3',
        ];

        foreach ($daftarFileWajib as $jalur) {
            $this->assertFileExists(public_path($jalur), "Aset Bali Dewata {$jalur} wajib ada.");
        }

        Tema::create([
            'nama_tema' => 'Bali Dewata',
            'slug' => 'bali-dewata',
            'kategori' => 'adat',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.bali-dewata.index',
            'gambar_pratinjau' => 'aset-demo/tema-bali-dewata.webp',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/bali-dewata?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/bali-dewata/bali-dewata-motion-hero.mp4', false)
            ->assertSee('aset-tema/bali-dewata/bali-dewata-motion-hero.webm', false)
            ->assertSee('aset-tema/bali-dewata/pura-meru-bali.webp', false)
            ->assertSee('aset-tema/bali-dewata/anggrek-bawah-bali.webp', false)
            ->assertSee('aset-tema/bali-dewata/candi-ukir-bali.webp', false)
            ->assertSee('aset-demo/galeri/bali-dewata/pria.webp', false)
            ->assertSee('aset-demo/galeri/bali-dewata/wanita.webp', false)
            ->assertSee('musik/sacred-of-instrument-bali.mp3', false)
            ->assertSee('Putu', false)
            ->assertSee('Ayu', false)
            ->assertSee('data-section-pembuka="bali-dewata"', false)
            ->assertSee('data-layout-mempelai="bali-dewata"', false)
            ->assertSee('data-layout-countdown="bali-dewata"', false)
            ->assertSee('data-layout-acara="bali-dewata"', false)
            ->assertSee('data-layout-cerita="bali-dewata"', false)
            ->assertSee('data-layout-galeri="bali-dewata"', false)
            ->assertSee('data-layout-penutup="bali-dewata"', false)
            ->assertDontSee('aset-tema/jawa-', false)
            ->assertDontSee('aset-tema/sunda-', false)
            ->assertDontSee('aset-tema/adat-', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-section-pembuka="bali-dewata"'),
            strpos($html, 'data-layout-mempelai="bali-dewata"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="bali-dewata"'),
            strpos($html, 'data-layout-acara="bali-dewata"'),
            strpos($html, 'data-section-dress-code="bali-dewata"'),
            strpos($html, 'data-layout-cerita="bali-dewata"'),
            strpos($html, 'data-layout-galeri="bali-dewata"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="bali-dewata"'),
            strpos($html, 'data-section-turut-mengundang="bali-dewata"'),
            strpos($html, 'data-layout-penutup="bali-dewata"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Bali Dewata.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/bali-dewata?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/bali-dewata/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-bali-dewata.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bali Dewata', false)
            ->assertSee('aset-tema/bali-dewata/hero-poster.webp', false)
            ->assertSee('aset-tema/bali-dewata/sampul-mockup.webp', false);
    }

    public function test_melayu_serumpun_merender_video_aset_musik_dan_mode_tanpa_foto(): void
    {
        $daftarFileWajib = [
            'aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.mp4',
            'aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.webm',
            'aset-tema/melayu-serumpun/hero-poster.webp',
            'aset-tema/melayu-serumpun/hero-akhir-hd.webp',
            'aset-tema/melayu-serumpun/sampul-mockup.webp',
            'aset-tema/melayu-serumpun/latar-melayu.webp',
            'aset-tema/melayu-serumpun/rumah-melayu-crest.webp',
            'aset-tema/melayu-serumpun/bunga-sudut-melayu.webp',
            'aset-tema/melayu-serumpun/bunga-bawah-melayu.webp',
            'aset-tema/melayu-serumpun/siluet-rumah-melayu.webp',
            'aset-tema/melayu-serumpun/ukiran-melayu-pembatas.webp',
            'aset-tema/melayu-serumpun/sudut-ukiran-melayu.webp',
            'aset-tema/melayu-serumpun/lis-melayu.webp',
            'aset-tema/melayu-serumpun/songket-melayu-gelap.webp',
            'aset-tema/melayu-serumpun/songket-melayu-terang.webp',
            'aset-demo/tema-melayu-serumpun.webp',
            'aset-demo/sampul-melayu-serumpun.webp',
            'aset-demo/galeri/melayu-serumpun/pria.webp',
            'aset-demo/galeri/melayu-serumpun/wanita.webp',
            'aset-demo/galeri/melayu-serumpun/galeri-01.webp',
            'aset-demo/galeri/melayu-serumpun/galeri-10.webp',
            'musik/zapin-melayu-instrumental.mp3',
        ];

        foreach ($daftarFileWajib as $jalur) {
            $this->assertFileExists(public_path($jalur), "Aset Melayu Serumpun {$jalur} wajib ada.");
        }

        Tema::create([
            'nama_tema' => 'Melayu Serumpun',
            'slug' => 'melayu-serumpun',
            'kategori' => 'adat',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.melayu-serumpun.index',
            'gambar_pratinjau' => 'aset-demo/tema-melayu-serumpun.webp',
            'aktif' => true,
        ]);

        $respon = $this->get('/demo/melayu-serumpun?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.mp4', false)
            ->assertSee('aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.webm', false)
            ->assertSee('aset-tema/melayu-serumpun/rumah-melayu-crest.webp', false)
            ->assertSee('aset-tema/melayu-serumpun/bunga-bawah-melayu.webp', false)
            ->assertSee('aset-tema/melayu-serumpun/siluet-rumah-melayu.webp', false)
            ->assertSee('aset-demo/galeri/melayu-serumpun/pria.webp', false)
            ->assertSee('aset-demo/galeri/melayu-serumpun/wanita.webp', false)
            ->assertSee('musik/zapin-melayu-instrumental.mp3', false)
            ->assertSee('Raihan', false)
            ->assertSee('Aisyah', false)
            ->assertSee('data-section-pembuka="melayu-serumpun"', false)
            ->assertSee('data-layout-mempelai="melayu-serumpun"', false)
            ->assertSee('data-layout-countdown="melayu-serumpun"', false)
            ->assertSee('data-layout-acara="melayu-serumpun"', false)
            ->assertSee('data-layout-cerita="melayu-serumpun"', false)
            ->assertSee('data-layout-galeri="melayu-serumpun"', false)
            ->assertSee('data-layout-penutup="melayu-serumpun"', false)
            ->assertDontSee('aset-tema/jawa-', false)
            ->assertDontSee('aset-tema/sunda-', false)
            ->assertDontSee('aset-tema/adat-', false)
            ->assertDontSee('aset-tema/bali-', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-section-pembuka="melayu-serumpun"'),
            strpos($html, 'data-layout-mempelai="melayu-serumpun"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="melayu-serumpun"'),
            strpos($html, 'data-layout-acara="melayu-serumpun"'),
            strpos($html, 'data-section-dress-code="melayu-serumpun"'),
            strpos($html, 'data-layout-cerita="melayu-serumpun"'),
            strpos($html, 'data-layout-galeri="melayu-serumpun"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="melayu-serumpun"'),
            strpos($html, 'data-section-turut-mengundang="melayu-serumpun"'),
            strpos($html, 'data-layout-penutup="melayu-serumpun"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Melayu Serumpun.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/melayu-serumpun?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/melayu-serumpun/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-melayu-serumpun.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Melayu Serumpun', false)
            ->assertSee('aset-tema/melayu-serumpun/hero-poster.webp', false)
            ->assertSee('aset-tema/melayu-serumpun/sampul-mockup.webp', false);
    }

    public function test_azure_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $daftarFileWajib = [
            'aset-tema/azure-floral/hero-video.mp4',
            'aset-tema/azure-floral/hero-video.webm',
            'aset-tema/azure-floral/hero-poster.webp',
            'aset-tema/azure-floral/sampul-mockup.webp',
            'aset-tema/azure-floral/latar-hero-polos.webp',
            'aset-tema/azure-floral/latar-utama.webp',
            'aset-tema/azure-floral/mahkota-azure.webp',
            'aset-tema/azure-floral/garland-azure.webp',
            'aset-tema/azure-floral/bingkai-azure-sampul.webp',
            'aset-tema/azure-floral/bingkai-azure-mempelai.webp',
            'aset-tema/azure-floral/bunga-sudut-azure.webp',
            'aset-tema/azure-floral/bunga-penutup-azure.webp',
            'aset-tema/azure-floral/merak-azure.webp',
            'aset-demo/tema-azure-floral.webp',
            'aset-demo/sampul-azure-floral.webp',
            'aset-demo/galeri/azure-floral/pria.webp',
            'aset-demo/galeri/azure-floral/wanita.webp',
            'aset-demo/galeri/azure-floral/galeri-01.webp',
            'aset-demo/galeri/azure-floral/galeri-10.webp',
        ];

        foreach ($daftarFileWajib as $jalur) {
            $this->assertFileExists(public_path($jalur), "Aset Azure Floral {$jalur} wajib ada.");
        }

        Tema::updateOrCreate(
            ['slug' => 'azure-floral'],
            [
                'nama_tema' => 'Azure Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.azure-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-azure-floral.webp',
                'aktif' => true,
            ]
        );

        $respon = $this->get('/demo/azure-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/azure-floral/hero-video.mp4', false)
            ->assertSee('aset-tema/azure-floral/hero-video.webm', false)
            ->assertSee('aset-tema/azure-floral/latar-hero-polos.webp', false)
            ->assertSee('aset-tema/azure-floral/mahkota-azure.webp', false)
            ->assertSee('aset-tema/azure-floral/bingkai-azure-sampul.webp', false)
            ->assertSee('aset-tema/azure-floral/bingkai-azure-mempelai.webp', false)
            ->assertSee('aset-tema/azure-floral/merak-azure.webp', false)
            ->assertSee('aset-demo/galeri/azure-floral/pria.webp', false)
            ->assertSee('aset-demo/galeri/azure-floral/wanita.webp', false)
            ->assertSee('aset-demo/galeri/azure-floral/galeri-10.webp', false)
            ->assertSee('Kevan', false)
            ->assertSee('Elara', false)
            ->assertSee('data-section-pembuka="azure"', false)
            ->assertSee('data-layout-mempelai="azure"', false)
            ->assertSee('data-layout-countdown="azure"', false)
            ->assertSee('data-layout-acara="azure"', false)
            ->assertSee('data-layout-cerita="azure"', false)
            ->assertSee('data-layout-galeri="azure"', false)
            ->assertSee('data-layout-penutup="azure"', false)
            ->assertSee('data-alur-cerita', false)
            ->assertDontSee('aset-tema/classic-floral/', false)
            ->assertDontSee('aset-tema/enchanted-floral/', false)
            ->assertDontSee('aset-tema/rose-floral/', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-section-pembuka="azure"'),
            strpos($html, 'data-layout-mempelai="azure"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="azure"'),
            strpos($html, 'data-layout-acara="azure"'),
            strpos($html, 'data-section-dress-code="azure"'),
            strpos($html, 'data-cerita-azure-floral'),
            strpos($html, 'data-layout-galeri="azure"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="azure"'),
            strpos($html, 'data-section-turut-mengundang="azure"'),
            strpos($html, 'data-layout-penutup="azure"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Azure Floral.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/azure-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/azure-floral/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-azure-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Azure Floral', false)
            ->assertSee('aset-tema/azure-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/azure-floral/sampul-mockup.webp', false);
    }

    public function test_sapphire_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        $daftarFileWajib = [
            'aset-tema/sapphire-floral/hero-video.mp4',
            'aset-tema/sapphire-floral/hero-video.webm',
            'aset-tema/sapphire-floral/hero-poster.webp',
            'aset-tema/sapphire-floral/sampul-mockup.webp',
            'aset-tema/sapphire-floral/latar-hero-polos.webp',
            'aset-tema/sapphire-floral/latar-utama.webp',
            'aset-tema/sapphire-floral/mahkota-sapphire.webp',
            'aset-tema/sapphire-floral/garland-sapphire.webp',
            'aset-tema/sapphire-floral/bingkai-sapphire-sampul.webp',
            'aset-tema/sapphire-floral/bingkai-sapphire-mempelai.webp',
            'aset-tema/sapphire-floral/bunga-sudut-sapphire.webp',
            'aset-tema/sapphire-floral/bunga-penutup-sapphire.webp',
            'aset-tema/sapphire-floral/mawar-aksen-sapphire.webp',
            'aset-demo/tema-sapphire-floral.webp',
            'aset-demo/sampul-sapphire-floral.webp',
            'aset-demo/galeri/sapphire-floral/pria.webp',
            'aset-demo/galeri/sapphire-floral/wanita.webp',
            'aset-demo/galeri/sapphire-floral/galeri-01.webp',
            'aset-demo/galeri/sapphire-floral/galeri-10.webp',
        ];

        foreach ($daftarFileWajib as $jalur) {
            $this->assertFileExists(public_path($jalur), "Aset Sapphire Floral {$jalur} wajib ada.");
        }

        Tema::updateOrCreate(
            ['slug' => 'sapphire-floral'],
            [
                'nama_tema' => 'Sapphire Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.sapphire-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-sapphire-floral.webp',
                'aktif' => true,
            ]
        );

        $respon = $this->get('/demo/sapphire-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/sapphire-floral/hero-video.mp4', false)
            ->assertSee('aset-tema/sapphire-floral/hero-video.webm', false)
            ->assertSee('aset-tema/sapphire-floral/latar-hero-polos.webp', false)
            ->assertSee('aset-tema/sapphire-floral/mahkota-sapphire.webp', false)
            ->assertSee('aset-tema/sapphire-floral/bingkai-sapphire-sampul.webp', false)
            ->assertSee('aset-tema/sapphire-floral/bunga-sudut-sapphire.webp', false)
            ->assertSee('aset-tema/sapphire-floral/mawar-aksen-sapphire.webp', false)
            ->assertSee('aset-demo/galeri/sapphire-floral/pria.webp', false)
            ->assertSee('aset-demo/galeri/sapphire-floral/wanita.webp', false)
            ->assertSee('aset-demo/galeri/sapphire-floral/galeri-10.webp', false)
            ->assertSee('Damian', false)
            ->assertSee('Clarissa', false)
            ->assertSee('data-section-pembuka="sapphire"', false)
            ->assertSee('data-layout-mempelai="sapphire"', false)
            ->assertSee('data-layout-countdown="sapphire"', false)
            ->assertSee('data-layout-acara="sapphire"', false)
            ->assertSee('data-cerita-sapphire-floral', false)
            ->assertSee('data-layout-galeri="sapphire"', false)
            ->assertSee('data-layout-penutup="sapphire"', false)
            ->assertSee('data-alur-cerita', false)
            ->assertDontSee('aset-tema/classic-floral/', false)
            ->assertDontSee('aset-tema/enchanted-floral/', false)
            ->assertDontSee('aset-tema/rose-floral/', false)
            ->assertDontSee('aset-tema/azure-floral/', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-section-pembuka="sapphire"'),
            strpos($html, 'data-layout-mempelai="sapphire"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="sapphire"'),
            strpos($html, 'data-layout-acara="sapphire"'),
            strpos($html, 'data-section-dress-code="sapphire"'),
            strpos($html, 'data-cerita-sapphire-floral'),
            strpos($html, 'data-layout-galeri="sapphire"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="sapphire"'),
            strpos($html, 'data-section-turut-mengundang="sapphire"'),
            strpos($html, 'data-layout-penutup="sapphire"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Sapphire Floral.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/sapphire-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/sapphire-floral/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-sapphire-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sapphire Floral', false)
            ->assertSee('aset-tema/sapphire-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/sapphire-floral/sampul-mockup.webp', false);
    }

    public function test_vintage_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        Tema::updateOrCreate(
            ['slug' => 'vintage-floral'],
            [
                'nama_tema' => 'Vintage Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.vintage-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-vintage-floral.webp',
                'aktif' => true,
            ]
        );

        $respon = $this->get('/demo/vintage-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/vintage-floral/hero-video.mp4', false)
            ->assertSee('aset-tema/vintage-floral/hero-video.webm', false)
            ->assertSee('aset-tema/vintage-floral/latar-hero-polos.webp', false)
            ->assertSee('aset-tema/vintage-floral/mahkota-vintage.webp', false)
            ->assertSee('aset-tema/vintage-floral/bingkai-vintage-sampul.webp', false)
            ->assertSee('aset-tema/vintage-floral/bingkai-vintage-mempelai.webp', false)
            ->assertSee('aset-tema/vintage-floral/kupu-vintage.webp', false)
            ->assertSee('aset-demo/galeri/vintage-floral/pria.webp', false)
            ->assertSee('aset-demo/galeri/vintage-floral/wanita.webp', false)
            ->assertSee('aset-demo/galeri/vintage-floral/galeri-10.webp', false)
            ->assertSee('Julian', false)
            ->assertSee('Amara', false)
            ->assertSee('data-section-pembuka="vintage"', false)
            ->assertSee('data-layout-mempelai="vintage"', false)
            ->assertSee('data-layout-countdown="vintage"', false)
            ->assertSee('data-layout-acara="vintage"', false)
            ->assertSee('data-cerita-vintage-floral', false)
            ->assertSee('data-layout-galeri="vintage"', false)
            ->assertSee('data-layout-penutup="vintage"', false)
            ->assertSee('data-alur-cerita', false)
            ->assertDontSee('aset-tema/classic-floral/', false)
            ->assertDontSee('aset-tema/enchanted-floral/', false)
            ->assertDontSee('aset-tema/rose-floral/', false)
            ->assertDontSee('aset-tema/azure-floral/', false)
            ->assertDontSee('aset-tema/sapphire-floral/', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-section-pembuka="vintage"'),
            strpos($html, 'data-layout-mempelai="vintage"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="vintage"'),
            strpos($html, 'data-layout-acara="vintage"'),
            strpos($html, 'data-section-dress-code="vintage"'),
            strpos($html, 'data-cerita-vintage-floral'),
            strpos($html, 'data-layout-galeri="vintage"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="vintage"'),
            strpos($html, 'data-section-turut-mengundang="vintage"'),
            strpos($html, 'data-layout-penutup="vintage"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Vintage Floral.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/vintage-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/vintage-floral/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-vintage-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Vintage Floral', false)
            ->assertSee('aset-tema/vintage-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/vintage-floral/sampul-mockup.webp', false);
    }

    public function test_golden_floral_merender_video_hero_poster_dan_seksi_lengkap(): void
    {
        Tema::updateOrCreate(
            ['slug' => 'golden-floral'],
            [
                'nama_tema' => 'Golden Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.golden-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-golden-floral.webp',
                'aktif' => true,
            ]
        );

        $respon = $this->get('/demo/golden-floral?kanvas=1')
            ->assertOk()
            ->assertSee('aset-tema/golden-floral/hero-video.mp4', false)
            ->assertSee('aset-tema/golden-floral/hero-video.webm', false)
            ->assertSee('aset-tema/golden-floral/latar-hero-polos.webp', false)
            ->assertSee('aset-tema/golden-floral/mahkota-golden.webp', false)
            ->assertSee('aset-tema/golden-floral/bingkai-golden-sampul.webp', false)
            ->assertSee('aset-tema/golden-floral/bunga-aksen-golden.webp', false)
            ->assertSee('aset-tema/golden-floral/bunga-penutup-golden.webp', false)
            ->assertSee('aset-tema/golden-floral/merak-golden.webp', false)
            ->assertSee('aset-demo/galeri/golden-floral/pria.webp', false)
            ->assertSee('aset-demo/galeri/golden-floral/wanita.webp', false)
            ->assertSee('aset-demo/galeri/golden-floral/galeri-10.webp', false)
            ->assertSee('Adrian', false)
            ->assertSee('Aurelia', false)
            ->assertSee('data-layout-pembuka="golden"', false)
            ->assertSee('data-layout-mempelai="golden"', false)
            ->assertSee('data-layout-countdown="golden"', false)
            ->assertSee('data-layout-acara="golden"', false)
            ->assertSee('data-cerita-golden-floral', false)
            ->assertSee('data-layout-galeri="golden"', false)
            ->assertSee('data-layout-penutup="golden"', false)
            ->assertSee('data-alur-cerita', false)
            ->assertDontSee('aset-tema/classic-floral/', false)
            ->assertDontSee('aset-tema/enchanted-floral/', false)
            ->assertDontSee('aset-tema/rose-floral/', false)
            ->assertDontSee('aset-tema/azure-floral/', false)
            ->assertDontSee('aset-tema/sapphire-floral/', false)
            ->assertDontSee('aset-tema/vintage-floral/', false);

        $html = $respon->getContent();
        $urutan = [
            strpos($html, 'data-layout-pembuka="golden"'),
            strpos($html, 'data-layout-mempelai="golden"'),
            strpos($html, 'slideshowGaleri('),
            strpos($html, 'data-layout-countdown="golden"'),
            strpos($html, 'data-layout-acara="golden"'),
            strpos($html, 'data-section-dress-code="golden"'),
            strpos($html, 'data-cerita-golden-floral'),
            strpos($html, 'data-layout-galeri="golden"'),
            strpos($html, 'data-layout-amplop'),
            strpos($html, 'id="buku-tamu"'),
            strpos($html, 'data-section-doa-pengantin="golden"'),
            strpos($html, 'data-section-turut-mengundang="golden"'),
            strpos($html, 'data-layout-penutup="golden"'),
        ];

        for ($i = 0; $i < count($urutan); $i++) {
            $this->assertNotFalse($urutan[$i], "Seksi ke-{$i} harus terender pada tema Golden Floral.");
            if ($i > 0) {
                $this->assertGreaterThan($urutan[$i - 1], $urutan[$i], "Urutan seksi ke-{$i} harus setelah seksi sebelumnya.");
            }
        }

        $this->get('/demo/golden-floral?kanvas=1&tf=1')
            ->assertOk()
            ->assertDontSee('aset-demo/galeri/golden-floral/pria.webp', false)
            ->assertDontSee('aset-demo/sampul-golden-floral.webp', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Golden Floral', false)
            ->assertSee('aset-tema/golden-floral/hero-poster.webp', false)
            ->assertSee('aset-tema/golden-floral/sampul-mockup.webp', false);
    }
}
