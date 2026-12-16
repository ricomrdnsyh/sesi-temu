<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#F2DFE6] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ empty($urlFotoLatarCustom) ? $asetRose['latarHeroPolos'] : $urlFotoLatar }}"
            alt=""
            class="w-full h-full object-cover object-center scale-105 opacity-62 blur-[1px] animasi-nafas {{ empty($urlFotoLatarCustom) ? '-scale-x-100' : '' }}"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#FBF3F5]/78 via-[#F7E9EE]/62 to-[#EED7E0]/86"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-50 rose-kertas-blush"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-[#923E5D]/14 to-transparent z-30"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-6 xl:inset-8 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-t-[10rem] rounded-b-[2rem] border border-[#D8B982]/55 z-10"></div>

    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true"
        class="pointer-events-none absolute top-2 left-2 w-28 xl:w-36 opacity-55 z-10">
    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true"
        class="pointer-events-none absolute top-2 right-2 w-28 xl:w-36 -scale-x-100 opacity-55 z-10">

    @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'panggung'])

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#833553]" style="--depth: 8px; --pz: 20px;">
        <div class="relative w-40 h-40 xl:w-48 xl:h-48 flex items-center justify-center">
            <span aria-hidden="true" class="absolute inset-0 rounded-full border border-dashed border-[#D8B982]/70 animasi-orbit"></span>
            <span aria-hidden="true" class="absolute inset-2.5 rounded-full border border-[#D8B982]/58 bg-white/86 backdrop-blur-xs shadow-[0_14px_34px_-12px_rgba(131,53,83,0.22)]"></span>
            <img src="{{ $asetRose['kupu'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-3 -right-2 w-10 xl:w-12 drop-shadow-xs animasi-melayang">
            <img src="{{ $asetRose['garland'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-32 xl:w-36 drop-shadow-xs">
            <div class="relative z-10 flex items-baseline justify-center gap-1.5 text-[#833553]">
                <span class="rose-serif text-4xl xl:text-5xl font-bold tracking-wide">{{ $undangan->inisialPria() }}</span>
                <span class="font-kaligrafi text-3xl xl:text-4xl text-[#C95880]">&amp;</span>
                <span class="rose-serif text-4xl xl:text-5xl font-bold tracking-wide">{{ $undangan->inisialWanita() }}</span>
            </div>
        </div>

        <div class="my-6 flex items-center justify-center gap-3 w-full max-w-[140px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#D8B982]/70"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-[#C95880]"></span>
            <span class="h-px flex-1 bg-[#D8B982]/70"></span>
        </div>

        <p class="text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.24em] text-[#C95880]">
            {{ $hashtagPasangan }}
        </p>
    </div>
</aside>
