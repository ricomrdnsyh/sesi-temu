<aside data-panggung-desktop aria-label="Tampilan sampul Palembang Ampera"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-gradient-to-b from-[#4A0B15] via-[#60111F] to-[#32060D] text-[#FFF8E8]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 palembang-songket-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(244,220,148,0.18) 0%, rgba(102,18,32,0.52) 62%, rgba(34,5,10,0.90) 100%);"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] palembang-lis-tumpal"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] palembang-lis-tumpal-bawah"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-7 rounded-[2rem] border border-[#E8C56E]/55">
        <div class="absolute inset-2 rounded-[1.6rem] border border-[#D4A138]/32"></div>
    </div>

    <img src="{{ $asetPalembang['limas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-10 left-10 w-28 opacity-85 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-48 mx-auto opacity-96 drop-shadow-[0_4px_14px_rgba(20,3,6,0.75)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#F4DC94]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="palembang-serif text-4xl xl:text-[3rem] font-semibold tracking-[0.04em] text-[#FFFBF0] leading-tight drop-shadow-[0_4px_16px_rgba(20,3,6,0.8)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="font-kaligrafi font-normal text-4xl text-[#F4DC94] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#F4DC94]/85"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#F5E6C8]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#F4DC94]/85"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#F4DC94]">{{ $hashtagPasangan }}</p>
    </div>
</aside>
