@extends('layouts.aplikasi')

@section('judul', 'SesiTemu | Undangan Digital Modern')

@section('konten')
    @php
        $durasiTampil = $durasiAktifBulan ?? \App\Support\PengaturanSesiTemu::masaAktifBulan();
        $daftarFilterJson = $daftarTema
            ->map(
                fn($t) => [
                    'kategori' => $t->kategoriKode(),
                    'nama' => $t->nama_tema . ' ' . $t->kategoriLabel(),
                ],
            )
            ->values();

        $slugHeroJawa =
            $daftarTema->firstWhere('slug', 'jawa-kedaton')?->slug ??
            ($daftarTema->firstWhere('slug', 'adat-jawa')?->slug ?? ($daftarTema->first()?->slug ?? 'jawa-kedaton'));
        $slugHeroSunda =
            $daftarTema->firstWhere('slug', 'sunda-kancana')?->slug ??
            ($daftarTema->firstWhere('slug', 'sunda-heritage')?->slug ??
                ($daftarTema->skip(1)->first()?->slug ?? ($daftarTema->first()?->slug ?? 'sunda-kancana')));
        $slugHeroSyari =
            $daftarTema->firstWhere('slug', 'islami-syari')?->slug ??
            ($daftarTema->skip(2)->first()?->slug ?? ($daftarTema->first()?->slug ?? 'islami-syari'));

        $fallbackHeroSlides = [
            [
                'slug' => $slugHeroJawa,
                'url_demo_foto' => route('tema.demo', ['slugTema' => $slugHeroJawa]),
                'url_demo_tanpa_foto' => route('tema.demo', ['slugTema' => $slugHeroJawa, 'tf' => 1]),
                'label' => 'Adat Jawa',
                'tagline' => 'The Wedding Of',
                'nama_tema' =>
                    $daftarTema->firstWhere('slug', 'jawa-kedaton')?->nama_tema ??
                    ($daftarTema->firstWhere('slug', 'adat-jawa')?->nama_tema ?? 'Jawa Kedaton'),
                'pria' => 'Satria',
                'wanita' => 'Kinasih',
                'pasangan' => 'Satria & Kinasih',
                'domain' => 'sesitemu.id/satria-kinasih',
                'tanggal' => '28 . 12 . 2026',
                'gambar' => asset('aset-tema/adat-jawa/hero-poster.webp?v=6'),
                'gelap' => true,
                'titanium' => 'desert',
                'posisi_teks' => 'inset-x-[17%] top-[20%] bottom-[44%]',
                'latar_bg' => '#3E2519',
                'warna_teks' => '#F3E5AB',
                'warna_aksen' => '#FFF8EC',
                'warna_garis' => '#D7BB83',
                'kartu_tamu_kelas' => 'bg-[#2B180F]/84 border-[#D7BB83]/60 text-[#FFFAF5] shadow-lg',
                'tombol_kelas' => 'bg-gradient-to-r from-[#DFC078] to-[#C59B43] text-[#2B180F] hover:brightness-105',
            ],
            [
                'slug' => $slugHeroSunda,
                'url_demo_foto' => route('tema.demo', ['slugTema' => $slugHeroSunda]),
                'url_demo_tanpa_foto' => route('tema.demo', ['slugTema' => $slugHeroSunda, 'tf' => 1]),
                'label' => 'Sunda',
                'tagline' => 'Wilujeng Sumping',
                'nama_tema' =>
                    $daftarTema->firstWhere('slug', 'sunda-kancana')?->nama_tema ??
                    ($daftarTema->firstWhere('slug', 'sunda-heritage')?->nama_tema ?? 'Sunda Kancana'),
                'pria' => 'Bagja',
                'wanita' => 'Nenden',
                'pasangan' => 'Bagja & Nenden',
                'domain' => 'sesitemu.id/bagja-nenden',
                'tanggal' => '19 . 12 . 2026',
                'gambar' => asset('aset-tema/sunda-heritage/hero-poster.webp'),
                'gelap' => true,
                'titanium' => 'desert',
                'posisi_teks' => 'inset-x-[18%] top-[18%] bottom-[43%]',
                'latar_bg' => '#3E1212',
                'warna_teks' => '#FFFDF8',
                'warna_aksen' => '#F3E5AB',
                'warna_garis' => '#E7C87D',
                'kartu_tamu_kelas' => 'bg-[#351010]/85 border-[#E7C87D]/60 text-[#FAF4E8] shadow-lg',
                'tombol_kelas' => 'bg-gradient-to-r from-[#E7C87D] to-[#C59B43] text-[#351010] hover:brightness-105',
            ],
            [
                'slug' => $slugHeroSyari,
                'url_demo_foto' => route('tema.demo', ['slugTema' => $slugHeroSyari]),
                'url_demo_tanpa_foto' => route('tema.demo', ['slugTema' => $slugHeroSyari, 'tf' => 1]),
                'label' => "Islami Syar'i",
                'tagline' => 'Walimatul Ursy',
                'nama_tema' => $daftarTema->firstWhere('slug', 'islami-syari')?->nama_tema ?? 'Islami Syari Emerald',
                'pria' => 'Zayd',
                'wanita' => 'Fatimah',
                'pasangan' => 'Zayd & Fatimah',
                'domain' => 'sesitemu.id/zayd-fatimah',
                'tanggal' => '26 . 12 . 2026',
                'gambar' => asset('aset-tema/islami-syari/hero-poster.webp'),
                'gelap' => true,
                'titanium' => 'natural',
                'posisi_teks' => 'inset-x-[20%] top-[18%] bottom-[47%]',
                'latar_bg' => '#0E3A36',
                'warna_teks' => '#FFFDF8',
                'warna_aksen' => '#E6D19C',
                'warna_garis' => '#E6D19C',
                'kartu_tamu_kelas' => 'bg-[#0A2B28]/86 border-[#C5A059]/60 text-[#F7FBF8] shadow-lg',
                'tombol_kelas' => 'bg-gradient-to-r from-[#EFE0B4] to-[#C5A059] text-[#092623] hover:brightness-105',
            ],
        ];

        $tabAwalMobile = in_array(request()->query('tab'), ['beranda', 'tema', 'paket'], true)
            ? request()->query('tab')
            : 'beranda';
        $subTabAwalPaket = in_array(request()->query('sub'), ['harga', 'faq'], true)
            ? request()->query('sub')
            : 'harga';
        $bukaSheetAwal = session('saran_link') || $errors->has('slug') || request()->boolean('buat') ? 'true' : 'false';
    @endphp

    <div x-data="{
        seksiAktif: 'beranda',
        tabMobile: @js($tabAwalMobile),
        subTabPaket: @js($subTabAwalPaket),
        sheetBuatTerbuka: {{ $bukaSheetAwal }},
        kategoriAktif: 'semua',
        kataCariTema: '',
        previewTerbukaId: null,
        heroPreviewTerbuka: false,
        sampulLightboxSlug: null,
        daftarFilter: @js($daftarFilterJson),
        heroTemaIndex: 0,
        heroSlides: @js($fallbackHeroSlides),
        semuaFiturMobile: false,
        faqAktif: -1,
        bukaTabMobile(tab, sub = null) {
            this.tabMobile = tab;
            if (sub) {
                this.subTabPaket = sub;
            }
            this.previewTerbukaId = null;
            this.heroPreviewTerbuka = false;
            if (window.innerWidth < 768) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        get heroSlideAktif() {
            return this.heroSlides[this.heroTemaIndex] ?? this.heroSlides[0];
        },
        get heroSlideKiriIdx() {
            return (this.heroTemaIndex + 1) % this.heroSlides.length;
        },
        get heroSlideKiri() {
            return this.heroSlides[this.heroSlideKiriIdx] ?? this.heroSlides[1];
        },
        get heroSlideKananIdx() {
            return (this.heroTemaIndex + 2) % this.heroSlides.length;
        },
        get heroSlideKanan() {
            return this.heroSlides[this.heroSlideKananIdx] ?? this.heroSlides[2];
        },
        temaCocok(kategori, nama = '') {
            const cocokKategori = this.kategoriAktif === 'semua' || this.kategoriAktif === kategori;
            const kata = this.kataCariTema.trim().toLowerCase();
            const cocokCari = !kata || nama.toLowerCase().includes(kata);
            return cocokKategori && cocokCari;
        },
        get adaHasilFilter() {
            return this.daftarFilter.some(item => this.temaCocok(item.kategori, item.nama));
        },
        resetFilter() {
            this.kategoriAktif = 'semua';
            this.kataCariTema = '';
        },
        bukaLightboxSampul(slug) {
            this.previewTerbukaId = null;
            this.sampulLightboxSlug = slug;
        },
        tutupLightboxSampul() {
            this.sampulLightboxSlug = null;
        }
    }">
        @include('partials._navbar-publik', [
            'dalamBeranda' => true,
            'tampilkanLinkTestimoni' => !empty($daftarTestimoni),
        ])

        <section id="beranda" :class="tabMobile === 'beranda' ? 'block' : 'hidden md:block'"
            class="relative overflow-hidden bg-gradient-to-br from-[#F8F3E8] via-[#FDFBF7] to-[#F3F6F4] pt-5 pb-8 sm:pt-9 sm:pb-12 lg:py-14 px-4 sm:px-6 lg:px-8">
            <div aria-hidden="true" class="hero-grid-halus pointer-events-none absolute inset-0">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute -top-28 -left-24 w-[26rem] sm:w-[34rem] h-[24rem] sm:h-[28rem] rounded-full bg-[#E2C68B]/22 blur-3xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute right-0 lg:right-12 top-10 w-[26rem] sm:w-[36rem] h-[26rem] rounded-full bg-champagne/20 blur-3xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute bottom-6 left-1/3 w-[22rem] sm:w-[28rem] h-[16rem] rounded-full bg-sage/10 blur-3xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-16 sm:h-20 bg-gradient-to-t from-white via-white/75 to-transparent">
            </div>

            <div
                class="relative z-10 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-9 lg:gap-10 items-center">
                <div class="order-2 lg:order-1 lg:col-span-6 text-center lg:text-left">
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-white/95 border border-champagne/35 px-3.5 sm:px-4 py-1.5 text-[10px] sm:text-xs font-semibold uppercase tracking-[0.16em] sm:tracking-[0.18em] text-[#8A6D33] shadow-2xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-sage"></span>
                        <span>Website Undangan Digital</span>
                    </div>

                    <h1
                        class="mt-3.5 sm:mt-4 font-logo text-[1.85rem] sm:text-4xl lg:text-[2.85rem] xl:text-[3.2rem] font-bold text-charcoal leading-[1.15] tracking-tight">
                        Buat Undangan Digital,
                        <span x-data="{
                            daftarKalimat: [
                                'Jadi Dulu, Baru Bayar',
                                'Siap dalam 5 Menit',
                                'Tamu Unlimited 1 Tahun',
                                'Bebas Edit Kapan Saja',
                                'Bisa Terima Beres',
                            ],
                            indeks: 0,
                            teks: 'Jadi Dulu, Baru Bayar',
                            menghapus: false,
                            timer: null,
                            init() {
                                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                    return;
                                }
                                this.teks = '';
                                this.timer = setTimeout(() => this.langkah(), 220);
                            },
                            langkah() {
                                const target = this.daftarKalimat[this.indeks];
                                if (!this.menghapus) {
                                    this.teks = target.slice(0, this.teks.length + 1);
                                    if (this.teks === target) {
                                        this.menghapus = true;
                                        this.timer = setTimeout(() => this.langkah(), 2100);
                                        return;
                                    }
                                    this.timer = setTimeout(() => this.langkah(), 68);
                                } else {
                                    this.teks = target.slice(0, Math.max(0, this.teks.length - 1));
                                    if (this.teks.length === 0) {
                                        this.menghapus = false;
                                        this.indeks = (this.indeks + 1) % this.daftarKalimat.length;
                                        this.timer = setTimeout(() => this.langkah(), 320);
                                        return;
                                    }
                                    this.timer = setTimeout(() => this.langkah(), 36);
                                }
                            },
                            destroy() {
                                if (this.timer) {
                                    clearTimeout(this.timer);
                                }
                            }
                        }" data-hero-typewriter class="block min-h-[1.2em] text-sage"><span
                                x-text="teks">Jadi Dulu, Baru Bayar</span><span aria-hidden="true"
                                class="kursor-ketik inline-block w-[3px] h-[0.86em] bg-champagne ml-1 align-[-0.08em] rounded-full"></span></span>
                    </h1>

                    <p
                        class="mt-3 sm:mt-4 text-[13px] sm:text-base text-charcoal/75 max-w-lg mx-auto lg:mx-0 leading-relaxed">
                        Atur undangan acaramu secara mandiri atau pilih <strong>Terima Beres</strong> — lengkap dengan
                        animasi pembuka, mode pakai foto &amp; tanpa foto, RSVP, amplop digital, hingga link tamu
                        WhatsApp tanpa batas.
                    </p>

                    <div
                        class="mt-5 sm:mt-6 grid grid-cols-2 sm:flex sm:items-center justify-center lg:justify-start gap-2.5 sm:gap-3.5">
                        <a href="{{ auth()->check() ? route('dashboard.katalog') : route('daftar') }}"
                            class="inline-flex items-center justify-center gap-1.5 sm:gap-2 rounded-2xl bg-sage px-3 sm:px-6 py-3 sm:py-3.5 text-[11px] sm:text-sm font-bold text-white shadow-lg shadow-sage/20 hover:bg-[#3b5047] hover:-translate-y-0.5 transition whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-champagne shrink-0" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                                <path d="M5 3v4" />
                                <path d="M3 5h4" />
                            </svg>
                            <span>{{ auth()->check() ? 'Buat Undangan Baru' : 'Coba Gratis' }}</span>
                        </a>

                        <a href="#katalog-tema"
                            @click="if (window.innerWidth < 768) { $event.preventDefault(); bukaTabMobile('tema'); }"
                            class="inline-flex items-center justify-center gap-1.5 sm:gap-2 rounded-2xl bg-white px-3 sm:px-6 py-3 sm:py-3.5 text-[11px] sm:text-sm font-semibold text-charcoal ring-1 ring-champagne/45 hover:bg-champagne/10 hover:-translate-y-0.5 transition shadow-xs whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-sage shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                <rect width="7" height="7" x="3" y="14" rx="1.5" />
                            </svg>
                            <span>Lihat Katalog Tema</span>
                        </a>
                    </div>
                </div>

                <div class="order-1 lg:order-2 lg:col-span-6 text-center">
                    <div
                        class="relative isolate mx-auto lg:ml-auto lg:mr-0 w-full max-w-[332px] sm:max-w-[468px] lg:max-w-[480px] xl:max-w-[532px] flex flex-col items-center">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-1 sm:-inset-x-3 top-16 sm:top-[4.5rem] bottom-5 -z-10">
                            <div
                                class="absolute -inset-2.5 sm:-inset-3 rounded-t-[999px] rounded-b-[2.25rem] border border-champagne/35">
                                <span
                                    class="absolute -top-1.5 left-1/2 -translate-x-1/2 h-2.5 w-2.5 rotate-45 bg-[#FDFBF7] border border-champagne/75"></span>
                            </div>
                            <div
                                class="relative h-full w-full overflow-hidden rounded-t-[999px] rounded-b-[1.85rem] bg-gradient-to-b from-[#2F433A] via-[#3A5146] to-[#25362F] ring-1 ring-[#E5CE9A]/35 shadow-[0_28px_60px_-24px_rgba(32,48,41,0.5)]">
                                <div
                                    class="absolute -top-12 left-1/2 -translate-x-1/2 h-56 w-64 rounded-full bg-[#E5CE9A]/18 blur-2xl">
                                </div>
                                <div
                                    class="absolute inset-2.5 sm:inset-3 rounded-t-[999px] rounded-b-[1.35rem] border border-[#E5CE9A]/28">
                                </div>
                            </div>
                        </div>

                        <div
                            class="inline-flex items-center justify-center gap-1 rounded-full bg-white/95 p-1 ring-1 ring-champagne/35 shadow-xs mb-5 sm:mb-6 whitespace-nowrap">
                            <template x-for="(slide, idx) in heroSlides" :key="idx">
                                <button type="button" @click="heroTemaIndex = idx; heroPreviewTerbuka = false"
                                    :class="heroTemaIndex === idx ?
                                        'bg-charcoal text-champagne shadow-xs' :
                                        'text-charcoal/70 hover:text-charcoal'"
                                    class="rounded-full px-3 sm:px-3.5 py-1.5 text-[11px] font-semibold transition cursor-pointer"
                                    x-text="slide.label"></button>
                            </template>
                        </div>

                        <div data-hero-mockup-iphone="2" class="relative w-full h-[460px] sm:h-[525px] xl:h-[550px]">
                            <div aria-hidden="true"
                                class="pointer-events-none absolute -bottom-3 left-2 w-[235px] sm:w-[270px] xl:w-[290px] h-7 rounded-full blur-lg bg-charcoal/20">
                            </div>
                            <div aria-hidden="true"
                                class="pointer-events-none absolute bottom-5 right-2 w-[180px] sm:w-[225px] xl:w-[245px] h-6 rounded-full blur-lg bg-charcoal/14">
                            </div>

                            <button type="button" @click="heroTemaIndex = heroSlideKiriIdx; heroPreviewTerbuka = false"
                                :aria-label="'Pilih pratinjau ' + heroSlideKiri.label"
                                :style="heroSlideKiri.titanium === 'natural' ?
                                    'background: linear-gradient(145deg, #E2E2E6 0%, #9A9AA0 28%, #55555B 54%, #C6C6CC 82%, #74747A 100%); box-shadow: 0 22px 46px -14px rgba(17,24,39,0.28), inset 0 0 0 1px rgba(255,255,255,0.52);' :
                                    'background: linear-gradient(145deg, #DECDB1 0%, #9E8B6E 28%, #5F523E 54%, #C8B494 82%, #7D6C53 100%); box-shadow: 0 22px 46px -14px rgba(17,24,39,0.28), inset 0 0 0 1px rgba(255,248,232,0.5);'"
                                class="group/iphone2 absolute right-0 top-3 sm:top-4 z-10 w-[186px] sm:w-[222px] xl:w-[238px] h-[396px] sm:h-[466px] xl:h-[492px] rounded-[2.5rem] sm:rounded-[2.85rem] p-[3px] text-center opacity-95 hover:opacity-100 hover:-translate-y-1.5 transition duration-300 cursor-pointer">
                                <span aria-hidden="true"
                                    :class="heroSlideKiri.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -left-[3px] top-[16%] w-[3px] h-[15px] rounded-l transition-colors"></span>
                                <span aria-hidden="true"
                                    :class="heroSlideKiri.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -left-[3px] top-[23%] w-[3px] h-[28px] rounded-l transition-colors"></span>
                                <span aria-hidden="true"
                                    :class="heroSlideKiri.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -left-[3px] top-[32%] w-[3px] h-[28px] rounded-l transition-colors"></span>
                                <span aria-hidden="true"
                                    :class="heroSlideKiri.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -right-[3px] top-[25%] w-[3px] h-[44px] rounded-r transition-colors"></span>

                                <div
                                    class="relative w-full h-full rounded-[2.32rem] sm:rounded-[2.65rem] bg-[#08080A] p-[5.5px] sm:p-[6.5px] shadow-[inset_0_0_0_1px_rgba(255,255,255,0.12)]">
                                    <div class="relative w-full h-full rounded-[1.95rem] sm:rounded-[2.25rem] overflow-hidden flex flex-col justify-end text-center transition-colors duration-300"
                                        :style="'background-color: ' + heroSlideKiri.latar_bg + '; color: ' + heroSlideKiri
                                            .warna_teks">
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute inset-x-0 top-0 z-30 grid grid-cols-[1fr_auto_1fr] items-center px-3 pt-2.5 text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.55)]">
                                            <span
                                                class="justify-self-center font-sans text-[8.5px] sm:text-[9.5px] font-bold leading-none tabular-nums">9:41</span>
                                            <div data-dynamic-island="true"
                                                class="justify-self-center flex items-center justify-end w-[52px] sm:w-[62px] h-[14px] sm:h-[16px] pr-[4px] rounded-full bg-[#050507] shadow-[0_0_0_0.75px_rgba(255,255,255,0.1)]">
                                                <span class="block w-[6px] h-[6px] sm:w-[7px] sm:h-[7px] rounded-full"
                                                    style="background: radial-gradient(circle at 35% 32%, #3B66A8 0%, #111F3A 56%, #04060A 100%); box-shadow: inset 0 0 0 0.8px rgba(255,255,255,0.2);"></span>
                                            </div>
                                            <div class="justify-self-center flex items-center gap-1">
                                                <svg viewBox="0 0 18 12" fill="currentColor"
                                                    class="w-[11px] h-[7px] sm:w-[12px] sm:h-[8px]">
                                                    <rect x="0.5" y="7.5" width="2.8" height="4" rx="0.8" />
                                                    <rect x="5" y="5.2" width="2.8" height="6.3" rx="0.8" />
                                                    <rect x="9.5" y="2.8" width="2.8" height="8.7" rx="0.8" />
                                                    <rect x="14" y="0.6" width="2.8" height="10.9" rx="0.8" />
                                                </svg>
                                                <svg viewBox="0 0 26 13" fill="none"
                                                    class="w-[16px] h-[8px] sm:w-[18px] sm:h-[9px]">
                                                    <rect x="0.8" y="1" width="21" height="11" rx="3.2"
                                                        stroke="currentColor" stroke-width="1.6" stroke-opacity="0.78" />
                                                    <rect x="3" y="3.1" width="15.8" height="6.8" rx="1.6"
                                                        fill="currentColor" />
                                                    <path d="M23.4 4.3v4.4a1.6 1.6 0 0 0 0-4.4Z" fill="currentColor"
                                                        fill-opacity="0.72" />
                                                </svg>
                                            </div>
                                        </div>

                                        <img :src="heroSlideKiri.gambar" :alt="heroSlideKiri.nama_tema"
                                            class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-500">
                                        <div
                                            class="absolute inset-0 pointer-events-none bg-gradient-to-b from-black/22 via-transparent to-black/72">
                                        </div>

                                        <div class="absolute z-10 flex flex-col items-center justify-center text-center px-2"
                                            :class="heroSlideKiri.posisi_teks">
                                            <div class="w-full space-y-0.5 drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
                                                <p class="text-[6.5px] sm:text-[7.5px] font-bold uppercase tracking-[0.22em]"
                                                    :style="'color: ' + heroSlideKiri.warna_aksen"
                                                    x-text="heroSlideKiri.tagline"></p>
                                                <p
                                                    class="font-logo text-[0.95rem] sm:text-[1.15rem] font-semibold uppercase tracking-[0.08em] leading-[1.05]">
                                                    <span class="block truncate" x-text="heroSlideKiri.pria"></span>
                                                    <span
                                                        class="block font-serif italic normal-case font-normal text-[10px] sm:text-xs opacity-90"
                                                        :style="'color: ' + heroSlideKiri.warna_garis">&amp;</span>
                                                    <span class="block truncate" x-text="heroSlideKiri.wanita"></span>
                                                </p>
                                                <p class="pt-0.5 text-[7px] sm:text-[8px] font-semibold tracking-[0.22em]"
                                                    :style="'color: ' + heroSlideKiri.warna_aksen"
                                                    x-text="heroSlideKiri.tanggal"></p>
                                            </div>
                                        </div>

                                        <div class="relative z-10 px-3 pb-5">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-black/48 backdrop-blur-md border border-white/20 px-3 py-1 text-[9px] sm:text-[10px] font-semibold text-white group-hover/iphone2:bg-black/68 transition">
                                                <span x-text="heroSlideKiri.label"></span>
                                                <svg class="w-2.5 h-2.5 text-champagne" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2.4"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 12h14" />
                                                    <path d="m12 5 7 7-7 7" />
                                                </svg>
                                            </span>
                                        </div>

                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-20"
                                            style="background: linear-gradient(128deg, rgba(255,255,255,0.11) 0%, rgba(255,255,255,0.02) 26%, transparent 45%);">
                                        </div>
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute bottom-2 left-1/2 -translate-x-1/2 z-30 w-20 sm:w-24 h-1 rounded-full bg-white/75">
                                        </div>
                                    </div>
                                </div>
                            </button>

                            <div :style="heroSlideAktif.titanium === 'natural' ?
                                'background: linear-gradient(145deg, #E2E2E6 0%, #9A9AA0 28%, #55555B 54%, #C6C6CC 82%, #74747A 100%); box-shadow: 0 28px 60px -16px rgba(17,24,39,0.36), inset 0 0 0 1px rgba(255,255,255,0.55);' :
                                'background: linear-gradient(145deg, #DECDB1 0%, #9E8B6E 28%, #5F523E 54%, #C8B494 82%, #7D6C53 100%); box-shadow: 0 28px 60px -16px rgba(17,24,39,0.36), inset 0 0 0 1px rgba(255,248,232,0.55);'"
                                class="absolute left-0 bottom-0 z-20 w-[230px] sm:w-[264px] xl:w-[278px] h-[452px] sm:h-[512px] xl:h-[536px] rounded-[2.75rem] sm:rounded-[3.05rem] p-[3.5px] transition-all duration-300">
                                <span aria-hidden="true"
                                    :class="heroSlideAktif.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -left-[3.5px] top-[15.5%] w-[3.5px] h-[18px] rounded-l transition-colors"></span>
                                <span aria-hidden="true"
                                    :class="heroSlideAktif.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -left-[3.5px] top-[22.5%] w-[3.5px] h-[34px] rounded-l transition-colors"></span>
                                <span aria-hidden="true"
                                    :class="heroSlideAktif.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -left-[3.5px] top-[31.5%] w-[3.5px] h-[34px] rounded-l transition-colors"></span>
                                <span aria-hidden="true"
                                    :class="heroSlideAktif.titanium === 'natural' ? 'bg-[#9A9AA0]' : 'bg-[#9E8B6E]'"
                                    class="pointer-events-none absolute -right-[3.5px] top-[25%] w-[3.5px] h-[52px] rounded-r transition-colors"></span>

                                <div
                                    class="relative w-full h-full rounded-[2.54rem] sm:rounded-[2.82rem] bg-[#08080A] p-[6.5px] sm:p-[7.5px] shadow-[inset_0_0_0_1px_rgba(255,255,255,0.14)]">
                                    <div class="relative w-full h-full rounded-[2.12rem] sm:rounded-[2.36rem] overflow-hidden flex flex-col justify-end px-3 pb-5 sm:px-3.5 sm:pb-5.5 text-center transition-colors duration-300"
                                        :style="'background-color: ' + heroSlideAktif.latar_bg + '; color: ' + heroSlideAktif
                                            .warna_teks">
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute inset-x-0 top-0 z-30 grid grid-cols-[1fr_auto_1fr] items-center px-3.5 pt-2.5 text-white drop-shadow-[0_1px_2px_rgba(0,0,0,0.55)]">
                                            <span
                                                class="justify-self-center font-sans text-[9.5px] sm:text-[10.5px] font-bold leading-none tabular-nums">9:41</span>
                                            <div data-dynamic-island="true"
                                                class="justify-self-center flex items-center justify-end w-[62px] sm:w-[72px] h-[16px] sm:h-[18px] pr-[5px] rounded-full bg-[#050507] shadow-[0_0_0_0.75px_rgba(255,255,255,0.1)]">
                                                <span class="block w-[7px] h-[7px] sm:w-[8px] sm:h-[8px] rounded-full"
                                                    style="background: radial-gradient(circle at 35% 32%, #3B66A8 0%, #111F3A 56%, #04060A 100%); box-shadow: inset 0 0 0 0.8px rgba(255,255,255,0.2);"></span>
                                            </div>
                                            <div class="justify-self-center flex items-center gap-1">
                                                <svg viewBox="0 0 18 12" fill="currentColor"
                                                    class="w-[12px] h-[8px] sm:w-[13px] sm:h-[8.5px]">
                                                    <rect x="0.5" y="7.5" width="2.8" height="4" rx="0.8" />
                                                    <rect x="5" y="5.2" width="2.8" height="6.3" rx="0.8" />
                                                    <rect x="9.5" y="2.8" width="2.8" height="8.7" rx="0.8" />
                                                    <rect x="14" y="0.6" width="2.8" height="10.9" rx="0.8" />
                                                </svg>
                                                <svg viewBox="0 0 26 13" fill="none"
                                                    class="w-[18px] h-[9px] sm:w-[19px] sm:h-[9.5px]">
                                                    <rect x="0.8" y="1" width="21" height="11" rx="3.2"
                                                        stroke="currentColor" stroke-width="1.6" stroke-opacity="0.78" />
                                                    <rect x="3" y="3.1" width="15.8" height="6.8" rx="1.6"
                                                        fill="currentColor" />
                                                    <path d="M23.4 4.3v4.4a1.6 1.6 0 0 0 0-4.4Z" fill="currentColor"
                                                        fill-opacity="0.72" />
                                                </svg>
                                            </div>
                                        </div>

                                        <img :src="heroSlideAktif.gambar" :alt="heroSlideAktif.nama_tema"
                                            class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-500">
                                        <div
                                            class="absolute inset-0 pointer-events-none bg-gradient-to-b from-black/22 via-transparent to-black/62">
                                        </div>

                                        <div class="absolute z-10 flex flex-col items-center justify-center text-center px-1.5 transition-all duration-300"
                                            :class="heroSlideAktif.posisi_teks">
                                            <div class="w-full space-y-0.5 drop-shadow-[0_2px_12px_rgba(0,0,0,0.8)]">
                                                <p class="text-[7px] sm:text-[8px] font-bold uppercase tracking-[0.26em] leading-tight"
                                                    :style="'color: ' + heroSlideAktif.warna_aksen"
                                                    x-text="heroSlideAktif.tagline">
                                                </p>
                                                <h2
                                                    class="font-logo text-[1.1rem] sm:text-[1.35rem] font-semibold uppercase tracking-[0.08em] leading-[1.04] pt-0.5">
                                                    <span class="block truncate" x-text="heroSlideAktif.pria"></span>
                                                    <span class="my-0.5 flex items-center justify-center gap-1.5">
                                                        <span aria-hidden="true" class="h-px w-4 opacity-70"
                                                            :style="'background-color: ' + heroSlideAktif.warna_garis"></span>
                                                        <span
                                                            class="font-serif italic normal-case font-normal text-xs sm:text-sm leading-none"
                                                            :style="'color: ' + heroSlideAktif.warna_garis">&amp;</span>
                                                        <span aria-hidden="true" class="h-px w-4 opacity-70"
                                                            :style="'background-color: ' + heroSlideAktif.warna_garis"></span>
                                                    </span>
                                                    <span class="block truncate" x-text="heroSlideAktif.wanita"></span>
                                                </h2>
                                                <p class="pt-1 text-[7.5px] sm:text-[9px] font-semibold tracking-[0.26em] opacity-95"
                                                    :style="'color: ' + heroSlideAktif.warna_aksen"
                                                    x-text="heroSlideAktif.tanggal"></p>
                                            </div>
                                        </div>

                                        <div class="relative z-20 space-y-2 pb-0.5">
                                            <div class="rounded-xl sm:rounded-2xl px-3 py-2 sm:px-3.5 sm:py-2.5 backdrop-blur-md border text-center transition-colors duration-300"
                                                :class="heroSlideAktif.kartu_tamu_kelas">
                                                <p class="text-[8px] sm:text-[9px] opacity-80">Kepada Yth.
                                                    Bapak/Ibu/Saudara/i</p>
                                                <p class="text-[11px] sm:text-[12.5px] font-bold mt-0.5">Budi Santoso &amp;
                                                    Partner</p>

                                                <div class="mt-1.5 grid grid-cols-3 gap-1.5 text-center border-t pt-1.5"
                                                    :class="heroSlideAktif.gelap ? 'border-white/15' : 'border-[#BFA15F]/30'">
                                                    <div>
                                                        <p
                                                            class="font-sans tabular-nums text-[10.5px] sm:text-xs font-bold">
                                                            14</p>
                                                        <p class="text-[7px] sm:text-[8px] opacity-70">Hari</p>
                                                    </div>
                                                    <div>
                                                        <p
                                                            class="font-sans tabular-nums text-[10.5px] sm:text-xs font-bold">
                                                            08</p>
                                                        <p class="text-[7px] sm:text-[8px] opacity-70">Jam</p>
                                                    </div>
                                                    <div>
                                                        <p
                                                            class="font-sans tabular-nums text-[10.5px] sm:text-xs font-bold">
                                                            25</p>
                                                        <p class="text-[7px] sm:text-[8px] opacity-70">Menit</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="relative" data-hero-preview-menu
                                                @click.away="heroPreviewTerbuka = false"
                                                @keydown.escape.window="heroPreviewTerbuka = false">
                                                <div x-show="heroPreviewTerbuka" x-cloak
                                                    x-transition:enter="transition ease-out duration-150"
                                                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                                    x-transition:leave="transition ease-in duration-100"
                                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                                    class="absolute bottom-full inset-x-0 mb-2 z-30 rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-champagne/45 space-y-1.5 text-left">
                                                    <a :href="heroSlideAktif.url_demo_foto" target="_blank"
                                                        rel="noopener" @click="heroPreviewTerbuka = false"
                                                        class="w-full flex items-center justify-between gap-2 rounded-xl bg-ivory/80 hover:bg-sage/10 px-3 py-2 text-xs font-semibold text-charcoal hover:text-sage transition">
                                                        <span class="inline-flex items-center gap-2">
                                                            <svg class="w-4 h-4 text-sage shrink-0" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                aria-hidden="true">
                                                                <rect width="18" height="18" x="3" y="3"
                                                                    rx="2" ry="2" />
                                                                <circle cx="9" cy="9" r="2" />
                                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                            </svg>
                                                            <span>Pakai Foto</span>
                                                        </span>
                                                        <svg class="w-3.5 h-3.5 text-charcoal/45 shrink-0"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M7 17 17 7" />
                                                            <path d="M7 7h10v10" />
                                                        </svg>
                                                    </a>

                                                    <a :href="heroSlideAktif.url_demo_tanpa_foto" target="_blank"
                                                        rel="noopener" @click="heroPreviewTerbuka = false"
                                                        class="w-full flex items-center justify-between gap-2 rounded-xl bg-ivory/80 hover:bg-champagne/15 px-3 py-2 text-xs font-semibold text-charcoal hover:text-[#8A6D33] transition">
                                                        <span class="inline-flex items-center gap-2">
                                                            <svg class="w-4 h-4 text-[#8A6D33] shrink-0"
                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" aria-hidden="true">
                                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                                                <path d="m9 12 2 2 4-4" />
                                                            </svg>
                                                            <span>Tanpa Foto</span>
                                                        </span>
                                                        <svg class="w-3.5 h-3.5 text-charcoal/45 shrink-0"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M7 17 17 7" />
                                                            <path d="M7 7h10v10" />
                                                        </svg>
                                                    </a>
                                                </div>

                                                <button type="button"
                                                    @click.stop="heroPreviewTerbuka = !heroPreviewTerbuka"
                                                    :aria-expanded="heroPreviewTerbuka.toString()"
                                                    class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl px-3.5 py-2 sm:py-2.5 text-[10.5px] sm:text-xs font-bold shadow-md transition cursor-pointer active:scale-95"
                                                    :class="heroSlideAktif.tombol_kelas">
                                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                                        stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                    <span>Buka Contoh Undangan</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-10"
                                            style="background: linear-gradient(128deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.02) 24%, transparent 44%);">
                                        </div>
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute bottom-2 left-1/2 -translate-x-1/2 z-30 w-24 sm:w-28 h-1 rounded-full bg-white/80">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div x-show="tabMobile === 'paket'" x-cloak
            class="md:hidden sticky top-14 z-30 bg-ivory/95 backdrop-blur-md border-b border-champagne/20 px-4 py-2.5">
            <div class="max-w-lg mx-auto grid grid-cols-2 rounded-2xl bg-[#F3EDE0] p-1 ring-1 ring-champagne/20">
                <button type="button" @click="subTabPaket = 'harga'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    :class="subTabPaket === 'harga' ?
                        'bg-white text-charcoal font-bold shadow-xs ring-1 ring-champagne/20' :
                        'text-charcoal/65 font-medium'"
                    class="rounded-xl py-1.5 text-xs transition cursor-pointer">
                    Paket Harga
                </button>
                <button type="button" @click="subTabPaket = 'faq'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    :class="subTabPaket === 'faq' ?
                        'bg-white text-charcoal font-bold shadow-xs ring-1 ring-champagne/20' :
                        'text-charcoal/65 font-medium'"
                    class="rounded-xl py-1.5 text-xs transition cursor-pointer">
                    Tanya Jawab
                </button>
            </div>
        </div>

        <section id="keunggulan" :class="tabMobile === 'beranda' ? 'block' : 'hidden md:block'"
            class="pt-7 pb-12 sm:pt-14 sm:pb-20 bg-gradient-to-b from-white via-[#F9F5EB] to-[#F9F5EB] border-b border-champagne/20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-2xl mx-auto">
                    <h2
                        class="font-logo text-[1.65rem] sm:text-4xl lg:text-[2.6rem] font-bold text-charcoal tracking-tight">
                        Mengapa Memilih <span class="text-[#223F2E]">Sesi</span><span class="text-[#C29940]">Temu</span>?
                    </h2>
                </div>

                <div class="mt-7 sm:mt-10 max-w-2xl mx-auto">
                    <div
                        class="relative rounded-2xl bg-[#FDFBF7] border border-champagne/40 shadow-xs flex flex-col sm:grid sm:grid-cols-2 overflow-visible">
                        <span aria-hidden="true"
                            class="hidden sm:block absolute left-1/2 -translate-x-1/2 -top-2.5 h-5 w-5 rounded-full bg-[#FBF8F0] border-b border-champagne/40 z-10"></span>
                        <span aria-hidden="true"
                            class="hidden sm:block absolute left-1/2 -translate-x-1/2 -bottom-2.5 h-5 w-5 rounded-full bg-[#F9F5EB] border-t border-champagne/40 z-10"></span>

                        <div
                            class="p-5 sm:p-7 sm:border-r sm:border-dashed sm:border-champagne/45 flex flex-col justify-center text-center sm:text-left">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8A6D33]">
                                Mulai Dari • Aktif {{ $durasiTampil }} Bulan Penuh
                            </p>
                            <div class="mt-1.5 flex items-baseline justify-center sm:justify-start gap-2">
                                <span
                                    class="font-sans tabular-nums text-3xl sm:text-4xl font-bold tracking-tight text-charcoal">{{ \App\Models\Tema::formatRupiah($hargaTermurah) }}</span>
                                <span class="text-xs text-charcoal/55">/ {{ $durasiTampil }} bln</span>
                            </div>
                            <span
                                class="mt-2 inline-block self-center sm:self-start rounded-md bg-sage/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sage">
                                Edit &amp; Pratinjau Gratis
                            </span>
                            <p class="mt-2.5 text-xs text-charcoal/65 leading-relaxed">
                                Sekali bayar saat undangan siap disebar, aktif
                                {{ $durasiTampil == 12 ? '1 tahun (12 bulan)' : $durasiTampil . ' bulan' }} penuh.
                            </p>
                        </div>

                        <div class="sm:hidden relative px-4">
                            <div class="border-t border-dashed border-champagne/45"></div>
                            <span aria-hidden="true"
                                class="absolute -left-2.5 -top-2.5 h-5 w-5 rounded-full bg-[#FAF6EC] border-r border-champagne/40"></span>
                            <span aria-hidden="true"
                                class="absolute -right-2.5 -top-2.5 h-5 w-5 rounded-full bg-[#FAF6EC] border-l border-champagne/40"></span>
                        </div>

                        <div class="p-5 sm:p-7 flex flex-col items-center justify-center gap-2.5">
                            <div class="w-full grid grid-cols-2 gap-2.5 sm:flex sm:flex-col">
                                <a href="{{ auth()->check() ? route('dashboard.katalog') : route('daftar') }}"
                                    class="w-full inline-flex items-center justify-center gap-1.5 sm:gap-2 rounded-xl bg-sage px-3 sm:px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-bold text-white shadow-xs hover:bg-[#3b5047] transition whitespace-nowrap">
                                    <span>{{ auth()->check() ? 'Buat Baru' : 'Coba Gratis' }}</span>
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>

                                <a href="{{ $urlWaKonsultasi ?? \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo SesiTemu, saya ingin konsultasi mengenai undangan pernikahan digital.') }}"
                                    target="_blank" rel="noopener"
                                    class="w-full inline-flex items-center justify-center gap-1.5 sm:gap-2 rounded-xl bg-white border border-champagne/40 px-3 sm:px-5 py-2.5 text-xs sm:text-sm font-semibold text-charcoal hover:bg-champagne/10 transition whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-sage shrink-0" viewBox="0 0 24 24"
                                        fill="currentColor" aria-hidden="true">
                                        <path
                                            d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
                                    </svg>
                                    <span>Konsultasi</span>
                                </a>
                            </div>

                            <p class="text-[11px] text-charcoal/55">Edit &amp; pratinjau desain gratis dulu.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 sm:mt-14 text-center">
                    <h3 class="font-logo text-xl sm:text-2xl font-bold text-charcoal tracking-tight">
                        Semua Fitur Unggulan Sudah Termasuk
                    </h3>
                </div>

                @php
                    $durasiTeks = $durasiTampil == 12 ? '1 tahun (12 bulan)' : $durasiTampil . ' bulan';
                    $daftarKeunggulanGrid = [
                        [
                            'judul' => 'Unlimited tamu',
                            'deskripsi' => 'Buat & kirim link undangan personal sebanyak apa pun tanpa batas kuota.',
                            'ikon' => 'users',
                        ],
                        [
                            'judul' => "Aktif {$durasiTampil} bulan penuh",
                            'deskripsi' => "Sekali bayar, tautan tetap dapat diakses keluarga dan tamu hingga {$durasiTeks}.",
                            'ikon' => 'clock',
                        ],
                        [
                            'judul' => 'Kirim lewat WhatsApp',
                            'deskripsi' =>
                                'Hasilkan pesan pengantar sopan dan link pribadi tiap tamu sekali klik siap kirim WA.',
                            'ikon' => 'send',
                        ],
                        [
                            'judul' => 'RSVP & ucapan doa',
                            'deskripsi' =>
                                'Tamu konfirmasi kehadiran serta menulis doa, dan rekapnya langsung terhitung.',
                            'ikon' => 'heart',
                        ],
                        [
                            'judul' => 'Galeri foto auto WebP',
                            'deskripsi' =>
                                'Hingga 10 foto prewedding otomatis dikompresi ke WebP agar ringan di HP tamu.',
                            'ikon' => 'image',
                        ],
                        [
                            'judul' => 'Amplop digital & kado',
                            'deskripsi' =>
                                'Tampilkan nomor rekening, e-wallet, serta alamat kado dengan tombol salin cepat.',
                            'ikon' => 'gift',
                        ],
                        [
                            'judul' => 'Nama tamu di sampul',
                            'deskripsi' =>
                                'Setiap tamu melihat namanya tercetak sopan langsung di halaman pembuka undangan.',
                            'ikon' => 'user',
                        ],
                        [
                            'judul' => 'Revisi kapan saja',
                            'deskripsi' =>
                                'Perbarui isi, foto, atau jadwal sampai hari H. Tamu langsung lihat versi terbaru.',
                            'ikon' => 'edit',
                        ],
                        [
                            'judul' => 'Hitung mundur & peta',
                            'deskripsi' =>
                                'Penghitung waktu menuju hari H dilengkapi tombol penunjuk arah Google Maps.',
                            'ikon' => 'map',
                        ],
                        [
                            'judul' => 'Musik latar romantis',
                            'deskripsi' =>
                                'Pilih koleksi lagu pengiring bernuansa hangat untuk menyambut tamu yang membuka link.',
                            'ikon' => 'music',
                        ],
                        [
                            'judul' => '8 pilihan tipografi huruf',
                            'deskripsi' =>
                                'Ganti gaya font dari kaligrafi romantis hingga editorial modern sesuai karakter tema.',
                            'ikon' => 'type',
                        ],
                        [
                            'judul' => 'Kisah cinta mempelai',
                            'deskripsi' =>
                                'Susun linimasa cerita perjalanan cinta Anda berdua hingga momen menuju pelaminan.',
                            'ikon' => 'book',
                        ],
                        [
                            'judul' => 'Ganti tema kapan saja',
                            'deskripsi' =>
                                'Pindah ke desain setara atau upgrade tema lain tanpa perlu mengetik ulang isinya.',
                            'ikon' => 'layers',
                        ],
                        [
                            'judul' => 'Mode Tanpa Foto (Syar\'i)',
                            'deskripsi' =>
                                'Ubah potret mempelai menjadi inisial monogram elegan 1 klik untuk menjaga privasi.',
                            'ikon' => 'shield',
                        ],
                        [
                            'judul' => 'Atur bagian sesukamu',
                            'deskripsi' =>
                                'Aktifkan atau sembunyikan seksi galeri, cerita cinta, hitung mundur, dan buku tamu.',
                            'ikon' => 'sliders',
                        ],
                        [
                            'judul' => 'Tautan live streaming',
                            'deskripsi' =>
                                'Sertakan link siaran langsung acara untuk tamu jauh yang belum berkesempatan hadir.',
                            'ikon' => 'video',
                        ],
                        [
                            'judul' => 'Multi jadwal & lokasi',
                            'deskripsi' =>
                                'Tambahkan jadwal akad, pemberkatan, hingga resepsi beserta lokasi masing-masing.',
                            'ikon' => 'calendar',
                        ],
                        [
                            'judul' => 'Tersedia Terima Beres',
                            'deskripsi' =>
                                'Sibuk menjelang hari H? Cukup kirim data & foto, tim Admin yang isikan hingga siap.',
                            'ikon' => 'sparkles',
                        ],
                    ];
                @endphp

                <div class="mt-6 sm:mt-10 grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-5">
                    @foreach ($daftarKeunggulanGrid as $item)
                        <div :class="(semuaFiturMobile || {{ $loop->index }} < 6) ? 'flex' : 'hidden sm:flex'"
                            class="flex-col sm:flex-row items-start gap-2.5 sm:gap-3.5 rounded-2xl bg-[#FDFBF7] p-3.5 sm:p-5 border border-champagne/35 shadow-2xs hover:bg-white hover:border-sage/45 hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                            <span
                                class="sm:mt-0.5 inline-flex h-8 w-8 sm:h-9 sm:w-9 shrink-0 items-center justify-center rounded-full border border-champagne/45 bg-ivory text-sage shadow-2xs">
                                @switch($item['ikon'])
                                    @case('users')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    @break

                                    @case('clock')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                    @break

                                    @case('edit')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                        </svg>
                                    @break

                                    @case('heart')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path
                                                d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    @break

                                    @case('user')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M20 21a8 8 0 0 0-16 0" />
                                        </svg>
                                    @break

                                    @case('gift')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect x="3" y="8" width="18" height="4" rx="1" />
                                            <path d="M12 8v13" />
                                            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                                            <path
                                                d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
                                        </svg>
                                    @break

                                    @case('map')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                    @break

                                    @case('image')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg>
                                    @break

                                    @case('music')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M9 18V5l12-2v13" />
                                            <circle cx="6" cy="18" r="3" />
                                            <circle cx="18" cy="16" r="3" />
                                        </svg>
                                    @break

                                    @case('type')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <polyline points="4 7 4 4 20 4 20 7" />
                                            <line x1="9" x2="15" y1="20" y2="20" />
                                            <line x1="12" x2="12" y1="4" y2="20" />
                                        </svg>
                                    @break

                                    @case('book')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                                        </svg>
                                    @break

                                    @case('layers')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <polygon points="12 2 2 7 12 12 22 7 12 2" />
                                            <polyline points="2 17 12 22 22 17" />
                                            <polyline points="2 12 12 17 22 12" />
                                        </svg>
                                    @break

                                    @case('shield')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                    @break

                                    @case('sliders')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <line x1="21" x2="14" y1="4" y2="4" />
                                            <line x1="10" x2="3" y1="4" y2="4" />
                                            <line x1="21" x2="12" y1="12" y2="12" />
                                            <line x1="8" x2="3" y1="12" y2="12" />
                                            <line x1="21" x2="16" y1="20" y2="20" />
                                            <line x1="12" x2="3" y1="20" y2="20" />
                                        </svg>
                                    @break

                                    @case('video')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m22 8-6 4 6 4V8Z" />
                                            <rect width="14" height="12" x="2" y="6" rx="2" ry="2" />
                                        </svg>
                                    @break

                                    @case('calendar')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                            <line x1="16" x2="16" y1="2" y2="6" />
                                            <line x1="8" x2="8" y1="2" y2="6" />
                                            <line x1="3" x2="21" y1="10" y2="10" />
                                        </svg>
                                    @break

                                    @case('send')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m22 2-7 20-4-9-9-4Z" />
                                            <path d="M22 2 11 13" />
                                        </svg>
                                    @break

                                    @default
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path
                                                d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                                        </svg>
                                @endswitch
                            </span>

                            <div class="min-w-0">
                                <h4 class="font-sans text-[13.5px] sm:text-[15px] font-bold text-charcoal leading-snug">
                                    {{ $item['judul'] }}
                                </h4>
                                <p class="mt-0.5 text-[11.5px] sm:text-[13px] text-charcoal/70 leading-relaxed">
                                    {{ $item['deskripsi'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="sm:hidden mt-6 text-center">
                    <button type="button" @click="semuaFiturMobile = !semuaFiturMobile"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-white border border-champagne/45 px-5 py-2.5 text-xs font-semibold text-charcoal shadow-2xs hover:bg-champagne/10 transition cursor-pointer">
                        <span x-text="semuaFiturMobile ? 'Tampilkan Lebih Ringkas' : 'Lihat 12 Fitur Lainnya'"></span>
                        <svg class="w-3.5 h-3.5 text-sage transition-transform duration-200"
                            :class="semuaFiturMobile ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        @if (!empty($daftarTestimoni))
            @php
                $jumlahAsliTestimoni = count($daftarTestimoni);
                $slotDesktopTestimoni = $jumlahAsliTestimoni >= 3 ? 3 : 2;
                $jumlahSalinanAkhir = $jumlahAsliTestimoni > 1 ? min($slotDesktopTestimoni, $jumlahAsliTestimoni) : 0;
                $daftarSlideTestimoni = [];
                foreach ($daftarTestimoni as $idxAsli => $itemAsli) {
                    $daftarSlideTestimoni[] = [
                        'item' => $itemAsli,
                        'warna_idx' => $idxAsli,
                        'kloning' => false,
                    ];
                }
                for ($k = 0; $k < $jumlahSalinanAkhir; $k++) {
                    $daftarSlideTestimoni[] = [
                        'item' => $daftarTestimoni[$k],
                        'warna_idx' => $k,
                        'kloning' => true,
                    ];
                }
            @endphp
            <section id="testimoni" :class="tabMobile === 'beranda' ? 'block' : 'hidden md:block'"
                class="relative py-14 md:py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-[#2B3D35] via-[#364B41] to-[#24342D] text-ivory overflow-hidden">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -top-28 left-1/2 -translate-x-1/2 h-64 w-[36rem] rounded-full bg-[#E5CE9A]/10 blur-3xl">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-28 right-10 h-56 w-72 rounded-full bg-[#1C2A24]/50 blur-3xl">
                </div>

                <div class="relative max-w-7xl mx-auto">
                    <div class="text-center max-w-xl mx-auto">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#EAD49E]">
                            Kata Pasangan SesiTemu
                        </p>
                        <h2 class="mt-2 font-logo text-[1.7rem] sm:text-4xl font-bold text-white tracking-tight">
                            Testimoni Pasangan Bahagia
                        </h2>
                        <div
                            class="mt-3 flex flex-wrap items-center justify-center gap-2 text-xs sm:text-sm text-ivory/80">
                            <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 {{ $s <= (int) round((float) ($rataRatingTestimoni ?? 5)) ? 'text-amber-300' : 'text-white/25' }}"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                    </svg>
                                @endfor
                            </span>
                            <span class="font-bold tabular-nums text-white">
                                {{ number_format((float) ($rataRatingTestimoni ?? 5), 1) }}
                            </span>
                            <span class="text-ivory/40">&bull;</span>
                            <span>{{ (int) ($totalTestimoniTayang ?? $jumlahAsliTestimoni) }} ulasan terverifikasi</span>
                        </div>
                    </div>

                    @if ($jumlahAsliTestimoni === 1)
                        <div data-testimoni-carousel class="mt-8 sm:mt-10 max-w-lg mx-auto py-3">
                            @include('partials._kartu-testimoni', [
                                'item' => $daftarTestimoni[0],
                                'warnaIdx' => 0,
                                'kloning' => false,
                                'potongIsi' => false,
                            ])
                        </div>
                    @else
                        <div data-testimoni-carousel x-data="{
                            total: {{ $jumlahAsliTestimoni }},
                            indeks: 0,
                            dijeda: false,
                            jedaMs: 3600,
                            timerId: null,
                            fallbackResetId: null,
                            sentuhAwalX: null,
                            observerUkuran: null,
                            init() {
                                this.$nextTick(() => {
                                    this.terapkanPosisi(false);
                                });

                                if (typeof ResizeObserver !== 'undefined' && this.$refs.viewport) {
                                    this.observerUkuran = new ResizeObserver(() => {
                                        if (this.indeks >= this.total) {
                                            this.indeks = this.indeks % this.total;
                                        }
                                        this.terapkanPosisi(false);
                                    });
                                    this.observerUkuran.observe(this.$refs.viewport);
                                }

                                this.mulaiOtomatis();
                            },
                            destroy() {
                                this.hentiOtomatis();
                                this.bersihkanFallbackReset();
                                this.observerUkuran?.disconnect();
                            },
                            lebarLangkah() {
                                const track = this.$refs.track;
                                if (!track || track.children.length === 0) {
                                    return 0;
                                }
                                if (track.children.length >= 2) {
                                    return track.children[1].offsetLeft - track.children[0].offsetLeft;
                                }
                                return track.children[0].offsetWidth;
                            },
                            terapkanPosisi(denganAnimasi = true) {
                                const track = this.$refs.track;
                                const langkah = this.lebarLangkah();
                                if (!track || langkah <= 0) {
                                    return;
                                }
                                const targetX = -Math.round(this.indeks * langkah);
                                if (denganAnimasi) {
                                    track.style.transition = 'transform 680ms cubic-bezier(0.25, 0.8, 0.25, 1)';
                                    track.style.transform = `translate3d(${targetX}px, 0, 0)`;
                                } else {
                                    track.style.transition = 'none';
                                    track.style.transform = `translate3d(${targetX}px, 0, 0)`;
                                    void track.offsetHeight;
                                }
                            },
                            bersihkanFallbackReset() {
                                if (this.fallbackResetId !== null) {
                                    window.clearTimeout(this.fallbackResetId);
                                    this.fallbackResetId = null;
                                }
                            },
                            rapikanJikaDiKlon() {
                                if (this.indeks >= this.total) {
                                    this.bersihkanFallbackReset();
                                    this.indeks = this.indeks % this.total;
                                    this.terapkanPosisi(false);
                                }
                            },
                            selesaiTransisi(event) {
                                if (event && event.target !== this.$refs.track) {
                                    return;
                                }
                                if (this.indeks >= this.total) {
                                    this.rapikanJikaDiKlon();
                                }
                            },
                            mulaiOtomatis() {
                                this.hentiOtomatis();
                                if (window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches) {
                                    return;
                                }
                                this.timerId = window.setInterval(() => {
                                    if (!this.dijeda && !document.hidden) {
                                        this.berikutnya(false);
                                    }
                                }, this.jedaMs);
                            },
                            hentiOtomatis() {
                                if (this.timerId !== null) {
                                    window.clearInterval(this.timerId);
                                    this.timerId = null;
                                }
                            },
                            berikutnya(resetTimer = true) {
                                this.rapikanJikaDiKlon();
                                this.indeks = this.indeks + 1;
                                this.terapkanPosisi(true);

                                if (this.indeks >= this.total) {
                                    this.bersihkanFallbackReset();
                                    this.fallbackResetId = window.setTimeout(() => {
                                        this.rapikanJikaDiKlon();
                                    }, 740);
                                }

                                if (resetTimer) {
                                    this.mulaiOtomatis();
                                }
                            },
                            sebelumnya(resetTimer = true) {
                                this.bersihkanFallbackReset();
                                if (this.indeks <= 0) {
                                    this.indeks = this.total;
                                    this.terapkanPosisi(false);
                                }
                                this.indeks = this.indeks - 1;
                                this.terapkanPosisi(true);

                                if (resetTimer) {
                                    this.mulaiOtomatis();
                                }
                            },
                            mulaiSentuh(e) {
                                this.dijeda = true;
                                this.hentiOtomatis();
                                this.sentuhAwalX = e.changedTouches?.[0]?.clientX ?? null;
                            },
                            akhirSentuh(e) {
                                const akhirX = e.changedTouches?.[0]?.clientX ?? null;
                                if (this.sentuhAwalX !== null && akhirX !== null) {
                                    const selisih = akhirX - this.sentuhAwalX;
                                    if (selisih > 42) {
                                        this.sebelumnya(false);
                                    } else if (selisih < -42) {
                                        this.berikutnya(false);
                                    }
                                }
                                this.sentuhAwalX = null;
                                this.dijeda = false;
                                this.mulaiOtomatis();
                            },
                        }" @mouseenter="dijeda = true; hentiOtomatis()"
                            @mouseleave="dijeda = false; mulaiOtomatis()" @focusin="dijeda = true; hentiOtomatis()"
                            @focusout="dijeda = false; mulaiOtomatis()" @resize.window="terapkanPosisi(false)"
                            class="mt-6 sm:mt-8 {{ $jumlahAsliTestimoni === 2 ? 'max-w-4xl mx-auto' : '' }}">
                            <div x-ref="viewport" @touchstart.passive="mulaiSentuh($event)"
                                @touchend.passive="akhirSentuh($event)" class="overflow-hidden py-6">
                                <div x-ref="track" @transitionend="selesaiTransisi($event)"
                                    class="flex items-stretch gap-5 will-change-transform">
                                    @foreach ($daftarSlideTestimoni as $slide)
                                        @include('partials._kartu-testimoni', [
                                            'item' => $slide['item'],
                                            'warnaIdx' => $slide['warna_idx'],
                                            'kloning' => $slide['kloning'],
                                            'potongIsi' => true,
                                            'kelasArtikel' => 'testimoni-slide-kartu',
                                            'slotDesktop' => $slotDesktopTestimoni,
                                        ])
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mt-4 text-center">
                        <a href="{{ route('halaman.testimoni') }}"
                            class="group inline-flex items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/12 px-5 py-2.5 text-xs sm:text-sm font-semibold text-white hover:border-white hover:bg-white hover:text-sage hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                            <span>Lihat semua testimoni</span>
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>
        @endif

        <section id="katalog-tema" :class="tabMobile === 'tema' ? 'block' : 'hidden md:block'"
            class="pt-5 pb-10 md:py-14 bg-white px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div
                    class="rounded-3xl border border-champagne/30 bg-gradient-to-br from-[#FDFBF7] via-white to-[#F7F1E3]/70 p-4 sm:p-6 shadow-xs space-y-5">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-champagne/18 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#8A6D33] ring-1 ring-champagne/30">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#BFA15F]" aria-hidden="true"></span>
                                    Pilihan Desain Terkurasi
                                </span>
                                <span
                                    class="inline-flex items-center rounded-full bg-sage/10 px-2.5 py-0.5 text-[10px] font-semibold text-sage ring-1 ring-sage/20 tabular-nums">
                                    {{ $daftarTema->count() }} Tema Siap Pakai
                                </span>
                            </div>
                            <h2 class="font-logo text-2xl sm:text-3xl font-bold text-charcoal tracking-tight">
                                Katalog Tema Undangan
                            </h2>
                            <p class="text-xs sm:text-sm text-charcoal/65 max-w-2xl">
                                Sentuh tombol <strong>Preview</strong> lalu pilih <strong>Pakai Foto</strong> atau
                                <strong>Tanpa Foto</strong> untuk melihat contoh undangan.
                            </p>
                        </div>

                        <div class="relative w-full lg:w-[340px] shrink-0">
                            <svg class="w-4 h-4 text-sage/70 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input type="search" x-model="kataCariTema"
                                placeholder="Cari tema Jawa, Betawi, Sunda, Floral..." aria-label="Cari tema undangan"
                                class="w-full rounded-2xl border border-champagne/40 bg-white pl-10 pr-9 py-2.5 text-xs sm:text-sm text-charcoal placeholder:text-charcoal/45 shadow-2xs focus:border-sage focus:outline-none focus:ring-2 focus:ring-sage/15 transition">
                            <button type="button" x-show="kataCariTema.trim() !== ''" x-cloak @click="kataCariTema = ''"
                                aria-label="Hapus pencarian"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-full p-1 text-charcoal/45 hover:bg-ivory hover:text-charcoal cursor-pointer transition">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div data-filter-kategori-beranda
                        class="pt-4 border-t border-champagne/20 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                        <button type="button" data-filter-kategori="semua" @click="kategoriAktif = 'semua'"
                            :class="kategoriAktif === 'semua'
                                ?
                                'bg-white text-charcoal ring-2 ring-sage shadow-sm' :
                                'bg-[#FAF7F0] text-charcoal/75 ring-1 ring-champagne/30 hover:bg-white hover:ring-champagne/65 hover:text-charcoal'"
                            class="group flex items-center justify-between gap-2 rounded-2xl px-3 py-2.5 text-left transition-all duration-150 cursor-pointer">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span
                                    :class="kategoriAktif === 'semua' ? 'bg-sage text-white shadow-2xs' :
                                        'bg-white text-charcoal/55 ring-1 ring-champagne/25 group-hover:text-sage'"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                        <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                        <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                        <rect width="7" height="7" x="3" y="14" rx="1.5" />
                                    </svg>
                                </span>
                                <span class="min-w-0 leading-tight">
                                    <span class="block text-xs font-bold tracking-tight truncate">Semua</span>
                                    <span
                                        class="block text-[10px] font-medium text-charcoal/50 tabular-nums">{{ $daftarTema->count() }}
                                        tema</span>
                                </span>
                            </span>
                            <span
                                :class="kategoriAktif === 'semua' ? 'bg-sage ring-4 ring-sage/20' :
                                    'bg-charcoal/15 group-hover:bg-sage/40'"
                                class="h-2 w-2 rounded-full shrink-0 transition-all" aria-hidden="true"></span>
                        </button>

                        @foreach ([
            'adat' => [
                'ikon' => 'landmark',
                'active' => 'bg-gradient-to-r from-[#BFA15F] to-[#A68743] text-white ring-1 ring-champagne shadow-md shadow-champagne/25',
                'icon_active' => 'bg-white/20 text-white',
                'icon_idle' => 'bg-white text-[#8A6D33] ring-1 ring-champagne/25',
                'sub_active' => 'text-white/85',
                'dot_active' => 'bg-white ring-4 ring-white/25',
            ],
            'islami' => [
                'ikon' => 'moon',
                'active' => 'bg-gradient-to-r from-[#184D47] to-[#236B62] text-white ring-1 ring-[#184D47] shadow-md shadow-[#184D47]/20',
                'icon_active' => 'bg-white/15 text-[#F3DFB0]',
                'icon_idle' => 'bg-white text-[#184D47] ring-1 ring-champagne/25',
                'sub_active' => 'text-[#F3DFB0]/90',
                'dot_active' => 'bg-[#F3DFB0] ring-4 ring-white/20',
            ],
            'floral' => [
                'ikon' => 'leaf',
                'active' => 'bg-gradient-to-r from-[#2D4439] to-sage text-white ring-1 ring-sage shadow-md shadow-sage/20',
                'icon_active' => 'bg-white/15 text-ivory',
                'icon_idle' => 'bg-white text-sage ring-1 ring-champagne/25',
                'sub_active' => 'text-ivory/85',
                'dot_active' => 'bg-[#F3DFB0] ring-4 ring-white/20',
            ],
            'elegan' => [
                'ikon' => 'gem',
                'active' => 'bg-gradient-to-r from-[#141C24] via-charcoal to-[#262E38] text-[#F3DFB0] ring-2 ring-champagne/65 shadow-lg',
                'icon_active' => 'bg-champagne/20 text-[#F3DFB0]',
                'icon_idle' => 'bg-white text-charcoal ring-1 ring-champagne/25',
                'sub_active' => 'text-[#F3DFB0]/80',
                'dot_active' => 'bg-champagne ring-4 ring-champagne/25',
            ],
            'minimalist' => [
                'ikon' => 'sparkles',
                'active' => 'bg-gradient-to-r from-zinc-800 to-zinc-700 text-white ring-1 ring-zinc-700 shadow-md',
                'icon_active' => 'bg-white/15 text-white',
                'icon_idle' => 'bg-white text-zinc-700 ring-1 ring-champagne/25',
                'sub_active' => 'text-white/80',
                'dot_active' => 'bg-white ring-4 ring-white/25',
            ],
        ] as $kodeKategori => $metaKategori)
                            @php $dataKategori = $ringkasanKategori[$kodeKategori]; @endphp
                            <button type="button" data-filter-kategori="{{ $kodeKategori }}"
                                @click="kategoriAktif = '{{ $kodeKategori }}'"
                                :class="kategoriAktif === '{{ $kodeKategori }}'
                                    ?
                                    '{{ $metaKategori['active'] }}' :
                                    'bg-[#FAF7F0] text-charcoal/75 ring-1 ring-champagne/30 hover:bg-white hover:ring-champagne/65 hover:text-charcoal'"
                                class="group flex items-center justify-between gap-2 rounded-2xl px-3 py-2.5 text-left transition-all duration-150 cursor-pointer">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span
                                        :class="kategoriAktif === '{{ $kodeKategori }}' ?
                                            '{{ $metaKategori['icon_active'] }}' :
                                            '{{ $metaKategori['icon_idle'] }}'"
                                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition-colors">
                                        @if ($metaKategori['ikon'] === 'landmark')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 2 3 7h18l-9-5Z" />
                                                <path d="M5 10v8" />
                                                <path d="M9 10v8" />
                                                <path d="M15 10v8" />
                                                <path d="M19 10v8" />
                                                <path d="M3 21h18" />
                                            </svg>
                                        @elseif ($metaKategori['ikon'] === 'moon')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                                            </svg>
                                        @elseif ($metaKategori['ikon'] === 'leaf')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                            </svg>
                                        @elseif ($metaKategori['ikon'] === 'gem')
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M6 3h12l4 6-10 13L2 9Z" />
                                                <path d="M11 3 8 9l4 13 4-13-3-6" />
                                                <path d="M2 9h20" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z" />
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="min-w-0 leading-tight">
                                        <span
                                            class="block text-xs font-bold tracking-tight truncate">{{ $dataKategori['label'] }}</span>
                                        <span
                                            :class="kategoriAktif === '{{ $kodeKategori }}' ?
                                                '{{ $metaKategori['sub_active'] }}' : 'text-charcoal/50'"
                                            class="block text-[10px] font-medium tabular-nums">{{ $dataKategori['jumlah'] }}
                                            tema</span>
                                    </span>
                                </span>
                                <span
                                    :class="kategoriAktif === '{{ $kodeKategori }}' ? '{{ $metaKategori['dot_active'] }}' :
                                        'bg-charcoal/15 group-hover:bg-champagne/60'"
                                    class="h-2 w-2 rounded-full shrink-0 transition-all" aria-hidden="true"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                    @forelse ($daftarTema as $tema)
                        @php
                            $infoDesain = $tema->infoDesain();
                            $infoKategori = $tema->infoKategori();
                        @endphp
                        <div x-show="temaCocok(@js($infoKategori['kode']), @js($tema->nama_tema . ' ' . $tema->kategoriLabel()))" x-transition
                            class="group rounded-2xl bg-white border border-champagne/30 {{ $infoKategori['card_ring'] }} flex flex-col transition duration-300 hover:shadow-lg hover:-translate-y-0.5 relative">
                            <button type="button" @click="bukaLightboxSampul('{{ $tema->slug }}')"
                                aria-label="Perbesar sampul {{ $tema->nama_tema }}"
                                class="group/poster relative block w-full overflow-hidden rounded-t-2xl bg-ivory text-left cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-sage">
                                <div class="transition-transform duration-500 group-hover/poster:scale-[1.02]">
                                    <x-poster-sampul-tema :tema="$tema" />
                                </div>

                                <span
                                    class="pointer-events-none absolute bottom-2 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-charcoal/80 px-2 py-0.5 text-[9.5px] font-semibold text-white backdrop-blur-xs shadow-sm opacity-90 group-hover/poster:opacity-100 group-hover/poster:bg-sage transition">
                                    <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                        <path d="M11 8v6" />
                                        <path d="M8 11h6" />
                                    </svg>
                                    <span>Lihat Sampul</span>
                                </span>
                            </button>

                            <div class="p-3.5 sm:p-4 bg-white rounded-b-2xl flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-1.5 text-[10px]">
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[9.5px] font-bold uppercase tracking-wider {{ $infoKategori['badge_class'] }}">
                                            <span>{{ $infoKategori['label'] }}</span>
                                        </span>
                                        @if ($infoDesain['dukungan_tf'])
                                            <span
                                                class="rounded-full bg-ivory px-2 py-0.5 font-medium text-charcoal/75 ring-1 ring-champagne/30">
                                                Support Tanpa Foto
                                            </span>
                                        @endif
                                    </div>

                                    <h3
                                        class="mt-1.5 font-logo text-base sm:text-lg font-bold text-charcoal leading-snug tracking-tight truncate">
                                        {{ $tema->nama_tema }}
                                    </h3>

                                    <p class="mt-1 text-xs text-charcoal/65 leading-snug line-clamp-2">
                                        {{ $infoDesain['deskripsi'] }}
                                    </p>

                                    <div
                                        class="mt-2.5 pt-2.5 border-t border-champagne/15 flex items-end justify-between gap-2">
                                        <div>
                                            @if ($tema->adaDiskon())
                                                <span
                                                    class="block font-sans tabular-nums text-[10px] text-charcoal/45 line-through leading-none mb-0.5">{{ $tema->hargaAsliFormatted() }}</span>
                                            @endif
                                            <div class="flex items-baseline gap-1">
                                                <span
                                                    class="font-sans tabular-nums text-base sm:text-lg font-bold tracking-tight {{ $tema->adaDiskon() ? 'text-rose-600' : 'text-charcoal' }}">{{ $tema->hargaFormatted() }}</span>
                                                <span class="text-[10px] text-charcoal/55">/ {{ $durasiTampil }}
                                                    bln</span>
                                            </div>
                                        </div>

                                        <span
                                            class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[9.5px] font-semibold {{ $infoKategori['chip_class'] }} max-w-[125px] truncate">
                                            <span class="inline-block w-1.5 h-1.5 rounded-full shrink-0"
                                                style="background-color: {{ $infoDesain['warna_aksen'] }}"></span>
                                            <span class="truncate">{{ $infoKategori['ringkasan'] }}</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-3.5 grid grid-cols-2 gap-2 items-center">
                                    <div class="relative"
                                        @click.away="if (previewTerbukaId === {{ $tema->id }}) previewTerbukaId = null"
                                        @keydown.escape.window="if (previewTerbukaId === {{ $tema->id }}) previewTerbukaId = null">
                                        <div x-show="previewTerbukaId === {{ $tema->id }}" x-cloak
                                            x-transition:enter="transition ease-out duration-150"
                                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                            class="absolute bottom-full left-0 min-w-[172px] mb-2 z-30 rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-champagne/45 space-y-1">
                                            <a href="{{ route('tema.demo', ['slugTema' => $tema->slug]) }}"
                                                target="_blank" rel="noopener" @click="previewTerbukaId = null"
                                                class="w-full flex items-center justify-between gap-2 rounded-xl bg-ivory/80 hover:bg-sage/10 px-3 py-2 text-xs font-semibold text-charcoal hover:text-sage transition">
                                                <span class="inline-flex items-center gap-2">
                                                    <svg class="w-3.5 h-3.5 text-sage shrink-0" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <rect width="18" height="18" x="3" y="3" rx="2"
                                                            ry="2" />
                                                        <circle cx="9" cy="9" r="2" />
                                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                    </svg>
                                                    <span>Pakai Foto</span>
                                                </span>
                                                <svg class="w-3 h-3 text-charcoal/45 shrink-0" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M7 17 17 7" />
                                                    <path d="M7 7h10v10" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('tema.demo', ['slugTema' => $tema->slug, 'tf' => 1]) }}"
                                                target="_blank" rel="noopener" @click="previewTerbukaId = null"
                                                class="w-full flex items-center justify-between gap-2 rounded-xl bg-ivory/80 hover:bg-champagne/15 px-3 py-2 text-xs font-semibold text-charcoal hover:text-[#8A6D33] transition">
                                                <span class="inline-flex items-center gap-2">
                                                    <svg class="w-3.5 h-3.5 text-[#8A6D33] shrink-0" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                                        <path d="m9 12 2 2 4-4" />
                                                    </svg>
                                                    <span>Tanpa Foto</span>
                                                </span>
                                                <svg class="w-3 h-3 text-charcoal/45 shrink-0" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M7 17 17 7" />
                                                    <path d="M7 7h10v10" />
                                                </svg>
                                            </a>
                                        </div>

                                        <button type="button"
                                            @click.stop="previewTerbukaId = (previewTerbukaId === {{ $tema->id }} ? null : {{ $tema->id }})"
                                            :aria-expanded="(previewTerbukaId === {{ $tema->id }}).toString()"
                                            :class="previewTerbukaId === {{ $tema->id }} ?
                                                'border-sage bg-sage/5 text-sage' :
                                                'border-champagne/55 bg-white text-charcoal hover:bg-champagne/10'"
                                            class="w-full inline-flex items-center justify-between gap-1.5 rounded-xl border px-2.5 py-2 text-[11px] sm:text-xs font-semibold transition cursor-pointer">
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-sage shrink-0" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                <span>Preview</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <span
                                                    class="inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-sage text-[9.5px] font-bold text-white px-1">2</span>
                                                <svg class="w-3 h-3 transition-transform duration-200"
                                                    :class="previewTerbukaId === {{ $tema->id }} ? 'rotate-180 text-sage' :
                                                        'text-charcoal/55'"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="m18 15-6-6-6 6" />
                                                </svg>
                                            </span>
                                        </button>
                                    </div>

                                    <a href="{{ auth()->check() ? route('dashboard.katalog', ['pakai' => $tema->id]) : route('daftar', ['tema' => $tema->id]) }}"
                                        class="block w-full text-center rounded-xl bg-sage px-2.5 py-2 text-[11px] sm:text-xs font-bold text-white shadow-xs hover:bg-[#3b5047] transition whitespace-nowrap">
                                        Pakai Tema Ini
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 bg-ivory/60 rounded-2xl ring-1 ring-champagne/20">
                            <p class="text-charcoal/70">Belum ada tema aktif tersedia saat ini.</p>
                        </div>
                    @endforelse

                    @if ($daftarTema->isNotEmpty())
                        <div x-show="!adaHasilFilter" x-cloak
                            class="col-span-full text-center py-12 bg-ivory/60 rounded-2xl ring-1 ring-champagne/25 px-6">
                            <p class="text-charcoal/75 font-medium">Tidak ada tema yang sesuai dengan pencarian atau filter
                                yang dipilih.</p>
                            <button type="button" @click="resetFilter()"
                                class="mt-4 rounded-xl bg-sage px-5 py-2 text-sm font-semibold text-white hover:bg-sage/90 transition cursor-pointer">
                                Tampilkan Semua Tema
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section id="paket-harga"
            :class="(tabMobile === 'paket' && subTabPaket === 'harga') ? 'block' : 'hidden md:block'"
            class="pt-6 pb-10 md:py-20 bg-ivory border-t border-champagne/15 px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-xs font-semibold uppercase tracking-widest text-champagne">Transparan &amp;
                        Fleksibel</span>
                    <h2 class="mt-2 font-logo text-3xl sm:text-4xl font-bold text-charcoal tracking-tight">Pilih Paket
                        Sesuai Kebutuhan Anda</h2>
                    <p class="mt-3 text-sm sm:text-base text-charcoal/70">Harga dasar mengikuti desain tema pilihan Anda.
                        Susun sendiri lewat dashboard atau serahkan ke tim SesiTemu.</p>
                </div>

                <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="rounded-2xl bg-white p-8 ring-1 ring-champagne/25 shadow-sm flex flex-col justify-between">
                        <div>
                            <span
                                class="inline-block rounded-full bg-sage/10 px-3 py-1 text-xs font-semibold text-sage">Self-Service</span>
                            <h3 class="mt-4 font-logo text-2xl sm:text-3xl font-bold text-charcoal tracking-tight">Paket
                                Mandiri</h3>
                            <p class="mt-2 text-sm text-charcoal/70">Client mengisi data mempelai, acara, galeri, dan
                                amplop secara mandiri melalui dashboard SesiTemu.</p>
                            <div class="mt-6">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm font-semibold text-charcoal/65">Mulai</span>
                                    <span
                                        class="font-sans tabular-nums text-3xl sm:text-4xl font-bold tracking-tight text-charcoal">{{ \App\Models\Tema::formatRupiah($hargaTermurah) }}</span>
                                    <span class="text-sm text-charcoal/60">/ {{ $durasiTampil }} bulan aktif</span>
                                </div>
                                <p class="mt-1 text-xs text-charcoal/60">
                                    Mengikuti harga tema pilihan ({{ \App\Models\Tema::formatRupiah($hargaTermurah) }} –
                                    {{ \App\Models\Tema::formatRupiah($hargaTermahal) }})
                                </p>
                            </div>

                            <ul class="mt-6 space-y-3 text-sm text-charcoal/80">
                                <li>✓ Harga transparan sesuai tema pilihan Anda</li>
                                <li>✓ Bebas ganti tema setara atau upgrade kapan saja</li>
                                <li>✓ Editor mandiri 7-tab real-time + pratinjau gratis</li>
                                <li>✓ Maksimal 10 foto galeri otomatis WebP</li>
                                <li>✓ Generator link tamu WhatsApp tanpa batas</li>
                                <li>✓ Rekap RSVP, ucapan doa, &amp; amplop digital</li>
                            </ul>
                        </div>

                        <a href="{{ auth()->check() ? route('dashboard.index', ['buat' => 1]) : route('daftar') }}"
                            class="mt-8 w-full inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-6 py-3.5 text-sm font-semibold text-white hover:bg-sage/90 transition">
                            <svg class="w-4 h-4 text-champagne shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                            </svg>
                            <span>Mulai Buat Draft Gratis</span>
                        </a>
                    </div>

                    <div
                        class="rounded-2xl bg-charcoal text-ivory p-8 ring-2 ring-champagne relative flex flex-col justify-between shadow-xl">
                        <span
                            class="absolute -top-3.5 right-6 rounded-full bg-champagne px-3 py-1 text-xs font-bold uppercase tracking-wider text-charcoal">
                            Paling Praktis
                        </span>

                        <div>
                            <span
                                class="inline-block rounded-full bg-champagne/20 px-3 py-1 text-xs font-semibold text-champagne">Full
                                Assistance</span>
                            <h3 class="mt-4 font-logo text-2xl sm:text-3xl font-bold text-white tracking-tight">Paket
                                Terima Beres</h3>
                            <p class="mt-2 text-sm text-ivory/75">Client cukup mengirimkan data &amp; foto via WhatsApp,
                                Admin SesiTemu yang menginputkan semuanya hingga siap sebar.</p>
                            <div class="mt-6">
                                <div class="flex flex-wrap items-baseline gap-2">
                                    <span
                                        class="font-sans tabular-nums text-2xl sm:text-[2rem] font-bold tracking-tight leading-tight text-champagne">Harga
                                        Tema + {{ \App\Models\Tema::formatRupiah($biayaTerimaBeres) }}</span>
                                </div>
                                <p class="mt-1 text-xs text-ivory/65">
                                    Total mulai {{ \App\Models\Tema::formatRupiah($hargaTermurah + $biayaTerimaBeres) }} /
                                    {{ $durasiTampil }} bulan aktif (sudah termasuk jasa input Admin)
                                </p>
                            </div>

                            <ul class="mt-6 space-y-3 text-sm text-ivory/85">
                                <li>✓ Sudah termasuk harga tema pilihan Anda</li>
                                <li>✓ Biaya jasa input &amp; tata letak Admin
                                    (+{{ \App\Models\Tema::formatRupiah($biayaTerimaBeres) }})</li>
                                <li>✓ Konsultasi pemilihan tema &amp; musik latar</li>
                                <li>✓ Bantuan revisi teks &amp; jadwal acara via WhatsApp</li>
                                <li>✓ Prioritas aktivasi instan siap sebar</li>
                            </ul>
                        </div>

                        <a href="{{ $urlWaTerimaBeres ?? \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo Admin SesiTemu, saya tertarik memesan Paket Terima Beres untuk undangan pernikahan digital.') }}"
                            target="_blank" rel="noopener"
                            class="mt-8 w-full inline-flex items-center justify-center gap-2 rounded-xl bg-champagne px-6 py-3.5 text-sm font-semibold text-charcoal hover:bg-champagne/90 transition">
                            <svg class="w-4 h-4 text-charcoal shrink-0" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path
                                    d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
                            </svg>
                            <span>Pesan via WhatsApp Admin</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="faq"
            :class="(tabMobile === 'paket' && subTabPaket === 'faq') ? 'block' : 'hidden md:block'"
            class="pt-6 pb-10 md:py-16 bg-white border-t border-champagne/15 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div>
                    <div class="text-center max-w-xl mx-auto">
                        <span class="text-xs font-semibold uppercase tracking-widest text-champagne">Pertanyaan Umum</span>
                        <h2 class="mt-2 font-logo text-2xl sm:text-4xl font-bold text-charcoal tracking-tight">Pertanyaan
                            Seputar Undangan Digital</h2>
                    </div>

                    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-3.5 items-start">
                        @foreach ([
            [
                'q' => 'Bisakah coba membuat & pratinjau undangan sebelum bayar?',
                'a' => 'Ya! Anda dapat mendaftar gratis, mengisi seluruh data di editor 7-tab (mempelai, acara, galeri, amplop digital, musik latar, hingga 8 kombinasi tipografi font), serta melihat pratinjau langsung sebelum melakukan pembayaran aktivasi.',
            ],
            [
                'q' => 'Apa perbedaan Paket Mandiri dan Paket Terima Beres?',
                'a' => 'Pada Paket Mandiri (mulai ' . \App\Models\Tema::formatRupiah($hargaTermurah) . ' sesuai desain tema pilihan Anda), Anda mengisi dan mengatur undangan sendiri lewat dashboard 7-tab. Pada Paket Terima Beres (harga tema + ' . \App\Models\Tema::formatRupiah($biayaTerimaBeres) . '), Anda cukup mengirim data dan foto lewat WhatsApp lalu tim Admin yang menginputnya hingga siap sebar.',
            ],
            [
                'q' => 'Bagaimana cara pembayaran aktivasi & pakai kode promo?',
                'a' => 'Di tab Pembayaran & Aktivasi pada dashboard undangan, pilih paket lalu masukkan kode promo/voucher (jika punya) untuk memotong tagihan otomatis. Setelah transfer ke rekening resmi SesiTemu, unggah foto bukti transfer (JPG/PNG/WebP maks. 4 MB) lalu ajukan — undangan langsung aktif publik setelah diverifikasi Admin.',
            ],
            [
                'q' => 'Berapa lama masa aktif link undangan digital SesiTemu?',
                'a' => 'Setiap undangan yang telah diverifikasi aktif memiliki masa aktif ' . $durasiTampil . ' bulan penuh (' . ($durasiTampil == 12 ? '1 tahun' : $durasiTampil . ' bulan') . '), sehingga tamu tetap dapat mengakses informasi acara, galeri, maupun mengirim ucapan doa jauh setelah hari pernikahan.',
            ],
            [
                'q' => 'Bagaimana cara buat link personal tamu untuk WhatsApp?',
                'a' => 'Di tab Sebar Tamu & RSVP tersedia generator link tamu tanpa batas. Cukup ketik daftar nama tamu (satu per baris) untuk langsung menghasilkan tautan personal (?to=Nama+Tamu) lengkap dengan pesan pengantar WhatsApp siap kirim, sekaligus memantau rekap kehadiran (Hadir, Tidak Hadir, Ragu) dan ucapan doa.',
            ],
            [
                'q' => 'Bagaimana jika ingin undangan tanpa foto (privasi / syar\'i)?',
                'a' => 'Seluruh tema SesiTemu mendukung Mode Tanpa Foto (TF / Monogram) yang dapat diaktifkan dengan 1 klik di tab Tema & Link untuk mengganti foto mempelai dan galeri menjadi inisial monogram elegan. Jika memakai foto, Anda dapat mengunggah hingga 10 foto galeri yang otomatis dikompresi ke format WebP agar ringan dibuka tamu.',
            ],
            [
                'q' => 'Apakah data, tema, dan link slug masih bisa diubah nanti?',
                'a' => 'Data mempelai, jadwal acara, galeri, musik latar, pilihan font, sakelar bagian fitur, maupun pergantian tema dapat diubah kapan saja tanpa kehilangan data yang sudah terisi. Khusus alamat link (sesitemu.id/slug) otomatis terkunci setelah undangan aktif agar tautan yang sudah disebar ke tamu tetap aman.',
            ],
            [
                'q' => 'Fitur acara apa saja yang bisa dicantumkan dalam undangan?',
                'a' => 'Anda bisa menambahkan lebih dari satu rangkaian acara (seperti Akad Nikah dan Resepsi) lengkap dengan tautan Google Maps, linimasa kisah cinta, rekening atau e-wallet amplop digital dengan tombol salin cepat, alamat kirim kado fisik, tautan live streaming, serta sakelar untuk menyembunyikan tiap bagian.',
            ],
        ] as $idx => $faq)
                            <div class="rounded-2xl border border-champagne/25 bg-ivory/60 hover:border-champagne/55 transition overflow-hidden"
                                :class="faqAktif === {{ $idx }} ? 'bg-white border-sage/35 shadow-xs' : ''">
                                <button type="button"
                                    @click="faqAktif = faqAktif === {{ $idx }} ? -1 : {{ $idx }}"
                                    :aria-expanded="(faqAktif === {{ $idx }}).toString()"
                                    class="w-full lg:min-h-[76px] px-5 py-4 flex items-center justify-between gap-4 text-left font-semibold text-sm sm:text-[15px] leading-snug text-charcoal cursor-pointer">
                                    <span>{{ $faq['q'] }}</span>
                                    <span
                                        class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white ring-1 ring-champagne/30 text-champagne font-bold text-base shrink-0 transition"
                                        :class="faqAktif === {{ $idx }} ? 'bg-sage/10 text-sage ring-sage/25' : ''"
                                        x-text="faqAktif === {{ $idx }} ? '−' : '+'"></span>
                                </button>
                                <div x-show="faqAktif === {{ $idx }}" x-cloak
                                    class="px-5 pb-4 text-xs sm:text-sm text-charcoal/70 leading-relaxed border-t border-champagne/15 pt-3">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="max-w-4xl mx-auto mt-12 sm:mt-14">
                <div id="cek-link"
                    @if (session('saran_link') || $errors->has('slug')) x-init="if (window.innerWidth >= 768) $el.scrollIntoView({ behavior: 'smooth', block: 'center' })" @endif
                    class="rounded-3xl bg-gradient-to-br from-[#1B2D24] via-charcoal to-[#262B31] text-ivory p-7 sm:p-10 text-center ring-1 ring-champagne/30 shadow-xl space-y-5">
                    <div class="space-y-2">
                        <span
                            class="inline-block rounded-full bg-champagne/15 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-champagne">
                            Amankan Link Unik Pasangan
                        </span>
                        <h2 class="font-logo text-2xl sm:text-3xl font-bold text-white tracking-tight">Siap Menyiapkan
                            Undangan Hari
                            Bahagiamu?</h2>
                        <p class="text-xs sm:text-sm text-ivory/75 max-w-xl mx-auto">
                            Cek ketersediaan link undangan pasanganmu sekarang lalu lanjutkan membuat draft gratis di
                            SesiTemu.
                        </p>
                    </div>

                    <div class="max-w-xl mx-auto bg-white p-2 sm:p-2.5 rounded-2xl shadow-md">
                        <form action="{{ route('cek.link') }}" method="POST"
                            class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center">
                            @csrf
                            <div
                                class="flex-1 flex items-center rounded-xl border border-charcoal/15 bg-ivory/80 px-4 py-3 focus-within:border-champagne focus-within:bg-white focus-within:ring-2 focus-within:ring-champagne/25">
                                <span class="text-sm font-semibold text-charcoal/50 select-none">sesitemu.id/</span>
                                <input type="text" name="slug" value="{{ old('slug') }}" required
                                    placeholder="dimas-rani" aria-label="Nama link pasangan"
                                    class="w-full bg-transparent text-sm font-semibold text-charcoal placeholder:font-normal placeholder:text-charcoal/40 focus:outline-none ml-0.5">
                            </div>
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-3 text-sm font-semibold text-white hover:bg-sage/90 transition shrink-0 cursor-pointer">
                                <svg class="w-4 h-4 text-champagne shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                </svg>
                                <span>Cek &amp; Amankan Link</span>
                            </button>
                        </form>
                    </div>

                    <div class="pt-1 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="{{ auth()->check() ? route('dashboard.katalog') : route('daftar') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-champagne px-6 py-3 text-sm font-bold text-charcoal hover:bg-champagne/90 transition">
                            <svg class="w-4 h-4 text-charcoal shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                                <path d="M5 3v4" />
                                <path d="M3 5h4" />
                            </svg>
                            <span>{{ auth()->check() ? 'Buka Katalog Tema Saya' : 'Buat Draft Gratis Sekarang' }}</span>
                        </a>
                        <a href="{{ $urlWaKonsultasi ?? \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo SesiTemu, saya ingin konsultasi mengenai undangan pernikahan digital.') }}"
                            target="_blank" rel="noopener"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 border border-white/15 px-6 py-3 text-sm font-semibold text-ivory hover:bg-white/15 transition">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path
                                    d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
                            </svg>
                            <span>Konsultasi via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        @include('partials._footer-publik')

        <x-bottom-nav-publik halaman="beranda" :dalam-beranda="true" />

        <div x-show="sheetBuatTerbuka" x-cloak
            class="md:hidden fixed inset-0 z-50 flex items-end justify-center bg-charcoal/55 backdrop-blur-xs"
            @keydown.escape.window="if (!window.Swal?.isVisible()) sheetBuatTerbuka = false">
            <div @click.away="if (!window.Swal?.isVisible() && !$event.target?.closest('.swal2-container')) sheetBuatTerbuka = false"
                x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-y-full"
                x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
                class="w-full rounded-t-[2rem] bg-white px-5 pt-3 pb-7 shadow-2xl ring-1 ring-champagne/30 max-h-[88dvh] overflow-y-auto">
                <div aria-hidden="true" class="mx-auto w-10 h-1 rounded-full bg-charcoal/15 mb-4"></div>

                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#8A6D33]">Mulai Cepat</span>
                        <h3 class="font-logo text-xl font-bold text-charcoal leading-tight">Siapkan Undangan Anda</h3>
                    </div>
                    <button type="button" @click="sheetBuatTerbuka = false" aria-label="Tutup menu buat"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-ivory text-charcoal/70 hover:text-charcoal cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 rounded-2xl bg-ivory/80 border border-champagne/30 p-3.5 space-y-2.5">
                    <p class="text-xs font-semibold text-charcoal">Cek &amp; Amankan Link Pasangan</p>
                    <form action="{{ route('cek.link') }}" method="POST" class="space-y-2">
                        @csrf
                        <div
                            class="flex items-center rounded-xl border border-charcoal/15 bg-white px-3 py-2.5 focus-within:border-champagne focus-within:ring-2 focus-within:ring-champagne/20">
                            <span class="text-xs font-semibold text-charcoal/50 select-none">sesitemu.id/</span>
                            <input type="text" name="slug" value="{{ old('slug') }}" required
                                placeholder="dimas-rani" aria-label="Nama link pasangan mobile"
                                class="w-full bg-transparent text-sm font-semibold text-charcoal placeholder:font-normal placeholder:text-charcoal/40 focus:outline-none ml-0.5">
                        </div>
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-sage px-4 py-2.5 text-xs font-bold text-white hover:bg-[#3b5047] transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-champagne shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                            </svg>
                            <span>Cek Ketersediaan Link</span>
                        </button>
                    </form>
                </div>

                <div class="mt-3.5 grid grid-cols-1 gap-2.5">
                    <a href="{{ auth()->check() ? route('dashboard.katalog') : route('daftar') }}"
                        class="flex items-center justify-between gap-3 rounded-2xl bg-gradient-to-r from-[#2D4439] to-sage px-4 py-3 text-white shadow-sm">
                        <div class="flex items-center gap-3">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-white/15 text-champagne">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <line x1="19" x2="19" y1="8" y2="14" />
                                    <line x1="22" x2="16" y1="11" y2="11" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold">
                                    {{ auth()->check() ? 'Buka Katalog Tema Saya' : 'Buat Akun & Draft Gratis' }}</p>
                                <p class="text-[11px] text-white/75">Edit &amp; pratinjau tanpa biaya awal</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-white/80 shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>

                    <a href="{{ $urlWaKonsultasi ?? \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo SesiTemu, saya ingin konsultasi mengenai undangan pernikahan digital.') }}"
                        target="_blank" rel="noopener"
                        class="flex items-center justify-between gap-3 rounded-2xl bg-ivory border border-champagne/35 px-4 py-3 text-charcoal">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-sage/12 text-sage">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold">Konsultasi via WhatsApp</p>
                                <p class="text-[11px] text-charcoal/60">Tanya tema atau Paket Terima Beres</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-charcoal/45 shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <a href="{{ $urlWaKonsultasi ?? \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo SesiTemu, saya ingin konsultasi mengenai undangan pernikahan digital.') }}"
            x-show="!sheetBuatTerbuka" target="_blank" rel="noopener" aria-label="Konsultasi WhatsApp SesiTemu"
            class="group fixed bottom-20 right-3.5 md:bottom-5 md:right-5 z-40 inline-flex items-center rounded-full bg-sage p-3 md:p-3.5 text-white shadow-lg shadow-sage/30 ring-2 ring-white/85 hover:bg-[#3b5047] hover:pr-4 md:hover:pr-5 transition-all duration-300">
            <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path
                    d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
            </svg>
            <span
                class="max-w-0 overflow-hidden whitespace-nowrap opacity-0 group-hover:max-w-[140px] group-hover:opacity-100 group-hover:ml-2 text-xs sm:text-sm font-semibold transition-all duration-300">
                Konsultasi WA
            </span>
        </a>

        <x-modal-lightbox-sampul :daftar-tema="$daftarTema" :mode-katalog-client="false" />
    </div>
@endsection
