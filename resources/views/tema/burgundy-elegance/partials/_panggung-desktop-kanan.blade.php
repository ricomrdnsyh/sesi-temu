<aside data-panggung-desktop-kanan aria-hidden="true" class="hidden lg:flex lg:flex-1 relative min-h-screen overflow-hidden bg-[#1D070C] border-l border-[#E6C88C]/30">
    <div class="sticky top-0 h-screen w-full flex flex-col justify-between items-end p-12 xl:p-16 text-right text-[#FBF6F0] {{ $tampilBarDemo ? 'pt-24' : '' }}">
        <img src="{{ $urlFotoLatar }}" alt="" class="w-full h-full object-cover object-center scale-105 opacity-32 animasi-nafas absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-bl from-[#260910]/94 via-[#3B0F1A]/68 to-[#1D070C]/95"></div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'debu-emas', 'konteks' => 'desktop'])

        <div class="relative z-10 flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E6C88C]">
            <span>{{ $tanggalTitik }}</span>
            <span class="h-px w-8 bg-[#E6C88C]/60"></span>
        </div>

        <div class="relative z-10 flex flex-col items-end space-y-4">
            <div class="relative h-28 w-28 flex items-center justify-center">
                <img src="{{ $asetBurgundy['crest'] }}" alt="" class="w-24 h-24 object-contain opacity-95">
                <span class="absolute burgundy-font-judul text-lg font-bold tracking-widest text-[#F5E6C4]">
                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                </span>
            </div>
            <p class="burgundy-font-judul text-2xl font-bold tracking-wider text-[#F5E6C4]">
                {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
            </p>
        </div>

        <div class="relative z-10 text-[10px] uppercase tracking-[0.3em] text-[#F5E6C4]/65">
            {{ $hashtagPasangan }}
        </div>
    </div>
</aside>
