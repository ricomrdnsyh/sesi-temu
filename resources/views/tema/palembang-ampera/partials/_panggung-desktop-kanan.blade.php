<aside data-panggung-desktop-kanan aria-label="Panel kanan Palembang Ampera"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-gradient-to-b from-[#4A0B15] via-[#60111F] to-[#32060D] text-[#FFF8E8]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 palembang-songket-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(244,220,148,0.18) 0%, rgba(102,18,32,0.52) 62%, rgba(34,5,10,0.90) 100%);"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] palembang-lis-tumpal"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] palembang-lis-tumpal-bawah"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-7 rounded-[2rem] border border-[#E8C56E]/55">
        <div class="absolute inset-2 rounded-[1.6rem] border border-[#D4A138]/32"></div>
    </div>

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#F4DC94]/85 bg-[#2A050B]/85 shadow-lg relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#E8C56E]/60"></span>
            <span class="palembang-serif text-2xl font-bold tracking-wider text-[#F8E3A0]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#FFFBF0] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="palembang-serif italic text-xs leading-relaxed text-[#F5E6C8]">
            &ldquo;Dengan penuh rasa syukur dan kebahagiaan, dua hati bersatu dalam ikatan janji suci menuju mahligai rumah tangga yang sakinah, mawaddah, warahmah.&rdquo;
        </p>

        <img src="{{ $asetPalembang['limas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-36 mx-auto opacity-92">
    </div>
</aside>
