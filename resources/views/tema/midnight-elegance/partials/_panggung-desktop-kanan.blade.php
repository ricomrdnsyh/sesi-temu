<aside data-panggung-desktop-kanan aria-hidden="true" class="hidden lg:flex lg:flex-1 relative min-h-screen overflow-hidden bg-[#060D1C] border-l border-[#C5D4EA]/28">
    <div class="sticky top-0 h-screen w-full flex flex-col justify-between items-end p-12 xl:p-16 text-right text-[#F2F6FC] {{ $tampilBarDemo ? 'pt-24' : '' }}">
        <img src="{{ $urlFotoLatar }}" alt="" class="w-full h-full object-cover object-center scale-105 opacity-32 animasi-nafas absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-bl from-[#071022]/94 via-[#11203E]/68 to-[#050B18]/96"></div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'bintang-malam', 'konteks' => 'desktop'])

        <div class="relative z-10 flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#C5D4EA]">
            <span>{{ $tanggalTitik }}</span>
            <span class="h-px w-8 bg-[#C5D4EA]/60"></span>
        </div>

        <div class="relative z-10 flex flex-col items-end space-y-4">
            <div class="relative h-28 w-28 flex items-center justify-center">
                <img src="{{ $asetMidnight['crest'] }}" alt="" class="w-24 h-24 object-contain opacity-95">
                <span class="absolute midnight-font-judul text-base font-bold tracking-widest text-[#F2F6FC]">
                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                </span>
            </div>
            <p class="midnight-font-judul text-2xl font-bold tracking-wider text-[#F2F6FC]">
                {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
            </p>
        </div>

        <div class="relative z-10 text-[10px] uppercase tracking-[0.3em] text-[#C5D4EA]/68">
            {{ $hashtagPasangan }}
        </div>
    </div>
</aside>
