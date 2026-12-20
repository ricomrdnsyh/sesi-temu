{{-- 1. MODERN SEOUL ALTERNATING ASYMMETRIC EDITORIAL COUPLE LAYOUT --}}
<section id="kr-mempelai" data-layout-mempelai="korean"
    class="relative bg-[#FAF6F0] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
    <div class="max-w-md mx-auto space-y-8">
        <div class="space-y-2 text-left border-b border-[#E5DCD2] pb-4">
            <p data-gsap="turun" class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">
                01 &middot; Calon Mempelai
            </p>
            <h2 data-gsap="naik" class="kr-serif text-[2.15rem] font-light tracking-[0.02em] leading-tight text-[#262220]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" class="text-xs text-[#72655F] leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        {{-- Row 01: Mempelai Pria (Photo Left, Bio + Parents Right) --}}
        <article data-gsap="kiri" class="grid grid-cols-[44%_1fr] gap-4 items-center text-left">
            @if (!$tanpaFoto && $undangan->urlFotoPria())
                <div class="relative aspect-[4/5] w-full overflow-hidden bg-[#EFE8DF]">
                    <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top hover:scale-[1.03] transition duration-700">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute top-2 left-2 bg-[#FDFBF7]/88 px-1.5 py-0.5 text-[8px] font-semibold tracking-[0.2em] text-[#262220]">
                        01
                    </span>
                </div>
            @else
                <div class="aspect-[4/5] w-full bg-white border border-[#E5DCD2] flex items-center justify-center">
                    <span class="kr-serif text-4xl font-light text-[#262220]">{{ $undangan->inisialPria() }}</span>
                </div>
            @endif

            <div class="min-w-0 space-y-2">
                <p class="text-[8.5px] font-semibold uppercase tracking-[0.26em] text-[#B98B8B]">Mempelai Pria</p>
                <div class="space-y-0.5">
                    <h3 class="kr-serif text-[2.15rem] font-normal leading-[1.02] text-[#262220]">
                        {{ $undangan->nama_panggilan_pria }}
                    </h3>
                    <p class="text-[11.5px] font-medium text-[#3F3633] leading-snug">
                        {{ $undangan->nama_lengkap_pria }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div class="pt-1.5 border-t border-[#E5DCD2] space-y-0.5">
                        <p class="text-[9px] uppercase tracking-[0.18em] text-[#9B8D86]">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}
                        </p>
                        <p class="text-[11px] text-[#5C4F4A] leading-relaxed">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div class="pt-0.5">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 border-b border-[#C9BEB3] pb-0.5 text-[10px] font-medium text-[#72655F] hover:text-[#262220] hover:border-[#262220] transition">
                            <span>{{ '@' . ltrim($instagramPria, '@') }}</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    </div>
                @endif
            </div>
        </article>

        {{-- Minimalist Hairline Ampersand Divider --}}
        <div class="flex items-center gap-4 py-1" aria-hidden="true">
            <span class="h-px flex-1 bg-[#E5DCD2]"></span>
            <span class="kr-serif italic text-2xl font-light text-[#C48F8F]">&amp;</span>
            <span class="h-px flex-1 bg-[#E5DCD2]"></span>
        </div>

        {{-- Row 02: Mempelai Wanita (Bio + Parents Left, Photo Right) --}}
        <article data-gsap="kanan" class="grid grid-cols-[1fr_44%] gap-4 items-center text-left">
            <div class="min-w-0 space-y-2">
                <p class="text-[8.5px] font-semibold uppercase tracking-[0.26em] text-[#B98B8B]">Mempelai Wanita</p>
                <div class="space-y-0.5">
                    <h3 class="kr-serif text-[2.15rem] font-normal leading-[1.02] text-[#262220]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </h3>
                    <p class="text-[11.5px] font-medium text-[#3F3633] leading-snug">
                        {{ $undangan->nama_lengkap_wanita }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div class="pt-1.5 border-t border-[#E5DCD2] space-y-0.5">
                        <p class="text-[9px] uppercase tracking-[0.18em] text-[#9B8D86]">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Bungsu dari') }}
                        </p>
                        <p class="text-[11px] text-[#5C4F4A] leading-relaxed">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div class="pt-0.5">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1 border-b border-[#C9BEB3] pb-0.5 text-[10px] font-medium text-[#72655F] hover:text-[#262220] hover:border-[#262220] transition">
                            <span>{{ '@' . ltrim($instagramWanita, '@') }}</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    </div>
                @endif
            </div>

            @if (!$tanpaFoto && $undangan->urlFotoWanita())
                <div class="relative aspect-[4/5] w-full overflow-hidden bg-[#EFE8DF]">
                    <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top hover:scale-[1.03] transition duration-700">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute top-2 right-2 bg-[#FDFBF7]/88 px-1.5 py-0.5 text-[8px] font-semibold tracking-[0.2em] text-[#262220]">
                        02
                    </span>
                </div>
            @else
                <div class="aspect-[4/5] w-full bg-white border border-[#E5DCD2] flex items-center justify-center">
                    <span class="kr-serif text-4xl font-light text-[#262220]">{{ $undangan->inisialWanita() }}</span>
                </div>
            @endif
        </article>
    </div>
</section>

{{-- 2. FRAMELESS PURE-PAPER KOREAN CALENDAR & MINIMALIST COUNTDOWN --}}
@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    <section id="kr-kalender" data-layout-countdown="korean"
        x-data="{
            targetMs: new Date(@js($isoTarget)).getTime(),
            hari: '00',
            jam: '00',
            menit: '00',
            detik: '00',
            perbarui() {
                const selisih = Math.max(0, this.targetMs - Date.now());
                this.hari = String(Math.floor(selisih / 86400000)).padStart(2, '0');
                this.jam = String(Math.floor((selisih % 86400000) / 3600000)).padStart(2, '0');
                this.menit = String(Math.floor((selisih % 3600000) / 60000)).padStart(2, '0');
                this.detik = String(Math.floor((selisih % 60000) / 1000)).padStart(2, '0');
            },
            init() {
                this.perbarui();
                setInterval(() => this.perbarui(), 1000);
            }
        }"
        class="relative bg-[#FDFBF7] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
        <div class="max-w-md mx-auto space-y-7 text-center">
            <div class="flex items-end justify-between border-b border-[#E5DCD2] pb-4 text-left">
                <div>
                    <p class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">02 &middot; Hitung Mundur</p>
                    <h2 class="kr-serif text-[2.25rem] font-light tracking-[0.04em] leading-none text-[#262220] mt-1">
                        {{ $namaBulanId }}
                    </h2>
                </div>
                <p class="kr-serif text-[2.25rem] font-light leading-none text-[#C48F8F] tabular-nums">
                    {{ $tahunKalender }}
                </p>
            </div>

            {{-- Pure Frameless Hairline Calendar Directly on Cream Paper --}}
            <div data-gsap="naik" class="space-y-4">
                <div class="grid grid-cols-7 gap-y-3 text-center">
                    @foreach (['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'] as $idxH => $labelHari)
                        <span class="text-[8.5px] font-semibold tracking-[0.18em] {{ $idxH === 0 ? 'text-[#C48F8F]' : 'text-[#9B8D86]' }}">
                            {{ $labelHari }}
                        </span>
                    @endforeach

                    @for ($kosong = 0; $kosong < $offsetHariAwal; $kosong++)
                        <span></span>
                    @endfor

                    @for ($tgl = 1; $tgl <= $jumlahHariBulan; $tgl++)
                        @php $adalahHariH = ($tgl === $hariWedding); @endphp
                        <div class="flex items-center justify-center h-9">
                            @if ($adalahHariH)
                                <span class="relative inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#C48F8F] text-white text-xs font-semibold">
                                    <span aria-hidden="true" class="kr-hari-pulse absolute inset-0 rounded-full border border-[#C48F8F]"></span>
                                    <span class="relative z-10">{{ $tgl }}</span>
                                </span>
                            @else
                                <span class="text-xs {{ (($offsetHariAwal + $tgl - 1) % 7 === 0) ? 'text-[#C48F8F]' : 'text-[#4A413D]' }}">
                                    {{ $tgl }}
                                </span>
                            @endif
                        </div>
                    @endfor
                </div>

                {{-- Hairline Inline Minimalist Countdown Bar --}}
                <div class="border-y border-[#E5DCD2] py-4 grid grid-cols-4 divide-x divide-[#EAE2D8]">
                    @foreach ([['hari', 'Hari'], ['jam', 'Jam'], ['menit', 'Menit'], ['detik', 'Detik']] as [$kunci, $label])
                        <div class="px-1">
                            <p class="kr-serif text-2xl sm:text-[1.75rem] font-light leading-none text-[#262220] tabular-nums" x-text="{{ $kunci }}">00</p>
                            <p class="mt-1 text-[8px] font-semibold uppercase tracking-[0.22em] text-[#9B8D86]">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>

                <p class="text-[11px] text-[#72655F]">
                    {{ $tanggalLengkap }}
                </p>

                @if ($googleCalUrl)
                    <div class="pt-1">
                        <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                            class="inline-flex items-center justify-center gap-2 border border-[#262220] bg-transparent px-6 py-2.5 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#262220] hover:bg-[#262220] hover:text-[#FDFBF7] transition">
                            <span>Simpan ke Kalender</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

{{-- 3. INTERACTIVE TABBED MODERN SCHEDULE (ZERO STACKED ELEGAN CARDS!) --}}
@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    <section id="kr-acara" data-layout-acara="korean"
        x-data="{ tabAcara: 0 }"
        class="relative bg-[#FAF6F0] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
        <div class="max-w-md mx-auto space-y-7">
            <div class="space-y-2 text-left border-b border-[#E5DCD2] pb-4">
                <p data-gsap="turun" class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">
                    03 &middot; Jadwal &amp; Lokasi
                </p>
                <h2 data-gsap="naik" class="kr-serif text-[2.15rem] font-light tracking-[0.02em] leading-tight text-[#262220]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            {{-- Clean Modern Tab Switcher --}}
            @if ($undangan->daftarAcara->count() > 1)
                <div class="grid gap-0 border border-[#DFD5CA] bg-white"
                    style="grid-template-columns: repeat({{ $undangan->daftarAcara->count() }}, minmax(0, 1fr));">
                    @foreach ($undangan->daftarAcara as $idxAcara => $acaraTab)
                        <button type="button" @click="tabAcara = {{ $idxAcara }}"
                            :class="tabAcara === {{ $idxAcara }} ? 'bg-[#262220] text-[#FDFBF7]' : 'bg-white text-[#72655F] hover:text-[#262220]'"
                            class="px-3 py-2.5 text-[9.5px] font-semibold uppercase tracking-[0.18em] transition truncate cursor-pointer border-r border-[#EAE2D8] last:border-r-0">
                            0{{ $loop->iteration }} &middot; {{ \Illuminate\Support\Str::limit($acaraTab->nama_acara, 16) }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Active Event Editorial Panel --}}
            @foreach ($undangan->daftarAcara as $idxAcara => $acara)
                @php
                    $tglCarbon = $acara->tanggal_acara;
                    $hariAcara = $tglCarbon?->translatedFormat('l') ?? '';
                    $tanggalPanjang = $tglCarbon?->translatedFormat('d F Y') ?? '';
                    $jamMulai = $acara->waktu_mulai ? \Carbon\Carbon::parse($acara->waktu_mulai)->format('H:i') : '';
                    $jamSelesai = $acara->waktu_selesai ? \Carbon\Carbon::parse($acara->waktu_selesai)->format('H:i') : 'Selesai';
                @endphp
                <article x-show="tabAcara === {{ $idxAcara }}" x-transition.opacity.duration.250ms
                    class="bg-white border border-[#E5DCD2] p-6 space-y-5 text-left">
                    <div class="flex items-start justify-between gap-3 border-b border-[#EFE8E0] pb-4">
                        <div class="space-y-1">
                            <p class="text-[9px] font-semibold uppercase tracking-[0.28em] text-[#B98B8B]">
                                {{ strtoupper($hariAcara) }} &middot; {{ strtoupper($tanggalPanjang) }}
                            </p>
                            <h3 class="kr-serif text-[1.85rem] font-light leading-tight text-[#262220]">
                                {{ $acara->nama_acara }}
                            </h3>
                        </div>
                        <span class="kr-serif text-xl font-light text-[#C48F8F] shrink-0">0{{ $loop->iteration }}</span>
                    </div>

                    <dl class="divide-y divide-[#F0E9E1] text-xs">
                        <div class="py-3 grid grid-cols-[84px_1fr] gap-2">
                            <dt class="text-[9.5px] font-semibold uppercase tracking-[0.2em] text-[#9B8D86]">Waktu</dt>
                            <dd class="font-medium text-[#262220]">Pukul {{ $jamMulai }} &ndash; {{ $jamSelesai }} {{ $acara->zona_waktu ?? 'WIB' }}</dd>
                        </div>
                        <div class="py-3 grid grid-cols-[84px_1fr] gap-2">
                            <dt class="text-[9.5px] font-semibold uppercase tracking-[0.2em] text-[#9B8D86]">Lokasi</dt>
                            <dd class="space-y-1">
                                <p class="font-medium text-[#262220]">{{ $acara->nama_tempat }}</p>
                                @if ($acara->alamat_lengkap)
                                    <p class="text-[11px] text-[#72655F] leading-relaxed">{{ $acara->alamat_lengkap }}</p>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($acara->link_maps)
                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                            class="w-full flex items-center justify-between border border-[#262220] px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#262220] hover:bg-[#262220] hover:text-[#FDFBF7] transition">
                            <span>Buka Google Maps</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    @endif
                </article>
            @endforeach

            {{-- Flat Minimalist Dress Code & Live Streaming Strip --}}
            @if ($undangan->fiturAktif('dress_code') && $adaDressCode)
                <div class="border-t border-[#E5DCD2] pt-5 flex items-center justify-between gap-4 text-left">
                    <div class="space-y-1">
                        <p class="text-[9px] font-semibold uppercase tracking-[0.28em] text-[#9B8D86]">Dress Code</p>
                        @if ($dressCodeCatatan !== '')
                            <p class="text-[11px] text-[#5C4F4A] leading-relaxed">{{ $dressCodeCatatan }}</p>
                        @endif
                    </div>
                    @if (!empty($dressCodeWarna))
                        <div class="flex items-center gap-1.5 shrink-0">
                            @foreach ($dressCodeWarna as $hexWarna)
                                <span class="h-5 w-5 rounded-full border border-[#D8CBBF]" style="background: {{ $hexWarna }};"></span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if ($undangan->fiturAktif('live_streaming') && !empty($live['aktif']) && !empty($live['link']))
                <div class="border-t border-[#E5DCD2] pt-5 flex items-center justify-between gap-4">
                    <div class="text-left space-y-0.5">
                        <p class="text-[9px] font-semibold uppercase tracking-[0.28em] text-[#9B8D86]">Siaran Langsung</p>
                        <p class="text-xs font-medium text-[#262220]">{{ $live['platform'] ?: 'YouTube Live' }}</p>
                    </div>
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="shrink-0 bg-[#262220] text-[#FDFBF7] px-4 py-2 text-[9.5px] font-semibold uppercase tracking-[0.2em] hover:bg-[#3A3431] transition">
                        Tonton Langsung &nearr;
                    </a>
                </div>
            @endif
        </div>
    </section>
@endif

{{-- 4. HORIZONTAL SWIPEABLE KOREAN STORY LOOKBOOK (ZERO VERTICAL DOT TIMELINE!) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    <section data-alur-cerita="korean"
        x-data="{
            indeksCerita: 0,
            totalCerita: {{ count($ceritaList) }},
            geser(arah) {
                const el = this.$refs.jalurCerita;
                if (!el) return;
                const lebar = el.firstElementChild ? el.firstElementChild.offsetWidth + 14 : 280;
                el.scrollBy({ left: arah * lebar, behavior: 'smooth' });
            },
            pantau() {
                const el = this.$refs.jalurCerita;
                if (!el || !el.firstElementChild) return;
                const lebar = el.firstElementChild.offsetWidth + 14;
                this.indeksCerita = Math.min(this.totalCerita - 1, Math.max(0, Math.round(el.scrollLeft / Math.max(1, lebar))));
            }
        }"
        class="relative bg-[#FDFBF7] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="flex items-end justify-between border-b border-[#E5DCD2] pb-4">
                <div class="text-left">
                    <p class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">04 &middot; Kisah Kami</p>
                    <h2 class="kr-serif text-[2.15rem] font-light leading-tight text-[#262220] mt-1">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                    </h2>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="geser(-1)" aria-label="Cerita sebelumnya"
                        class="h-8 w-8 border border-[#DDD3C8] bg-white text-xs text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">&larr;</button>
                    <button type="button" @click="geser(1)" aria-label="Cerita berikutnya"
                        class="h-8 w-8 border border-[#DDD3C8] bg-white text-xs text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">&rarr;</button>
                </div>
            </div>

            <div x-ref="jalurCerita" @scroll.passive="pantau()" data-horizontal-editorial
                class="flex items-stretch gap-3.5 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-1 cursor-grab">
                @foreach ($ceritaList as $idx => $bab)
                    @php
                        $fotoBab = !empty($bab['foto']) ? \App\Support\MediaPublik::url($bab['foto']) : null;
                    @endphp
                    <article class="w-[82%] shrink-0 snap-center bg-white border border-[#E5DCD2] flex flex-col">
                        @if (!$tanpaFoto && $fotoBab)
                            <div class="aspect-[16/10] w-full overflow-hidden bg-[#F2EBE3]">
                                <img src="{{ $fotoBab }}" alt="{{ $bab['judul'] ?? 'Cerita' }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top">
                            </div>
                        @endif
                        <div class="p-4 sm:p-5 text-left space-y-2 flex-1 flex flex-col justify-between">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-[9px] font-semibold uppercase tracking-[0.24em] text-[#B98B8B]">
                                    <span>BAB {{ sprintf('%02d', $loop->iteration) }}</span>
                                    @if (!empty($bab['tanggal']))
                                        <span class="text-[#9B8D86]">{{ $bab['tanggal'] }}</span>
                                    @endif
                                </div>
                                @if (!empty($bab['judul']))
                                    <h3 class="kr-serif text-xl font-normal text-[#262220]">{{ $bab['judul'] }}</h3>
                                @endif
                                @if (!empty($bab['cerita']))
                                    <p class="text-xs text-[#6B5F59] leading-relaxed">{{ $bab['cerita'] }}</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="h-px w-full bg-[#E5DCD2] overflow-hidden">
                <div class="h-full bg-[#262220] transition-all duration-300"
                    :style="'width: ' + (((indeksCerita + 1) / Math.max(1, totalCerita)) * 100) + '%'"></div>
            </div>
        </div>
    </section>
@endif

{{-- 5. KINFOLK FRAMELESS MINIMALIST BENTO PHOTO GRID --}}
@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section id="kr-galeri" data-layout-galeri="korean"
        class="relative bg-[#FAF6F0] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="flex items-end justify-between border-b border-[#E5DCD2] pb-4">
                <div class="text-left">
                    <p class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">05 &middot; Galeri</p>
                    <h2 class="kr-serif text-[2.15rem] font-light leading-tight text-[#262220] mt-1">
                        {{ $undangan->teksKustom('judul_galeri', 'Galeri Kebahagiaan') }}
                    </h2>
                </div>
                <span class="text-[9.5px] uppercase tracking-[0.22em] text-[#9B8D86]">
                    {{ sprintf('%02d', $undangan->daftarGaleri->count()) }} FOTO
                </span>
            </div>

            <div class="grid grid-cols-2 gap-1.5">
                @foreach ($undangan->daftarGaleri as $galeri)
                    @php
                        $lebarPenuh = ($loop->index % 3 === 0);
                    @endphp
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        class="group relative block w-full overflow-hidden bg-[#EFE8DF] cursor-pointer {{ $lebarPenuh ? 'col-span-2 aspect-[4/3]' : 'aspect-[4/5]' }}">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}"
                            loading="lazy" decoding="async"
                            class="block w-full h-full object-cover {{ $lebarPenuh ? 'object-[50%_28%]' : 'object-top' }} group-hover:scale-[1.04] transition duration-700">
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif
