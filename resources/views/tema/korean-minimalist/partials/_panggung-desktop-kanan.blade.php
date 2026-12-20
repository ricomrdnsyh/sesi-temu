<aside
    data-panggung-desktop="kanan"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative flex-col justify-between p-10 xl:p-14 bg-[#FDFBF7] text-[#2C2624]"
>
    <div aria-hidden="true" class="pointer-events-none absolute inset-6 border border-[#E5D9CE] rounded-2xl"></div>

    <div class="relative z-10 flex items-center justify-between text-[10px] uppercase tracking-[0.3em] text-[#8A7870]">
        <span>K &middot; H</span>
        <span>{{ $tahunKalender }}</span>
    </div>

    <div class="relative z-10 my-auto max-w-sm mx-auto text-center space-y-6">
        <div class="mx-auto w-24 h-24 rounded-full border border-[#DFD3C6] bg-white flex flex-col items-center justify-center shadow-xs">
            <span class="kr-serif text-2xl font-light tracking-[0.16em] text-[#2C2624]">
                {{ $undangan->inisialPria() }}<span class="italic text-[#C48F8F] mx-0.5">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        @if ($undangan->kutipan_ayat)
            <blockquote class="kr-serif italic text-xl leading-relaxed text-[#4A3F3B]">
                &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
            </blockquote>
        @endif

        <div class="inline-flex items-center gap-2.5 rounded-full border border-[#E2D7CC] bg-white px-4 py-1.5 text-[10px] uppercase tracking-[0.24em] text-[#6B5D56]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#D4A5A5]"></span>
            <span>{{ $tanggalLengkap }}</span>
        </div>
    </div>

    <div class="relative z-10 text-center text-[10px] uppercase tracking-[0.26em] text-[#9A8B83]">
        SesiTemu &middot; Modern Lookbook
    </div>
</aside>
