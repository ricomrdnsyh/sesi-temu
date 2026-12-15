<aside
    data-panggung-3d
    class="hidden lg:flex lg:flex-1 min-w-0 lg:sticky lg:top-0 lg:h-screen relative overflow-hidden select-none panggung-3d items-center justify-center bg-[#E5EEF4] {{ $tampilBarDemo ? 'pt-14' : '' }}"
>
    <div class="lapis-3d absolute -inset-4 pointer-events-none" style="--depth: -12px; --pz: -36px;">
        <img
            src="{{ empty($urlFotoLatarCustom) ? $asetSapphire['latarHeroPolos'] : $urlFotoLatar }}"
            alt="Sapphire Floral"
            class="w-full h-full object-cover object-center scale-105 opacity-62 blur-[1px] animasi-nafas"
        >
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#F6F9FB]/82 via-[#EDF3F8]/66 to-[#DFEAF2]/88"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-52 sapphire-kertas-porselen"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#1E3752]/14 to-transparent z-30"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-6 xl:inset-8 {{ $tampilBarDemo ? 'top-18 xl:top-20' : '' }} rounded-t-[10rem] rounded-b-[2rem] border border-[#9BB9D2]/60 z-10"></div>

    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true"
        class="pointer-events-none absolute top-2 left-2 w-28 xl:w-36 opacity-55 z-10">
    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true"
        class="pointer-events-none absolute top-2 right-2 w-28 xl:w-36 -scale-x-100 opacity-55 z-10">

    @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'panggung'])

    <div class="lapis-3d relative z-20 w-full max-w-[270px] xl:max-w-[330px] mx-auto px-6 flex flex-col items-center justify-center text-center text-[#1E3752]" style="--depth: 8px; --pz: 20px;">
        <div class="h-14 xl:h-16 flex items-center justify-center">
            <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true"
                class="w-32 xl:w-38 drop-shadow-xs animasi-ayun-3d">
        </div>

        <p class="mt-4 text-[10px] xl:text-[11px] font-bold uppercase tracking-[0.36em] text-[#3A6799]">
            The Wedding Of
        </p>

        <h2 class="mt-3 sapphire-serif text-4xl xl:text-5xl 2xl:text-[3.4rem] font-semibold leading-tight text-[#1E3752]">
            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
            <span class="block font-kaligrafi font-normal text-3xl xl:text-4xl text-[#3A6799] my-0.5">&amp;</span>
            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
        </h2>

        <div class="my-5 flex items-center justify-center gap-3 w-full max-w-[140px]" aria-hidden="true">
            <span class="h-px flex-1 bg-[#9BB9D2]/80"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-[#C9B282]"></span>
            <span class="h-px flex-1 bg-[#9BB9D2]/80"></span>
        </div>

        <p class="inline-flex items-center rounded-full bg-white/88 backdrop-blur-xs border border-[#9BB9D2]/55 px-4 py-1.5 text-[10px] xl:text-[11px] font-semibold uppercase tracking-[0.22em] text-[#274666] shadow-2xs">
            {{ $tanggalLengkap }}
        </p>
    </div>
</aside>
