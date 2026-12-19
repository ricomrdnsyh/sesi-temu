<aside data-panggung-desktop class="hidden lg:flex lg:flex-1 relative min-h-screen overflow-hidden bg-[#EEF2F7] border-r border-[#C7D0DC]/80">
    <div class="sticky top-0 h-screen w-full flex flex-col justify-between p-12 xl:p-16 text-[#1E2530] overflow-hidden {{ $tampilBarDemo ? 'pt-24' : '' }}"
        style="background: radial-gradient(ellipse 90% 80% at 45% 40%, #FFFFFF 0%, #F3F6FA 58%, #E3EAF3 100%);">
        @if (!empty($urlFotoLatarCustom))
            <img src="{{ $urlFotoLatarCustom }}" alt="Pearl Marble" class="w-full h-full object-cover object-center scale-105 opacity-22 animasi-nafas absolute inset-0">
        @endif
        <div aria-hidden="true" class="pearl-aurora-1 absolute top-[18%] left-[12%] w-72 h-72 rounded-full blur-3xl"
            style="background: radial-gradient(circle, rgba(255,255,255,0.9) 0%, rgba(199,211,227,0.34) 55%, transparent 74%);"></div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'mutiara-cahaya', 'konteks' => 'desktop'])

        <div class="relative z-10 flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#1E2530] border border-[#C7D0DC] shadow-sm">
                <img src="{{ $asetPearl['crest'] }}" alt="" class="w-8 h-8 object-contain opacity-95">
            </span>
            <span class="text-xs font-semibold uppercase tracking-[0.34em] text-[#556173]">The Wedding of</span>
        </div>

        <div class="relative z-10 max-w-md space-y-5">
            <h1 class="pearl-font-judul text-5xl xl:text-6xl font-normal tracking-wide leading-[1.06] text-[#1E2530]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="font-kaligrafi text-5xl font-normal text-[#66758B] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h1>
            <p class="text-sm font-semibold uppercase tracking-[0.26em] text-[#3F4A5C]">
                {{ $tanggalLengkap }}
            </p>
            @if ($undangan->kutipan_ayat)
                <p class="text-xs italic text-[#3F4A5C]/85 leading-relaxed border-l-2 border-[#8D99AB] pl-4">
                    &ldquo;{{ \Illuminate\Support\Str::limit($undangan->kutipan_ayat, 150) }}&rdquo;
                </p>
            @endif
        </div>

        <div class="relative z-10 flex items-center justify-between text-[11px] text-[#556173]">
            <span>{{ $hashtagPasangan }}</span>
            <span>SesiTemu &bull; Pearl Elegance</span>
        </div>
    </div>
</aside>
