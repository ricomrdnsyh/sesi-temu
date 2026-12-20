<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-seoul-belah fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    {{-- Modern Seoul Paper-Booklet Cover: Crisp White-Cream Top & Bottom Margins + Framed Studio Photo --}}
    <div class="relative w-full h-full flex flex-col justify-between bg-[#FDFBF7] text-[#262220] px-6 py-7 overflow-hidden">
        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'cahaya-pagi', 'konteks' => 'sampul'])

        {{-- Top Editorial Date & Title Strip --}}
        <div class="relative z-20 space-y-2.5">
            <div class="flex items-center justify-between border-b border-[#E3D9CE] pb-2.5 text-[9.5px] font-medium uppercase tracking-[0.26em] text-[#8B7D76]">
                <span>{{ $tahunKalender }}</span>
                <span>{{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}</span>
                <span>{{ $angkaBulanDuaDigit }}.{{ $angkaHariDuaDigit }}</span>
            </div>
            <div class="flex items-baseline justify-between gap-2 pt-0.5">
                <h1 class="kr-serif text-[2.35rem] sm:text-[2.65rem] font-light tracking-[0.02em] leading-none text-[#262220]">
                    {{ $undangan->nama_panggilan_pria }}
                    <span class="italic font-light text-[#C48F8F] mx-0.5">&amp;</span>
                    {{ $undangan->nama_panggilan_wanita }}
                </h1>
                <span class="text-[9px] font-medium uppercase tracking-[0.24em] text-[#9B8D86] shrink-0">
                    {{ $namaHariId }}
                </span>
            </div>
        </div>

        {{-- Center Clean Framed Korean Studio Portrait (or Minimalist Paper Monograph when tanpaFoto) --}}
        @if ($pakaiFotoSampul)
            <div class="relative z-20 flex-1 min-h-0 my-4 overflow-hidden bg-[#F3ECE4]">
                <img
                    src="{{ $urlFotoSampul }}"
                    alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                    fetchpriority="high"
                    decoding="sync"
                    class="w-full h-full object-cover object-[50%_28%] scale-[1.02] animasi-nafas"
                >
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(253,251,247,0.08) 0%, transparent 25%, transparent 78%, rgba(38,34,32,0.12) 100%);">
                </div>
                <span aria-hidden="true" class="pointer-events-none absolute bottom-3 left-3 bg-[#FDFBF7]/90 backdrop-blur-xs px-2.5 py-1 text-[8.5px] font-medium uppercase tracking-[0.26em] text-[#262220]">
                    {{ $tanggalTitik }}
                </span>
            </div>
        @else
            <div class="relative z-20 flex-1 min-h-0 my-5 border-y border-[#E3D9CE] flex flex-col items-center justify-center text-center px-6 space-y-4 bg-[#FAF6F0]">
                <p class="kr-serif text-[4.4rem] font-light leading-none tracking-[0.08em] text-[#262220]/90">
                    {{ $angkaBulanDuaDigit }}<span class="text-[#C48F8F] mx-1">.</span>{{ $angkaHariDuaDigit }}
                </p>
                <p class="text-[10px] uppercase tracking-[0.34em] text-[#7D6E68]">
                    {{ $tanggalLengkap }}
                </p>
            </div>
        @endif

        {{-- Bottom Minimalist Guest Bar & Full-Width Flat Editorial CTA --}}
        <div class="relative z-20 space-y-3">
            <div class="flex items-end justify-between gap-3 border-t border-b border-[#E3D9CE] py-3 text-left">
                <div class="min-w-0 space-y-0.5">
                    <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                    <p class="text-[9.5px] font-medium tracking-[0.08em] text-[#8B7D76]">
                        {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                    </p>
                    <p class="kr-serif text-xl sm:text-2xl font-normal text-[#262220] leading-tight truncate">
                        {{ $namaTamu }}
                    </p>
                </div>
                <span class="shrink-0 text-[8.5px] font-semibold uppercase tracking-[0.24em] text-[#B98B8B]">
                    UNDANGAN
                </span>
            </div>

            <button
                type="button"
                @click="bukaUndangan()"
                class="w-full flex items-center justify-between bg-[#262220] text-[#FDFBF7] px-5 py-3.5 text-[10.5px] font-semibold uppercase tracking-[0.28em] hover:bg-[#3A3431] active:scale-[0.99] transition cursor-pointer"
            >
                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                <span aria-hidden="true" class="text-sm leading-none">&rarr;</span>
            </button>
        </div>
    </div>
</section>
