@if ($undangan->fiturAktif('ayat_pembuka'))
    {{-- Ayat Pembuka: Paviliun Serambi Rumah Kebaya (Tajuk Kuning Emas + Bingkai Jendela Langkan + Medali Inisial) --}}
    <section data-section-pembuka="betawi"
        class="relative bg-gradient-to-b from-[#4A1B09] via-[#762D12] to-[#5E230D] shadow-[0_0_0_2px_#4A1B09] text-[#FCF8EE] pb-14 overflow-hidden">
        <div aria-hidden="true" data-parallax="38"
            class="pointer-events-none absolute inset-x-0 -inset-y-12 opacity-[0.14]"
            style="background-image: url('{{ $asetBetawi['batikPucuk'] }}'); background-size: 280px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 18%, rgba(0,0,0,0.9) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 18%, rgba(0,0,0,0.9) 82%, transparent 100%);">
        </div>

        {{-- Pendar hangat emas di belakang paviliun --}}
        <div aria-hidden="true" data-parallax="-26" class="pointer-events-none absolute inset-x-0 top-12 h-72 opacity-55"
            style="background: radial-gradient(ellipse 75% 60% at 50% 45%, rgba(245,217,132,0.24) 0%, transparent 72%);">
        </div>

        {{-- Lis ukiran Gigi Balang Emas-Terakota menggantung khas atap Rumah Kebaya --}}
        <div aria-hidden="true" data-gsap="turun"
            class="relative z-10 pointer-events-none w-full overflow-hidden drop-shadow-[0_6px_12px_rgba(32,10,2,0.55)]">
            <img src="{{ $asetBetawi['gigiBalang'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-11 sm:h-13 object-cover object-top">
        </div>

        <div class="relative z-10 px-5 sm:px-6 pt-5">
            <article
                class="relative rounded-[26px] border-2 border-[#F5D984]/90 bg-[#FFFDF8] text-[#4E1C0A] shadow-[0_26px_56px_-14px_rgba(32,10,2,0.72)] overflow-hidden kartu-3d">
                {{-- Tajuk Atas: Papan Kuning Emas Khas Dinding Rumah Kebaya --}}
                <div data-gsap="turun"
                    class="relative bg-gradient-to-r from-[#DDA832] via-[#F6DC87] to-[#DDA832] border-b-2 border-[#8F3B19]/35 px-5 py-3 text-center">
                    <div data-gsap="turun" data-gsap-delay="0.04" class="flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#2C7A4F]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#5E230D]">
                            Salam Hangat
                        </p>
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C94558]"></span>
                    </div>
                </div>

                {{-- Bingkai Jendela Veranda Betawi (Diapit Pilar Langkan Hijau Daun & Potret Lega) --}}
                <div class="relative bg-gradient-to-b from-[#F7EBD2] to-[#FFFDF8] px-4 sm:px-5 pt-5">
                    <div class="relative flex items-stretch justify-center gap-2.5">
                        {{-- Daun Jendela Langkan Kiri --}}
                        <div aria-hidden="true"
                            class="w-2.5 shrink-0 rounded-full bg-gradient-to-b from-[#2C7A4F] via-[#3E9363] to-[#2C7A4F] border border-[#DAA638]/70 shadow-inner flex flex-col justify-between py-2 items-center">
                            <span class="w-1 h-1 rounded-full bg-[#F5D984]"></span>
                            <span class="w-1 h-1 rounded-full bg-[#F5D984]"></span>
                            <span class="w-1 h-1 rounded-full bg-[#F5D984]"></span>
                        </div>

                        @if (!$tanpaFoto && !empty($urlFotoPembuka))
                            <div data-gsap="potret"
                                class="relative flex-1 overflow-hidden rounded-t-[2.25rem] rounded-b-xl border-2 border-[#DAA638] bg-[#4E1C0A] shadow-[0_14px_30px_-10px_rgba(78,28,10,0.45)]">
                                <img src="{{ $urlFotoPembuka }}"
                                    alt="{{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                                    data-gsap-scrub="foto" loading="lazy" decoding="async"
                                    class="w-full aspect-[4/3.3] object-cover object-[50%_18%]">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: linear-gradient(180deg, rgba(78,28,10,0.06) 0%, rgba(78,28,10,0) 56%, rgba(78,28,10,0.46) 100%);">
                                </div>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute top-2.5 left-2.5 h-3.5 w-3.5 border-t-2 border-l-2 border-[#F5D984]/80 rounded-tl-md"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute top-2.5 right-2.5 h-3.5 w-3.5 border-t-2 border-r-2 border-[#F5D984]/80 rounded-tr-md"></span>
                            </div>
                        @else
                            <div data-gsap="mekar"
                                class="relative flex-1 overflow-hidden rounded-t-[2.25rem] rounded-b-xl border-2 border-[#DAA638] bg-gradient-to-br from-[#8F3B19] via-[#762D12] to-[#56200B] py-9 px-4 text-center shadow-inner">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.14]"
                                    style="background-image: url('{{ $asetBetawi['batikPucuk'] }}'); background-size: 200px auto;">
                                </div>
                                <div class="relative z-10 flex items-center justify-center gap-3 text-[#F5D984]">
                                    <span class="font-serif text-4xl font-bold">{{ $undangan->inisialPria() }}</span>
                                    <span class="font-kaligrafi text-3xl text-[#FCF8EE]">&amp;</span>
                                    <span class="font-serif text-4xl font-bold">{{ $undangan->inisialWanita() }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Daun Jendela Langkan Kanan --}}
                        <div aria-hidden="true"
                            class="w-2.5 shrink-0 rounded-full bg-gradient-to-b from-[#2C7A4F] via-[#3E9363] to-[#2C7A4F] border border-[#DAA638]/70 shadow-inner flex flex-col justify-between py-2 items-center">
                            <span class="w-1 h-1 rounded-full bg-[#F5D984]"></span>
                            <span class="w-1 h-1 rounded-full bg-[#F5D984]"></span>
                            <span class="w-1 h-1 rounded-full bg-[#F5D984]"></span>
                        </div>
                    </div>

                    @if (!$tanpaFoto && !empty($urlFotoPembuka))
                        {{-- Segel Monogram Pasangan Bertumpu di Ambang Jendela --}}
                        <div class="relative z-20 -mt-6 flex justify-center">
                            <div
                                class="inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-[#8F3B19] via-[#A8481F] to-[#8F3B19] border-2 border-[#F5D984] px-5 py-1.5 shadow-[0_8px_20px_-4px_rgba(78,28,10,0.52)]">
                                <span data-gsap="kiri"
                                    class="fx-slide-left font-serif text-xl sm:text-2xl font-bold text-[#FCF8EE] leading-none">
                                    {{ $undangan->inisialPria() }}
                                </span>
                                <span data-gsap="mekar"
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#C94558] border border-[#F5D984] font-kaligrafi text-base text-[#FCF8EE] leading-none pt-0.5">
                                    &amp;
                                </span>
                                <span data-gsap="kanan"
                                    class="fx-slide-right font-serif text-xl sm:text-2xl font-bold text-[#FCF8EE] leading-none">
                                    {{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Isi Pantun / Ayat Pembuka di Atas Kertas Gading Berbingkai Sudut Betawi --}}
                <div class="relative px-6 pt-5 pb-7 text-center">
                    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute bottom-1.5 left-1.5 w-16 -scale-y-100 opacity-50">
                    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute bottom-1.5 right-1.5 w-16 -scale-x-100 -scale-y-100 opacity-50">

                    <div class="relative z-10 space-y-4">
                        @if ($undangan->kutipan_ayat)
                            <div class="space-y-1">
                                <span data-gsap="mekar" aria-hidden="true"
                                    class="block font-serif text-4xl leading-[0.65] text-[#C94558]/45 select-none">
                                    &ldquo;
                                </span>
                                <blockquote data-gsap="teks" data-gsap-delay="0.08"
                                    class="font-serif italic text-[14.5px] sm:text-[15.5px] leading-[1.82] text-[#4E1C0A]/92 px-1">
                                    {{ $undangan->kutipan_ayat }}
                                </blockquote>
                            </div>
                        @endif

                        {{-- Penutup Kartu: Wajik Emas & Hashtag Pasangan --}}
                        <div data-gsap="garis" class="pt-1 flex items-center justify-center gap-2.5">
                            <span aria-hidden="true"
                                class="h-px w-10 bg-gradient-to-r from-transparent to-[#DAA638]"></span>
                            <span aria-hidden="true"
                                class="h-2 w-2 rotate-45 border border-[#DAA638] bg-[#C94558]"></span>
                            <span
                                class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#8F3B19]">{{ $hashtagPasangan }}</span>
                            <span aria-hidden="true"
                                class="h-2 w-2 rotate-45 border border-[#DAA638] bg-[#2C7A4F]"></span>
                            <span aria-hidden="true"
                                class="h-px w-10 bg-gradient-to-l from-transparent to-[#DAA638]"></span>
                        </div>
                    </div>
                </div>

                {{-- Strip Aksen Khas Warna Rumah Kebaya di Bawah Kartu --}}
                <div aria-hidden="true"
                    class="h-1.5 w-full bg-gradient-to-r from-[#2C7A4F] via-[#DAA638] to-[#C94558]"></div>
            </article>
        </div>

        {{-- Pemisah Arsitektural Ambang Kayu & Gigi Balang Terakota ke Seksi Mempelai --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20">
            <div class="h-1 bg-gradient-to-r from-[#DAA638]/40 via-[#F5D984] to-[#DAA638]/40"></div>
            <svg viewBox="0 0 480 26" preserveAspectRatio="none" class="block w-full h-6">
                <path d="M0 0 H480 V26 H0 Z" fill="#FAF3E2" />
                <path
                    d="M0 0 H480 L470 16 L460 0 L450 16 L440 0 L430 16 L420 0 L410 16 L400 0 L390 16 L380 0 L370 16 L360 0 L350 16 L340 0 L330 16 L320 0 L310 16 L300 0 L290 16 L280 0 L270 16 L260 0 L250 16 L240 0 L230 16 L220 0 L210 16 L200 0 L190 16 L180 0 L170 16 L160 0 L150 16 L140 0 L130 16 L120 0 L110 16 L100 0 L90 16 L80 0 L70 16 L60 0 L50 16 L40 0 L30 16 L20 0 L10 16 L0 0 Z"
                    fill="#5E230D" />
                <path
                    d="M0 0 L10 16 L20 0 L30 16 L40 0 L50 16 L60 0 L70 16 L80 0 L90 16 L100 0 L110 16 L120 0 L130 16 L140 0 L150 16 L160 0 L170 16 L180 0 L190 16 L200 0 L210 16 L220 0 L230 16 L240 0 L250 16 L260 0 L270 16 L280 0 L290 16 L300 0 L310 16 L320 0 L330 16 L340 0 L350 16 L360 0 L370 16 L380 0 L390 16 L400 0 L410 16 L420 0 L430 16 L440 0 L450 16 L460 0 L470 16 L480 0"
                    fill="none" stroke="#DAA638" stroke-width="1.4" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Jendela Krepyak Rumah Kebaya (Lisplang Gigi Balang, Daun Jendela Hijau Terbuka & Papan Nama Gading) --}}
<section data-layout-mempelai="betawi"
    class="relative bg-[#FAF3E2]/96 backdrop-blur-[2px] pt-12 pb-16 px-5 text-[#4E1C0A] overflow-hidden">
    <div aria-hidden="true" data-parallax="42"
        class="pointer-events-none absolute inset-x-0 -inset-y-14 opacity-[0.06]"
        style="background-image: url('{{ $asetBetawi['batikPucuk'] }}'); background-size: 280px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>

    <div class="relative z-10 mx-auto max-w-[404px] space-y-8">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetBetawi['kembangKelapa'] }}" alt="" loading="lazy" decoding="async"
                    class="w-28 mx-auto drop-shadow-sm">
            </div>

            <div data-gsap="turun" data-gsap-delay="0.04" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#DAA638]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#C94558]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#DAA638]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.2rem] sm:text-[2.45rem] leading-[1.14] tracking-[0.01em] text-[#762D12]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08"
                class="text-xs text-[#5E2813]/85 leading-relaxed max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan penuh syukur dan kebahagiaan, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri upacara akad nikah serta palang pintu pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiBetawi = [
                [
                    'peran' => 'Mempelai Wanita',
                    'labelOrtu' => $undangan->teksKustom('label_wanita', 'Putri Kedua dari'),
                    'panggilan' => $undangan->nama_panggilan_wanita,
                    'lengkap' => $undangan->nama_lengkap_wanita,
                    'ayah' => $undangan->nama_ayah_wanita,
                    'ibu' => $undangan->nama_ibu_wanita,
                    'foto' => $undangan->urlFotoWanita(),
                    'inisial' => $undangan->inisialWanita(),
                    'instagram' => $instagramWanita,
                    'arah' => 'kiri',
                    'pitaBg' => 'bg-[#C94558]',
                ],
                [
                    'peran' => 'Mempelai Pria',
                    'labelOrtu' => $undangan->teksKustom('label_pria', 'Putra Pertama dari'),
                    'panggilan' => $undangan->nama_panggilan_pria,
                    'lengkap' => $undangan->nama_lengkap_pria,
                    'ayah' => $undangan->nama_ayah_pria,
                    'ibu' => $undangan->nama_ibu_pria,
                    'foto' => $undangan->urlFotoPria(),
                    'inisial' => $undangan->inisialPria(),
                    'instagram' => $instagramPria,
                    'arah' => 'kanan',
                    'pitaBg' => 'bg-[#9E441A]',
                ],
            ];
        @endphp

        @foreach ($daftarMempelaiBetawi as $m)
            <article class="group relative flex flex-col items-center">
                {{-- Lisplang Atas Gigi Balang Rumah Kebaya --}}
                <div data-gsap="turun" class="relative z-10 w-[300px] sm:w-[318px] mb-[-6px] pointer-events-none"
                    aria-hidden="true">
                    <div
                        class="h-1.5 w-full rounded-t-full bg-gradient-to-r from-[#9E441A] via-[#DAA638] to-[#9E441A]">
                    </div>
                    <img src="{{ $asetBetawi['gigiBalang'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full h-5 object-cover object-top drop-shadow-[0_3px_4px_rgba(78,28,10,0.18)]">
                </div>

                {{-- Jendela Lengkung Rumah Kebaya dengan Daun Krepyak Hijau 3D Terbuka --}}
                <div class="relative z-10 flex items-end justify-center pt-1 pb-4" style="perspective: 700px;">
                    {{-- Daun Jendela Kiri (Krepyak Hijau Terbuka ke Depan) --}}
                    <div aria-hidden="true" data-gsap="jendela-kiri" data-gsap-delay="0.10"
                        class="w-[42px] sm:w-[48px] h-[206px] sm:h-[222px] mb-2 -mr-1 rounded-tl-md rounded-bl-sm border-2 border-[#DAA638]/85 bg-[#1F5E3B] p-1 shadow-[-6px_10px_18px_-4px_rgba(78,28,10,0.28)]"
                        style="transform: rotateY(38deg); transform-origin: right center;">
                        <div class="w-full h-full rounded-sm border border-[#F5D984]/45"
                            style="background-image: repeating-linear-gradient(180deg, #2C7A4F 0px, #2C7A4F 6px, #17462C 6px, #17462C 9px);">
                        </div>
                    </div>

                    {{-- Kusen Lengkung Utama Potret Mempelai --}}
                    <div data-gsap="potret" class="relative z-20 flex flex-col items-center">
                        <div
                            class="relative w-[208px] sm:w-[220px] aspect-[4/4.6] rounded-t-full rounded-b-xl p-[4px] bg-gradient-to-b from-[#F5D984] via-[#DAA638] to-[#9E441A] shadow-[0_18px_34px_-10px_rgba(118,45,18,0.34)]">
                            <div class="relative w-full h-full rounded-t-full rounded-b-lg p-[3px] bg-[#7D3214]">
                                <div
                                    class="relative w-full h-full rounded-t-full rounded-b-[6px] overflow-hidden bg-[#FCF8EE]">
                                    @if (!$tanpaFoto && $m['foto'])
                                        <div data-gsap-scrub="foto" class="w-full h-full">
                                            <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-cover object-[50%_12%] group-hover:scale-[1.04] transition duration-700">
                                        </div>
                                    @else
                                        <div
                                            class="w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#F5E7C8] via-[#FCF8EE] to-[#F3E1BD] text-[#762D12]">
                                            <span
                                                class="text-[9px] font-bold uppercase tracking-[0.28em] text-[#C94558]">{{ $m['peran'] }}</span>
                                            <span
                                                class="font-serif text-6xl font-bold leading-none">{{ $m['inisial'] }}</span>
                                        </div>
                                    @endif
                                    <div aria-hidden="true"
                                        class="pointer-events-none absolute inset-0 rounded-t-full rounded-b-[6px] ring-1 ring-inset ring-[#F5D984]/45">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Pita Peran Menggantung di Bawah Kusen --}}
                        <span data-gsap="mekar"
                            class="relative z-30 -mt-3 inline-flex items-center gap-1.5 rounded-full {{ $m['pitaBg'] }} border border-[#F5D984]/85 px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#FCF8EE] shadow-md">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F5D984]"></span>
                            <span>{{ $m['peran'] }}</span>
                        </span>
                    </div>

                    {{-- Daun Jendela Kanan (Krepyak Hijau Terbuka ke Depan) --}}
                    <div aria-hidden="true" data-gsap="jendela-kanan" data-gsap-delay="0.10"
                        class="w-[42px] sm:w-[48px] h-[206px] sm:h-[222px] mb-2 -ml-1 rounded-tr-md rounded-br-sm border-2 border-[#DAA638]/85 bg-[#1F5E3B] p-1 shadow-[6px_10px_18px_-4px_rgba(78,28,10,0.28)]"
                        style="transform: rotateY(-38deg); transform-origin: left center;">
                        <div class="w-full h-full rounded-sm border border-[#F5D984]/45"
                            style="background-image: repeating-linear-gradient(180deg, #2C7A4F 0px, #2C7A4F 6px, #17462C 6px, #17462C 9px);">
                        </div>
                    </div>
                </div>

                {{-- Ambang Kayu Jendela Terakota-Emas --}}
                <div aria-hidden="true"
                    class="relative z-10 -mt-3 w-[284px] sm:w-[300px] h-2.5 rounded-full bg-gradient-to-r from-[#7D3214] via-[#DAA638] to-[#7D3214] border border-[#F5D984]/60 shadow-[0_6px_14px_rgba(78,28,10,0.24)]">
                </div>

                {{-- Papan Nama Gading di Bawah Jendela --}}
                <div
                    class="relative z-0 -mt-1 w-full rounded-2xl border border-[#DAA638]/80 bg-[#FFFDF8] shadow-[0_18px_38px_-14px_rgba(118,45,18,0.20)] overflow-hidden">
                    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        class="pointer-events-none absolute top-2 left-2 w-10 opacity-35">
                    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        class="pointer-events-none absolute top-2 right-2 w-10 opacity-35 -scale-x-100">

                    <div class="relative z-10 px-6 pt-6 pb-6 text-center space-y-2">
                        <p data-gsap="{{ $m['arah'] }}"
                            class="font-kaligrafi text-[2.3rem] sm:text-[2.55rem] text-[#8F3B19] leading-tight">
                            {{ $m['panggilan'] }}
                        </p>
                        <h3 data-gsap="teks" data-gsap-delay="0.06"
                            class="font-serif text-lg sm:text-xl font-bold text-[#4E1C0A]">
                            {{ $m['lengkap'] }}
                        </h3>

                        @if ($m['ayah'] || $m['ibu'])
                            <div class="pt-1 space-y-1">
                                <div aria-hidden="true"
                                    class="mx-auto flex items-center justify-center gap-2 max-w-[116px]">
                                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#DAA638]"></span>
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#2C7A4F]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#DAA638]"></span>
                                </div>
                                <p data-gsap="teks" data-gsap-delay="0.10"
                                    class="text-xs text-[#5E2813]/85 leading-relaxed pt-0.5">
                                    <span class="font-semibold text-[#9E441A]">{{ $m['labelOrtu'] }}</span><br>
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-2">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#2C7A4F] border border-[#DAA638]/75 px-4 py-1.5 text-[11px] font-semibold text-[#FCF8EE] hover:bg-[#1F5E3B] shadow-sm transition">
                                    <svg class="w-3.5 h-3.5 text-[#F5D984]" viewBox="0 0 24 24" fill="none"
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

                    <div aria-hidden="true"
                        class="h-1.5 w-full bg-gradient-to-r from-[#2C7A4F] via-[#DAA638] to-[#C94558]"></div>
                </div>
            </article>

            @if ($loop->first)
                <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[82px] bg-gradient-to-r from-transparent via-[#DAA638] to-[#9E441A]"></span>
                    <div data-gsap="mekar"
                        class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-gradient-to-br from-[#C94558] to-[#9E2B3E] border-2 border-[#F5D984] shadow-md">
                        <span class="font-kaligrafi text-2xl text-[#FCF8EE] leading-none pt-0.5">&amp;</span>
                    </div>
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[82px] bg-gradient-to-l from-transparent via-[#DAA638] to-[#9E441A]"></span>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" data-parallax-wadah x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-72 w-full overflow-hidden bg-[#7D3214]">
        <div data-parallax="24" data-parallax-skala="1.05" class="absolute -inset-y-7 inset-x-0 pointer-events-none">
            @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                <img src="{{ $urlSlide }}"
                    alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                    loading="lazy" decoding="async"
                    class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_20%]"
                    :class="kelasSlide({{ $idxSlide }})">
            @endforeach
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(246,238,220,0.28) 0%, rgba(125,50,20,0.42) 58%, #7D3214 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    <section data-layout-countdown="betawi" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#7D3214] via-[#8F3B19] to-[#7D3214] shadow-[0_0_0_2px_#7D3214] text-[#FCF8EE] px-6 pt-12 pb-16 text-center overflow-hidden">
        <div aria-hidden="true" data-parallax="34"
            class="pointer-events-none absolute inset-x-0 -inset-y-12 opacity-[0.12]"
            style="background-image: url('{{ $asetBetawi['batikPucuk'] }}'); background-size: 300px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%);">
        </div>
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-2 left-2 w-16 sm:w-20 -scale-y-100 opacity-45">
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-2 right-2 w-16 sm:w-20 -scale-x-100 -scale-y-100 opacity-45">

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetBetawi['kembangKelapa'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-28 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#F5D984]/80"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#F5D984]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#F5D984]/80"></span>
                </div>
                <h2
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FCF8EE] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-[#FCF8EE] text-[#4E1C0A] pt-4 pb-3.5 px-1.5 shadow-lg border-2 border-[#F5D984]/90 overflow-hidden">
                        <span aria-hidden="true"
                            class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#C94558] via-[#DAA638] to-[#2C7A4F]"></span>
                        <div class="font-serif text-2xl sm:text-3xl font-bold leading-none text-[#762D12]"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[10px] uppercase tracking-wider font-bold text-[#2C7A4F]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FCF8EE]/88 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="betawi-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-bold transition">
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
            {{-- Transisi Lengkung Gigi Balang Betawi (Kubah Berundak Emas-Hijau) ke Panggung Krem Betawi --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 46" preserveAspectRatio="none" class="block w-full h-10 sm:h-11">
                    <path d="M0 46 L0 26 Q240 -2 480 26 L480 46 Z" fill="#FCF8EE" />
                    <path d="M0 26 Q240 -2 480 26" fill="none" stroke="#F5D984" stroke-width="2" />
                    <path d="M12 24 L26 32 L40 22 L54 30 L68 19 L82 27 L96 17 L110 24 L124 14 L138 22 L152 13 L166 20 L180 12 L194 19 L208 11 L222 18 L240 10 L258 18 L272 11 L286 19 L300 12 L314 20 L328 13 L342 22 L356 14 L370 24 L384 17 L398 27 L412 19 L426 30 L440 22 L454 32 L468 24"
                        fill="none" stroke="#DAA638" stroke-width="1.25" stroke-linejoin="round" opacity="0.9" />
                    <polygon points="240,5 245,10 240,15 235,10" fill="#2C7A4F" stroke="#F5D984" stroke-width="1.2" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Serambi Rumah Kebaya di Atas Panggung Krem Gading Betawi --}}
    <section data-layout-acara="betawi"
        class="relative -mt-px bg-gradient-to-b from-[#FCF8EE] via-[#F8F0DF] to-[#F2E5CB] border-b border-[#DAA638]/55 px-5 pt-9 pb-16 overflow-hidden text-[#4E1C0A]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="betawi-acara-pucuk" width="56" height="56" patternUnits="userSpaceOnUse">
                    <path d="M28 4 L52 28 L28 52 L4 28 Z" fill="none" stroke="#B68024" stroke-width="0.8" opacity="0.65" />
                    <path d="M28 11 L45 28 L28 45 L11 28 Z" fill="none" stroke="#9E441A" stroke-width="0.95" />
                    <polygon points="28,22 33,28 28,34 23,28" fill="#2C7A4F" opacity="0.45" />
                    <path d="M0 0 L10 0 L0 10 Z M56 0 L46 0 L56 10 Z M0 56 L10 56 L0 46 Z M56 56 L46 56 L56 46 Z"
                        fill="none" stroke="#B68024" stroke-width="0.7" opacity="0.6" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#betawi-acara-pucuk)" />
        </svg>
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 left-2 w-16 opacity-40">
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 right-2 w-16 -scale-x-100 opacity-40">

        <div class="relative z-10 space-y-7">
            <div class="text-center space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true"
                        class="h-px w-8 bg-gradient-to-r from-transparent to-[#DAA638]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E441A]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true"
                        class="h-px w-8 bg-gradient-to-l from-transparent to-[#DAA638]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#5E2813] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetBetawi['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-85">
                </div>
            </div>

            <div class="space-y-6">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    @endphp

                    <article data-gsap="kartu"
                        class="relative rounded-[26px] border-2 border-[#DAA638]/90 bg-white shadow-[0_18px_40px_-14px_rgba(118,45,18,0.22)] overflow-hidden kartu-3d">
                        {{-- Tajuk Kuning Emas Dinding Rumah Kebaya + Lis Gigi Balang --}}
                        <div
                            class="relative bg-gradient-to-b from-[#F4D36A] via-[#E5BA3F] to-[#D4A028] px-6 pt-6 pb-5 text-center text-[#4E1C0A] overflow-hidden">
                            <div class="relative z-10 space-y-1.5">
                                <p data-gsap="turun"
                                    class="inline-flex items-center gap-2 text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#762D12]">
                                    <span>Acara {{ $nomorAcara }}</span>
                                    <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C94558]"></span>
                                    <span>{{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}</span>
                                </p>
                                <h3 data-gsap="mekar" data-gsap-delay="0.06"
                                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] leading-[1.18] text-[#4E1C0A]">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>
                        <div aria-hidden="true" class="w-full overflow-hidden bg-[#FCF8EE]">
                            <img src="{{ $asetBetawi['gigiBalang'] }}" alt="" loading="lazy"
                                decoding="async" class="w-full h-9 object-cover object-top opacity-95">
                        </div>

                        <div class="relative px-5 sm:px-6 pt-4 pb-8 text-center text-[#4E1C0A] overflow-hidden">
                            <img src="{{ $asetBetawi['latarRumah'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async"
                                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.20]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(252,248,238,0.88) 0%, rgba(252,248,238,0.72) 56%, rgba(246,238,220,0.88) 100%);">
                            </div>

                            <div class="relative z-10 space-y-5">
                                <div
                                    class="rounded-2xl bg-[#FFFDF8]/88 backdrop-blur-[2px] border border-[#DAA638]/65 px-4 py-4">
                                    <div class="flex items-center justify-center gap-4 sm:gap-5">
                                        <div data-gsap="kiri" class="flex items-center gap-2.5 text-left">
                                            <span
                                                class="font-serif text-[2.6rem] sm:text-[2.8rem] font-bold leading-none text-[#8F3B19]">
                                                {{ $acara->tanggal_acara->format('d') }}
                                            </span>
                                            <div class="leading-tight">
                                                <p
                                                    class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#4E1C0A]">
                                                    {{ $acara->tanggal_acara->locale('id')->translatedFormat('F') }}
                                                </p>
                                                <p
                                                    class="text-[11px] font-semibold tracking-[0.2em] text-[#C94558] mt-0.5">
                                                    {{ $acara->tanggal_acara->format('Y') }}
                                                </p>
                                            </div>
                                        </div>

                                        <span data-gsap="mekar" aria-hidden="true"
                                            class="h-11 w-px bg-gradient-to-b from-transparent via-[#DAA638] to-transparent"></span>

                                        <div data-gsap="kanan" class="text-left leading-tight">
                                            <p
                                                class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#2C7A4F]">
                                                Pukul
                                            </p>
                                            <p class="mt-1 text-xs sm:text-[13px] font-bold text-[#4E1C0A]">
                                                {{ substr($acara->waktu_mulai, 0, 5) }}
                                                @if ($acara->waktu_selesai)
                                                    &ndash; {{ substr($acara->waktu_selesai, 0, 5) }}
                                                @else
                                                    &ndash; Selesai
                                                @endif
                                            </p>
                                            <p
                                                class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#8F3B19]/80 mt-0.5">
                                                {{ $acara->zona_waktu }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <div data-gsap="turun"
                                        class="mx-auto inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#2C7A4F]/12 border border-[#DAA638]/70 text-[#2C7A4F]"
                                        aria-hidden="true">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </div>
                                    <p data-gsap="naik"
                                        class="font-serif text-[1.06rem] sm:text-lg font-bold text-[#4E1C0A] leading-snug pt-0.5">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="text-xs text-[#5E2813]/85 leading-relaxed max-w-[275px] mx-auto">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#2C7A4F] border border-[#DAA638]/80 px-6 py-2.5 text-xs font-semibold text-[#FCF8EE] tracking-wide shadow-md hover:bg-[#1F5E3B] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 text-[#F5D984]" viewBox="0 0 24 24"
                                                fill="currentColor" aria-hidden="true">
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
            <div data-section-dress-code="betawi" data-gsap="kartu"
                class="relative rounded-[22px] border-[3px] border-[#DAA638] bg-[#FFFDF8]/96 px-6 py-9 text-center text-[#4E1C0A] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <div aria-hidden="true" data-gsap="bunga-sudut-kiri"
                    class="pointer-events-none absolute top-1.5 left-1.5 w-16">
                    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full opacity-55">
                </div>
                <div aria-hidden="true" data-gsap="bunga-sudut-kanan"
                    class="pointer-events-none absolute top-1.5 right-1.5 w-16">
                    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full -scale-x-100 opacity-55">
                </div>
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#762D12] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#5E2813]/88 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(118,45,18,0.22)] border border-[#DAA638]/65"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="rounded-[22px] border-[3px] border-[#DAA638] bg-[#FFFDF8]/96 px-6 py-9 text-center text-[#4E1C0A] shadow-xl space-y-3 kartu-3d">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#762D12] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs sm:text-sm text-[#5E2813]/88 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="betawi-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold transition">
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

{{-- Our Love Story: Alur Hikayat Cinta Betawi (Scroll-Driven Path + Kartu Rumah Kebaya Gigi Balang) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    @endphp
    <section data-layout-cerita="betawi"
        class="relative bg-gradient-to-b from-[#FCF8EE] via-[#F8F0DF] to-[#F2E5CB] border-t border-[#DAA638]/55 py-14 px-4 sm:px-5 overflow-hidden">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.07]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 12%, rgba(0,0,0,0.92) 88%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 12%, rgba(0,0,0,0.92) 88%, transparent 100%);">
            <defs>
                <pattern id="betawi-cerita-pucuk" width="56" height="56" patternUnits="userSpaceOnUse">
                    <path d="M28 4 L52 28 L28 52 L4 28 Z" fill="none" stroke="#B68024" stroke-width="0.8" opacity="0.65" />
                    <path d="M28 11 L45 28 L28 45 L11 28 Z" fill="none" stroke="#9E441A" stroke-width="0.9" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#betawi-cerita-pucuk)" />
        </svg>

        <div class="relative z-10 max-w-[404px] mx-auto space-y-6">
            <div data-scroll-scrub class="text-center space-y-2 py-1">
                <div data-gsap="turun">
                    <img src="{{ $asetBetawi['kembangKelapa'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-28 mx-auto drop-shadow-sm">
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#DAA638]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#C94558]">
                            {{ $undangan->teksKustom('judul_cerita', 'Hikayat Cinta Kami') }}
                        </p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#DAA638]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan font-kaligrafi text-[2.3rem] sm:text-[2.55rem] leading-tight text-[#762D12]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </h2>
                </div>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetBetawi['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 opacity-85">
                </div>
            </div>

            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="betawiAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#E5BA3F" />
                            <stop offset="35%" stop-color="#C94558" />
                            <stop offset="70%" stop-color="#2C7A4F" />
                            <stop offset="100%" stop-color="#8F3B19" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#DAA638" stroke-opacity="0.48" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F5D984" stroke-opacity="0.6" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#betawiAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#DAA638]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FFFDF8] border-2 border-[#C94558] shadow-[0_0_16px_rgba(218,166,56,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#2C7A4F] border-2 border-[#F5D984] shadow-[0_0_0_5px_rgba(218,166,56,0.28)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FFFDF8]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFFDF8] border-2 border-[#DAA638] font-sans text-[10.5px] font-bold tracking-wider text-[#762D12] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#DAA638] to-[#DAA638]/30"></span>

                            {{-- Kartu Hikayat Rumah Kebaya: Lisplang Kuning Emas & Gigi Balang --}}
                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[22px] border-2 border-[#DAA638]/90 bg-[#FFFDF8] shadow-[0_18px_38px_-14px_rgba(118,45,18,0.22)] overflow-hidden kartu-3d">
                                <div
                                    class="relative bg-gradient-to-r from-[#E5BA3F] via-[#F4D36A] to-[#D4A028] px-4 py-2 flex items-center justify-between gap-2 text-[#4E1C0A]">
                                    <span class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.24em]">
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C94558]"></span>
                                        <span>Bab {{ $angkaRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span class="rounded-full bg-[#762D12] px-2.5 py-0.5 text-[9px] font-bold tracking-wider text-[#F5D984]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>
                                <img src="{{ $asetBetawi['gigiBalang'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-full h-3.5 object-cover object-top opacity-90">

                                @if ($urlFotoBab)
                                    <div data-gsap="potret" class="px-3.5 pt-2.5">
                                        <div class="relative overflow-hidden rounded-t-[2.25rem] rounded-b-xl border border-[#DAA638]/75 bg-[#762D12]">
                                            <div data-gsap-scrub="foto" class="w-full">
                                                <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Hikayat Cinta' }}"
                                                    loading="lazy" decoding="async"
                                                    class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="relative px-4 sm:px-5 pt-3.5 pb-5 {{ $sisiKiri ? 'text-left' : 'text-right' }} space-y-2">
                                    <h3 class="font-serif text-[1.14rem] sm:text-lg font-bold text-[#762D12] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>
                                    <div aria-hidden="true"
                                        class="flex items-center gap-1.5 {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#2C7A4F]"></span>
                                        <span class="h-px w-12 bg-gradient-to-r from-[#DAA638] to-transparent {{ $sisiKiri ? '' : 'order-first rotate-180' }}"></span>
                                    </div>
                                    <p class="text-xs sm:text-[13px] text-[#4E1C0A]/86 leading-relaxed">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#9E441A] to-[#6E2C12] border-2 border-[#F5D984] text-[#F5D984] shadow-md">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="rounded-full bg-[#FFFDF8] border border-[#DAA638]/75 px-3.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#762D12]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="betawi" class="relative bg-[#6E2C12]/96 py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2
                    class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FCF8EE] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F5D984]">
                    <span class="h-px w-10 bg-[#DAA638]/70"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#DAA638]/70"></span>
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
                    class="group relative overflow-hidden border border-[#F5D984]/65 bg-[#4E1C0A] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-[50%_18%] group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#4E1C0A]/92 via-[#4E1C0A]/38 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FCF8EE] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F5D984]/88">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#DAA638]/60"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#DAA638]/60"></span>
            </div>
            <img src="{{ $asetBetawi['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-85">
        </div>
    </section>
@endif
