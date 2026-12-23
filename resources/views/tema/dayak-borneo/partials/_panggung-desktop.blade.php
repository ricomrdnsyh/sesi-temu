<aside data-panggung-desktop aria-label="Tampilan sampul Dayak Borneo"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#14100D] text-[#FBF5E8]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 dayak-manik-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(223,184,94,0.16) 0%, rgba(32,74,56,0.22) 55%, rgba(16,12,8,0.90) 100%);"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] dayak-lis-kalalawit"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] dayak-lis-kalalawit-bawah"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-7 rounded-[2rem] border border-[#DFB85E]/55">
        <div class="absolute inset-2 rounded-[1.6rem] border border-[#C69738]/32"></div>
    </div>

    <img src="{{ $asetDayak['betang'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-10 left-10 w-32 opacity-85 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-48 mx-auto opacity-96 drop-shadow-[0_4px_14px_rgba(8,6,4,0.8)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#F3DC96]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="dayak-serif text-4xl xl:text-[3rem] font-semibold tracking-[0.04em] text-[#FFFBF0] leading-tight drop-shadow-[0_4px_16px_rgba(8,6,4,0.85)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="font-kaligrafi font-normal text-4xl text-[#F3DC96] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#F3DC96]/85"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#E8D9BE]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#F3DC96]/85"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#F3DC96]">{{ $hashtagPasangan }}</p>
    </div>
</aside>
