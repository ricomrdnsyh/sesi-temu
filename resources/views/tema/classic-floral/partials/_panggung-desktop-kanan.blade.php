<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#EFECE4] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ empty($urlFotoLatarCustom) ? $asetClassic['latarHeroPolos'] : $urlFotoLatar }}"
            alt=""
            class="w-full h-full object-cover object-center scale-105 opacity-55 blur-[1px] animasi-nafas {{ empty($urlFotoLatarCustom) ? '-scale-x-100' : '' }}"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#FBF9F5]/78 via-[#F7F2F5]/62 to-[#EFF4EE]/84"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 classic-kertas-halus"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-[#435529]/12 to-transparent z-30"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-6 xl:inset-8 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-t-[10rem] rounded-b-[2rem] border border-[#C8B07E]/50 z-10"></div>

    <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true"
        class="pointer-events-none absolute top-0 inset-x-0 w-full opacity-55 -scale-x-100 z-10">

    @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'panggung'])

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#435529]" style="--depth: 8px; --pz: 20px;">
        <div class="relative w-40 h-40 xl:w-48 xl:h-48 flex items-center justify-center">
            <span aria-hidden="true" class="absolute inset-0 rounded-full border border-dashed border-[#C8B07E]/65 animasi-orbit"></span>
            <span aria-hidden="true" class="absolute inset-2.5 rounded-full border border-[#C8B07E]/55 bg-white/82 backdrop-blur-xs shadow-[0_14px_34px_-12px_rgba(79,99,50,0.22)]"></span>
            <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-32 xl:w-36 drop-shadow-xs">
            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -right-1 w-9 opacity-90 drop-shadow-xs animasi-melayang">
            <div class="relative z-10 flex items-baseline justify-center gap-1.5 text-[#435529]">
                <span class="classic-serif-halus text-4xl xl:text-5xl font-bold tracking-wide">{{ $undangan->inisialPria() }}</span>
                <span class="font-kaligrafi text-3xl xl:text-4xl text-[#B36D82]">&amp;</span>
                <span class="classic-serif-halus text-4xl xl:text-5xl font-bold tracking-wide">{{ $undangan->inisialWanita() }}</span>
            </div>
        </div>

        <div class="my-6 flex items-center justify-center gap-3 w-full max-w-[140px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#C8B07E]/65"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-[#B36D82]"></span>
            <span class="h-px flex-1 bg-[#C8B07E]/65"></span>
        </div>

        <p class="text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.24em] text-[#B36D82]">
            {{ $hashtagPasangan }}
        </p>
    </div>
</aside>
