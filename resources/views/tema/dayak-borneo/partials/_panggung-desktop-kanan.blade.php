<aside data-panggung-desktop-kanan aria-label="Panel kanan Dayak Borneo"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#14100D] text-[#FBF5E8]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 dayak-manik-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(223,184,94,0.16) 0%, rgba(32,74,56,0.22) 55%, rgba(16,12,8,0.90) 100%);"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] dayak-lis-kalalawit"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] dayak-lis-kalalawit-bawah"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-7 rounded-[2rem] border border-[#DFB85E]/55">
        <div class="absolute inset-2 rounded-[1.6rem] border border-[#C69738]/32"></div>
    </div>

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#F3DC96]/85 bg-[#140F0C]/88 shadow-lg relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#DFB85E]/60"></span>
            <span class="dayak-serif text-2xl font-bold tracking-wider text-[#F5DE98]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#FFFBF0] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="dayak-serif italic text-xs leading-relaxed text-[#E8D9BE]">
            &ldquo;Dengan penuh rasa syukur dan kebahagiaan, dua hati bersatu dalam ikatan janji suci menuju mahligai rumah tangga yang damai dan penuh berkah.&rdquo;
        </p>

        <img src="{{ $asetDayak['betang'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-40 mx-auto opacity-92">
    </div>
</aside>
