<div data-kartu-tumpuk class="bg-[#1D070C] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#1D070C]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#E6C88C]/60 overflow-hidden shadow-2xl bg-[#260910]">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="Burgundy Velvet Ballroom"
                        :class="undanganTerbuka ? 'burgundy-hero-lensa-masuk' : 'scale-110'"
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(29,7,12,0.86) 0%, rgba(56,15,26,0.48) 42%, rgba(29,7,12,0.94) 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#E6C88C]/35 z-10">
                    <span
                        class="absolute top-2 left-2 h-3.5 w-3.5 border-t border-l border-[#F5E6C4]/80"></span>
                    <span
                        class="absolute top-2 right-2 h-3.5 w-3.5 border-t border-r border-[#F5E6C4]/80"></span>
                    <span
                        class="absolute bottom-2 left-2 h-3.5 w-3.5 border-b border-l border-[#F5E6C4]/80"></span>
                    <span
                        class="absolute bottom-2 right-2 h-3.5 w-3.5 border-b border-r border-[#F5E6C4]/80"></span>
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'debu-emas', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-14 pb-18 text-center text-[#FBF6F0]">
                    <div :class="undanganTerbuka ? 'burgundy-crest-masuk' : 'opacity-0'"
                        class="flex flex-col items-center space-y-2">
                        <div class="relative w-24 h-24 flex items-center justify-center">
                            <img src="{{ $asetBurgundy['crest'] }}" alt="" aria-hidden="true"
                                class="w-24 h-24 object-contain opacity-95 drop-shadow-[0_6px_16px_rgba(0,0,0,0.55)] animasi-ayun-3d">
                            <span
                                class="absolute burgundy-font-judul text-base font-bold tracking-widest text-[#F5E6C4]">
                                {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                        <p class="text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#E6C88C]">
                            The Velvet Gala
                        </p>
                        <p class="text-[10px] uppercase tracking-[0.26em] text-[#FBF6F0]/82">
                            We Are Getting Married!
                        </p>
                    </div>

                    <div class="my-auto py-4 space-y-3">
                        <h2 :class="undanganTerbuka ? 'burgundy-hero-baris-2' : 'opacity-0'"
                            class="burgundy-font-judul text-[2.85rem] sm:text-[3.3rem] font-bold tracking-[0.04em] leading-[1.02] text-white drop-shadow-[0_6px_22px_rgba(0,0,0,0.55)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#E6C88C]/85"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#E6C88C] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#E6C88C]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'burgundy-hero-baris-3' : 'opacity-0'" class="pt-1 space-y-1">
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[#F5E6C4]">
                                {{ $tanggalLengkap }}
                            </p>
                            <p class="text-[10px] tracking-[0.22em] text-[#E6C88C]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>
                    </div>

                    <div :class="undanganTerbuka ? 'burgundy-hero-bawah' : 'opacity-0'" class="pt-4 space-y-2.5">
                        <div aria-hidden="true"
                            class="mx-auto w-5 h-8 rounded-full border border-[#E6C88C]/70 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#F5E6C4] animasi-gulir-roda"></span>
                        </div>
                        <p class="text-[9px] uppercase tracking-[0.34em] text-[#E6C88C]/85">
                            {{ $tanggalTitik }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#3B0F1A] border-y border-[#E6C88C]/45 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F5E6C4]">
            @for ($i = 0; $i < 4; $i++)
                <span>Burgundy Elegance</span>
                <span>&#9670;</span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span>&#9670;</span>
                <span>{{ $tanggalTitik }}</span>
                <span>&#9670;</span>
                <span>{{ $hashtagPasangan }}</span>
                <span>&#9670;</span>
            @endfor
        </div>
    </div>
</div>

@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-kartu-tumpuk data-section-pembuka="velvet"
        class="burgundy-kartu-tumpuk relative bg-[#F7EFE6] px-4 pt-12 pb-28 overflow-hidden">
        <div
            class="relative max-w-md mx-auto rounded-[1.6rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F3E7D9] border border-[#C49B56]/60 shadow-[0_24px_48px_-20px_rgba(42,10,19,0.28)] overflow-hidden">
            <div
                class="bg-gradient-to-r from-[#4A1220] via-[#62192B] to-[#4A1220] px-6 py-4 text-center border-b border-[#E6C88C]/55">
                <div class="grid grid-cols-3 items-center max-w-[190px] mx-auto">
                    <span data-gsap="kiri"
                        class="fx-slide-left burgundy-font-judul text-3xl sm:text-4xl font-bold text-[#F5E6C4]">
                        {{ $undangan->inisialPria() }}
                    </span>
                    <span data-gsap="mekar" data-gsap-delay="0.06"
                        class="font-kaligrafi text-3xl text-[#E6C88C]">&amp;</span>
                    <span data-gsap="kanan" data-gsap-delay="0.08"
                        class="fx-slide-right burgundy-font-judul text-3xl sm:text-4xl font-bold text-[#F5E6C4]">
                        {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>

            <div class="p-5 sm:p-6 text-center space-y-5">
                @if ($urlFotoPembuka)
                    <div data-gsap="potret" data-gsap-delay="0.1"
                        class="overflow-hidden rounded-xl border-2 border-[#C49B56]/65 bg-[#2B0A13] p-1 shadow-lg">
                        <img src="{{ $urlFotoPembuka }}"
                            alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            class="w-full aspect-[16/10] object-cover object-center rounded-lg">
                    </div>
                @endif

                @if ($undangan->kutipan_ayat)
                    <blockquote data-gsap="naik" data-gsap-delay="0.06" class="space-y-3">
                        <div class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C49B56]/70"></span>
                            <span class="h-1.5 w-1.5 rotate-45 bg-[#6F1F33]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C49B56]/70"></span>
                        </div>
                        <p class="italic text-xs sm:text-sm text-[#2A0E16]/85 leading-relaxed">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </p>
                    </blockquote>
                @endif
            </div>
        </div>
    </section>
@endif
