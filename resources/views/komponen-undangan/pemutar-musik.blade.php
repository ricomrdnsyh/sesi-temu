@if ($undangan->musik_latar)
    @php
        $slugTemaAudio = $undangan->tema?->slug ?? '';
        $adalahEleganAudio = in_array($slugTemaAudio, ['noir-elegance', 'ivory-elegance', 'burgundy-elegance', 'midnight-elegance', 'emerald-elegance', 'pearl-elegance'], true);
        $posisiTombolMusik = $adalahEleganAudio
            ? 'bottom-[4.65rem] right-3.5 sm:right-5 w-10 h-10 sm:w-11 sm:h-11'
            : 'bottom-5 right-5 w-11 h-11 sm:w-12 sm:h-12';
        $srcAudio = str_starts_with($undangan->musik_latar, 'http')
            ? $undangan->musik_latar
            : asset($undangan->musik_latar);

        $kelasTombolMusik = match ($slugTemaAudio) {
            'editorial-monokrom' => 'rounded-none border border-white/80 bg-[#111114]/95 text-white shadow-[4px_4px_0_0_rgba(255,255,255,0.2)]',
            'jawa-kedaton', 'adat-jawa' => 'rounded-full border-2 border-[#D7BB83] bg-[#2B180F]/92 text-[#F3E5AB] shadow-lg',
            'jawa-emerald' => 'rounded-full border-2 border-[#D4B46A] bg-[#0C2B22]/92 text-[#F2E2B2] shadow-lg',
            'jawa-maroon' => 'rounded-full border-2 border-[#E5C57B] bg-[#4A1120]/92 text-[#F6E6B8] shadow-lg',
            'jawa-pusaka' => 'rounded-full border-2 border-[#D4AF37] bg-[#141416]/92 text-[#F6E9BC] shadow-lg',
            'jawa-nila' => 'rounded-full border-2 border-[#D9A7AE] bg-[#1D2F47]/92 text-[#F4F8FB] shadow-lg',
            'jawa-tentrem' => 'rounded-full border-2 border-[#E6CDA2] bg-[#7A1D26]/92 text-[#FAF4E6] shadow-lg',
            'adat-betawi' => 'rounded-full border-2 border-[#DAA638] bg-[#762D12]/92 text-[#F5D984] shadow-lg',
            'sunda-kancana', 'sunda-heritage' => 'rounded-full border-2 border-[#E7C87D] bg-[#3B1414]/92 text-[#F3E5AB] shadow-lg',
            'bali-dewata' => 'rounded-full border-2 border-[#E8CE82] bg-[#3A1C33]/92 text-[#F0DA96] shadow-lg',
            'melayu-serumpun' => 'rounded-full border-2 border-[#F0CF7B] bg-[#54160D]/92 text-[#F5DC93] shadow-lg',
            'islami-syari' => 'rounded-full border-2 border-[#C5A059] bg-[#0A2B28]/92 text-[#F3E5AB] shadow-lg',
            'islamic-heavenly' => 'rounded-full border-2 border-[#D9B664] bg-[#091322]/92 text-[#F3E5AB] shadow-lg',
            'classic-floral' => 'rounded-full border-2 border-[#D6BF89] bg-[#5B6F3E]/94 text-[#FAF8F4] shadow-lg',
            'enchanted-floral' => 'rounded-full border-2 border-[#DFCCA4] bg-[#537564]/94 text-[#F6FBF8] shadow-lg',
            'rose-floral' => 'rounded-full border-2 border-[#DFCCA4] bg-[#9E4B6A]/94 text-[#FFF7FA] shadow-lg',
            'azure-floral' => 'rounded-full border-2 border-[#D8D1EC] bg-[#373160]/92 text-[#F8F6FB] shadow-lg',
            'sapphire-floral' => 'rounded-full border-2 border-[#D6E4EF] bg-[#1E3752]/92 text-[#F6F9FB] shadow-lg',
            'vintage-floral' => 'rounded-full border-2 border-[#E5B48A] bg-[#4E372A]/92 text-[#FAF6F0] shadow-lg',
            'golden-floral' => 'rounded-full border-2 border-[#CFA84C] bg-[#FFFDF6]/95 text-[#5C4312] shadow-lg',
            'ruby-floral' => 'rounded-full border-2 border-[#F3DFB4] bg-[#5C1124]/94 text-[#FFF8FA] shadow-lg',
            'blossom-floral' => 'rounded-full border-2 border-[#D2B887] bg-[#FFFDFB]/95 text-[#5C4940] shadow-lg',
            'lavender-floral' => 'rounded-full border-2 border-[#D2B887] bg-[#FDFBFE]/95 text-[#4E2A5C] shadow-lg',
            'palembang-ampera' => 'rounded-full border-2 border-[#E8C56E] bg-[#4A0B15]/94 text-[#F8E3A0] shadow-lg',
            'dayak-borneo' => 'rounded-full border-2 border-[#DFB85E] bg-[#1D1713]/94 text-[#F5DE98] shadow-lg',
            'ivory-elegance' => 'rounded-full border-2 border-[#E5C99B] bg-[#3B2E25]/92 text-[#FAF6EE] shadow-lg',
            'burgundy-elegance' => 'rounded-full border-2 border-[#E6C88C] bg-[#3B0F1A]/94 text-[#F5E6C4] shadow-lg',
            'midnight-elegance' => 'rounded-full border-2 border-[#C5D4EA] bg-[#0F1E3A]/94 text-[#F2F6FC] shadow-lg',
            'emerald-elegance' => 'rounded-full border-2 border-[#E5C98B] bg-[#0B2A22]/94 text-[#F4E4BC] shadow-lg',
            'pearl-elegance' => 'rounded-full border-2 border-[#C7D0DC] bg-[#1E2530]/94 text-[#F7F9FC] shadow-lg',
            'korean-minimalist' => 'rounded-full border border-[#D8CBBF] bg-[#FDFBF7]/94 text-[#262220] shadow-md',
            default => 'rounded-full border-2 border-[#D4AF37] bg-[#141418]/92 text-[#F3E5AB] shadow-lg',
        };
    @endphp

    <audio
        x-ref="pemutarAudio"
        loop
        preload="metadata"
        src="{{ $srcAudio }}"
        @play="musikBerputar = true"
        @pause="musikBerputar = false"
    ></audio>

    <button
        type="button"
        @click="toggleMusik()"
        :title="musikBerputar ? 'Jeda musik latar' : 'Putar musik latar'"
        aria-label="Putar atau jeda musik latar"
        x-show="undanganTerbuka"
        x-cloak
        x-transition
        class="fixed z-40 flex items-center justify-center backdrop-blur-md cursor-pointer transition active:scale-95 {{ $posisiTombolMusik }} {{ $kelasTombolMusik }}"
        :class="musikBerputar ? '{{ $slugTemaAudio === 'editorial-monokrom' ? '' : 'animasi-putar-kaset' }}' : '{{ $slugTemaAudio === 'editorial-monokrom' ? 'opacity-75' : 'animasi-putar-kaset animasi-putar-jeda opacity-80' }}'"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-2v13M9 19a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Zm12-2a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z" />
            <line x-show="!musikBerputar" x-cloak x1="4" y1="4" x2="20" y2="20" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
        </svg>
    </button>
@endif
