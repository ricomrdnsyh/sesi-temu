@extends('layouts.aplikasi')

@section('judul', 'Katalog Tema — Client SesiTemu')

@section('konten')
    @php
        $punyaUndanganSebelumnya = $daftarUndanganSaya->isNotEmpty();
        $daftarUndanganBolehGanti = $daftarUndanganSaya->filter(
            fn(\App\Models\Undangan $item): bool => $item->bolehGantiTemaOleh(auth()->user()),
        );
        $adaUndanganBolehGanti = $daftarUndanganBolehGanti->isNotEmpty();

        $temaInitial = $temaPrepilih
            ? [
                'id' => $temaPrepilih->id,
                'nama_tema' => $temaPrepilih->nama_tema,
                'kategori' => $temaPrepilih->kategoriLabel(),
                'harga' => $temaPrepilih->hargaFormatted(),
                'harga_asli' => $temaPrepilih->adaDiskon() ? $temaPrepilih->hargaAsliFormatted() : null,
                'badge_diskon' => $temaPrepilih->labelBadgeDiskon(),
                'gambar_url' => $temaPrepilih->urlGambarPratinjau(),
            ]
            : null;
    @endphp

    <div x-data="{
        kategoriAktif: 'semua',
        kataCariTema: '',
        previewTerbukaId: null,
        sampulLightboxSlug: null,
        modalPakaiTerbuka: {{ $temaInitial !== null ? 'true' : 'false' }},
        alurPakai: '{{ old('undangan_id') ? 'terapkan' : 'buat' }}',
        temaDipilih: @js(
    $temaInitial ?? [
        'id' => null,
        'nama_tema' => '',
        'kategori' => '',
        'harga' => '',
        'harga_asli' => null,
        'badge_diskon' => null,
        'gambar_url' => null,
    ],
),
        bukaModalPakai(payload) {
            this.temaDipilih = payload;
            this.alurPakai = 'buat';
            this.modalPakaiTerbuka = true;
        },
        temaCocok(kategori, nama = '') {
            const cocokKategori = this.kategoriAktif === 'semua' || this.kategoriAktif === kategori;
            const kata = this.kataCariTema.trim().toLowerCase();
            const cocokCari = !kata || nama.toLowerCase().includes(kata);
            return cocokKategori && cocokCari;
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
    }" class="min-h-screen flex bg-ivory">
        @include('dashboard._client-sidebar', ['halamanAktif' => 'katalog'])

        <div class="flex-1 min-w-0 flex flex-col">
            @include('dashboard._top-nav', ['halamanAktif' => 'katalog'])

            <main
                class="flex-1 w-full px-4 sm:px-6 lg:px-8 xl:px-10 pt-4 sm:pt-6 pb-28 md:py-8 md:pt-4 space-y-5 md:space-y-6">
                <section class="rounded-[1.5rem] bg-white p-4 sm:p-5 shadow-xs ring-1 ring-champagne/25 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
                        <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                            <span
                                class="inline-flex h-11 w-11 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-2xl bg-sage text-white shadow-xs ring-1 ring-sage/20">
                                <svg class="h-5 w-5 sm:h-6 sm:w-6 text-[#F5E3B8]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <circle cx="13.5" cy="6.5" r=".5" fill="currentColor" />
                                    <circle cx="17.5" cy="10.5" r=".5" fill="currentColor" />
                                    <circle cx="8.5" cy="7.5" r=".5" fill="currentColor" />
                                    <circle cx="6.5" cy="12.5" r=".5" fill="currentColor" />
                                    <path
                                        d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h1 class="font-sans text-lg sm:text-2xl font-bold text-charcoal tracking-tight">
                                        Katalog Tema Undangan
                                    </h1>
                                </div>
                                <p class="mt-0.5 text-xs sm:text-sm text-charcoal/65 leading-relaxed">
                                    Sentuh <strong class="text-charcoal">Preview</strong> lalu pilih <strong
                                        class="text-charcoal">Pakai Foto</strong> atau <strong class="text-charcoal">Tanpa
                                        Foto</strong> untuk uji tampilan.
                                </p>
                            </div>
                        </div>

                        <div class="relative w-full lg:w-72 shrink-0">
                            <svg class="w-4 h-4 text-charcoal/45 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                            <input type="search" x-model="kataCariTema" placeholder="Cari nama atau gaya tema..."
                                aria-label="Cari tema katalog"
                                class="w-full rounded-xl border-0 bg-ivory pl-10 pr-9 py-2.5 text-xs sm:text-sm text-charcoal placeholder:text-charcoal/45 ring-1 ring-champagne/35 focus:bg-white focus:ring-2 focus:ring-sage focus:outline-none transition">
                            <button type="button" x-show="kataCariTema.length > 0" x-cloak @click="kataCariTema = ''"
                                aria-label="Hapus pencarian tema"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-full p-1 text-charcoal/45 hover:bg-white hover:text-charcoal cursor-pointer transition">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div data-filter-kategori-katalog
                        class="pt-3.5 border-t border-champagne/15 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                        <button type="button" data-filter-kategori="semua" @click="kategoriAktif = 'semua'"
                            :class="kategoriAktif === 'semua'
                                ?
                                'bg-white text-charcoal ring-2 ring-sage shadow-sm' :
                                'bg-[#FAF7F0] text-charcoal/75 ring-1 ring-champagne/30 hover:bg-white hover:ring-champagne/65 hover:text-charcoal'"
                            <div data-filter-kategori-katalog
                            class="pt-3.5 border-t border-champagne/15 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                            <button type="button" data-filter-kategori="semua" @click="kategoriAktif = 'semua'"
                                :class="kategoriAktif === 'semua'
                                    ?
                                    'bg-white text-charcoal ring-2 ring-sage shadow-sm' :
                                    'bg-[#FAF7F0] text-charcoal/75 ring-1 ring-champagne/30 hover:bg-white hover:ring-champagne/65 hover:text-charcoal'"
                                class="group flex items-center justify-between gap-2 rounded-2xl px-3.5 py-3 text-left transition-all duration-150 cursor-pointer">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span
                                        :class="kategoriAktif === 'semua' ? 'bg-sage/12 text-sage' :
                                            'bg-white text-charcoal/50 ring-1 ring-champagne/25 group-hover:text-sage'"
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
                                    <span class="text-xs sm:text-sm font-bold tracking-tight truncate">Semua</span>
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
                'dot_active' => 'bg-white ring-4 ring-white/25',
            ],
            'islami' => [
                'ikon' => 'moon',
                'active' => 'bg-gradient-to-r from-[#184D47] to-[#236B62] text-white ring-1 ring-[#184D47] shadow-md shadow-[#184D47]/20',
                'icon_active' => 'bg-white/15 text-[#F3DFB0]',
                'icon_idle' => 'bg-white text-[#184D47] ring-1 ring-champagne/25',
                'dot_active' => 'bg-[#F3DFB0] ring-4 ring-white/20',
            ],
            'floral' => [
                'ikon' => 'leaf',
                'active' => 'bg-gradient-to-r from-[#2D4439] to-sage text-white ring-1 ring-sage shadow-md shadow-sage/20',
                'icon_active' => 'bg-white/15 text-ivory',
                'icon_idle' => 'bg-white text-sage ring-1 ring-champagne/25',
                'dot_active' => 'bg-[#F3DFB0] ring-4 ring-white/20',
            ],
            'elegan' => [
                'ikon' => 'gem',
                'active' => 'bg-gradient-to-r from-[#141C24] via-charcoal to-[#262E38] text-[#F3DFB0] ring-2 ring-champagne/65 shadow-lg',
                'icon_active' => 'bg-champagne/20 text-[#F3DFB0]',
                'icon_idle' => 'bg-white text-charcoal ring-1 ring-champagne/25',
                'dot_active' => 'bg-champagne ring-4 ring-champagne/25',
            ],
            'minimalist' => [
                'ikon' => 'sparkles',
                'active' => 'bg-gradient-to-r from-zinc-800 to-zinc-700 text-white ring-1 ring-zinc-700 shadow-md',
                'icon_active' => 'bg-white/15 text-white',
                'icon_idle' => 'bg-white text-zinc-700 ring-1 ring-champagne/25',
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
                                    class="group flex items-center justify-between gap-2 rounded-2xl px-3.5 py-3 text-left transition-all duration-150 cursor-pointer">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span
                                            :class="kategoriAktif === 'semua' ? 'bg-sage/12 text-sage' :
                                                'bg-white text-charcoal/50 ring-1 ring-champagne/25 group-hover:text-sage'"
                                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition-colors">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                                <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                                <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                                <rect width="7" height="7" x="3" y="14" rx="1.5" />
                                            </svg>
                                        </span>
                                        <span class="text-xs sm:text-sm font-bold tracking-tight truncate">Semua</span>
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
                'dot_active' => 'bg-white ring-4 ring-white/25',
            ],
            'islami' => [
                'ikon' => 'moon',
                'active' => 'bg-gradient-to-r from-[#184D47] to-[#236B62] text-white ring-1 ring-[#184D47] shadow-md shadow-[#184D47]/20',
                'icon_active' => 'bg-white/15 text-[#F3DFB0]',
                'icon_idle' => 'bg-white text-[#184D47] ring-1 ring-champagne/25',
                'dot_active' => 'bg-[#F3DFB0] ring-4 ring-white/20',
            ],
            'floral' => [
                'ikon' => 'leaf',
                'active' => 'bg-gradient-to-r from-[#2D4439] to-sage text-white ring-1 ring-sage shadow-md shadow-sage/20',
                'icon_active' => 'bg-white/15 text-ivory',
                'icon_idle' => 'bg-white text-sage ring-1 ring-champagne/25',
                'dot_active' => 'bg-[#F3DFB0] ring-4 ring-white/20',
            ],
            'elegan' => [
                'ikon' => 'gem',
                'active' => 'bg-gradient-to-r from-[#141C24] via-charcoal to-[#262E38] text-[#F3DFB0] ring-2 ring-champagne/65 shadow-lg',
                'icon_active' => 'bg-champagne/20 text-[#F3DFB0]',
                'icon_idle' => 'bg-white text-charcoal ring-1 ring-champagne/25',
                'dot_active' => 'bg-champagne ring-4 ring-champagne/25',
            ],
            'modern' => [
                'ikon' => 'sparkles',
                'active' => 'bg-gradient-to-r from-zinc-800 to-zinc-700 text-white ring-1 ring-zinc-700 shadow-md',
                'icon_active' => 'bg-white/15 text-white',
                'icon_idle' => 'bg-white text-zinc-700 ring-1 ring-champagne/25',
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
                                        class="group flex items-center justify-between gap-2 rounded-2xl px-3.5 py-3 text-left transition-all duration-150 cursor-pointer">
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
                                            <span
                                                class="text-xs sm:text-sm font-bold tracking-tight truncate">{{ $dataKategori['label'] }}</span>
                                        </span>
                                        <span
                                            :class="kategoriAktif === '{{ $kodeKategori }}' ?
                                                '{{ $metaKategori['dot_active'] }}' :
                                                'bg-charcoal/15 group-hover:bg-champagne/60'"
                                            class="h-2 w-2 rounded-full shrink-0 transition-all"
                                            aria-hidden="true"></span>
                                    </button>
                                @endforeach
                    </div>
                </section>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                    @forelse ($daftarTema as $tema)
                        @php
                            $infoDesain = $tema->infoDesain();
                            $infoKategori = $tema->infoKategori();
                            $payloadTema = [
                                'id' => $tema->id,
                                'nama_tema' => $tema->nama_tema,
                                'kategori' => $tema->kategoriLabel(),
                                'harga' => $tema->hargaFormatted(),
                                'harga_asli' => $tema->adaDiskon() ? $tema->hargaAsliFormatted() : null,
                                'badge_diskon' => $tema->labelBadgeDiskon(),
                                'gambar_url' => $tema->urlGambarPratinjau(),
                            ];
                        @endphp
                        <div x-show="temaCocok(@js($infoKategori['kode']), @js($tema->nama_tema . ' ' . $tema->kategoriLabel()))" x-transition
                            class="group rounded-2xl bg-white {{ $infoKategori['card_ring'] }} flex flex-col transition duration-300 hover:shadow-lg hover:-translate-y-0.5 relative">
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

                                    <h2
                                        class="mt-1.5 font-logo text-base sm:text-lg font-bold text-charcoal leading-snug tracking-tight truncate">
                                        {{ $tema->nama_tema }}</h2>
                                    <p class="mt-1 text-xs text-charcoal/65 leading-snug line-clamp-2">
                                        {{ $infoDesain['deskripsi'] }}</p>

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
                                                <span class="text-[10px] text-charcoal/55">/ {{ $durasiAktifBulan }}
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
                                            <a href="{{ route('tema.demo', ['slugTema' => $tema->slug, 'dari' => 'katalog']) }}"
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
                                                    <path d="M5 12h14" />
                                                    <path d="m12 5 7 7-7 7" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('tema.demo', ['slugTema' => $tema->slug, 'tf' => 1, 'dari' => 'katalog']) }}"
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
                                                    <path d="M5 12h14" />
                                                    <path d="m12 5 7 7-7 7" />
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

                                    <button type="button" data-pakai-tema="{{ $tema->id }}"
                                        @click="bukaModalPakai(@js($payloadTema))"
                                        class="w-full rounded-xl bg-sage px-2.5 py-2 text-[11px] sm:text-xs font-bold text-white shadow-xs hover:bg-[#3b5047] transition cursor-pointer whitespace-nowrap">
                                        Pakai Tema Ini
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 bg-white rounded-2xl ring-1 ring-champagne/20">
                            <p class="text-sm text-charcoal/70">Belum ada tema aktif tersedia saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </main>
        </div>

        @include('dashboard._bottom-nav', ['halamanAktif' => 'katalog', 'modalBuatOnPage' => false])

        <div x-show="modalPakaiTerbuka" x-cloak data-modal-pakai-tema
            class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-sm p-4"
            @keydown.escape.window="if (!window.Swal?.isVisible()) modalPakaiTerbuka = false">
            <div @click.away="if (!window.Swal?.isVisible() && !$event.target?.closest('.swal2-container')) modalPakaiTerbuka = false"
                class="w-full max-w-lg rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 max-h-[88dvh] overflow-y-auto space-y-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-sage">Langkah Berikutnya</p>
                        <h3 class="font-logo text-xl sm:text-2xl font-bold text-charcoal tracking-tight">Gunakan Tema
                            Pilihan</h3>
                    </div>
                    <button type="button" @click="modalPakaiTerbuka = false" aria-label="Tutup modal tema"
                        class="rounded-lg p-1.5 text-charcoal/55 hover:bg-ivory cursor-pointer">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-3.5 rounded-lg bg-ivory p-3.5 ring-1 ring-champagne/25">
                    <template x-if="temaDipilih.gambar_url">
                        <img :src="temaDipilih.gambar_url" :alt="temaDipilih.nama_tema"
                            class="h-16 w-20 rounded-xl object-cover shrink-0 ring-1 ring-champagne/25">
                    </template>
                    <template x-if="!temaDipilih.gambar_url">
                        <div
                            class="h-16 w-20 rounded-xl bg-sage/15 text-sage font-logo text-sm font-bold flex items-center justify-center shrink-0">
                            Tema</div>
                    </template>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span
                                class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold uppercase text-charcoal ring-1 ring-charcoal/10"
                                x-text="temaDipilih.kategori"></span>
                            <span x-show="temaDipilih.badge_diskon"
                                class="rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white"
                                x-text="temaDipilih.badge_diskon"></span>
                        </div>
                        <p class="mt-1 font-logo text-base sm:text-lg font-bold text-charcoal tracking-tight truncate"
                            x-text="temaDipilih.nama_tema"></p>
                        <div class="flex items-center gap-1.5 font-sans tabular-nums text-xs">
                            <span x-show="temaDipilih.harga_asli" class="text-charcoal/45 line-through"
                                x-text="temaDipilih.harga_asli"></span>
                            <span class="font-bold text-sage" x-text="temaDipilih.harga"></span>
                        </div>
                    </div>
                </div>

                @if ($punyaUndanganSebelumnya)
                    <div class="grid grid-cols-2 gap-2 rounded-xl bg-ivory p-1.5 border border-champagne/20">
                        <button type="button" @click="alurPakai = 'terapkan'"
                            :class="alurPakai === 'terapkan' ?
                                'bg-white text-sage shadow-xs font-bold ring-1 ring-champagne/30' :
                                'text-charcoal/70 font-semibold'"
                            class="rounded-lg py-2 px-3 text-xs sm:text-sm transition cursor-pointer">
                            Pakai di Undangan Ada
                        </button>
                        <button type="button" @click="alurPakai = 'buat'"
                            :class="alurPakai === 'buat' ?
                                'bg-white text-sage shadow-xs font-bold ring-1 ring-champagne/30' :
                                'text-charcoal/70 font-semibold'"
                            class="rounded-lg py-2 px-3 text-xs sm:text-sm transition cursor-pointer">
                            Buat Draft Baru
                        </button>
                    </div>

                    <form x-show="alurPakai === 'terapkan'" action="{{ route('dashboard.katalog.terapkan') }}"
                        method="POST" class="space-y-4" data-swal-loading data-swal-loading-title="Menerapkan Tema..."
                        data-swal-loading-text="Sedang memperbarui tema &amp; membuka editor undangan...">
                        @csrf
                        <input type="hidden" name="tema_id" :value="temaDipilih.id">

                        <div>
                            <label for="katalog_undangan_id" class="block text-sm font-medium text-charcoal">Pilih
                                Undangan Anda</label>
                            <select id="katalog_undangan_id" name="undangan_id" required @disabled(!$adaUndanganBolehGanti)
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-4 py-2.5 text-sm focus:border-champagne focus:bg-white focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                                @foreach ($daftarUndanganSaya as $itemUndangan)
                                    @php
                                        $bolehGantiItem = $itemUndangan->bolehGantiTemaOleh(auth()->user());
                                        $labelKunciItem = $itemUndangan->sudahAktifPublik()
                                            ? 'Terkunci — Aktif'
                                            : 'Terkunci — Verifikasi';
                                    @endphp
                                    <option value="{{ $itemUndangan->id }}" @selected((int) old('undangan_id') === $itemUndangan->id)
                                        @disabled(!$bolehGantiItem)>
                                        {{ $itemUndangan->nama_panggilan_pria }} &amp;
                                        {{ $itemUndangan->nama_panggilan_wanita }} (sesitemu.id/{{ $itemUndangan->slug }})
                                        —
                                        {{ $itemUndangan->tema?->nama_tema }}{{ $bolehGantiItem ? '' : " [{$labelKunciItem}]" }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($adaUndanganBolehGanti)
                                <p class="mt-1.5 text-xs text-charcoal/60">Data mempelai, acara, foto, dan tamu Anda aman
                                    dan
                                    tidak akan terhapus. Undangan yang sudah aktif terkunci otomatis.</p>
                            @else
                                <p
                                    class="mt-1.5 rounded-xl bg-amber-50 px-3 py-2 text-xs text-amber-800 ring-1 ring-amber-200">
                                    Seluruh undangan Anda saat ini berstatus aktif atau sedang diverifikasi sehingga temanya
                                    dikunci otomatis. Hubungi Admin jika ingin mengganti tema, atau pilih <strong>Buat Draft
                                        Baru</strong>.
                                </p>
                            @endif
                        </div>

                        <div class="pt-1 flex justify-end gap-2.5">
                            <button type="button" @click="modalPakaiTerbuka = false"
                                class="rounded-lg border border-charcoal/20 bg-charcoal/[0.06] px-4 py-2.5 text-sm font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] hover:border-charcoal/30 active:scale-95 transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" @disabled(!$adaUndanganBolehGanti)
                                class="flex-1 sm:flex-none rounded-lg bg-sage px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#3b5047] active:scale-95 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                Terapkan &amp; Lanjut Kelola →
                            </button>
                        </div>
                    </form>
                @endif

                <form x-show="alurPakai === 'buat'" action="{{ route('dashboard.undangan.simpan') }}" method="POST"
                    class="space-y-4" data-swal-loading data-swal-loading-title="Membuat Draft Undangan..."
                    data-swal-loading-text="Menyiapkan editor undangan dengan tema pilihan Anda...">
                    @csrf
                    <input type="hidden" name="tema_id" :value="temaDipilih.id">

                    <div>
                        <label for="katalog_slug_baru" class="block text-sm font-medium text-charcoal">Link
                            Undangan</label>
                        <div
                            class="mt-1.5 flex items-center rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5">
                            <span class="text-sm text-charcoal/50">sesitemu.id/</span>
                            <input id="katalog_slug_baru" name="slug" type="text" value="{{ old('slug') }}"
                                required placeholder="raka-maya"
                                class="w-full bg-transparent text-sm font-semibold focus:outline-none ml-0.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="katalog_panggilan_pria" class="block text-sm font-medium text-charcoal">Panggilan
                                Pria</label>
                            <input id="katalog_panggilan_pria" name="nama_panggilan_pria" type="text"
                                value="{{ old('nama_panggilan_pria') }}" required placeholder="Raka"
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2 text-sm focus:border-champagne focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="katalog_lengkap_pria" class="block text-sm font-medium text-charcoal">Nama Lengkap
                                Pria</label>
                            <input id="katalog_lengkap_pria" name="nama_lengkap_pria" type="text"
                                value="{{ old('nama_lengkap_pria') }}" required placeholder="Raka Wijaya"
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2 text-sm focus:border-champagne focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="katalog_panggilan_wanita"
                                class="block text-sm font-medium text-charcoal">Panggilan Wanita</label>
                            <input id="katalog_panggilan_wanita" name="nama_panggilan_wanita" type="text"
                                value="{{ old('nama_panggilan_wanita') }}" required placeholder="Maya"
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2 text-sm focus:border-champagne focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="katalog_lengkap_wanita" class="block text-sm font-medium text-charcoal">Nama
                                Lengkap Wanita</label>
                            <input id="katalog_lengkap_wanita" name="nama_lengkap_wanita" type="text"
                                value="{{ old('nama_lengkap_wanita') }}" required placeholder="Maya Sari"
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2 text-sm focus:border-champagne focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="pt-1 flex justify-end gap-2.5">
                        <button type="button" @click="modalPakaiTerbuka = false"
                            class="rounded-lg border border-charcoal/20 bg-charcoal/[0.06] px-4 py-2.5 text-sm font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] hover:border-charcoal/30 active:scale-95 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 sm:flex-none rounded-xl bg-sage px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#3b5047] active:scale-95 transition cursor-pointer">
                            Buat &amp; Lanjut Isi Undangan →
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <x-modal-lightbox-sampul :daftar-tema="$daftarTema" :mode-katalog-client="true" />
    </div>
@endsection
