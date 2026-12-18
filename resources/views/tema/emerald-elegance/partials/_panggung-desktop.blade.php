<aside data-panggung-desktop class="hidden lg:flex lg:flex-1 relative min-h-screen overflow-hidden bg-[#071D17] border-r border-[#E5C98B]/30">
    <div class="sticky top-0 h-screen w-full flex flex-col justify-between p-12 xl:p-16 text-[#F6F8F5] {{ $tampilBarDemo ? 'pt-24' : '' }}">
        <img src="{{ $urlFotoLatar }}" alt="Emerald Conservatory Ballroom" class="w-full h-full object-cover object-center scale-105 opacity-36 animasi-nafas absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-[#071D17]/94 via-[#103429]/68 to-[#051510]/96"></div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'desktop'])

        <div class="relative z-10 flex items-center gap-3">
            <img src="{{ $asetEmerald['crest'] }}" alt="" class="w-9 h-9 object-contain opacity-95">
            <span class="text-xs font-semibold uppercase tracking-[0.34em] text-[#E5C98B]">The Wedding of</span>
        </div>

        <div class="relative z-10 max-w-md space-y-5">
            <h1 class="emerald-font-judul text-5xl xl:text-6xl font-bold tracking-wide leading-[1.06] text-white drop-shadow">
                {{ $undangan->nama_panggilan_pria }}
                <span class="font-kaligrafi text-5xl font-normal text-[#E5C98B] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h1>
            <p class="text-sm font-medium uppercase tracking-[0.26em] text-[#F4E4BC]">
                {{ $tanggalLengkap }}
            </p>
            @if ($undangan->kutipan_ayat)
                <p class="text-xs italic text-[#E7F0EB]/80 leading-relaxed border-l-2 border-[#E5C98B]/70 pl-4">
                    &ldquo;{{ \Illuminate\Support\Str::limit($undangan->kutipan_ayat, 150) }}&rdquo;
                </p>
            @endif
        </div>

        <div class="relative z-10 flex items-center justify-between text-[11px] text-[#E7F0EB]/75">
            <span>{{ $hashtagPasangan }}</span>
            <span>SesiTemu &bull; Emerald Elegance</span>
        </div>
    </div>
</aside>
