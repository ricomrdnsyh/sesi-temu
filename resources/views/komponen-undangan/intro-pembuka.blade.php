@if (! request()->boolean('embed') && empty($livePreviewState) && ! (empty($modeDemo) && (session()->has('sukses_ucapan') || $errors->hasAny(['nama_tamu', 'status_kehadiran', 'jumlah_tamu', 'ucapan_doa']))))
@php
    $slugIntro = $undangan->tema?->slug ?? 'classic-floral';
    $inisialPriaIntro = $undangan->inisialPria();
    $inisialWanitaIntro = $undangan->inisialWanita();
    $acaraIntro = $acaraPertama ?? $undangan->acaraTerdekat();
    $tanggalIntro = $tanggalTitik ?? ($acaraIntro?->tanggal_acara?->format('d . m . y') ?? now()->format('d . m . y'));

    $daftarGayaIntro = [
        'jawa-kedaton' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #392013 0%, #24130A 58%, #140904 100%)',
            'teks' => '#FFFBF4',
            'aksen' => '#E5C98B',
            'aksen_lembut' => 'rgba(229, 201, 139, 0.28)',
            'pendar' => 'rgba(229, 201, 139, 0.14)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'jawa-emerald' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #144134 0%, #0C2B22 58%, #061812 100%)',
            'teks' => '#FAF6EC',
            'aksen' => '#E5C987',
            'aksen_lembut' => 'rgba(212, 180, 106, 0.30)',
            'pendar' => 'rgba(212, 180, 106, 0.15)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'jawa-maroon' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #6D1D32 0%, #4A1120 58%, #22050D 100%)',
            'teks' => '#FCF7F1',
            'aksen' => '#E5C57B',
            'aksen_lembut' => 'rgba(229, 197, 123, 0.30)',
            'pendar' => 'rgba(229, 197, 123, 0.15)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'jawa-pusaka' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #28282E 0%, #161619 58%, #0B0B0D 100%)',
            'teks' => '#F5F3EC',
            'aksen' => '#D4AF37',
            'aksen_lembut' => 'rgba(212, 175, 55, 0.32)',
            'pendar' => 'rgba(212, 175, 55, 0.15)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'jawa-nila' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #334C6B 0%, #1F334C 58%, #132133 100%)',
            'teks' => '#F4F8FB',
            'aksen' => '#E4BFC5',
            'aksen_lembut' => 'rgba(184, 203, 224, 0.34)',
            'pendar' => 'rgba(217, 167, 174, 0.18)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'jawa-tentrem' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #32442B 0%, #212F1C 58%, #131C10 100%)',
            'teks' => '#FAF4E6',
            'aksen' => '#E3C698',
            'aksen_lembut' => 'rgba(223, 201, 166, 0.34)',
            'pendar' => 'rgba(139, 35, 48, 0.22)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'adat-betawi' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #A8481F 0%, #762D12 58%, #451808 100%)',
            'teks' => '#FCF8EE',
            'aksen' => '#F5D984',
            'aksen_lembut' => 'rgba(218, 166, 56, 0.34)',
            'pendar' => 'rgba(245, 217, 132, 0.16)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'sunda-kancana' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #5C1D1D 0%, #3E1212 58%, #220909 100%)',
            'teks' => '#FFFDF8',
            'aksen' => '#E7C87D',
            'aksen_lembut' => 'rgba(231, 200, 125, 0.28)',
            'pendar' => 'rgba(231, 200, 125, 0.14)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'bali-dewata' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #5E3253 0%, #3A1C33 58%, #1E0D1B 100%)',
            'teks' => '#FBF6FA',
            'aksen' => '#E8CE82',
            'aksen_lembut' => 'rgba(232, 206, 130, 0.34)',
            'pendar' => 'rgba(215, 178, 221, 0.16)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.9rem] sm:text-[2.15rem] font-semibold uppercase tracking-[0.10em]',
        ],
        'melayu-serumpun' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #802619 0%, #54160D 58%, #2B0905 100%)',
            'teks' => '#FCF8F0',
            'aksen' => '#F0CF7B',
            'aksen_lembut' => 'rgba(240, 207, 123, 0.36)',
            'pendar' => 'rgba(217, 167, 62, 0.18)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.06em]',
        ],
        'islami-syari' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #F9FCF9 0%, #EEF6F1 58%, #DFECE4 100%)',
            'teks' => '#0E3A36',
            'aksen' => '#B38E43',
            'aksen_lembut' => 'rgba(179, 142, 67, 0.30)',
            'pendar' => 'rgba(179, 142, 67, 0.12)',
            'eyebrow' => 'Walimatul Ursy',
            'bismillah' => true,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'islamic-heavenly' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #142744 0%, #0B172A 58%, #050C17 100%)',
            'teks' => '#F4F8FF',
            'aksen' => '#E5C474',
            'aksen_lembut' => 'rgba(229, 196, 116, 0.28)',
            'pendar' => 'rgba(229, 196, 116, 0.14)',
            'eyebrow' => 'Walimatul Ursy',
            'bismillah' => true,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'classic-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #748954 0%, #5B6F3E 58%, #42532B 100%)',
            'teks' => '#FBF9F5',
            'aksen' => '#F0C7D4',
            'aksen_lembut' => 'rgba(223, 204, 164, 0.40)',
            'pendar' => 'rgba(230, 187, 201, 0.22)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'enchanted-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #729584 0%, #527463 58%, #385848 100%)',
            'teks' => '#F6FBF8',
            'aksen' => '#F4B4CA',
            'aksen_lembut' => 'rgba(223, 204, 164, 0.40)',
            'pendar' => 'rgba(232, 158, 183, 0.22)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'rose-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #C46F8D 0%, #9E4B6A 58%, #77304C 100%)',
            'teks' => '#FFF7FA',
            'aksen' => '#FFD6E5',
            'aksen_lembut' => 'rgba(223, 204, 164, 0.42)',
            'pendar' => 'rgba(255, 205, 224, 0.24)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'azure-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #504782 0%, #352F5C 58%, #211C3B 100%)',
            'teks' => '#F8F6FB',
            'aksen' => '#CFC7E8',
            'aksen_lembut' => 'rgba(216, 209, 236, 0.36)',
            'pendar' => 'rgba(207, 199, 232, 0.18)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'sapphire-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #31567B 0%, #1E3752 58%, #112133 100%)',
            'teks' => '#F6F9FB',
            'aksen' => '#B7CFE2',
            'aksen_lembut' => 'rgba(214, 228, 239, 0.36)',
            'pendar' => 'rgba(183, 207, 226, 0.18)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'vintage-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #6E4E3B 0%, #4E372A 58%, #2E1F17 100%)',
            'teks' => '#FAF6F0',
            'aksen' => '#E5B48A',
            'aksen_lembut' => 'rgba(229, 180, 138, 0.36)',
            'pendar' => 'rgba(214, 148, 102, 0.18)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'golden-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #B87B0E 0%, #875705 58%, #573603 100%)',
            'teks' => '#FFFDF5',
            'aksen' => '#FFE27A',
            'aksen_lembut' => 'rgba(255, 226, 122, 0.42)',
            'pendar' => 'rgba(246, 201, 69, 0.24)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'ruby-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #69142A 0%, #4D0D1E 58%, #2B0610 100%)',
            'teks' => '#FFF8FA',
            'aksen' => '#F3DFB4',
            'aksen_lembut' => 'rgba(243, 223, 180, 0.38)',
            'pendar' => 'rgba(232, 168, 186, 0.22)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'blossom-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #FFFFFF 0%, #FAF5EE 58%, #EFE5DA 100%)',
            'teks' => '#4A3F38',
            'aksen' => '#C97A8F',
            'aksen_lembut' => 'rgba(196, 165, 109, 0.42)',
            'pendar' => 'rgba(246, 220, 228, 0.36)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'lavender-floral' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #FDFBFE 0%, #F8F0FA 58%, #EBE0F1 100%)',
            'teks' => '#3B2046',
            'aksen' => '#8A4E99',
            'aksen_lembut' => 'rgba(196, 165, 109, 0.42)',
            'pendar' => 'rgba(226, 198, 238, 0.38)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.04em]',
        ],
        'palembang-ampera' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #FDFBF6 0%, #FAF2E3 58%, #EDE0C8 100%)',
            'teks' => '#4A121C',
            'aksen' => '#C89B3C',
            'aksen_lembut' => 'rgba(200, 155, 60, 0.44)',
            'pendar' => 'rgba(235, 206, 138, 0.36)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.06em]',
        ],
        'dayak-borneo' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #2B221B 0%, #1D1713 58%, #110D0A 100%)',
            'teks' => '#FFFBF0',
            'aksen' => '#DFB85E',
            'aksen_lembut' => 'rgba(223, 184, 94, 0.36)',
            'pendar' => 'rgba(223, 184, 94, 0.16)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.06em]',
        ],
        'noir-elegance' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #191820 0%, #0D0D12 58%, #050507 100%)',
            'teks' => '#FAF3E0',
            'aksen' => '#D9B65A',
            'aksen_lembut' => 'rgba(217, 182, 90, 0.28)',
            'pendar' => 'rgba(217, 182, 90, 0.13)',
            'eyebrow' => 'The Grand Celebration',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'noir-font-judul font-serif text-[1.85rem] sm:text-[2.1rem] font-semibold uppercase tracking-[0.12em]',
        ],
        'ivory-elegance' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #FDFBF7 0%, #F4ECDE 58%, #E8DCC7 100%)',
            'teks' => '#3B2E25',
            'aksen' => '#9E7B4F',
            'aksen_lembut' => 'rgba(158, 123, 79, 0.28)',
            'pendar' => 'rgba(158, 123, 79, 0.11)',
            'eyebrow' => 'The Royal Wedding',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.05em]',
        ],
        'burgundy-elegance' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #571727 0%, #320C16 56%, #1A050A 100%)',
            'teks' => '#FBF6F0',
            'aksen' => '#E6C88C',
            'aksen_lembut' => 'rgba(230, 200, 140, 0.32)',
            'pendar' => 'rgba(230, 200, 140, 0.16)',
            'eyebrow' => 'The Velvet Gala',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'burgundy-font-judul font-serif text-[2rem] sm:text-[2.25rem] font-semibold tracking-[0.06em]',
        ],
        'midnight-elegance' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #1B3158 0%, #0D1B36 56%, #050B18 100%)',
            'teks' => '#F2F6FC',
            'aksen' => '#DCE6F5',
            'aksen_lembut' => 'rgba(197, 212, 234, 0.34)',
            'pendar' => 'rgba(220, 230, 245, 0.16)',
            'eyebrow' => 'The Starlight Gala',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'midnight-font-judul font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.06em]',
        ],
        'emerald-elegance' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #184A3C 0%, #0B2A22 56%, #051510 100%)',
            'teks' => '#F6F8F5',
            'aksen' => '#E5C98B',
            'aksen_lembut' => 'rgba(229, 201, 139, 0.34)',
            'pendar' => 'rgba(229, 201, 139, 0.16)',
            'eyebrow' => 'The Emerald Conservatory',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'emerald-font-judul font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.06em]',
        ],
        'pearl-elegance' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #FFFFFF 0%, #F2F5FA 58%, #E4EAF3 100%)',
            'teks' => '#1E2530',
            'aksen' => '#66758B',
            'aksen_lembut' => 'rgba(130, 145, 168, 0.34)',
            'pendar' => 'rgba(184, 196, 214, 0.24)',
            'eyebrow' => 'The Pearl Atelier',
            'bismillah' => false,
            'tajam' => false,
            'nama_class' => 'pearl-font-judul font-serif text-[1.95rem] sm:text-[2.2rem] font-semibold tracking-[0.08em]',
        ],
        'editorial-monokrom' => [
            'bg' => 'linear-gradient(180deg, #121215 0%, #09090B 100%)',
            'teks' => '#FAF9F6',
            'aksen' => '#D4D4D8',
            'aksen_lembut' => 'rgba(250, 249, 246, 0.20)',
            'pendar' => 'rgba(255, 255, 255, 0.06)',
            'eyebrow' => 'Editorial Invitation',
            'bismillah' => false,
            'tajam' => true,
            'nama_class' => 'ed-serif font-serif text-[1.9rem] sm:text-[2.15rem] font-normal uppercase tracking-[0.14em]',
        ],
        'korean-minimalist' => [
            'bg' => 'radial-gradient(circle at 50% 42%, #FFFFFF 0%, #FDFBF7 56%, #F3EBE2 100%)',
            'teks' => '#262220',
            'aksen' => '#C48F8F',
            'aksen_lembut' => 'rgba(216, 203, 191, 0.72)',
            'pendar' => 'rgba(212, 165, 165, 0.16)',
            'eyebrow' => 'The Wedding Of',
            'bismillah' => false,
            'tajam' => true,
            'nama_class' => 'kr-serif font-serif text-[2.05rem] sm:text-[2.3rem] font-light tracking-[0.04em]',
        ],
    ];

    $gayaIntro = $daftarGayaIntro[$slugIntro] ?? $daftarGayaIntro['classic-floral'];
    $lebarKolomIntro = $lebarKolomIntro ?? 'lg:w-[460px] xl:w-[490px]';
    $durasiIntroMs = 3100;
    $durasiKeluarMs = 1350;
@endphp

<div
    data-intro-pembuka="{{ $slugIntro }}"
    data-intro-keluar="fade-halus"
    data-intro-durasi="{{ $durasiIntroMs }}"
    data-intro-keluar-ms="{{ $durasiKeluarMs }}"
    role="presentation"
    aria-hidden="true"
    class="intro-pembuka-tirai fixed inset-0 mx-auto h-dvh w-full {{ $lebarKolomIntro }} z-[45] cursor-pointer select-none overflow-hidden {{ !empty($tampilBarDemo) ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh; --intro-aksen: {{ $gayaIntro['aksen'] }}; --intro-aksen-lembut: {{ $gayaIntro['aksen_lembut'] }}; color: {{ $gayaIntro['teks'] }};"
>
    <div
        class="intro-seragam-panggung relative w-full h-full flex flex-col items-center justify-center overflow-hidden"
        style="background: {{ $gayaIntro['bg'] }};"
    >
        <div
            class="intro-pendar pointer-events-none absolute inset-0"
            style="background: radial-gradient(circle at 50% 46%, {{ $gayaIntro['pendar'] }} 0%, transparent 62%);"
        ></div>

        <div
            class="intro-bingkai pointer-events-none absolute inset-5 {{ $gayaIntro['tajam'] ? 'rounded-none' : 'rounded-[1.5rem]' }} border"
            style="border-color: var(--intro-aksen-lembut);"
        ></div>

        <div class="intro-pusat relative z-20 px-8 text-center flex flex-col items-center justify-center max-w-[330px]">
            <div class="intro-tahap-1 flex flex-col items-center space-y-2">
                <div class="flex items-center justify-center gap-2.5" aria-hidden="true">
                    <span class="h-px w-8" style="background: linear-gradient(90deg, transparent, var(--intro-aksen));"></span>
                    <span class="h-1.5 w-1.5 rotate-45" style="background: var(--intro-aksen);"></span>
                    <span class="h-px w-8" style="background: linear-gradient(270deg, transparent, var(--intro-aksen));"></span>
                </div>

                @if ($gayaIntro['bismillah'])
                    <p class="text-base sm:text-lg pt-0.5" style="font-family: 'Amiri', serif; color: var(--intro-aksen);">
                        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                    </p>
                @endif

                <p class="text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.38em]" style="color: var(--intro-aksen);">
                    {{ $gayaIntro['eyebrow'] }}
                </p>
            </div>

            <div class="intro-tahap-2 my-6 flex items-center justify-center">
                <div
                    class="relative h-24 w-24 {{ $gayaIntro['tajam'] ? 'rounded-none' : 'rounded-full' }} border flex items-center justify-center"
                    style="border-color: var(--intro-aksen-lembut);"
                >
                    <span
                        aria-hidden="true"
                        class="absolute inset-2 {{ $gayaIntro['tajam'] ? 'rounded-none' : 'rounded-full' }} border opacity-45"
                        style="border-color: var(--intro-aksen);"
                    ></span>
                    <div class="relative z-10 flex items-baseline gap-1.5 font-serif text-[2rem] font-semibold tracking-wider leading-none">
                        <span>{{ $inisialPriaIntro }}</span>
                        <span class="font-kaligrafi text-[1.65rem] font-normal" style="color: var(--intro-aksen);">&amp;</span>
                        <span>{{ $inisialWanitaIntro }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-2.5">
                <p class="{{ $gayaIntro['nama_class'] }} leading-tight flex flex-wrap items-baseline justify-center gap-x-1.5">
                    <span class="intro-nama-pria inline-block">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="intro-nama-amp inline-block font-kaligrafi normal-case font-normal" style="color: var(--intro-aksen);">&amp;</span>
                    <span class="intro-nama-wanita inline-block">{{ $undangan->nama_panggilan_wanita }}</span>
                </p>

                <div
                    class="intro-garis mx-auto h-px w-24"
                    style="background: linear-gradient(90deg, transparent, var(--intro-aksen), transparent);"
                ></div>

                <p class="intro-tanggal text-[10px] font-medium uppercase tracking-[0.34em]">
                    <span class="opacity-78">{{ $tanggalIntro }}</span>
                </p>
            </div>
        </div>

        <span class="intro-petunjuk pointer-events-none absolute bottom-7 z-20 text-[9px] uppercase tracking-[0.28em]">
            <span class="opacity-45">Ketuk untuk melewati</span>
        </span>
    </div>
</div>

<script>
    (function () {
        const el = document.querySelector('[data-intro-pembuka]');
        if (!el) return;

        const kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (kurangiGerak) {
            el.style.display = 'none';
            return;
        }

        const durasiOtomatis = Number.parseInt(el.dataset.introDurasi || '3100', 10) || 3100;
        const durasiKeluar = Number.parseInt(el.dataset.introKeluarMs || '1350', 10) || 1350;
        const dalamIframe = window.self !== window.top;

        let sudahMulai = false;
        let selesai = false;
        let timerOtomatis = null;
        let timerMulaiFallback = null;

        function tutupIntro() {
            if (selesai) return;
            selesai = true;
            if (timerOtomatis) {
                window.clearTimeout(timerOtomatis);
                timerOtomatis = null;
            }
            if (timerMulaiFallback) {
                window.clearTimeout(timerMulaiFallback);
                timerMulaiFallback = null;
            }
            el.classList.add('intro-keluar');
            window.setTimeout(() => {
                el.classList.add('intro-selesai');
                el.style.display = 'none';
            }, durasiKeluar);
        }

        function mulaiIntro() {
            if (sudahMulai || selesai) return;
            sudahMulai = true;
            if (timerMulaiFallback) {
                window.clearTimeout(timerMulaiFallback);
                timerMulaiFallback = null;
            }
            window.requestAnimationFrame(() => {
                window.requestAnimationFrame(() => {
                    if (selesai) return;
                    el.classList.add('intro-mulai');
                    timerOtomatis = window.setTimeout(tutupIntro, durasiOtomatis);
                });
            });
        }

        el.addEventListener('click', tutupIntro, { once: true });

        if (dalamIframe) {
            const jadwalkanSetelahLoad = () => window.setTimeout(mulaiIntro, 260);
            if (document.readyState === 'complete') {
                jadwalkanSetelahLoad();
            } else {
                window.addEventListener('load', jadwalkanSetelahLoad, { once: true });
            }
            timerMulaiFallback = window.setTimeout(mulaiIntro, 1400);
        } else {
            const jalankanLangsung = () => mulaiIntro();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(jalankanLangsung).catch(jalankanLangsung);
                timerMulaiFallback = window.setTimeout(jalankanLangsung, 320);
            } else if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', jalankanLangsung, { once: true });
                timerMulaiFallback = window.setTimeout(jalankanLangsung, 320);
            } else {
                jalankanLangsung();
            }
        }
    })();
</script>
@endif
