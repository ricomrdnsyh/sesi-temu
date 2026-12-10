<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#111113] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ $urlFotoLatar }}"
            alt="Ilustrasi Jawa Pusaka"
            loading="lazy"
            decoding="async"
            class="w-full h-full object-cover object-center scale-105 opacity-38 grayscale animasi-nafas"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#111113]/82 via-[#1A1A1E]/64 to-[#0D0D0F]/88"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-black/50 to-transparent z-30"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-5 xl:inset-7 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-3xl border border-[#D4AF37]/28 z-10"></div>

    <img
        src="{{ $asetPusaka['mawarSudut'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute top-0 left-0 w-36 xl:w-44 opacity-50 z-10"
    >
    <img
        src="{{ $asetPusaka['wayangKiri'] }}"
        alt=""
        aria-hidden="true"
        loading="lazy"
        decoding="async"
        class="pointer-events-none absolute bottom-2 left-4 w-32 xl:w-40 opacity-45 drop-shadow-[0_10px_24px_rgba(0,0,0,0.65)] z-10"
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
        <div class="h-14 xl:h-16 flex items-center justify-center">
            <img
                src="{{ $asetPusaka['gunungan'] }}"
                alt=""
                loading="lazy"
                decoding="async"
                class="w-12 xl:w-14 opacity-95 drop-shadow-[0_8px_18px_rgba(0,0,0,0.6)] animasi-ayun-3d"
            >
        </div>

        <p class="mt-4 text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.36em] text-[#D4AF37]">
            The Wedding Of
        </p>

        <h2 class="mt-3 font-kaligrafi text-3xl xl:text-4xl 2xl:text-[2.75rem] font-normal leading-[1.18] text-[#FAF8F2] drop-shadow-[0_4px_14px_rgba(0,0,0,0.75)]">
            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
            <span class="block text-xl xl:text-2xl text-[#D4AF37] my-0.5">&amp;</span>
            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
        </h2>

        <div class="my-5 flex items-center justify-center gap-3 w-full max-w-[140px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#D4AF37]/48"></span>
            <span class="w-1.5 h-1.5 rotate-45 bg-[#F6E9BC]"></span>
            <span class="h-px flex-1 bg-[#D4AF37]/48"></span>
        </div>

        <p class="text-[10px] xl:text-[11px] font-medium uppercase tracking-[0.24em] text-[#F5F3EC]/85">
            {{ $tanggalLengkap }}
        </p>
    </div>
</aside>
