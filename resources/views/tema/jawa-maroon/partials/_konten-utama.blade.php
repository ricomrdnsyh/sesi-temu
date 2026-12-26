@if ($undangan->fiturAktif('ayat_pembuka'))
    {{-- Ayat Pembuka: Panggung Beludru Marun Editorial (Tanpa Kartu Putih & Pita Tebal Atas-Bawah) --}}
    <section data-section-pembuka="maroon"
        class="relative bg-gradient-to-b from-[#380C18] via-[#4A1120] to-[#2C0812] shadow-[0_-2px_0_0_#380C18] text-[#FCF7F1] px-6 pt-12 pb-16 overflow-hidden">
        {{-- Tekstur Batik Truntum sangat halus di latar beludru --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.075]"
            style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 280px auto; background-repeat: repeat; -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 48%, rgba(0,0,0,0.95) 0%, transparent 100%); mask-image: radial-gradient(ellipse 85% 75% at 50% 48%, rgba(0,0,0,0.95) 0%, transparent 100%);">
        </div>

        {{-- Pendar hangat emas di tengah panggung --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-10 h-64 opacity-45"
            style="background: radial-gradient(ellipse 70% 55% at 50% 40%, rgba(229,197,123,0.18) 0%, transparent 72%);">
        </div>

        {{-- Aksen Ukiran Emas Sudut Atas & Anggrek Putih di Sudut Bawah --}}
        <img src="{{ $asetMaroon['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async" class="pointer-events-none absolute top-2 left-2 w-16 sm:w-20 opacity-40">
        <img src="{{ $asetMaroon['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async" class="pointer-events-none absolute top-2 right-2 w-16 sm:w-20 -scale-x-100 opacity-40">
        <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async" class="pointer-events-none absolute bottom-7 left-0 w-24 sm:w-28 -scale-y-100 opacity-25">
        <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async" class="pointer-events-none absolute bottom-7 right-0 w-24 sm:w-28 -scale-x-100 -scale-y-100 opacity-25">

        <div class="relative z-10 max-w-[396px] mx-auto text-center space-y-7">
            {{-- Tajuk & Segel Monogram Emas Melayang di Atas --}}
            <div class="space-y-3">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#E5C57B]/75"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.36em] text-[#E5C57B]">
                        The Wedding Of
                    </p>
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#E5C57B]/75"></span>
                </div>

                <div class="inline-flex items-center justify-center gap-4 px-5 py-2 rounded-full border border-[#E5C57B]/35 bg-[#260710]/55 backdrop-blur-[2px] shadow-[0_10px_28px_-10px_rgba(0,0,0,0.65)]">
                    <span data-gsap="kiri"
                        class="fx-slide-left font-serif text-3xl sm:text-4xl font-semibold tracking-[0.08em] text-[#FCF7F1]">
                        {{ $undangan->inisialPria() }}
                    </span>
                    <span data-gsap="mekar" data-gsap-delay="0.06"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-[#E5C57B]/65 bg-gradient-to-b from-[#6D1D32] to-[#380C18] font-kaligrafi text-xl text-[#F6E6B8] leading-none pt-0.5">
                        &amp;
                    </span>
                    <span data-gsap="kanan"
                        class="fx-slide-right font-serif text-3xl sm:text-4xl font-semibold tracking-[0.08em] text-[#FCF7F1]">
                        {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>

            {{-- Bingkai Editorial Offset Ganda Emas (Bukan Kubah Kartu Putih) --}}
            @if (!$tanpaFoto && !empty($urlFotoPembuka))
                <div data-gsap="potret" class="relative mx-auto max-w-[336px] px-2 pt-1 pb-2">
                    {{-- Lapisan bingkai garis emas bergeser lembut di belakang foto --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute top-3.5 left-4 right-0 -bottom-0.5 rounded-[1.75rem] border border-[#E5C57B]/50">
                    </div>
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -top-1 left-0 right-4 bottom-3.5 rounded-[1.75rem] border border-[#F6E6B8]/22">
                    </div>

                    <div
                        class="relative overflow-hidden rounded-[1.75rem] border-2 border-[#E5C57B]/85 bg-[#22050D] shadow-[0_24px_48px_-14px_rgba(12,2,5,0.82)]">
                        <img src="{{ $urlFotoPembuka }}"
                            alt="{{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            data-gsap-scrub="foto" loading="lazy" decoding="async"
                            class="w-full aspect-[4/3.5] object-cover object-[50%_20%]">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(38,7,16,0.08) 0%, rgba(38,7,16,0) 52%, rgba(38,7,16,0.42) 100%);">
                        </div>
                        {{-- Ornamen sudut emas tipis di dalam foto --}}
                        <span aria-hidden="true" class="pointer-events-none absolute top-2.5 left-2.5 h-3.5 w-3.5 border-t border-l border-[#F6E6B8]/70 rounded-tl-sm"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute bottom-2.5 right-2.5 h-3.5 w-3.5 border-b border-r border-[#F6E6B8]/70 rounded-br-sm"></span>
                    </div>
                </div>
            @endif

            {{-- Blok Kutipan Ayat Tipografis Lega Langsung di Atas Beludru Marun --}}
            @if ($undangan->kutipan_ayat)
                <div class="relative px-4 py-5">
                    {{-- Garis tepi vertikal halus kiri & kanan --}}
                    <span aria-hidden="true"
                        class="pointer-events-none absolute left-0 top-3 bottom-3 w-px bg-gradient-to-b from-transparent via-[#E5C57B]/45 to-transparent"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute right-0 top-3 bottom-3 w-px bg-gradient-to-b from-transparent via-[#E5C57B]/45 to-transparent"></span>

                    <div data-gsap="mekar" aria-hidden="true"
                        class="font-serif text-4xl leading-none text-[#E5C57B]/75 -mb-2 select-none">
                        &ldquo;
                    </div>

                    <blockquote data-gsap="teks" data-gsap-delay="0.08"
                        class="font-serif italic text-[15px] sm:text-[16px] leading-[1.82] tracking-[0.01em] text-[#FCF7F1]/92">
                        {{ $undangan->kutipan_ayat }}
                    </blockquote>

                    <div data-gsap="garis" aria-hidden="true" class="mt-5 flex justify-center">
                        <img src="{{ $asetMaroon['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-44 sm:w-52 opacity-85">
                    </div>
                </div>
            @endif
        </div>

        {{-- Transisi Lengkung Keraton Kusuma Berbingkai Emas Ganda Menyatu ke Seksi Mempelai Gading --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 42" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                <path d="M0 42 L0 32 C110 32 162 28 198 16 C218 9 230 5 240 5 C250 5 262 9 282 16 C318 28 370 32 480 32 L480 42 Z"
                    fill="#FCF7F1" />
                <path d="M0 32 C110 32 162 28 198 16 C218 9 230 5 240 5 C250 5 262 9 282 16 C318 28 370 32 480 32"
                    fill="none" stroke="#CFA654" stroke-width="1.8" />
                <path d="M0 27 C110 27 160 23 196 11 C216 4 229 1 240 1 C251 1 264 4 284 11 C320 23 370 27 480 27"
                    fill="none" stroke="#F6E6B8" stroke-width="0.85" opacity="0.6" />
                <circle cx="172" cy="24" r="2.2" fill="#E5C57B" />
                <circle cx="308" cy="24" r="2.2" fill="#E5C57B" />
                <polygon points="240,1.5 246.5,8 240,14.5 233.5,8" fill="#4A1120" stroke="#F6E6B8" stroke-width="1.3" />
                <polygon points="240,5.2 242.8,8 240,10.8 237.2,8" fill="#F6E6B8" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Diptik Editorial Asimetris Beludru Marun & Gading (Gaya Majalah Keraton Modern) --}}
<section data-layout-mempelai="maroon"
    class="relative -mt-px pt-9 pb-16 px-5 text-[#2E0B14] overflow-hidden"
    style="background: linear-gradient(180deg, #FCF7F1 0%, rgba(252,247,241,0.92) 10%, rgba(252,247,241,0.88) 100%);">
    {{-- Tekstur Batik Truntum super halus di latar terbuka --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.03]"
        style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 300px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>
    <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
        decoding="async" class="pointer-events-none absolute top-2 left-0 w-20 sm:w-24 opacity-35">
    <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
        decoding="async" class="pointer-events-none absolute top-2 right-0 w-20 sm:w-24 -scale-x-100 opacity-35">

    <div class="relative z-10 mx-auto max-w-[406px] space-y-10">
        {{-- Tajuk Editorial Terbuka (Tanpa Kotak Berat) --}}
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetMaroon['gunungan'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 mx-auto drop-shadow-[0_4px_10px_rgba(74,17,32,0.22)] animasi-ayun-3d">
            </div>

            <div data-gsap="turun" data-gsap-delay="0.04" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#CFA654]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8C6323]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#CFA654]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] leading-[1.14] tracking-[0.01em] text-[#4A1120]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs text-[#4A1120]/80 leading-relaxed max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiMaroon = [
                [
                    'peran' => 'Mempelai Wanita',
                    'labelVertikal' => 'THE BRIDE',
                    'labelOrtu' => $undangan->teksKustom('label_wanita', 'Putri Kedua dari'),
                    'panggilan' => $undangan->nama_panggilan_wanita,
                    'lengkap' => $undangan->nama_lengkap_wanita,
                    'ayah' => $undangan->nama_ayah_wanita,
                    'ibu' => $undangan->nama_ibu_wanita,
                    'foto' => $undangan->urlFotoWanita(),
                    'inisial' => $undangan->inisialWanita(),
                    'instagram' => $instagramWanita,
                    'sisiKiri' => true,
                    'arah' => 'kiri',
                ],
                [
                    'peran' => 'Mempelai Pria',
                    'labelVertikal' => 'THE GROOM',
                    'labelOrtu' => $undangan->teksKustom('label_pria', 'Putra Pertama dari'),
                    'panggilan' => $undangan->nama_panggilan_pria,
                    'lengkap' => $undangan->nama_lengkap_pria,
                    'ayah' => $undangan->nama_ayah_pria,
                    'ibu' => $undangan->nama_ibu_pria,
                    'foto' => $undangan->urlFotoPria(),
                    'inisial' => $undangan->inisialPria(),
                    'instagram' => $instagramPria,
                    'sisiKiri' => false,
                    'arah' => 'kanan',
                ],
            ];
        @endphp

        @foreach ($daftarMempelaiMaroon as $m)
            @php $kiri = $m['sisiKiri']; @endphp

            <article class="group relative">
                {{-- Panggung Potret Asimetris: Lempeng Beludru Marun Batik + Potret Daun-Lengkung Keraton --}}
                <div data-gsap="potret" class="relative pt-3 pb-2">
                    {{-- Lempeng Arsitektural Beludru Marun dengan Batik Truntum, Ukiran Sudut & Mahkota Gunungan Mini --}}
                    <div aria-hidden="true"
                        class="absolute top-0 bottom-7 w-[76%] {{ $kiri ? 'right-0 rounded-tr-[2.75rem] rounded-bl-[2.75rem] rounded-tl-2xl rounded-br-2xl' : 'left-0 rounded-tl-[2.75rem] rounded-br-[2.75rem] rounded-tr-2xl rounded-bl-2xl' }} bg-gradient-to-b from-[#5A1527] via-[#4A1120] to-[#2B0812] border border-[#E5C57B]/60 shadow-[0_20px_44px_-14px_rgba(38,7,16,0.58)] overflow-hidden">
                        <div class="absolute inset-0 opacity-[0.15]"
                            style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 200px auto; background-repeat: repeat;">
                        </div>
                        {{-- Ukiran Gebyok Emas di Sudut Luar Atas Lempeng Beludru --}}
                        <img src="{{ $asetMaroon['sudutEmas'] }}" alt="" loading="lazy" decoding="async"
                            class="pointer-events-none absolute top-1 {{ $kiri ? 'right-1 -scale-x-100' : 'left-1' }} w-14 opacity-45">
                        <div
                            class="absolute top-5 bottom-12 {{ $kiri ? 'right-3' : 'left-3' }} flex flex-col items-center justify-between">
                            <img src="{{ $asetMaroon['gunungan'] }}" alt="" loading="lazy" decoding="async"
                                class="w-5 opacity-90 drop-shadow-[0_2px_6px_rgba(0,0,0,0.55)]">
                            <span class="text-[8.5px] font-bold uppercase tracking-[0.42em] text-[#F6E6B8]/92 select-none"
                                style="writing-mode: vertical-rl; {{ $kiri ? '' : 'transform: rotate(180deg);' }}">
                                {{ $m['labelVertikal'] }}
                            </span>
                            <span class="h-10 w-px bg-gradient-to-b from-[#E5C57B]/80 to-transparent"></span>
                        </div>
                    </div>

                    {{-- Potret Mempelai dengan Siluet Lengkung Diagonal (Leaf-Arch Keraton) --}}
                    <div class="relative z-10 w-[81%] {{ $kiri ? 'mr-auto' : 'ml-auto' }}">
                        <div
                            class="relative aspect-[4/4.8] {{ $kiri ? 'rounded-tl-[4.75rem] rounded-tr-[1.25rem] rounded-br-[4.75rem] rounded-bl-[1.25rem]' : 'rounded-tr-[4.75rem] rounded-tl-[1.25rem] rounded-bl-[4.75rem] rounded-br-[1.25rem]' }} overflow-hidden border-2 border-[#CFA654]/90 bg-[#2E0812] shadow-[0_22px_44px_-12px_rgba(34,6,13,0.52)]">
                            @if (!$tanpaFoto && $m['foto'])
                                <div data-gsap-scrub="foto" class="w-full h-full">
                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover object-[50%_15%] scale-[1.02] group-hover:scale-[1.06] transition duration-700">
                                </div>
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: linear-gradient(180deg, rgba(38,7,16,0.06) 0%, rgba(38,7,16,0) 56%, rgba(38,7,16,0.34) 100%);">
                                </div>
                            @else
                                <div
                                    class="relative w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-b from-[#6D1D32] via-[#4A1120] to-[#260710] text-[#F6E6B8]">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.12]"
                                        style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 220px auto; background-repeat: repeat;">
                                    </div>
                                    <span class="relative z-10 text-[9px] font-semibold uppercase tracking-[0.34em] text-[#E5C57B]">
                                        {{ $m['peran'] }}
                                    </span>
                                    <span class="relative z-10 font-serif text-6xl font-semibold leading-none">
                                        {{ $m['inisial'] }}
                                    </span>
                                    <span aria-hidden="true" class="relative z-10 h-px w-12 bg-[#E5C57B]/70 mt-1"></span>
                                </div>
                            @endif

                            {{-- Garis bingkai emas halus di dalam potret --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 {{ $kiri ? 'rounded-tl-[4.1rem] rounded-tr-[0.9rem] rounded-br-[4.1rem] rounded-bl-[0.9rem]' : 'rounded-tr-[4.1rem] rounded-tl-[0.9rem] rounded-bl-[4.1rem] rounded-br-[0.9rem]' }} border border-[#F6E6B8]/40"></span>
                        </div>
                    </div>
                </div>

                {{-- Kartu Nama Serat Keraton Mengapung Menimpa Tepi Bawah Potret --}}
                <div data-gsap="{{ $m['arah'] }}"
                    class="relative z-20 -mt-10 w-[89%] {{ $kiri ? 'ml-auto text-right border-r-[3.5px] border-r-[#4A1120]' : 'mr-auto text-left border-l-[3.5px] border-l-[#4A1120]' }} rounded-2xl border border-[#CFA654]/80 bg-[#FCF7F1]/96 backdrop-blur-md px-5 py-5 shadow-[0_20px_42px_-14px_rgba(38,7,16,0.34)] overflow-hidden">
                    {{-- Watermark Ukiran Keraton Samar di Sudut Kosong Kartu --}}
                    <img src="{{ $asetMaroon['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute bottom-1 {{ $kiri ? 'left-1 -scale-y-100' : 'right-1 -scale-x-100 -scale-y-100' }} w-14 opacity-25">

                    <div class="relative z-10 space-y-1.5">
                        <div class="flex items-center {{ $kiri ? 'justify-end' : 'justify-start' }} gap-2">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#CFA654]"></span>
                            <span class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#8C6323]">
                                {{ $m['peran'] }}
                            </span>
                        </div>

                        <p class="font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A1120] leading-[1.08] pt-0.5">
                            {{ $m['panggilan'] }}
                        </p>

                        <h3 class="font-serif text-[1.05rem] sm:text-lg font-bold text-[#2E0B14] leading-snug">
                            {{ $m['lengkap'] }}
                        </h3>

                        {{-- Filigree Ukiran Emas Tipis Pemisah Nama & Silsilah --}}
                        <div aria-hidden="true" class="flex {{ $kiri ? 'justify-end' : 'justify-start' }} pt-0.5">
                            <img src="{{ $asetMaroon['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                                class="w-24 sm:w-28 opacity-75">
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div class="pt-1">
                                <p class="text-[11px] sm:text-xs text-[#4A1120]/82 leading-relaxed">
                                    <span class="text-[9.5px] font-semibold uppercase tracking-[0.2em] text-[#8C6323] block">
                                        {{ $m['labelOrtu'] }}
                                    </span>
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div class="pt-2">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#4A1120] border border-[#E5C57B]/70 px-3.5 py-1.5 text-[11px] font-medium text-[#F6E6B8] shadow-sm hover:bg-[#380C18] active:scale-95 transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect width="20" height="20" x="2" y="2" rx="5"
                                            ry="5" />
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                    </svg>
                                    <span>{{ $m['instagram'] }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </article>

            @if ($loop->first)
                {{-- Pemisah Segel Intan Beludru Marun (Bukan Orbit Lingkaran) --}}
                <div class="flex items-center justify-center gap-4 py-2" aria-hidden="true">
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[96px] bg-gradient-to-r from-transparent via-[#CFA654] to-[#4A1120]/70"></span>
                    <div data-gsap="mekar" class="relative flex items-center justify-center w-12 h-12">
                        <span class="absolute inset-1 rotate-45 rounded-[6px] border border-[#CFA654]/80"></span>
                        <span class="absolute inset-2 rotate-45 rounded-[4px] bg-gradient-to-br from-[#6D1D32] to-[#380C18] border border-[#F6E6B8]/70 shadow-md"></span>
                        <span class="relative z-10 font-kaligrafi text-2xl text-[#F6E6B8] leading-none pt-0.5">&amp;</span>
                    </div>
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[96px] bg-gradient-to-l from-transparent via-[#CFA654] to-[#4A1120]/70"></span>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-80 sm:h-[22rem] w-full overflow-hidden bg-[#4A1120]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_42%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(252,247,241,0.55) 0%, rgba(252,247,241,0.14) 10%, rgba(74,17,32,0) 22%, rgba(74,17,32,0) 74%, rgba(74,17,32,0.56) 89%, #4A1120 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    <section data-layout-countdown="maroon" x-data="{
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
        class="relative -mt-px bg-[#4A1120] shadow-[0_0_0_2px_#4A1120] text-[#FCF7F1] px-6 pt-12 pb-16 text-center overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.045]"
            style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 74% 56% at 50% 48%, rgba(229,197,123,0.12) 0%, transparent 74%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetMaroon['gunungan'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-14 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#E5C57B]/80"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#E5C57B]">
                        Laras Waktu Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#E5C57B]/80"></span>
                </div>
                <h2
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FCF7F1] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            {{-- Empat Lempeng Daun-Lengkung Gading-Marun Sebaris Khas Jawa Kusuma --}}
            <div class="grid grid-cols-4 gap-2 sm:gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-tl-[1.35rem] rounded-br-[1.35rem] rounded-tr-md rounded-bl-md bg-[#FCF7F1] border border-[#CFA654]/90 border-b-[3px] border-b-[#6A1B30] py-3.5 px-1 shadow-[0_14px_28px_-10px_rgba(18,3,7,0.72)] overflow-hidden">
                        <span aria-hidden="true" class="mx-auto mb-1.5 block h-1.5 w-1.5 rotate-45 bg-[#8C6323]"></span>
                        <div class="font-serif text-2xl sm:text-[1.75rem] font-bold leading-none text-[#4A1120] tabular-nums"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[9px] uppercase tracking-[0.2em] font-bold text-[#8C6323]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FCF7F1]/85 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="maroon-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="4" rx="2" />
                            <line x1="16" x2="16" y1="2" y2="6" />
                            <line x1="8" x2="8" y1="2" y2="6" />
                            <line x1="3" x2="21" y1="10" y2="10" />
                        </svg>
                        <span>Simpan ke Kalender</span>
                    </a>
                </div>
            @endif
        </div>

        @if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
            {{-- Transisi Kelopak Kusuma (Gelombang Ganda Halus Emas-Marun) ke Panggung Gading Mawar --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 42" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                    <path d="M0 42 L0 18 C80 38 160 6 240 20 C320 34 400 4 480 20 L480 42 Z" fill="#FCF7F1" />
                    <path d="M0 18 C80 38 160 6 240 20 C320 34 400 4 480 20" fill="none" stroke="#CFA654"
                        stroke-width="1.9" />
                    <path d="M0 13 C80 33 160 1 240 15 C320 29 400 -1 480 15" fill="none" stroke="#F6E6B8"
                        stroke-width="0.85" opacity="0.6" />
                    <polygon points="240,14 245,19.5 240,25 235,19.5" fill="#4A1120" stroke="#F6E6B8" stroke-width="1.2" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Surat Undangan Daun-Lengkung di Atas Panggung Gading Mawar --}}
    <section data-layout-acara="maroon"
        class="relative -mt-px bg-gradient-to-b from-[#FCF7F1] via-[#F7EFE6] to-[#F0E4D7] border-b border-[#CFA654]/55 px-5 pt-9 pb-16 overflow-hidden text-[#2E0B14]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="maroon-acara-truntum" width="54" height="54" patternUnits="userSpaceOnUse">
                    <path d="M27 0 L54 27 L27 54 L0 27 Z" fill="none" stroke="#A67C37" stroke-width="0.65" opacity="0.55" />
                    <path d="M27 12 Q31 23 27 27 Q23 23 27 12 Z M27 42 Q31 31 27 27 Q23 31 27 42 Z M12 27 Q23 23 27 27 Q23 31 12 27 Z M42 27 Q31 23 27 27 Q31 31 42 27 Z"
                        fill="none" stroke="#7D2A3F" stroke-width="0.95" />
                    <circle cx="27" cy="27" r="2.2" fill="#A67C37" />
                    <circle cx="0" cy="0" r="2.2" fill="#7D2A3F" opacity="0.55" />
                    <circle cx="54" cy="0" r="2.2" fill="#7D2A3F" opacity="0.55" />
                    <circle cx="0" cy="54" r="2.2" fill="#7D2A3F" opacity="0.55" />
                    <circle cx="54" cy="54" r="2.2" fill="#7D2A3F" opacity="0.55" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#maroon-acara-truntum)" />
        </svg>
        <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 opacity-45">
        <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-45">

        <div class="relative z-10 mx-auto max-w-[404px] space-y-10">
            <div class="text-center space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#CFA654]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8C6323]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#CFA654]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#4A1120] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetMaroon['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-85">
                </div>
            </div>

            <div class="space-y-12 pt-4">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $ganjil = $loop->odd;
                        $bulanSingkat = mb_strtoupper(mb_substr($acara->tanggal_acara->locale('id')->translatedFormat('F'), 0, 3));
                    @endphp

                    <article data-gsap="kartu" class="relative pt-6">
                        {{-- Lempeng Surat Beludru Marun Bergeser di Belakang (Kedalaman Berlapis Khas Jawa Kusuma) --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-1 top-8 -bottom-2 {{ $ganjil ? 'rounded-tl-[3.25rem] rounded-br-[3.25rem] rounded-tr-2xl rounded-bl-2xl rotate-[1.2deg]' : 'rounded-tr-[3.25rem] rounded-bl-[3.25rem] rounded-tl-2xl rounded-br-2xl -rotate-[1.2deg]' }} border border-[#E5C57B]/75 bg-gradient-to-br from-[#6A1B30] via-[#4A1120] to-[#340A16] shadow-[0_18px_36px_-14px_rgba(46,11,20,0.42)]">
                        </div>

                        {{-- Segel Medali Tanggal Beludru Marun Mengapung di Puncak Kartu --}}
                        <div data-gsap="mekar" class="relative z-30 -mb-10 flex justify-center">
                            <div
                                class="relative flex h-[86px] w-[86px] flex-col items-center justify-center rounded-full bg-gradient-to-b from-[#6C1D32] via-[#4A1120] to-[#260710] border-2 border-[#E5C57B] text-[#FCF7F1] shadow-[0_14px_26px_-8px_rgba(74,17,32,0.45)] ring-4 ring-[#FFFDFB]">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-1 rounded-full border border-dashed border-[#F6E6B8]/55"></span>
                                <span class="text-[8px] font-bold uppercase tracking-[0.22em] text-[#E5C57B] leading-none">
                                    {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                </span>
                                <span class="font-serif text-[2rem] font-bold leading-none text-[#FFFDF9] tabular-nums my-0.5">
                                    {{ $acara->tanggal_acara->format('d') }}
                                </span>
                                <span class="text-[8.5px] font-semibold uppercase tracking-[0.2em] text-[#F6E6B8] leading-none">
                                    {{ $bulanSingkat }} {{ $acara->tanggal_acara->format('Y') }}
                                </span>
                            </div>
                        </div>

                        {{-- Lembar Kartu Surat Gading Daun-Lengkung --}}
                        <div
                            class="relative z-20 {{ $ganjil ? 'rounded-tl-[3.25rem] rounded-br-[3.25rem] rounded-tr-2xl rounded-bl-2xl' : 'rounded-tr-[3.25rem] rounded-bl-[3.25rem] rounded-tl-2xl rounded-br-2xl' }} border-[1.5px] border-[#CFA654]/90 bg-[#FFFDFB] px-5 sm:px-6 pt-14 pb-7 text-center text-[#2E0B14] shadow-[0_20px_42px_-16px_rgba(74,17,32,0.22)] overflow-hidden kartu-3d">
                            {{-- Latar Pendopo Samar + Veil Gading --}}
                            <img src="{{ $asetMaroon['latarPendopo'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.18]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(252,247,241,0.92) 0%, rgba(252,247,241,0.74) 55%, rgba(246,238,230,0.9) 100%);">
                            </div>

                            {{-- Garis Bingkai Dalam Mengikuti Lengkung Daun --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-2 {{ $ganjil ? 'rounded-tl-[2.75rem] rounded-br-[2.75rem] rounded-tr-xl rounded-bl-xl' : 'rounded-tr-[2.75rem] rounded-bl-[2.75rem] rounded-tl-xl rounded-br-xl' }} border border-[#CFA654]/40">
                            </div>

                            {{-- Aksen Anggrek Putih di Sudut Diagonal Kartu --}}
                            <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute top-0 {{ $ganjil ? 'right-0 -scale-x-100' : 'left-0' }} w-20 opacity-40">
                            <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute bottom-0 {{ $ganjil ? 'left-0 -scale-y-100' : 'right-0 -scale-x-100 -scale-y-100' }} w-20 opacity-35">

                            <div class="relative z-10 space-y-4">
                                {{-- Label Urut & Judul Kaligrafi Tinta Marun --}}
                                <div class="space-y-1">
                                    <div data-gsap="turun" class="flex items-center justify-center gap-2">
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#CFA654]"></span>
                                        <span class="text-[9px] font-bold uppercase tracking-[0.32em] text-[#8C6323]">
                                            Acara {{ $nomorAcara }}
                                        </span>
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#CFA654]"></span>
                                    </div>

                                    <h3 data-gsap="naik" data-gsap-delay="0.05"
                                        class="font-kaligrafi text-[2.1rem] sm:text-[2.3rem] leading-[1.15] text-[#4A1120] pt-0.5">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                </div>

                                {{-- Pita Waktu & Tanggal Lengkap --}}
                                <div data-gsap="mekar" data-gsap-delay="0.07"
                                    class="inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 rounded-full border border-[#CFA654]/60 bg-[#4A1120]/[0.06] px-4 py-1.5 text-[11px] font-semibold text-[#4A1120]">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#8C6323] shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        <span>
                                            {{ substr($acara->waktu_mulai, 0, 5) }}
                                            @if ($acara->waktu_selesai)
                                                &ndash; {{ substr($acara->waktu_selesai, 0, 5) }}
                                            @else
                                                &ndash; Selesai
                                            @endif
                                            {{ $acara->zona_waktu }}
                                        </span>
                                    </span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#CFA654]"></span>
                                    <span class="text-[#7D2339]">
                                        {{ $acara->tanggal_acara->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                </div>

                                {{-- Panel Lokasi Terbungkus Halus --}}
                                <div
                                    class="rounded-2xl border border-[#CFA654]/45 bg-white/75 backdrop-blur-[2px] px-4 py-4 space-y-1.5 shadow-[inset_0_1px_0_rgba(255,255,255,0.8)]">
                                    <div class="flex justify-center text-[#8C6323]">
                                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </div>
                                    <p data-gsap="naik"
                                        class="font-serif text-[1.04rem] sm:text-[1.1rem] font-bold text-[#2E0B14] leading-snug">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="text-xs text-[#4A1120]/82 leading-relaxed max-w-[275px] mx-auto">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                {{-- Tombol Google Maps Beludru Marun Berlis Emas --}}
                                @if ($acara->link_maps)
                                    <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#5D1628] via-[#4A1120] to-[#340915] border border-[#E5C57B]/80 px-6 py-2.5 text-xs font-semibold tracking-wide text-[#F6E6B8] shadow-[0_12px_26px_-10px_rgba(42,8,18,0.75)] hover:brightness-110 active:scale-95 transition">
                                            <svg class="w-3.5 h-3.5 text-[#E5C57B]" viewBox="0 0 24 24" fill="currentColor"
                                                aria-hidden="true">
                                                <path
                                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                            </svg>
                                            <span>Buka Google Maps</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="maroon" data-gsap="kartu"
                class="relative rounded-[22px] border-[3px] border-[#CFA654] bg-[#FCF7F1]/94 px-6 py-9 text-center text-[#2E0B14] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <div aria-hidden="true" data-gsap="bunga-sudut-kiri" class="pointer-events-none absolute top-0 left-0 w-18">
                    <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full opacity-50">
                </div>
                <div aria-hidden="true" data-gsap="bunga-sudut-kanan" class="pointer-events-none absolute top-0 right-0 w-18">
                    <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full -scale-x-100 opacity-50">
                </div>
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#4A1120] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#4A1120]/85 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(42,8,18,0.24)] border border-[#CFA654]/50"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="rounded-[22px] border-[3px] border-[#CFA654] bg-[#FCF7F1]/94 px-6 py-9 text-center text-[#2E0B14] shadow-xl space-y-3 kartu-3d">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#4A1120] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs sm:text-sm text-[#4A1120]/85 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="maroon-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5" />
                            <rect x="2" y="6" width="14" height="12" rx="2" />
                        </svg>
                        <span>Gabung Live Streaming</span>
                    </a>
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Our Love Story: Lembaran Kenangan Kusuma (Editorial Polaroid Keraton di Atas Perkamen Gading Hangat) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $daftarCeritaMaroon = array_values($ceritaList);
        $totalBabCerita = count($daftarCeritaMaroon);
    @endphp
    <section data-layout-cerita="maroon"
        class="relative bg-gradient-to-b from-[#FAF3EA]/92 via-[#F6ECE0]/94 to-[#F2E6D7]/96 text-[#2E0B14] pt-14 pb-20 px-5 overflow-hidden">
        {{-- Tekstur Batik Truntum Sangat Halus & Pendar Emas Hangat --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.035]"
            style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 300px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 42% at 50% 28%, rgba(207,166,84,0.14) 0%, transparent 72%), radial-gradient(ellipse 75% 40% at 50% 78%, rgba(207,166,84,0.12) 0%, transparent 72%);">
        </div>
        <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 left-0 w-24 opacity-35">
        <img src="{{ $asetMaroon['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 right-0 w-24 -scale-x-100 opacity-35">

        <div class="relative z-10 max-w-[404px] mx-auto">
            {{-- Tajuk Editorial Lembaran Kenangan --}}
            <div data-scroll-scrub class="text-center mb-11 overflow-hidden space-y-2 py-1">
                <div data-gsap="turun">
                    <img src="{{ $asetMaroon['gunungan'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-11 mx-auto drop-shadow-[0_4px_10px_rgba(74,17,32,0.22)] animasi-ayun-3d">
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#CFA654]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8C6323]">
                            {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                        </p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#CFA654]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.6rem] sm:text-[2.85rem] leading-tight text-[#4A1120]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-[11px] italic font-serif text-[#5C1A2B]/80 max-w-[260px] mx-auto">
                    Setiap langkah kecil yang merangkai takdir menuju pelaminan.
                </p>
            </div>

            {{-- Alur Garis Emas-Marun Mengular dengan Kartu Polaroid Kusuma --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="maroonAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#F6E6B8" />
                            <stop offset="35%" stop-color="#CFA654" />
                            <stop offset="70%" stop-color="#6A1B30" />
                            <stop offset="100%" stop-color="#CFA654" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#CFA654" stroke-opacity="0.45" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F6E6B8" stroke-opacity="0.55" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#maroonAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#CFA654]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FCF7F1] border-2 border-[#4A1120] shadow-[0_0_16px_rgba(207,166,84,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#4A1120] border-2 border-[#E5C57B] shadow-[0_0_0_5px_rgba(207,166,84,0.28)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FCF7F1]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($daftarCeritaMaroon as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                            $kiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $kiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $kiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FCF7F1] border-2 border-[#CFA654] font-serif text-[10.5px] font-bold text-[#4A1120] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $kiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#CFA654] to-[#CFA654]/30"></span>

                            {{-- Kartu Album Polaroid Daun-Lengkung Kusuma dengan Siku Emas --}}
                            <article data-alur-kartu
                                class="alur-kartu group relative {{ $kiri ? 'rounded-tl-[2rem] rounded-br-[2rem] rounded-tr-lg rounded-bl-lg' : 'rounded-tr-[2rem] rounded-bl-[2rem] rounded-tl-lg rounded-br-lg' }} bg-white border border-[#CFA654]/85 p-3 shadow-[0_18px_38px_-14px_rgba(74,17,32,0.22)] overflow-hidden kartu-3d">
                                @if ($urlFotoBab)
                                    <div data-gsap="potret" class="relative mb-3">
                                        <span aria-hidden="true" class="pointer-events-none absolute -top-0.5 -left-0.5 z-10 h-3.5 w-3.5 border-t-2 border-l-2 border-[#B68B3A]"></span>
                                        <span aria-hidden="true" class="pointer-events-none absolute -top-0.5 -right-0.5 z-10 h-3.5 w-3.5 border-t-2 border-r-2 border-[#B68B3A]"></span>
                                        <span aria-hidden="true" class="pointer-events-none absolute -bottom-0.5 -left-0.5 z-10 h-3.5 w-3.5 border-b-2 border-l-2 border-[#B68B3A]"></span>
                                        <span aria-hidden="true" class="pointer-events-none absolute -bottom-0.5 -right-0.5 z-10 h-3.5 w-3.5 border-b-2 border-r-2 border-[#B68B3A]"></span>
                                        <div class="relative aspect-[16/10] w-full overflow-hidden rounded-md bg-[#260710] border border-[#CFA654]/55">
                                            <div data-gsap-scrub="foto" class="w-full h-full">
                                                <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                    loading="lazy" decoding="async"
                                                    class="w-full h-full object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between gap-2 pb-2 mb-2 border-b border-[#CFA654]/30">
                                    <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.22em] text-[#8C6323]">
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#4A1120]"></span>
                                        <span>Bab {{ $angkaRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span class="font-kaligrafi text-[1.15rem] leading-none text-[#4A1120]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                <div class="{{ $kiri ? 'pl-3 border-l-2 border-[#4A1120]/70 text-left' : 'pr-3 border-r-2 border-[#4A1120]/70 text-right' }} space-y-1.5 pb-1">
                                    <h3 class="font-serif text-[1.12rem] sm:text-lg font-bold text-[#4A1120] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>
                                    <p class="text-xs sm:text-[13px] text-[#3A0E1A]/88 leading-relaxed">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Penutup Ukiran Emas Menuju Galeri --}}
                <div class="relative z-10 mt-10 flex flex-col items-center gap-2.5">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full border-2 border-[#CFA654] bg-gradient-to-b from-[#6A1B30] to-[#380C18] text-[#F6E6B8] shadow-md">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#8C6323]">
                        Menuju Hari Bahagia
                    </p>
                    <img src="{{ $asetMaroon['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-40 sm:w-44 opacity-85">
                </div>
            </div>
        </div>

        {{-- Transisi Lengkung Keraton Emas Menyambung Halus ke Galeri Beludru Marun --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                <path d="M0 38 L0 28 C110 28 162 24 198 13 C218 7 230 4 240 4 C250 4 262 7 282 13 C318 24 370 28 480 28 L480 38 Z"
                    fill="#380C18" />
                <path d="M0 28 C110 28 162 24 198 13 C218 7 230 4 240 4 C250 4 262 7 282 13 C318 24 370 28 480 28"
                    fill="none" stroke="#CFA654" stroke-width="1.6" />
                <polygon points="240,1 245.5,6.5 240,12 234.5,6.5" fill="#FCF7F1" stroke="#CFA654" stroke-width="1.2" />
            </svg>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="maroon" class="relative -mt-px bg-[#380C18] py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2
                    class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FCF7F1] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E5C57B]">
                    <span class="h-px w-10 bg-[#E5C57B]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#E5C57B]/60"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'keraton');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 3) * 0.06, 2, '.', '') }}"
                    class="group relative overflow-hidden border border-[#E5C57B]/55 bg-[#260710] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#260710]/90 via-[#260710]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FCF7F1] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E5C57B]/85">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#E5C57B]/50"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#E5C57B]/50"></span>
            </div>
            <img src="{{ $asetMaroon['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-80">
        </div>
    </section>
@endif
