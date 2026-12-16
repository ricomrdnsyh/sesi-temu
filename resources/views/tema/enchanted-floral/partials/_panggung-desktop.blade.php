<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#E1ECE7] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ empty($urlFotoLatarCustom) ? $asetEnchanted['latarHeroPolos'] : $urlFotoLatar }}"
            alt="Enchanted Floral"
            class="w-full h-full object-cover object-center scale-105 opacity-55 blur-[1px] animasi-nafas"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#F5FAF7]/78 via-[#EDF5F1]/62 to-[#DCEAE4]/86"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 enchanted-kertas-embun"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#3F6050]/12 to-transparent z-30"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-6 xl:inset-8 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-t-[10rem] rounded-b-[2rem] border border-[#C6B389]/50 z-10"></div>

    <img src="{{ $asetEnchanted['kanopi'] }}" alt="" aria-hidden="true"
        class="pointer-events-none absolute top-0 inset-x-0 w-full opacity-55 z-10">

    @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kunang-kelopak', 'konteks' => 'panggung'])

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#3F6050]" style="--depth: 8px; --pz: 20px;">
        <div class="h-14 xl:h-16 flex items-center justify-center">
            <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true"
                class="w-28 xl:w-34 drop-shadow-xs animasi-ayun-3d">
        </div>

        <p class="mt-4 text-[10px] xl:text-[11px] font-bold uppercase tracking-[0.36em] text-[#C95A82]">
            The Wedding Of
        </p>

        <h2 class="mt-3 enchanted-serif text-4xl xl:text-5xl 2xl:text-[3.4rem] font-semibold leading-tight text-[#3F6050]">
            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
            <span class="block font-kaligrafi font-normal text-3xl xl:text-4xl text-[#C95A82] my-0.5">&amp;</span>
            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
        </h2>

        <div class="my-5 flex items-center justify-center gap-3 w-full max-w-[140px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#C6B389]/65"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-[#C95A82]"></span>
            <span class="h-px flex-1 bg-[#C6B389]/65"></span>
        </div>

        <p class="inline-flex items-center rounded-full bg-white/86 backdrop-blur-xs border border-[#C6B389]/45 px-4 py-1.5 text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.22em] text-[#608271] shadow-2xs">
            {{ $tanggalLengkap }}
        </p>
    </div>
</aside>
