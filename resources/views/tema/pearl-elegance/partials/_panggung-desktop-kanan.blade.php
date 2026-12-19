<aside data-panggung-desktop-kanan aria-hidden="true" class="hidden lg:flex lg:flex-1 relative min-h-screen overflow-hidden bg-[#EEF2F7] border-l border-[#C7D0DC]/80">
    <div class="sticky top-0 h-screen w-full flex flex-col justify-between items-end p-12 xl:p-16 text-right text-[#1E2530] {{ $tampilBarDemo ? 'pt-24' : '' }}">
        <img src="{{ $urlFotoLatar }}" alt="" class="w-full h-full object-cover object-center scale-105 opacity-32 animasi-nafas absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-bl from-[#FFFFFF]/90 via-[#F4F7FB]/74 to-[#E5ECF5]/92"></div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'desktop'])

        <div class="relative z-10 flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#556173]">
            <span>{{ $tanggalTitik }}</span>
            <span class="h-px w-8 bg-[#8D99AB]"></span>
        </div>

        <div class="relative z-10 flex flex-col items-end space-y-4">
            <div class="relative h-28 w-28 rounded-full bg-gradient-to-b from-[#2B3444] to-[#161B24] border border-[#C7D0DC] shadow-xl flex items-center justify-center">
                <img src="{{ $asetPearl['crest'] }}" alt="" class="w-24 h-24 object-contain opacity-95">
                <span class="absolute pearl-font-judul text-base font-semibold tracking-widest text-white">
                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                </span>
            </div>
            <p class="pearl-font-judul text-2xl font-normal tracking-wider text-[#1E2530]">
                {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
            </p>
        </div>

        <div class="relative z-10 text-[10px] uppercase tracking-[0.3em] text-[#556173]/80">
            {{ $hashtagPasangan }}
        </div>
    </div>
</aside>
