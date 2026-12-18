<div data-kartu-tumpuk class="bg-[#071D17] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#071D17]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#E5C98B]/55 overflow-hidden shadow-2xl bg-[#0B2A22]">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="Emerald Conservatory Ballroom"
                        :class="undanganTerbuka ? 'emerald-hero-lensa-masuk' : 'scale-110'"
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(7,29,23,0.88) 0%, rgba(16,52,41,0.46) 44%, rgba(7,29,23,0.95) 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#E5C98B]/34 z-10">
                    <span class="absolute top-2 left-2 text-[10px] leading-none text-[#E5C98B]/88">&#10022;</span>
                    <span class="absolute top-2 right-2 text-[10px] leading-none text-[#E5C98B]/88">&#10022;</span>
                    <span class="absolute bottom-2 left-2 text-[10px] leading-none text-[#E5C98B]/88">&#10022;</span>
                    <span class="absolute bottom-2 right-2 text-[10px] leading-none text-[#E5C98B]/88">&#10022;</span>
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-14 pb-18 text-center text-[#F6F8F5]">
                    <div :class="undanganTerbuka ? 'emerald-crest-masuk' : 'opacity-0'"
                        class="flex flex-col items-center space-y-2">
                        <div class="relative w-24 h-24 flex items-center justify-center">
                            <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true"
                                class="w-24 h-24 object-contain opacity-95 drop-shadow-[0_6px_16px_rgba(0,0,0,0.6)] animasi-ayun-3d">
                            <span
                                class="absolute emerald-font-judul text-sm font-bold tracking-widest text-[#F4E4BC]">
                                {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                        <p class="text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                            The Emerald Conservatory
                        </p>
                        <p class="text-[10px] uppercase tracking-[0.26em] text-[#F6F8F5]/82">
                            We Are Getting Married!
                        </p>
                    </div>

                    <div class="my-auto py-4 space-y-3">
                        <h2 :class="undanganTerbuka ? 'emerald-hero-baris-2' : 'opacity-0'"
                            class="emerald-font-judul text-[2.85rem] sm:text-[3.3rem] font-bold tracking-[0.03em] leading-[1.04] text-white drop-shadow-[0_6px_22px_rgba(0,0,0,0.62)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#E5C98B]/85"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#E5C98B] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#E5C98B]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'emerald-hero-baris-3' : 'opacity-0'" class="pt-1 space-y-1">
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[#F4E4BC]">
                                {{ $tanggalLengkap }}
                            </p>
                            <p class="text-[10px] tracking-[0.22em] text-[#E5C98B]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>
                    </div>

                    <div :class="undanganTerbuka ? 'emerald-hero-bawah' : 'opacity-0'" class="pt-4 space-y-2.5">
                        <div aria-hidden="true"
                            class="mx-auto w-5 h-8 rounded-full border border-[#E5C98B]/72 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#F4E4BC] animasi-gulir-roda"></span>
                        </div>
                        <p class="text-[9px] uppercase tracking-[0.34em] text-[#E5C98B]/85">
                            {{ $tanggalTitik }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#0E3127] border-y border-[#E5C98B]/40 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F4E4BC]">
            @for ($i = 0; $i < 4; $i++)
                <span>Emerald Elegance</span>
                <span>&#10022;</span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span>&#10022;</span>
                <span>{{ $tanggalTitik }}</span>
                <span>&#10022;</span>
                <span>{{ $hashtagPasangan }}</span>
                <span>&#10022;</span>
            @endfor
        </div>
    </div>
</div>

@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-kartu-tumpuk data-section-pembuka="emerald"
        class="emerald-kartu-tumpuk relative bg-[#0B2A22] px-4 pt-12 pb-28 overflow-hidden">
        <div
            class="relative max-w-md mx-auto rounded-[1.6rem] bg-gradient-to-b from-[#133F33] via-[#0E3127] to-[#082019] border border-[#E5C98B]/45 shadow-[0_24px_50px_-18px_rgba(3,14,11,0.88)] overflow-hidden p-6 text-center space-y-5">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#E5C98B]/22"></span>

            <div class="relative z-10 grid grid-cols-3 items-center max-w-[190px] mx-auto">
                <span data-gsap="kiri"
                    class="fx-slide-left emerald-font-judul text-4xl font-bold text-[#F4E4BC]">
                    {{ $undangan->inisialPria() }}
                </span>
                <span data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-3xl text-[#E5C98B]">&amp;</span>
                <span data-gsap="kanan" data-gsap-delay="0.08"
                    class="fx-slide-right emerald-font-judul text-4xl font-bold text-[#F4E4BC]">
                    {{ $undangan->inisialWanita() }}
                </span>
            </div>

            @if ($urlFotoPembuka)
                <div data-gsap="potret" data-gsap-delay="0.1"
                    class="relative z-10 overflow-hidden rounded-xl border border-[#E5C98B]/55 bg-[#071D17] p-1 shadow-xl">
                    <img src="{{ $urlFotoPembuka }}"
                        alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        class="w-full aspect-[16/10] object-cover object-center rounded-lg">
                </div>
            @endif

            @if ($undangan->kutipan_ayat)
                <blockquote data-gsap="naik" data-gsap-delay="0.06" class="relative z-10 space-y-3">
                    <div class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/60"></span>
                        <span class="text-[10px] text-[#E5C98B]">&#10022;</span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/60"></span>
                    </div>
                    <p class="italic text-xs sm:text-sm text-[#E7F0EB]/88 leading-relaxed">
                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                    </p>
                </blockquote>
            @endif
        </div>
    </section>
@endif
