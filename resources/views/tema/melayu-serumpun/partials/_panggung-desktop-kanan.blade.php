<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#3E0F09] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover object-center scale-105 opacity-22 animasi-nafas {{ empty($urlFotoLatarCustom) ? '-scale-x-100' : '' }}"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.14] melayu-songket-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#4A130C]/86 via-[#5F1910]/70 to-[#2C0905]/92"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-black/45 to-transparent z-30"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-5 xl:inset-7 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-t-[6.5rem] rounded-b-2xl border border-[#F0CF7B]/42 z-10">
        <div class="absolute inset-[6px] rounded-t-[6.1rem] rounded-b-xl border border-[#D9A73E]/26"></div>
    </div>

    <img
        src="{{ $asetMelayu['bungaSudut'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute top-0 right-0 w-36 xl:w-44 -scale-x-100 opacity-72 z-10"
    >
    <img
        src="{{ $asetMelayu['sudutUkiran'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute bottom-6 right-6 w-24 xl:w-28 -scale-x-100 -scale-y-100 opacity-55 z-10"
    >

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#FCF8F0]" style="--depth: 8px; --pz: 20px;">
        {{-- Medali Bintang Pucuk Rebung & Monogram Melayu --}}
        <div class="relative w-44 h-44 xl:w-52 xl:h-52 flex items-center justify-center">
            <span aria-hidden="true" class="absolute inset-2 rotate-45 rounded-2xl border border-[#F0CF7B]/55 bg-[#2E0B06]/75 shadow-[0_14px_38px_rgba(0,0,0,0.52)]"></span>
            <span aria-hidden="true" class="absolute inset-0 rounded-full border border-dashed border-[#F0CF7B]/55 animasi-orbit"></span>
            <span aria-hidden="true" class="absolute inset-4 rounded-2xl border border-[#234B36]/60 bg-[#234B36]/20"></span>
            <img
                src="{{ $asetMelayu['rumahCrest'] }}"
                alt=""
                aria-hidden="true"
                loading="lazy"
                decoding="async"
                class="pointer-events-none absolute -top-9 left-1/2 -translate-x-1/2 w-24 xl:w-26 opacity-95 drop-shadow"
            >
            <div class="relative z-10 flex items-baseline justify-center gap-1.5 text-[#FFFDF8] drop-shadow-[0_4px_14px_rgba(24,5,3,0.82)]">
                <span class="font-serif text-4xl xl:text-5xl font-semibold tracking-wider">{{ $undangan->inisialPria() }}</span>
                <span class="font-kaligrafi text-3xl xl:text-4xl text-[#F0CF7B]">&amp;</span>
                <span class="font-serif text-4xl xl:text-5xl font-semibold tracking-wider">{{ $undangan->inisialWanita() }}</span>
            </div>
        </div>

        <div class="my-5 flex items-center justify-center gap-3 w-full max-w-[150px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#F0CF7B]/55"></span>
            <span class="w-1.5 h-1.5 rotate-45 bg-[#F0CF7B]"></span>
            <span class="h-px flex-1 bg-[#F0CF7B]/55"></span>
        </div>

        <p class="text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.26em] text-[#F0CF7B]/95">
            {{ $hashtagPasangan }}
        </p>
    </div>
</aside>
