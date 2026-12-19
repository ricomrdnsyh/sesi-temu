<div data-kartu-tumpuk class="bg-[#1D070C] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#1D070C]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#E6C88C]/55 overflow-hidden shadow-2xl"
            style="background: radial-gradient(ellipse 92% 72% at 50% 34%, #4B1322 0%, #2A0912 52%, #170409 100%);">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                {{-- Latar Clean Velvet Wine + Optional Custom Photo Only --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    @if (!empty($urlFotoLatarCustom))
                        <img src="{{ $urlFotoLatarCustom }}" alt="Burgundy Elegance"
                            :class="undanganTerbuka ? 'burgundy-hero-lensa-masuk' : 'scale-110'"
                            class="w-full h-full object-cover object-center opacity-28">
                    @endif
                    <div aria-hidden="true" class="absolute inset-0 opacity-[0.055]"
                        style="background-image: radial-gradient(rgba(245,230,196,0.9) 0.55px, transparent 0.55px); background-size: 20px 20px;">
                    </div>
                    <div aria-hidden="true" class="burgundy-aurora-1 absolute -top-24 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(230,200,140,0.2) 0%, rgba(140,35,62,0.12) 48%, transparent 72%);">
                    </div>
                    <div aria-hidden="true" class="burgundy-aurora-2 absolute -bottom-24 left-1/2 -translate-x-1/2 w-[24rem] h-[24rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(245,230,196,0.14) 0%, rgba(120,24,48,0.1) 52%, transparent 75%);">
                    </div>
                </div>

                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[15]">
                    <div class="burgundy-foil-sweep absolute -top-1/2 -left-1/3 w-36 h-[220%]"
                        style="background: linear-gradient(90deg, transparent 0%, rgba(245,230,196,0.03) 26%, rgba(245,230,196,0.16) 50%, rgba(245,230,196,0.03) 74%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#E6C88C]/38 z-10">
                </div>

                {{-- Top-Left & Top-Right Baroque Gold & Wine Rose Corners --}}
                <img src="{{ $asetBurgundy['sudutEmas'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'burgundy-sudut-kiri' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 left-0 w-32 sm:w-36 z-[21] drop-shadow-[0_10px_22px_rgba(0,0,0,0.65)]">
                <img src="{{ $asetBurgundy['sudutEmas'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'burgundy-sudut-kanan' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 right-0 w-32 sm:w-36 z-[21] drop-shadow-[0_10px_22px_rgba(0,0,0,0.65)]">

                {{-- Opulent Gold & Rose-Tinted Crystal Chandelier --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -top-6 left-1/2 w-32 sm:w-36 z-[22] burgundy-chandelier-ayun">
                    <img src="{{ $asetBurgundy['chandelier'] }}" alt=""
                        :class="undanganTerbuka ? 'burgundy-chandelier-turun' : 'opacity-0'"
                        class="w-full h-auto object-contain drop-shadow-[0_16px_28px_rgba(0,0,0,0.72)]">
                </div>

                {{-- Bottom Velvet Burgundy Roses & Antique Gold Eucalyptus Swag --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-2 inset-x-[-7%] z-[24] flex justify-center"
                    :class="undanganTerbuka ? 'burgundy-bunga-masuk' : 'opacity-0'">
                    <img src="{{ $asetBurgundy['floralBawah'] }}" alt=""
                        class="w-[114%] max-w-none h-auto object-contain burgundy-bunga-nafas drop-shadow-[0_-10px_28px_rgba(0,0,0,0.65)]">
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'debu-emas', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-44 pb-36 text-center text-[#FBF6F0]">
                    <div class="my-auto space-y-2.5">
                        <p :class="undanganTerbuka ? 'burgundy-hero-baris-1' : 'opacity-0'"
                            class="text-[10px] sm:text-[10.5px] font-semibold uppercase tracking-[0.36em] text-[#E6C88C]">
                            The Wedding Of
                        </p>
                        <h2 :class="undanganTerbuka ? 'burgundy-hero-baris-2' : 'opacity-0'"
                            class="burgundy-font-judul text-[2.85rem] sm:text-[3.3rem] font-bold tracking-[0.04em] leading-[1.04] text-white drop-shadow-[0_6px_22px_rgba(0,0,0,0.55)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#E6C88C]/85"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#E6C88C] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#E6C88C]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'burgundy-hero-baris-3' : 'opacity-0'" class="pt-1.5 space-y-1.5">
                            <div class="inline-flex items-center gap-2 rounded-full border border-[#E6C88C]/55 bg-[#1D070C]/68 backdrop-blur-xs px-3.5 py-1 shadow-xs">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E6C88C]"></span>
                                <p class="text-[10.5px] sm:text-xs font-semibold uppercase tracking-[0.22em] text-[#F5E6C4] whitespace-nowrap">
                                    {{ $tanggalLengkap }}
                                </p>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E6C88C]"></span>
                            </div>
                            <p class="text-[10px] tracking-[0.22em] text-[#E6C88C]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>

                        <div :class="undanganTerbuka ? 'burgundy-hero-bawah' : 'opacity-0'" class="pt-5">
                            <div aria-hidden="true"
                                class="mx-auto w-5 h-8 rounded-full border border-[#E6C88C]/70 bg-[#1D070C]/55 flex justify-center pt-1.5">
                                <span class="w-1 h-1.5 rounded-full bg-[#F5E6C4] animasi-gulir-roda"></span>
                            </div>
                        </div>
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
        class="burgundy-kartu-tumpuk relative bg-[#F7EFE6] px-4 pt-8 pb-24 overflow-hidden">
        <div
            class="relative max-w-md mx-auto rounded-[1.75rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F3E7D9] border border-[#C49B56]/62 shadow-[0_24px_50px_-20px_rgba(42,10,19,0.3)] overflow-hidden">
            {{-- Royal Velvet Wine Crown Banner --}}
            <div
                class="relative bg-gradient-to-r from-[#3D0D19] via-[#5C1728] to-[#3D0D19] px-6 py-3.5 text-center border-b border-[#E6C88C]/58 overflow-hidden">
                <div class="relative z-10 grid grid-cols-3 items-center max-w-[186px] mx-auto">
                    <span data-gsap="kiri"
                        class="fx-slide-left burgundy-font-judul text-[2.15rem] font-bold leading-none text-[#F5E6C4]">
                        {{ $undangan->inisialPria() }}
                    </span>
                    <span data-gsap="mekar" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[1.7rem] text-[#E6C88C]">&amp;</span>
                    <span data-gsap="kanan" data-gsap-delay="0.08"
                        class="fx-slide-right burgundy-font-judul text-[2.15rem] font-bold leading-none text-[#F5E6C4]">
                        {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>

            <div class="relative px-5 pt-6 pb-9 text-center space-y-5">
                <span aria-hidden="true" class="pointer-events-none absolute inset-2.5 rounded-[1.25rem] border border-[#C49B56]/28"></span>

                {{-- Chamfered Jewel Octagon Portrait Frame (4:5) --}}
                @if ($urlFotoPembuka)
                    <div data-gsap="potret" data-gsap-delay="0.1" class="relative z-10 mx-auto w-full max-w-[238px] sm:max-w-[250px]">
                        <div class="p-[3px] bg-gradient-to-br from-[#E6C88C] via-[#A67B3A] to-[#E6C88C] shadow-[0_20px_38px_-14px_rgba(42,10,19,0.48)]"
                            style="clip-path: polygon(11% 0%, 89% 0%, 100% 9%, 100% 91%, 89% 100%, 11% 100%, 0% 91%, 0% 9%);">
                            <div class="p-1.5 bg-[#2B0A13]"
                                style="clip-path: polygon(11% 0%, 89% 0%, 100% 9%, 100% 91%, 89% 100%, 11% 100%, 0% 91%, 0% 9%);">
                                <div class="overflow-hidden"
                                    style="clip-path: polygon(10.5% 0%, 89.5% 0%, 100% 8.5%, 100% 91.5%, 89.5% 100%, 10.5% 100%, 0% 91.5%, 0% 8.5%);">
                                    <img src="{{ $urlFotoPembuka }}"
                                        alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                        class="w-full aspect-[4/5] object-cover object-top">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($undangan->kutipan_ayat)
                    <blockquote data-gsap="naik" data-gsap-delay="0.06" class="relative z-10 px-2 space-y-2.5">
                        <div class="flex items-center justify-center gap-3 px-8" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C49B56]/75"></span>
                            <span class="h-1.5 w-1.5 rotate-45 bg-[#6F1F33]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C49B56]/75"></span>
                        </div>
                        <p class="burgundy-font-judul italic text-[1rem] sm:text-[1.06rem] text-[#2A0E16]/88 leading-relaxed">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </p>
                    </blockquote>
                @endif
            </div>
        </div>
    </section>
@endif
