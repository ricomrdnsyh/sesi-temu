<aside data-panggung-desktop aria-label="Tampilan sampul Ruby Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#4D0D1E] text-[#FFF8FA]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 mix-blend-luminosity scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(245,198,212,0.22) 0%, rgba(92,17,36,0.84) 62%, rgba(43,6,16,0.96) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 ruby-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#F3DFB4]/40">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FFF8FA]/14"></div>
    </div>

    <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 left-4 w-32 opacity-62">
    <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 right-4 w-32 -scale-x-100 -scale-y-100 opacity-54">
    <img src="{{ $asetRuby['bungaAksen'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-20 right-14 w-16 opacity-88 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetRuby['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-46 mx-auto opacity-95 drop-shadow-[0_8px_18px_rgba(24,3,9,0.65)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#F3DFB4]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="font-kaligrafi text-5xl xl:text-[3.5rem] text-white leading-tight drop-shadow-[0_4px_16px_rgba(24,3,9,0.72)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="ruby-serif italic text-3xl text-[#F3DFB4] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#F3DFB4]/85"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#FCE6EE]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#F3DFB4]/85"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#F3DFB4]/95">{{ $hashtagPasangan }}</p>
    </div>
</aside>
