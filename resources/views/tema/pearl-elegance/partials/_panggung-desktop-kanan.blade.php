<aside data-panggung-desktop-kanan aria-hidden="true" class="hidden lg:flex lg:flex-1 relative min-h-screen overflow-hidden bg-[#EEF2F7] border-l border-[#C7D0DC]/80">
    <div class="sticky top-0 h-screen w-full flex flex-col justify-between items-end p-12 xl:p-16 text-right text-[#1E2530] overflow-hidden {{ $tampilBarDemo ? 'pt-24' : '' }}"
        style="background: radial-gradient(ellipse 90% 80% at 55% 40%, #FFFFFF 0%, #F3F6FA 58%, #E3EAF3 100%);">
        @if (!empty($urlFotoLatarCustom))
            <img src="{{ $urlFotoLatarCustom }}" alt="" class="w-full h-full object-cover object-center scale-105 opacity-22 animasi-nafas absolute inset-0">
        @endif
        <div aria-hidden="true" class="pearl-aurora-2 absolute bottom-[18%] right-[12%] w-72 h-72 rounded-full blur-3xl"
            style="background: radial-gradient(circle, rgba(255,255,255,0.88) 0%, rgba(199,211,227,0.32) 55%, transparent 74%);"></div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'mutiara-cahaya', 'konteks' => 'desktop'])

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
