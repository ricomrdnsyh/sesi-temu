<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#111113] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover object-center scale-105 opacity-38 grayscale animasi-nafas {{ empty($urlFotoLatarCustom) ? '-scale-x-100' : '' }}"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#111113]/82 via-[#1A1A1E]/64 to-[#0D0D0F]/88"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 w-10 bg-gradient-to-r from-black/50 to-transparent z-30"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-5 xl:inset-7 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-3xl border border-[#D4AF37]/28 z-10"></div>

    <img
        src="{{ $asetPusaka['mawarSudut'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute top-0 right-0 w-36 xl:w-44 -scale-x-100 opacity-50 z-10"
    >
    <img
        src="{{ $asetPusaka['wayangKanan'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute bottom-2 right-4 w-32 xl:w-40 opacity-45 drop-shadow-[0_10px_24px_rgba(0,0,0,0.65)] z-10"
    >
    <img
        src="{{ $asetPusaka['bungaBawah'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute bottom-0 inset-x-0 w-full opacity-42 z-10"
    >

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#F5F3EC]" style="--depth: 8px; --pz: 20px;">
        <div class="relative w-40 h-40 xl:w-48 xl:h-48 flex items-center justify-center">
            <span aria-hidden="true" class="absolute inset-0 rounded-full border border-dashed border-[#D4AF37]/52 animasi-orbit"></span>
            <span aria-hidden="true" class="absolute inset-2.5 rounded-full border border-[#D4AF37]/68 bg-[#111113]/48 shadow-[0_12px_36px_rgba(0,0,0,0.48)]"></span>
            <img
                src="{{ $asetPusaka['gunungan'] }}"
                alt=""
                aria-hidden="true"
                loading="lazy"
                decoding="async"
                class="pointer-events-none absolute -top-4 left-1/2 -translate-x-1/2 w-8 xl:w-9 opacity-95 drop-shadow"
            >
            <div class="relative z-10 flex items-baseline justify-center gap-1.5 text-[#F6E9BC] drop-shadow-[0_4px_14px_rgba(0,0,0,0.75)]">
                <span class="font-serif text-4xl xl:text-5xl font-semibold tracking-wide">{{ $undangan->inisialPria() }}</span>
                <span class="font-kaligrafi text-3xl xl:text-4xl text-[#D4AF37]">&amp;</span>
                <span class="font-serif text-4xl xl:text-5xl font-semibold tracking-wide">{{ $undangan->inisialWanita() }}</span>
            </div>
        </div>

        <div class="my-5 flex items-center justify-center gap-3 w-full max-w-[140px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#D4AF37]/48"></span>
            <span class="w-1.5 h-1.5 rotate-45 bg-[#F6E9BC]"></span>
            <span class="h-px flex-1 bg-[#D4AF37]/48"></span>
        </div>

        <p class="text-[10px] xl:text-[11px] font-medium uppercase tracking-[0.24em] text-[#E8D08B]/92">
            {{ $hashtagPasangan }}
        </p>
    </div>
</aside>
