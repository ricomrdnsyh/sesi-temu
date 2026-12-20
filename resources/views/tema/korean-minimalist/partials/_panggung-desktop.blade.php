<aside
    data-panggung-desktop="kiri"
    data-diorama-3d="panggung"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative flex-col justify-between p-10 xl:p-14 bg-[#F5EFE8] text-[#2C2624]"
>
    <div class="diorama-kamera-3d absolute inset-0 overflow-hidden">
        <img
            src="{{ $asetKorean['latar'] }}"
            alt="Korean Minimalist Studio"
            class="lapis-3d w-full h-full object-cover object-center scale-[1.03] animasi-nafas"
            style="--depth: -18px; --pz: -18px;"
        >
        <div
            aria-hidden="true"
            class="absolute inset-0"
            style="background: linear-gradient(180deg, rgba(253,251,247,0.78) 0%, rgba(253,251,247,0.42) 48%, rgba(245,239,232,0.92) 100%);"
        ></div>
        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'cahaya-pagi', 'konteks' => 'panggung'])
    </div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 border border-[#C9BCB0]/65 rounded-2xl"></div>

    <div class="relative z-10 flex items-center justify-between text-[10px] font-medium uppercase tracking-[0.34em] text-[#7D6E68]">
        <span>SEOUL STUDIO EDITION</span>
        <span>{{ $tanggalTitik }}</span>
    </div>

    <div class="relative z-10 my-auto max-w-md space-y-4">
        <p class="text-[10.5px] font-semibold uppercase tracking-[0.38em] text-[#8A7870]">
            The Wedding Of
        </p>
        <h2 class="kr-serif text-5xl xl:text-6xl font-light tracking-[0.03em] leading-[1.06] text-[#2C2624]">
            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
            <span class="my-1 block italic font-light text-4xl text-[#B98B8B]">&amp;</span>
            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
        </h2>
        <div class="h-px w-16 bg-[#C9BCB0]" aria-hidden="true"></div>
        <p class="text-xs uppercase tracking-[0.26em] text-[#6B5D56]">
            {{ $tanggalLengkap }}
        </p>
    </div>

    <div class="relative z-10 flex items-center justify-between text-[10px] tracking-[0.22em] text-[#7D6E68]">
        <span>{{ $hashtagPasangan }}</span>
        <span class="uppercase">Korean Minimalist</span>
    </div>
</aside>
