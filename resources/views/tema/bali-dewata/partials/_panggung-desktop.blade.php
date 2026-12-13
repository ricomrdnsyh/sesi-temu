<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#2B1526] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ $urlFotoLatar }}"
            alt="Ilustrasi Bali Dewata"
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover object-center scale-105 opacity-24 animasi-nafas"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.12] bali-songket-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#2B1526]/86 via-[#3E1F36]/70 to-[#1B0C18]/92"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-black/45 to-transparent z-30"></div>

    {{-- Bingkai Kori Agung Ganda di Sisi Kiri Desktop --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-5 xl:inset-7 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-t-[8rem] rounded-b-2xl border border-[#E8CE82]/38 z-10">
        <div class="absolute inset-[6px] rounded-t-[7.6rem] rounded-b-xl border border-[#D7B2DD]/25"></div>
    </div>

    <img
        src="{{ $asetBali['anggrekSudut'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute top-0 left-0 w-36 xl:w-44 opacity-65 z-10"
    >
    <img
        src="{{ $asetBali['sudutUkiran'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute bottom-6 left-6 w-24 xl:w-28 -scale-y-100 opacity-50 z-10"
    >

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#FBF6FA]" style="--depth: 8px; --pz: 20px;">
        <div class="h-24 xl:h-28 flex items-center justify-center">
            <img
                src="{{ $asetBali['puraMeru'] }}"
                alt=""
                loading="lazy"
                decoding="async"
                class="w-28 xl:w-32 opacity-95 drop-shadow-[0_8px_18px_rgba(14,5,12,0.72)] animasi-ayun-3d"
            >
        </div>

        <p class="mt-4 text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.36em] text-[#E8CE82]">
            The Wedding Of
        </p>

        <h2 class="mt-3 font-serif text-3xl xl:text-4xl 2xl:text-[2.6rem] font-semibold uppercase tracking-[0.12em] leading-[1.18] text-[#FFFBF5] drop-shadow-[0_4px_14px_rgba(14,5,12,0.8)]">
            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
            <span class="block font-kaligrafi normal-case tracking-normal text-3xl xl:text-4xl text-[#E8CE82] my-0.5">&amp;</span>
            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
        </h2>

        <img
            src="{{ $asetBali['ukiranPembatas'] }}"
            alt=""
            aria-hidden="true"
            loading="lazy"
            decoding="async"
            class="my-4 w-36 xl:w-44 opacity-85"
        >

        <p class="text-[10px] xl:text-[11px] font-medium uppercase tracking-[0.24em] text-[#F1E0EF]/90">
            {{ $tanggalLengkap }}
        </p>
    </div>
</aside>
