@php
    $gayaFont = $undangan->resolusiGayaFont();
    $tanpaFoto = $undangan->modeTanpaFoto();
    $slugTemaSelect = $undangan->tema?->slug ?? 'classic-floral';
    $daftarPaletSelectTema = [
        'islami-syari' => [
            'bg' => '#F7FBF8',
            'bg_open' => '#FFFFFF',
            'text' => '#0E3A36',
            'border' => 'rgba(197, 160, 89, 0.55)',
            'border_hover' => 'rgba(197, 160, 89, 0.9)',
            'focus_border' => '#0E3A36',
            'focus_ring' => 'rgba(14, 58, 54, 0.16)',
            'arrow' => 'rgba(14, 58, 54, 0.68)',
            'arrow_open' => '#C5A059',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #0E3A36 0%, #092623 100%)',
            'dropdown_border' => 'rgba(197, 160, 89, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(7, 30, 28, 0.58)',
            'search_bg' => '#08221F',
            'option_text' => '#F7FBF8',
            'option_hover_bg' => 'rgba(230, 209, 156, 0.18)',
            'option_hover_text' => '#F3E5AB',
            'option_selected_bg' => '#C5A059',
            'option_selected_text' => '#08221F',
        ],
        'sunda-kancana' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#FFFDF9',
            'text' => '#4A2020',
            'border' => 'rgba(197, 155, 67, 0.6)',
            'border_hover' => 'rgba(197, 155, 67, 0.92)',
            'focus_border' => '#5A1E1E',
            'focus_ring' => 'rgba(90, 30, 30, 0.16)',
            'arrow' => 'rgba(90, 30, 30, 0.68)',
            'arrow_open' => '#C59B43',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #4A1717 0%, #2B0E0E 100%)',
            'dropdown_border' => 'rgba(197, 155, 67, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(35, 11, 11, 0.62)',
            'search_bg' => '#3B1414',
            'option_text' => '#FAF4E8',
            'option_hover_bg' => 'rgba(231, 200, 125, 0.18)',
            'option_hover_text' => '#F3E5AB',
            'option_selected_bg' => '#C59B43',
            'option_selected_text' => '#3B1414',
        ],
        'bali-dewata' => [
            'bg' => '#FFFDFC',
            'bg_open' => '#FBF5FA',
            'text' => '#3A1C33',
            'border' => 'rgba(201, 160, 67, 0.58)',
            'border_hover' => 'rgba(201, 160, 67, 0.92)',
            'focus_border' => '#5C3450',
            'focus_ring' => 'rgba(92, 52, 80, 0.16)',
            'arrow' => 'rgba(58, 28, 51, 0.68)',
            'arrow_open' => '#C9A043',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #44223B 0%, #241020 100%)',
            'dropdown_border' => 'rgba(232, 206, 130, 0.58)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(30, 13, 27, 0.66)',
            'search_bg' => '#33172D',
            'option_text' => '#FBF6FA',
            'option_hover_bg' => 'rgba(232, 206, 130, 0.18)',
            'option_hover_text' => '#F0DA96',
            'option_selected_bg' => '#C9A043',
            'option_selected_text' => '#241020',
        ],
        'melayu-serumpun' => [
            'bg' => '#FFFDF9',
            'bg_open' => '#FCF8F0',
            'text' => '#54160D',
            'border' => 'rgba(212, 162, 62, 0.58)',
            'border_hover' => 'rgba(212, 162, 62, 0.92)',
            'focus_border' => '#6E1F14',
            'focus_ring' => 'rgba(110, 31, 20, 0.16)',
            'arrow' => 'rgba(84, 22, 13, 0.68)',
            'arrow_open' => '#D4A23E',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #6E1F14 0%, #3E0F09 100%)',
            'dropdown_border' => 'rgba(240, 207, 123, 0.58)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(43, 9, 5, 0.66)',
            'search_bg' => '#54160D',
            'option_text' => '#FCF8F0',
            'option_hover_bg' => 'rgba(240, 207, 123, 0.18)',
            'option_hover_text' => '#F5DC93',
            'option_selected_bg' => '#D4A23E',
            'option_selected_text' => '#380D07',
        ],
        'jawa-kedaton' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#FFFCF7',
            'text' => '#2B180F',
            'border' => 'rgba(71, 42, 28, 0.28)',
            'border_hover' => 'rgba(215, 187, 131, 0.85)',
            'focus_border' => '#472A1C',
            'focus_ring' => 'rgba(71, 42, 28, 0.16)',
            'arrow' => 'rgba(71, 42, 28, 0.68)',
            'arrow_open' => '#B68F40',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #472A1C 0%, #2C180F 100%)',
            'dropdown_border' => 'rgba(215, 187, 131, 0.5)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(32, 16, 8, 0.6)',
            'search_bg' => '#3A2116',
            'option_text' => '#FFFAF5',
            'option_hover_bg' => 'rgba(215, 187, 131, 0.18)',
            'option_hover_text' => '#F3E5AB',
            'option_selected_bg' => '#D7BB83',
            'option_selected_text' => '#2B180F',
        ],
        'jawa-emerald' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#FAF6EC',
            'text' => '#0C2B22',
            'border' => 'rgba(12, 43, 34, 0.26)',
            'border_hover' => 'rgba(212, 180, 106, 0.88)',
            'focus_border' => '#0C2B22',
            'focus_ring' => 'rgba(12, 43, 34, 0.16)',
            'arrow' => 'rgba(12, 43, 34, 0.68)',
            'arrow_open' => '#B89242',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #0C2B22 0%, #071D17 100%)',
            'dropdown_border' => 'rgba(212, 180, 106, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(5, 18, 14, 0.64)',
            'search_bg' => '#0A251D',
            'option_text' => '#FAF6EC',
            'option_hover_bg' => 'rgba(212, 180, 106, 0.18)',
            'option_hover_text' => '#F2E2B2',
            'option_selected_bg' => '#D4B46A',
            'option_selected_text' => '#09211A',
        ],
        'jawa-maroon' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#FCF7F1',
            'text' => '#4A1120',
            'border' => 'rgba(74, 17, 32, 0.24)',
            'border_hover' => 'rgba(207, 166, 84, 0.88)',
            'focus_border' => '#4A1120',
            'focus_ring' => 'rgba(74, 17, 32, 0.16)',
            'arrow' => 'rgba(74, 17, 32, 0.68)',
            'arrow_open' => '#8C6323',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #4A1120 0%, #260710 100%)',
            'dropdown_border' => 'rgba(229, 197, 123, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(34, 6, 13, 0.64)',
            'search_bg' => '#380C18',
            'option_text' => '#FCF7F1',
            'option_hover_bg' => 'rgba(229, 197, 123, 0.18)',
            'option_hover_text' => '#F6E6B8',
            'option_selected_bg' => '#E5C57B',
            'option_selected_text' => '#2A0812',
        ],
        'jawa-pusaka' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#F8F7F4',
            'text' => '#18181B',
            'border' => 'rgba(24, 24, 27, 0.24)',
            'border_hover' => 'rgba(212, 175, 55, 0.88)',
            'focus_border' => '#18181B',
            'focus_ring' => 'rgba(24, 24, 27, 0.16)',
            'arrow' => 'rgba(24, 24, 27, 0.68)',
            'arrow_open' => '#8E6F24',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #1E1E24 0%, #111113 100%)',
            'dropdown_border' => 'rgba(212, 175, 55, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(0, 0, 0, 0.68)',
            'search_bg' => '#18181B',
            'option_text' => '#F5F3EC',
            'option_hover_bg' => 'rgba(212, 175, 55, 0.18)',
            'option_hover_text' => '#F6E9BC',
            'option_selected_bg' => '#D4AF37',
            'option_selected_text' => '#141416',
        ],
        'jawa-nila' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#F6F9FC',
            'text' => '#1D2F47',
            'border' => 'rgba(29, 47, 71, 0.22)',
            'border_hover' => 'rgba(141, 162, 188, 0.88)',
            'focus_border' => '#2A415E',
            'focus_ring' => 'rgba(42, 65, 94, 0.16)',
            'arrow' => 'rgba(29, 47, 71, 0.68)',
            'arrow_open' => '#B36B78',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #273E5A 0%, #152438 100%)',
            'dropdown_border' => 'rgba(217, 167, 174, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(19, 33, 51, 0.56)',
            'search_bg' => '#1D2F47',
            'option_text' => '#F4F8FB',
            'option_hover_bg' => 'rgba(217, 167, 174, 0.18)',
            'option_hover_text' => '#F6F9FC',
            'option_selected_bg' => '#D9A7AE',
            'option_selected_text' => '#1D2F47',
        ],
        'jawa-tentrem' => [
            'bg' => '#FFFDF8',
            'bg_open' => '#FAF4E6',
            'text' => '#24321F',
            'border' => 'rgba(140, 117, 88, 0.45)',
            'border_hover' => 'rgba(122, 29, 38, 0.78)',
            'focus_border' => '#7A1D26',
            'focus_ring' => 'rgba(122, 29, 38, 0.15)',
            'arrow' => 'rgba(36, 50, 31, 0.68)',
            'arrow_open' => '#7A1D26',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #2B3B25 0%, #172214 100%)',
            'dropdown_border' => 'rgba(223, 201, 166, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(16, 24, 14, 0.60)',
            'search_bg' => '#1F2C1B',
            'option_text' => '#FAF4E6',
            'option_hover_bg' => 'rgba(223, 201, 166, 0.18)',
            'option_hover_text' => '#FFFDF8',
            'option_selected_bg' => '#7A1D26',
            'option_selected_text' => '#FAF4E6',
        ],
        'adat-betawi' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#F8FAF5',
            'text' => '#134E3A',
            'border' => 'rgba(19, 78, 58, 0.24)',
            'border_hover' => 'rgba(212, 161, 62, 0.88)',
            'focus_border' => '#134E3A',
            'focus_ring' => 'rgba(19, 78, 58, 0.16)',
            'arrow' => 'rgba(19, 78, 58, 0.68)',
            'arrow_open' => '#B55828',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #134E3A 0%, #0B3023 100%)',
            'dropdown_border' => 'rgba(212, 161, 62, 0.60)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(6, 24, 18, 0.64)',
            'search_bg' => '#0F3829',
            'option_text' => '#F8FAF5',
            'option_hover_bg' => 'rgba(212, 161, 62, 0.18)',
            'option_hover_text' => '#F4DB92',
            'option_selected_bg' => '#D4A13E',
            'option_selected_text' => '#0B3023',
        ],
        'islamic-heavenly' => [
            'bg' => '#091322',
            'bg_open' => '#0C1A2F',
            'text' => '#E6EEF8',
            'border' => 'rgba(217, 182, 100, 0.45)',
            'border_hover' => 'rgba(217, 182, 100, 0.82)',
            'focus_border' => '#D9B664',
            'focus_ring' => 'rgba(217, 182, 100, 0.22)',
            'arrow' => 'rgba(243, 229, 171, 0.78)',
            'arrow_open' => '#F3E5AB',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #0E1D33 0%, #060E1A 100%)',
            'dropdown_border' => 'rgba(217, 182, 100, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(4, 10, 19, 0.72)',
            'search_bg' => '#07101E',
            'option_text' => '#E6EEF8',
            'option_hover_bg' => 'rgba(217, 182, 100, 0.18)',
            'option_hover_text' => '#F3E5AB',
            'option_selected_bg' => '#D9B664',
            'option_selected_text' => '#091322',
        ],
        'noir-elegance' => [
            'bg' => '#0B0B0F',
            'bg_open' => '#121218',
            'text' => '#F5EFE6',
            'border' => 'rgba(212, 175, 55, 0.45)',
            'border_hover' => 'rgba(212, 175, 55, 0.82)',
            'focus_border' => '#D4AF37',
            'focus_ring' => 'rgba(212, 175, 55, 0.22)',
            'arrow' => 'rgba(243, 229, 171, 0.78)',
            'arrow_open' => '#F3E5AB',
            'radius' => '0.5rem',
            'option_radius' => '0.375rem',
            'dropdown_bg' => 'linear-gradient(180deg, #16161C 0%, #09090D 100%)',
            'dropdown_border' => 'rgba(212, 175, 55, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(0, 0, 0, 0.78)',
            'search_bg' => '#0B0B0F',
            'option_text' => '#F5EFE6',
            'option_hover_bg' => 'rgba(212, 175, 55, 0.18)',
            'option_hover_text' => '#F3E5AB',
            'option_selected_bg' => '#D4AF37',
            'option_selected_text' => '#07070A',
        ],
        'ivory-elegance' => [
            'bg' => '#FBF8F3',
            'bg_open' => '#FFFFFF',
            'text' => '#3B2E25',
            'border' => 'rgba(158, 123, 79, 0.48)',
            'border_hover' => 'rgba(158, 123, 79, 0.85)',
            'focus_border' => '#7B603F',
            'focus_ring' => 'rgba(158, 123, 79, 0.2)',
            'arrow' => 'rgba(59, 46, 37, 0.65)',
            'arrow_open' => '#9E7B4F',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #3B2E25 0%, #231B15 100%)',
            'dropdown_border' => 'rgba(229, 201, 155, 0.5)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(35, 27, 21, 0.56)',
            'search_bg' => '#2F241D',
            'option_text' => '#FAF6EE',
            'option_hover_bg' => 'rgba(229, 201, 155, 0.18)',
            'option_hover_text' => '#E5C99B',
            'option_selected_bg' => '#E5C99B',
            'option_selected_text' => '#3B2E25',
        ],
        'burgundy-elegance' => [
            'bg' => '#23080F',
            'bg_open' => '#340D17',
            'text' => '#FBF6F0',
            'border' => 'rgba(230, 200, 140, 0.48)',
            'border_hover' => 'rgba(230, 200, 140, 0.86)',
            'focus_border' => '#E6C88C',
            'focus_ring' => 'rgba(230, 200, 140, 0.22)',
            'arrow' => 'rgba(245, 230, 196, 0.78)',
            'arrow_open' => '#F5E6C4',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #3B0F1A 0%, #1D070C 100%)',
            'dropdown_border' => 'rgba(230, 200, 140, 0.55)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(20, 4, 8, 0.8)',
            'search_bg' => '#260910',
            'option_text' => '#FBF6F0',
            'option_hover_bg' => 'rgba(230, 200, 140, 0.18)',
            'option_hover_text' => '#F5E6C4',
            'option_selected_bg' => '#E6C88C',
            'option_selected_text' => '#260910',
        ],
        'midnight-elegance' => [
            'bg' => '#081224',
            'bg_open' => '#0F1E3A',
            'text' => '#F2F6FC',
            'border' => 'rgba(197, 212, 234, 0.44)',
            'border_hover' => 'rgba(220, 230, 245, 0.84)',
            'focus_border' => '#DCE6F5',
            'focus_ring' => 'rgba(197, 212, 234, 0.22)',
            'arrow' => 'rgba(220, 230, 245, 0.78)',
            'arrow_open' => '#F2F6FC',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #132445 0%, #060D1C 100%)',
            'dropdown_border' => 'rgba(197, 212, 234, 0.5)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(4, 9, 20, 0.84)',
            'search_bg' => '#0A1428',
            'option_text' => '#F2F6FC',
            'option_hover_bg' => 'rgba(197, 212, 234, 0.16)',
            'option_hover_text' => '#F2F6FC',
            'option_selected_bg' => '#DCE6F5',
            'option_selected_text' => '#071022',
        ],
        'emerald-elegance' => [
            'bg' => '#081F18',
            'bg_open' => '#103429',
            'text' => '#F6F8F5',
            'border' => 'rgba(229, 201, 139, 0.46)',
            'border_hover' => 'rgba(244, 228, 188, 0.86)',
            'focus_border' => '#E5C98B',
            'focus_ring' => 'rgba(229, 201, 139, 0.22)',
            'arrow' => 'rgba(244, 228, 188, 0.80)',
            'arrow_open' => '#F4E4BC',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #143D31 0%, #061914 100%)',
            'dropdown_border' => 'rgba(229, 201, 139, 0.54)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(4, 16, 12, 0.84)',
            'search_bg' => '#0B2A22',
            'option_text' => '#F6F8F5',
            'option_hover_bg' => 'rgba(229, 201, 139, 0.18)',
            'option_hover_text' => '#F4E4BC',
            'option_selected_bg' => '#E5C98B',
            'option_selected_text' => '#071D17',
        ],
        'pearl-elegance' => [
            'bg' => '#F7F8FA',
            'bg_open' => '#FFFFFF',
            'text' => '#1E2530',
            'border' => 'rgba(141, 153, 171, 0.52)',
            'border_hover' => 'rgba(85, 97, 115, 0.84)',
            'focus_border' => '#2D3646',
            'focus_ring' => 'rgba(45, 54, 70, 0.16)',
            'arrow' => 'rgba(30, 37, 48, 0.65)',
            'arrow_open' => '#1E2530',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #2B3444 0%, #161B24 100%)',
            'dropdown_border' => 'rgba(199, 208, 220, 0.48)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(22, 27, 36, 0.56)',
            'search_bg' => '#1E2530',
            'option_text' => '#F7F9FC',
            'option_hover_bg' => 'rgba(220, 227, 237, 0.16)',
            'option_hover_text' => '#FFFFFF',
            'option_selected_bg' => '#DCE3ED',
            'option_selected_text' => '#161B24',
        ],
        'classic-floral' => [
            'bg' => '#FAF8F4',
            'bg_open' => '#FFFFFF',
            'text' => '#44562D',
            'border' => 'rgba(91, 111, 62, 0.34)',
            'border_hover' => 'rgba(185, 158, 103, 0.85)',
            'focus_border' => '#5B6F3E',
            'focus_ring' => 'rgba(91, 111, 62, 0.22)',
            'arrow' => 'rgba(68, 86, 45, 0.72)',
            'arrow_open' => '#B36D82',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #6B804B 0%, #4A5D32 100%)',
            'dropdown_border' => 'rgba(214, 191, 137, 0.58)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(68, 86, 45, 0.45)',
            'search_bg' => '#55693A',
            'option_text' => '#FAF8F4',
            'option_hover_bg' => 'rgba(214, 191, 137, 0.22)',
            'option_hover_text' => '#FFF8E8',
            'option_selected_bg' => '#D6BF89',
            'option_selected_text' => '#3B4B26',
        ],
        'enchanted-floral' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#F4F9F6',
            'text' => '#385748',
            'border' => 'rgba(198, 179, 137, 0.55)',
            'border_hover' => 'rgba(198, 179, 137, 0.88)',
            'focus_border' => '#5C806E',
            'focus_ring' => 'rgba(92, 128, 110, 0.22)',
            'arrow' => 'rgba(56, 87, 72, 0.72)',
            'arrow_open' => '#C95A82',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #648675 0%, #436454 100%)',
            'dropdown_border' => 'rgba(223, 204, 164, 0.58)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(56, 87, 72, 0.45)',
            'search_bg' => '#4E6F5E',
            'option_text' => '#F6FBF8',
            'option_hover_bg' => 'rgba(244, 180, 202, 0.22)',
            'option_hover_text' => '#FFF3F7',
            'option_selected_bg' => '#DFCCA4',
            'option_selected_text' => '#385748',
        ],
        'rose-floral' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#FDF4F7',
            'text' => '#7D3450',
            'border' => 'rgba(216, 185, 130, 0.58)',
            'border_hover' => 'rgba(216, 185, 130, 0.90)',
            'focus_border' => '#B3577A',
            'focus_ring' => 'rgba(179, 87, 122, 0.22)',
            'arrow' => 'rgba(125, 52, 80, 0.72)',
            'arrow_open' => '#C95880',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #B35C7C 0%, #873957 100%)',
            'dropdown_border' => 'rgba(223, 204, 164, 0.62)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(125, 52, 80, 0.45)',
            'search_bg' => '#974564',
            'option_text' => '#FFF7FA',
            'option_hover_bg' => 'rgba(255, 214, 229, 0.22)',
            'option_hover_text' => '#FFF4F8',
            'option_selected_bg' => '#DFCCA4',
            'option_selected_text' => '#7D3450',
        ],
        'azure-floral' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#F8F6FB',
            'text' => '#352F5C',
            'border' => 'rgba(188, 178, 220, 0.72)',
            'border_hover' => 'rgba(154, 142, 196, 0.94)',
            'focus_border' => '#4A427C',
            'focus_ring' => 'rgba(74, 66, 124, 0.18)',
            'arrow' => 'rgba(53, 47, 92, 0.68)',
            'arrow_open' => '#7365A3',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #443C72 0%, #262044 100%)',
            'dropdown_border' => 'rgba(216, 209, 236, 0.54)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(32, 26, 58, 0.62)',
            'search_bg' => '#332C58',
            'option_text' => '#F8F6FB',
            'option_hover_bg' => 'rgba(207, 199, 232, 0.18)',
            'option_hover_text' => '#F0EBF8',
            'option_selected_bg' => '#DCD5EE',
            'option_selected_text' => '#241F42',
        ],
        'sapphire-floral' => [
            'bg' => '#FFFFFF',
            'bg_open' => '#F6F9FB',
            'text' => '#1E3752',
            'border' => 'rgba(167, 194, 214, 0.72)',
            'border_hover' => 'rgba(126, 163, 194, 0.94)',
            'focus_border' => '#274666',
            'focus_ring' => 'rgba(39, 70, 102, 0.18)',
            'arrow' => 'rgba(30, 55, 82, 0.68)',
            'arrow_open' => '#3A6799',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #274666 0%, #132436 100%)',
            'dropdown_border' => 'rgba(214, 228, 239, 0.54)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(17, 33, 51, 0.62)',
            'search_bg' => '#1B324B',
            'option_text' => '#F6F9FB',
            'option_hover_bg' => 'rgba(183, 207, 226, 0.18)',
            'option_hover_text' => '#EBF3F9',
            'option_selected_bg' => '#D6E4EF',
            'option_selected_text' => '#132436',
        ],
        'vintage-floral' => [
            'bg' => '#FFFDF9',
            'bg_open' => '#FAF6F0',
            'text' => '#4E372A',
            'border' => 'rgba(186, 154, 128, 0.72)',
            'border_hover' => 'rgba(198, 115, 66, 0.88)',
            'focus_border' => '#6E4E3B',
            'focus_ring' => 'rgba(110, 78, 59, 0.18)',
            'arrow' => 'rgba(78, 55, 42, 0.68)',
            'arrow_open' => '#C67342',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #624535 0%, #3A271D 100%)',
            'dropdown_border' => 'rgba(229, 180, 138, 0.54)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(58, 39, 29, 0.62)',
            'search_bg' => '#4E372A',
            'option_text' => '#FAF6F0',
            'option_hover_bg' => 'rgba(229, 180, 138, 0.20)',
            'option_hover_text' => '#FFF8EF',
            'option_selected_bg' => '#E5B48A',
            'option_selected_text' => '#3A271D',
        ],
        'golden-floral' => [
            'bg' => '#FFFDF5',
            'bg_open' => '#FFF8DE',
            'text' => '#5C3B07',
            'border' => 'rgba(232, 193, 90, 0.80)',
            'border_hover' => 'rgba(212, 150, 22, 0.95)',
            'focus_border' => '#B87B0E',
            'focus_ring' => 'rgba(217, 155, 28, 0.22)',
            'arrow' => 'rgba(92, 59, 7, 0.68)',
            'arrow_open' => '#C7870E',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #A36E0F 0%, #6E4505 100%)',
            'dropdown_border' => 'rgba(255, 226, 122, 0.62)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(87, 54, 3, 0.58)',
            'search_bg' => '#875705',
            'option_text' => '#FFFDF5',
            'option_hover_bg' => 'rgba(255, 226, 122, 0.22)',
            'option_hover_text' => '#FFFBF0',
            'option_selected_bg' => '#FFE27A',
            'option_selected_text' => '#5C3B07',
        ],
        'ruby-floral' => [
            'bg' => '#FFF9FB',
            'bg_open' => '#FCF0F4',
            'text' => '#4A1221',
            'border' => 'rgba(216, 168, 184, 0.82)',
            'border_hover' => 'rgba(139, 30, 59, 0.92)',
            'focus_border' => '#7D1B35',
            'focus_ring' => 'rgba(139, 30, 59, 0.20)',
            'arrow' => 'rgba(74, 18, 33, 0.68)',
            'arrow_open' => '#8B1E3B',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #69142A 0%, #3B0816 100%)',
            'dropdown_border' => 'rgba(243, 223, 180, 0.60)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(50, 7, 18, 0.64)',
            'search_bg' => '#4D0D1E',
            'option_text' => '#FFF8FA',
            'option_hover_bg' => 'rgba(243, 223, 180, 0.20)',
            'option_hover_text' => '#FFF4F7',
            'option_selected_bg' => '#F3DFB4',
            'option_selected_text' => '#4A1221',
        ],
        'blossom-floral' => [
            'bg' => '#FDFBF8',
            'bg_open' => '#FFFFFF',
            'text' => '#4A3F38',
            'border' => 'rgba(210, 184, 135, 0.82)',
            'border_hover' => 'rgba(201, 122, 143, 0.90)',
            'focus_border' => '#C97A8F',
            'focus_ring' => 'rgba(201, 122, 143, 0.20)',
            'arrow' => 'rgba(74, 63, 56, 0.68)',
            'arrow_open' => '#C97A8F',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #FAF5EE 100%)',
            'dropdown_border' => 'rgba(210, 184, 135, 0.80)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(74, 63, 56, 0.18)',
            'search_bg' => '#FAF6F0',
            'option_text' => '#4A3F38',
            'option_hover_bg' => 'rgba(201, 122, 143, 0.14)',
            'option_hover_text' => '#4A3F38',
            'option_selected_bg' => '#D28397',
            'option_selected_text' => '#FFFFFF',
        ],
        'lavender-floral' => [
            'bg' => '#FDFBFE',
            'bg_open' => '#FFFFFF',
            'text' => '#3B2046',
            'border' => 'rgba(210, 184, 135, 0.82)',
            'border_hover' => 'rgba(138, 78, 153, 0.90)',
            'focus_border' => '#8A4E99',
            'focus_ring' => 'rgba(138, 78, 153, 0.20)',
            'arrow' => 'rgba(59, 32, 70, 0.68)',
            'arrow_open' => '#8A4E99',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #F9F2FB 100%)',
            'dropdown_border' => 'rgba(210, 184, 135, 0.80)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(59, 32, 70, 0.18)',
            'search_bg' => '#FAF5FC',
            'option_text' => '#3B2046',
            'option_hover_bg' => 'rgba(138, 78, 153, 0.14)',
            'option_hover_text' => '#3B2046',
            'option_selected_bg' => '#8A4E99',
            'option_selected_text' => '#FFFFFF',
        ],
        'palembang-ampera' => [
            'bg' => '#FDFBF6',
            'bg_open' => '#FFFFFF',
            'text' => '#4A121C',
            'border' => 'rgba(200, 155, 60, 0.82)',
            'border_hover' => 'rgba(139, 29, 44, 0.90)',
            'focus_border' => '#8B1D2C',
            'focus_ring' => 'rgba(139, 29, 44, 0.20)',
            'arrow' => 'rgba(74, 18, 28, 0.68)',
            'arrow_open' => '#8B1D2C',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #FAF3E6 100%)',
            'dropdown_border' => 'rgba(200, 155, 60, 0.82)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(74, 18, 28, 0.18)',
            'search_bg' => '#FAF4E8',
            'option_text' => '#4A121C',
            'option_hover_bg' => 'rgba(139, 29, 44, 0.14)',
            'option_hover_text' => '#4A121C',
            'option_selected_bg' => '#8B1D2C',
            'option_selected_text' => '#FFF9EE',
        ],
        'dayak-borneo' => [
            'bg' => '#FDFBF6',
            'bg_open' => '#FFFFFF',
            'text' => '#261C16',
            'border' => 'rgba(198, 151, 56, 0.82)',
            'border_hover' => 'rgba(143, 35, 36, 0.90)',
            'focus_border' => '#8F2324',
            'focus_ring' => 'rgba(143, 35, 36, 0.20)',
            'arrow' => 'rgba(38, 28, 22, 0.68)',
            'arrow_open' => '#8F2324',
            'radius' => '0.75rem',
            'option_radius' => '0.5rem',
            'dropdown_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #F7F1E5 100%)',
            'dropdown_border' => 'rgba(198, 151, 56, 0.82)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(24, 18, 13, 0.18)',
            'search_bg' => '#F7F1E5',
            'option_text' => '#261C16',
            'option_hover_bg' => 'rgba(143, 35, 36, 0.12)',
            'option_hover_text' => '#261C16',
            'option_selected_bg' => '#231A14',
            'option_selected_text' => '#F5DE98',
        ],
        'editorial-monokrom' => [
            'bg' => '#FAF9F6',
            'bg_open' => '#FFFFFF',
            'text' => '#18181B',
            'border' => 'rgba(24, 24, 27, 0.35)',
            'border_hover' => 'rgba(24, 24, 27, 0.72)',
            'focus_border' => '#18181B',
            'focus_ring' => 'rgba(24, 24, 27, 0.14)',
            'arrow' => 'rgba(24, 24, 27, 0.72)',
            'arrow_open' => '#18181B',
            'radius' => '0px',
            'option_radius' => '0px',
            'dropdown_bg' => 'linear-gradient(180deg, #141418 0%, #060608 100%)',
            'dropdown_border' => 'rgba(255, 255, 255, 0.32)',
            'dropdown_shadow' => '0 16px 36px -10px rgba(0, 0, 0, 0.58)',
            'search_bg' => '#0C0C0F',
            'option_text' => '#FFFFFF',
            'option_hover_bg' => 'rgba(255, 255, 255, 0.14)',
            'option_hover_text' => '#FFFFFF',
            'option_selected_bg' => '#FFFFFF',
            'option_selected_text' => '#0A0A0C',
        ],
        'korean-minimalist' => [
            'bg' => '#FDFBF7',
            'bg_open' => '#FFFFFF',
            'text' => '#262220',
            'border' => 'rgba(216, 203, 191, 0.92)',
            'border_hover' => 'rgba(38, 34, 32, 0.58)',
            'focus_border' => '#262220',
            'focus_ring' => 'rgba(196, 143, 143, 0.22)',
            'arrow' => 'rgba(114, 101, 95, 0.8)',
            'arrow_open' => '#262220',
            'radius' => '0px',
            'option_radius' => '0px',
            'dropdown_bg' => 'linear-gradient(180deg, #FFFFFF 0%, #FDFBF7 100%)',
            'dropdown_border' => 'rgba(216, 203, 191, 0.95)',
            'dropdown_shadow' => '0 16px 34px -12px rgba(38, 34, 32, 0.18)',
            'search_bg' => '#FAF6F0',
            'option_text' => '#3A3431',
            'option_hover_bg' => '#F5EFE8',
            'option_hover_text' => '#262220',
            'option_selected_bg' => '#262220',
            'option_selected_text' => '#FDFBF7',
        ],
    ];
    $paletSelect = $daftarPaletSelectTema[$slugTemaSelect] ?? $daftarPaletSelectTema['classic-floral'];
    $warnaBrowserTema = \App\Models\Tema::warnaBrowserUntukSlug($slugTemaSelect);
    $statusBarBrowserGelap = \App\Models\Tema::statusBarBrowserGelap($slugTemaSelect);
    $ogJudul = 'The Wedding of ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita;
    $ogDeskripsi =
        'Kepada Yth. ' .
        $namaTamu .
        '. Tanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir di acara pernikahan kami.';
    $ogGambar = $tanpaFoto
        ? $undangan->tema?->urlGambarPratinjau() ?? asset('aset-demo/tema-classic-floral.webp')
        : $undangan->urlFotoSampul() ??
            ($undangan->urlFotoPria() ??
                ($undangan->urlFotoWanita() ??
                    ($undangan->tema?->urlGambarPratinjau() ?? asset('aset-demo/tema-classic-floral.webp'))));
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="{{ $warnaBrowserTema }}">
<meta name="msapplication-navbutton-color" content="{{ $warnaBrowserTema }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="{{ $statusBarBrowserGelap ? 'black-translucent' : 'default' }}">
<title>{{ $ogJudul }}</title>
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
<meta name="description" content="{{ $ogDeskripsi }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $ogJudul }}">
<meta property="og:description" content="{{ $ogDeskripsi }}">
<meta property="og:image" content="{{ $ogGambar }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogJudul }}">
<meta name="twitter:description" content="{{ $ogDeskripsi }}">
<meta name="twitter:image" content="{{ $ogGambar }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    data-sesitemu-gaya-font
    data-font-judul="{{ $gayaFont['judul_css'] }}"
    data-font-isi="{{ $gayaFont['isi_css'] }}"
    data-font-aksen="{{ $gayaFont['aksen_css'] }}"
    href="{{ $gayaFont['google_fonts_url'] }}"
    rel="stylesheet"
/>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@if (
    !empty($livePreviewState['bukaSampul']) ||
        (empty($modeDemo) &&
            (session()->has('sukses_ucapan') ||
                $errors->hasAny(['nama_tamu', 'status_kehadiran', 'jumlah_tamu', 'ucapan_doa']))))
    <style data-sesitemu-sampul-hidden>
        [data-transisi-sampul],
        [data-selendang-transisi] {
            display: none !important;
        }
    </style>
@endif

<style>
    html {
        background-color: {{ $warnaBrowserTema }};
    }

    :root {
        --font-tema-judul: {!! $gayaFont['judul_css'] !!};
        --font-tema-isi: {!! $gayaFont['isi_css'] !!};
        --font-tema-aksen: {!! $gayaFont['aksen_css'] !!};
        --font-serif: var(--font-tema-judul);
        --font-sans: var(--font-tema-isi);
        --s2-bg: {{ $paletSelect['bg'] }};
        --s2-bg-open: {{ $paletSelect['bg_open'] }};
        --s2-text: {{ $paletSelect['text'] }};
        --s2-border: {{ $paletSelect['border'] }};
        --s2-border-hover: {{ $paletSelect['border_hover'] }};
        --s2-focus-border: {{ $paletSelect['focus_border'] }};
        --s2-focus-ring: {{ $paletSelect['focus_ring'] }};
        --s2-arrow: {{ $paletSelect['arrow'] }};
        --s2-arrow-open: {{ $paletSelect['arrow_open'] }};
        --s2-radius: {{ $paletSelect['radius'] }};
        --s2-option-radius: {{ $paletSelect['option_radius'] }};
        --s2-dropdown-bg: {{ $paletSelect['dropdown_bg'] }};
        --s2-dropdown-border: {{ $paletSelect['dropdown_border'] }};
        --s2-dropdown-shadow: {{ $paletSelect['dropdown_shadow'] }};
        --s2-search-bg: {{ $paletSelect['search_bg'] }};
        --s2-option-text: {{ $paletSelect['option_text'] }};
        --s2-option-hover-bg: {{ $paletSelect['option_hover_bg'] }};
        --s2-option-hover-text: {{ $paletSelect['option_hover_text'] }};
        --s2-option-selected-bg: {{ $paletSelect['option_selected_bg'] }};
        --s2-option-selected-text: {{ $paletSelect['option_selected_text'] }};
    }

    /* Sinkronisasi Select2 Dropdown & Trigger Dengan Palet Footer Masing-Masing Tema */
    .select2-container--sesitemu {
        font-family: var(--font-tema-isi);
    }

    .select2-container--sesitemu .select2-selection--single,
    .select2-container--sesitemu .select2-selection--single.s2-variant-white,
    .select2-container--sesitemu .select2-selection--single.s2-variant-inherit {
        border-radius: var(--s2-radius);
        border-color: var(--s2-border);
        background-color: var(--s2-bg);
        color: var(--s2-text);
    }

    .select2-container--sesitemu .select2-selection--single:hover {
        border-color: var(--s2-border-hover);
    }

    .select2-container--sesitemu.select2-container--focus .select2-selection--single,
    .select2-container--sesitemu.select2-container--open .select2-selection--single,
    .select2-container--sesitemu.select2-container--focus .select2-selection--single.s2-variant-white,
    .select2-container--sesitemu.select2-container--open .select2-selection--single.s2-variant-white,
    .select2-container--sesitemu.select2-container--focus .select2-selection--single.s2-variant-inherit,
    .select2-container--sesitemu.select2-container--open .select2-selection--single.s2-variant-inherit {
        border-color: var(--s2-focus-border);
        background-color: var(--s2-bg-open);
        color: var(--s2-text);
        box-shadow: 0 0 0 3px var(--s2-focus-ring);
    }

    .select2-container--sesitemu .select2-selection--single .select2-selection__arrow b,
    .select2-container--sesitemu .select2-selection--single.s2-variant-inherit .select2-selection__arrow b {
        border-color: var(--s2-arrow);
        opacity: 1;
    }

    .select2-container--sesitemu.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: var(--s2-arrow-open);
    }

    .select2-container--sesitemu .select2-dropdown,
    .select2-container--sesitemu.select2-container--open .select2-dropdown--below,
    .select2-container--sesitemu.select2-container--open .select2-dropdown--above {
        background: var(--s2-dropdown-bg);
        border: 1px solid var(--s2-dropdown-border);
        border-radius: var(--s2-radius);
        box-shadow: var(--s2-dropdown-shadow);
    }

    .select2-container--sesitemu .select2-dropdown .select2-search--dropdown {
        background-color: var(--s2-search-bg);
        border-bottom-color: var(--s2-dropdown-border);
    }

    .select2-container--sesitemu .select2-dropdown .select2-search--dropdown .select2-search__field {
        background-color: rgba(255, 255, 255, 0.08);
        border-color: var(--s2-dropdown-border);
        border-radius: var(--s2-option-radius);
        color: var(--s2-option-text);
    }

    .select2-container--sesitemu .select2-dropdown .select2-results__option {
        border-radius: var(--s2-option-radius);
        color: var(--s2-option-text);
    }

    .select2-container--sesitemu .select2-dropdown .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: var(--s2-option-hover-bg);
        color: var(--s2-option-hover-text);
    }

    .select2-container--sesitemu .select2-dropdown .select2-results__option--selected {
        background-color: var(--s2-option-selected-bg) !important;
        color: var(--s2-option-selected-text) !important;
        font-weight: 700;
    }

    .select2-container--sesitemu .select2-dropdown .select2-results__message {
        color: var(--s2-option-text);
        opacity: 0.75;
    }

    form[data-pratinjau-rsvp="1"] {
        cursor: not-allowed;
        user-select: none;
    }

    form[data-pratinjau-rsvp="1"] input,
    form[data-pratinjau-rsvp="1"] select,
    form[data-pratinjau-rsvp="1"] textarea,
    form[data-pratinjau-rsvp="1"] button,
    form[data-pratinjau-rsvp="1"] .select2-container {
        pointer-events: none !important;
        cursor: not-allowed !important;
    }

    body {
        font-family: var(--font-tema-isi);
    }

    .font-serif {
        font-family: var(--font-tema-judul) !important;
    }

    .font-kaligrafi {
        font-family: var(--font-tema-aksen) !important;
    }

    @keyframes nafasAmbient {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.06);
        }
    }

    @keyframes goyangAngin {

        0%,
        100% {
            transform: rotate(-3deg) translateY(0px);
        }

        50% {
            transform: rotate(3deg) translateY(-6px);
        }
    }

    @keyframes melayangHalus {

        0%,
        100% {
            transform: translateY(0px) translateX(0px) rotate(0deg);
            opacity: 0.45;
        }

        50% {
            transform: translateY(-14px) translateX(8px) rotate(8deg);
            opacity: 0.9;
        }
    }

    @keyframes kelipBintang {

        0%,
        100% {
            opacity: 0.25;
            transform: scale(0.85);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }

    @keyframes kilauEmas {

        0%,
        100% {
            opacity: 0.55;
        }

        50% {
            opacity: 1;
        }
    }

    @keyframes putarKaset {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes kelopakJatuh {
        0% {
            transform: translate3d(0, -12%, 0) rotate(0deg) scale(0.9);
            opacity: 0;
        }

        15% {
            opacity: 0.85;
        }

        50% {
            transform: translate3d(26px, 48vh, 0) rotate(140deg) scale(1);
            opacity: 0.75;
        }

        85% {
            opacity: 0.8;
        }

        100% {
            transform: translate3d(-18px, 105vh, 0) rotate(300deg) scale(0.85);
            opacity: 0;
        }
    }

    @keyframes kunangKunang {

        0%,
        100% {
            transform: translate3d(0, 0, 0) scale(0.75);
            opacity: 0.2;
        }

        35% {
            transform: translate3d(18px, -22px, 0) scale(1.25);
            opacity: 0.95;
        }

        70% {
            transform: translate3d(-14px, -10px, 0) scale(0.95);
            opacity: 0.55;
        }
    }

    @keyframes debuEmasNaik {
        0% {
            transform: translate3d(0, 24px, 0) scale(0.6);
            opacity: 0;
        }

        25% {
            opacity: 0.85;
        }

        75% {
            opacity: 0.65;
        }

        100% {
            transform: translate3d(10px, -110px, 0) scale(1.15);
            opacity: 0;
        }
    }

    @keyframes bintangJatuh {
        0% {
            transform: translate3d(0, 0, 0) rotate(-32deg) scaleX(0.2);
            opacity: 0;
        }

        8% {
            opacity: 1;
            transform: translate3d(-35px, 22px, 0) rotate(-32deg) scaleX(1);
        }

        22% {
            transform: translate3d(-220px, 138px, 0) rotate(-32deg) scaleX(0.6);
            opacity: 0;
        }

        100% {
            transform: translate3d(-220px, 138px, 0) rotate(-32deg) scaleX(0.2);
            opacity: 0;
        }
    }

    @keyframes orbitHalus {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes shimmerSweep {
        0% {
            transform: translateX(-120%) skewX(-18deg);
        }

        45%,
        100% {
            transform: translateX(220%) skewX(-18deg);
        }
    }

    @keyframes marqueeGeser {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    @keyframes denyutSegel {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.35);
        }

        50% {
            transform: scale(1.04);
            box-shadow: 0 0 0 12px rgba(212, 175, 55, 0);
        }
    }

    @keyframes awanGeser {

        0%,
        100% {
            transform: translateX(-10px);
        }

        50% {
            transform: translateX(12px);
        }
    }

    .animasi-nafas {
        animation: nafasAmbient 18s ease-in-out infinite;
    }

    .animasi-goyang {
        animation: goyangAngin 6s ease-in-out infinite;
    }

    .animasi-melayang {
        animation: melayangHalus 7s ease-in-out infinite;
    }

    .animasi-bintang {
        animation: kelipBintang 4s ease-in-out infinite;
    }

    .animasi-kilau {
        animation: kilauEmas 4.5s ease-in-out infinite;
    }

    .animasi-putar-kaset {
        animation: putarKaset 5s linear infinite;
    }

    .animasi-putar-jeda {
        animation-play-state: paused;
    }

    .animasi-kelopak-jatuh {
        animation: kelopakJatuh 11s linear infinite;
    }

    .animasi-kunang {
        animation: kunangKunang 5.5s ease-in-out infinite;
    }

    .animasi-debu-emas {
        animation: debuEmasNaik 6.5s ease-in-out infinite;
    }

    .animasi-bintang-jatuh {
        animation: bintangJatuh 7.5s ease-out infinite;
    }

    .animasi-orbit {
        animation: orbitHalus 30s linear infinite;
    }

    .animasi-orbit-balik {
        animation: orbitHalus 42s linear infinite reverse;
    }

    .animasi-segel {
        animation: denyutSegel 3.2s ease-in-out infinite;
    }

    .animasi-awan {
        animation: awanGeser 9s ease-in-out infinite;
    }

    .animasi-marquee {
        display: flex;
        width: max-content;
        animation: marqueeGeser 26s linear infinite;
    }

    .efek-shimmer-kartu {
        position: relative;
        overflow: hidden;
    }

    @keyframes gulirRoda {

        0%,
        100% {
            transform: translateY(0);
            opacity: 0.95;
        }

        65% {
            transform: translateY(10px);
            opacity: 0.2;
        }
    }

    .animasi-gulir-roda {
        animation: gulirRoda 1.8s ease-in-out infinite;
    }

    .efek-shimmer-kartu::after {
        content: "";
        position: absolute;
        inset: 0;
        width: 45%;
        background: linear-gradient(90deg, transparent, rgba(243, 229, 171, 0.14), transparent);
        pointer-events: none;
        animation: shimmerSweep 6s ease-in-out infinite;
    }

    /* === ENGINE DIORAMA & PERGERAKAN 3D (RINGAN & RESPONSIF DI SEMUA BROWSER) === */
    .panggung-3d {
        perspective: 1600px;
    }

    main.panggung-3d {
        perspective: none;
        transform-style: flat;
    }

    .lapis-3d {
        transform: translate3d(calc(var(--px, 0) * var(--depth, 10px)),
                calc(var(--py, 0) * var(--depth, 8px) + var(--ps, 0px)),
                var(--pz, 0px));
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .kartu-3d {
        position: relative;
        transition: box-shadow 0.18s ease, border-color 0.18s ease;
        box-shadow:
            0 16px 36px -14px rgba(0, 0, 0, 0.2),
            0 4px 12px -4px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 0 rgba(255, 255, 255, 0.24);
    }

    .kartu-3d:hover {
        box-shadow:
            0 24px 48px -16px rgba(0, 0, 0, 0.28),
            0 8px 20px -8px rgba(191, 161, 95, 0.22),
            inset 0 1px 0 0 rgba(255, 255, 255, 0.34);
    }

    /* Jeda seluruh animasi di balik tirai sampul yang sudah terbuka dan hero yang sudah terlewat gulir */
    .tirai-fade-halus.tirai-terbuka,
    .tirai-fade-halus.tirai-terbuka *,
    .tirai-fade-halus.tirai-terbuka *::before,
    .tirai-fade-halus.tirai-terbuka *::after,
    [data-diorama-3d].hero-tidak-terlihat *,
    [data-diorama-3d].hero-tidak-terlihat *::before,
    [data-diorama-3d].hero-tidak-terlihat *::after {
        animation-play-state: paused !important;
    }

    /* Pastikan tombol & tautan selalu responsif instan saat di-hover/klik */
    [data-transisi-sampul] button,
    main[data-panggung-3d] a,
    main[data-panggung-3d] button {
        transition-duration: 120ms;
    }

    body.siap-3d .masuk-3d {
        opacity: 0;
        transform: translate3d(0, 26px, 0) scale(0.98);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .masuk-3d.fx-dari-atas {
        transform: translate3d(0, -24px, 0) scale(0.98);
    }

    body.siap-3d .masuk-3d.terlihat {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
        transition:
            opacity 0.78s cubic-bezier(0.16, 1, 0.3, 1),
            transform 0.88s cubic-bezier(0.16, 1, 0.3, 1),
            box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes ayun3d {

        0%,
        100% {
            transform: perspective(900px) rotateZ(-2.5deg) rotateY(-7deg) translate3d(0, 0px, 18px);
        }

        50% {
            transform: perspective(900px) rotateZ(2.5deg) rotateY(7deg) translate3d(0, -7px, 28px);
        }
    }

    @keyframes ayun3dBalik {

        0%,
        100% {
            transform: perspective(900px) scaleX(-1) rotateZ(-2.5deg) rotateY(-7deg) translate3d(0, 0px, 18px);
        }

        50% {
            transform: perspective(900px) scaleX(-1) rotateZ(2.5deg) rotateY(7deg) translate3d(0, -7px, 28px);
        }
    }

    @keyframes kelopak3d {
        0% {
            transform: perspective(700px) translate3d(0, -10%, 0) rotate3d(1, 0.8, 0.3, 0deg) scale(0.9);
            opacity: 0;
        }

        15% {
            opacity: 0.92;
        }

        50% {
            transform: perspective(700px) translate3d(28px, 48vh, 45px) rotate3d(1, 0.9, 0.5, 190deg) scale(1.05);
            opacity: 0.82;
        }

        85% {
            opacity: 0.78;
        }

        100% {
            transform: perspective(700px) translate3d(-20px, 104vh, 10px) rotate3d(1, 0.6, 0.4, 360deg) scale(0.85);
            opacity: 0;
        }
    }

    @keyframes burungTerbang {
        0% {
            transform: translate3d(-18%, 32px, 15px) scale(0.75);
            opacity: 0;
        }

        12% {
            opacity: 0.78;
        }

        55% {
            transform: translate3d(52vw, -18px, 45px) scale(0.95);
            opacity: 0.72;
        }

        88% {
            opacity: 0.65;
        }

        100% {
            transform: translate3d(115%, -48px, 25px) scale(0.82);
            opacity: 0;
        }
    }

    @keyframes sayapKepak {

        0%,
        100% {
            transform: scaleY(1);
        }

        50% {
            transform: scaleY(0.32);
        }
    }

    @keyframes sinarCahaya {

        0%,
        100% {
            opacity: 0.25;
            transform: rotate(-18deg) scaleY(1);
        }

        50% {
            opacity: 0.55;
            transform: rotate(-14deg) scaleY(1.08);
        }
    }

    @keyframes flipAngka3d {
        0% {
            transform: perspective(500px) rotateX(-68deg) scale(0.92);
            opacity: 0.45;
        }

        100% {
            transform: perspective(500px) rotateX(0deg) scale(1);
            opacity: 1;
        }
    }

    .animasi-ayun-3d {
        animation: ayun3d 7s ease-in-out infinite;
        transform-origin: top left;
    }

    .animasi-ayun-3d-balik {
        animation: ayun3dBalik 7.4s ease-in-out infinite;
        transform-origin: top center;
    }

    .animasi-kelopak-3d {
        animation: kelopak3d 11.5s linear infinite;
    }

    .animasi-burung {
        animation: burungTerbang 18s linear infinite;
    }

    .animasi-kepak {
        transform-box: fill-box;
        transform-origin: center;
        animation: sayapKepak 0.55s ease-in-out infinite;
    }

    .animasi-sinar {
        animation: sinarCahaya 9s ease-in-out infinite;
        pointer-events: none;
    }

    .angka-flip-3d {
        display: inline-block;
        animation: flipAngka3d 0.36s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tirai-fade-halus {
        opacity: 1;
        transform: scale(1);
        transition:
            opacity 2.05s cubic-bezier(0.22, 1, 0.36, 1),
            transform 2.15s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }

    .tirai-fade-halus.tirai-terbuka {
        opacity: 0;
        transform: scale(1.025);
    }

    /* === KOREOGRAFI DIORAMA 3D MULTI-LAPIS ADAT JAWA KERATON (60FPS GPU-COMPOSITED) === */
    @keyframes sapuGununganKiri {
        0% {
            opacity: 0.98;
            transform: translate3d(-10%, 2%, 0) scale(1.52);
        }

        35% {
            opacity: 0.92;
            transform: translate3d(-32%, 3%, 0) scale(1.72);
        }

        100% {
            opacity: 0;
            transform: translate3d(-118%, 8%, 0) scale(2.05);
        }
    }

    @keyframes sapuGununganKanan {
        0% {
            opacity: 0.98;
            transform: scaleX(-1) translate3d(-10%, 2%, 0) scale(1.52);
        }

        35% {
            opacity: 0.92;
            transform: scaleX(-1) translate3d(-32%, 3%, 0) scale(1.72);
        }

        100% {
            opacity: 0;
            transform: scaleX(-1) translate3d(-118%, 8%, 0) scale(2.05);
        }
    }

    @keyframes latarHutanDolly {
        0% {
            transform: scale(1.18) translate3d(0, 12px, 0);
        }

        100% {
            transform: scale(1.03) translate3d(0, 0, 0);
        }
    }

    @keyframes pendopoNaik3D {
        0% {
            opacity: 0;
            transform: translate3d(0, 48px, 0) scale(0.93);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes janurMasukKiri {
        0% {
            opacity: 0;
            transform: translate3d(-34%, 14px, 0) rotate(-10deg) scale(1.08);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) rotate(0deg) scale(1);
        }
    }

    @keyframes janurMasukKanan {
        0% {
            opacity: 0;
            transform: scaleX(-1) translate3d(-34%, 14px, 0) rotate(-10deg) scale(1.08);
        }

        100% {
            opacity: 1;
            transform: scaleX(-1) translate3d(0, 0, 0) rotate(0deg) scale(1);
        }
    }

    @keyframes ayunJanurKiri {

        0%,
        100% {
            transform: rotate(-2.2deg) translate3d(0, 0, 0);
        }

        50% {
            transform: rotate(2.6deg) translate3d(3px, -3px, 0);
        }
    }

    @keyframes ayunJanurKanan {

        0%,
        100% {
            transform: scaleX(-1) rotate(-2.2deg) translate3d(0, 0, 0);
        }

        50% {
            transform: scaleX(-1) rotate(2.6deg) translate3d(3px, -3px, 0);
        }
    }

    @keyframes bungaMekarBawah {
        0% {
            opacity: 0;
            transform: translate3d(0, 44px, 0) scale(1.08);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes bingkaiUkiranMekar {
        0% {
            opacity: 0;
            transform: translate3d(0, 26px, 0) scale(0.86);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes jawaTeksMekar {
        0% {
            opacity: 0;
            transform: translate3d(0, 14px, 0) scale(0.97);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
    }

    @keyframes kawananBurungJawa {
        0% {
            opacity: 0;
            transform: translate3d(-15%, 45px, 0) scale(0.68);
        }

        14% {
            opacity: 0.82;
        }

        62% {
            opacity: 0.78;
            transform: translate3d(48%, -38px, 0) scale(0.9);
        }

        100% {
            opacity: 0;
            transform: translate3d(118%, -105px, 0) scale(0.72);
        }
    }

    .jawa-sapu-kiri {
        animation: sapuGununganKiri 1.7s cubic-bezier(0.16, 1, 0.3, 1) 0.05s forwards;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-sapu-kanan {
        animation: sapuGununganKanan 1.7s cubic-bezier(0.16, 1, 0.3, 1) 0.05s forwards;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-latar-dolly {
        animation: latarHutanDolly 2.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        will-change: transform;
        backface-visibility: hidden;
    }

    .jawa-pendopo-masuk {
        animation: pendopoNaik3D 1.45s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-janur-kiri {
        transform-origin: bottom left;
        animation:
            janurMasukKiri 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both,
            ayunJanurKiri 9s ease-in-out 1.8s infinite;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-janur-kanan {
        transform-origin: bottom center;
        animation:
            janurMasukKanan 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both,
            ayunJanurKanan 9.6s ease-in-out 1.8s infinite;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-bunga-masuk {
        animation: bungaMekarBawah 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-bingkai-masuk {
        animation: bingkaiUkiranMekar 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.3s both;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-teks-masuk {
        animation: jawaTeksMekar 1.05s cubic-bezier(0.16, 1, 0.3, 1) 1.75s both;
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    .jawa-burung-terbang {
        animation: kawananBurungJawa 15s linear infinite;
        will-change: transform, opacity;
    }

    .jawa-tombol-emas {
        background-image: linear-gradient(180deg, #D7BB83 0%, #A38C5E 100%);
        color: #FFFFFF;
        box-shadow: 0 10px 24px -10px rgba(71, 42, 28, 0.55);
    }

    .jawa-tombol-emas:hover {
        filter: brightness(1.06);
    }

    .jawa-potret-tutup-kiri {
        transform: rotate(-32deg) scaleX(-1);
    }

    .jawa-potret-tutup-kanan {
        transform: rotate(32deg);
    }

    /* === DIORAMA 3D PEMBUKAAN BERTINGKAT SESUAI TIER (BASIC / PREMIUM / EKSKLUSIF) === */
    @keyframes kameraDiorama3D {

        0%,
        100% {
            transform: translate3d(0, 0, 0);
        }

        50% {
            transform: translate3d(0, -3px, 0);
        }
    }

    @keyframes latarDolly3D {
        0% {
            transform: scale(1.32) translate3d(0, 18px, -110px);
        }

        100% {
            transform: scale(1.04) translate3d(0, 0, 0);
        }
    }

    @keyframes latarDollyBasic {
        0% {
            transform: scale(1.18) translate3d(0, 8px, -40px);
        }

        100% {
            transform: scale(1.02) translate3d(0, 0, 0);
        }
    }

    @keyframes sayapBukaKiri3D {
        0% {
            opacity: 0;
            transform: perspective(1100px) translate3d(42%, 8%, 120px) rotateY(-28deg) scale(1.48);
        }

        25% {
            opacity: 0.95;
        }

        100% {
            opacity: 0.85;
            transform: perspective(1100px) translate3d(-10%, 0%, 28px) rotateY(14deg) scale(1);
        }
    }

    @keyframes sayapBukaKanan3D {
        0% {
            opacity: 0;
            transform: perspective(1100px) scaleX(-1) translate3d(42%, 8%, 120px) rotateY(-28deg) scale(1.48);
        }

        25% {
            opacity: 0.95;
        }

        100% {
            opacity: 0.85;
            transform: perspective(1100px) scaleX(-1) translate3d(-10%, 0%, 28px) rotateY(14deg) scale(1);
        }
    }

    @keyframes sudutTerbangKiri3D {
        0% {
            opacity: 0;
            transform: perspective(1000px) translate3d(-44px, 56px, 165px) rotateZ(-16deg) scale(1.65);
        }

        100% {
            opacity: 0.92;
            transform: perspective(1000px) translate3d(0, 0, 48px) rotateZ(0deg) scale(1);
        }
    }

    @keyframes sudutTerbangKanan3D {
        0% {
            opacity: 0;
            transform: perspective(1000px) scaleX(-1) translate3d(-44px, 56px, 165px) rotateZ(-16deg) scale(1.65);
        }

        100% {
            opacity: 0.92;
            transform: perspective(1000px) scaleX(-1) translate3d(0, 0, 48px) rotateZ(0deg) scale(1);
        }
    }

    @keyframes portalBingkaiMasuk3D {
        0% {
            opacity: 0;
            transform: perspective(1200px) translate3d(0, 36px, -220px) rotateX(18deg) scale(0.74);
        }

        100% {
            opacity: 1;
            transform: perspective(1200px) translate3d(0, 0, 20px) rotateX(0deg) scale(1);
        }
    }

    @keyframes portalBingkaiBasic3D {
        0% {
            opacity: 0;
            transform: perspective(1200px) translate3d(0, 26px, -90px) rotateX(10deg) scale(0.88);
        }

        100% {
            opacity: 1;
            transform: perspective(1200px) translate3d(0, 0, 0) rotateX(0deg) scale(1);
        }
    }

    @keyframes ledakanMonogramPortal {
        0% {
            opacity: 1;
            transform: perspective(1200px) translate3d(-50%, -50%, 40px) scale(1) rotateZ(0deg);
        }

        65% {
            opacity: 0.85;
            transform: perspective(1200px) translate3d(-50%, -50%, 210px) scale(2.15) rotateZ(12deg);
        }

        100% {
            opacity: 0;
            transform: perspective(1200px) translate3d(-50%, -50%, 300px) scale(2.85) rotateZ(22deg);
        }
    }

    @keyframes kupuTerbang3D {
        0% {
            transform: perspective(800px) translate3d(-20%, 60px, 20px) rotateZ(-12deg) scale(0.75);
            opacity: 0;
        }

        12% {
            opacity: 0.92;
        }

        38% {
            transform: perspective(800px) translate3d(38%, -18px, 75px) rotateZ(10deg) scale(1.05);
            opacity: 0.95;
        }

        70% {
            transform: perspective(800px) translate3d(78%, 22px, 50px) rotateZ(-8deg) scale(0.92);
            opacity: 0.88;
        }

        100% {
            transform: perspective(800px) translate3d(125%, -42px, 30px) rotateZ(12deg) scale(0.78);
            opacity: 0;
        }
    }

    @keyframes sayapKupu {

        0%,
        100% {
            transform: scaleX(1) rotateY(0deg);
        }

        50% {
            transform: scaleX(0.32) rotateY(55deg);
        }
    }

    .diorama-panggung-3d {
        perspective: 1200px;
        transform-style: preserve-3d;
    }

    .diorama-kamera-3d {
        transform-style: preserve-3d;
        animation: kameraDiorama3D 11s ease-in-out infinite;
        will-change: transform;
    }

    .diorama-latar-3d {
        animation: latarDolly3D 2.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        will-change: transform;
    }

    .diorama-latar-basic {
        animation: latarDollyBasic 1.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        will-change: transform;
    }

    .sayap-kiri-3d {
        animation: sayapBukaKiri3D 1.85s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
        will-change: transform, opacity;
    }

    .sayap-kanan-3d {
        animation: sayapBukaKanan3D 1.85s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both;
        will-change: transform, opacity;
    }

    .sudut-terbang-kiri-3d {
        animation: sudutTerbangKiri3D 1.6s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both;
        will-change: transform, opacity;
    }

    .sudut-terbang-kanan-3d {
        animation: sudutTerbangKanan3D 1.6s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both;
        will-change: transform, opacity;
    }

    .diorama-bingkai-3d {
        animation: portalBingkaiMasuk3D 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
        will-change: transform, opacity;
    }

    .diorama-bingkai-basic {
        animation: portalBingkaiBasic3D 1.15s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both;
        will-change: transform, opacity;
    }

    .portal-crest-ledak {
        animation: ledakanMonogramPortal 1.1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        will-change: transform, opacity;
    }

    .animasi-kupu-3d {
        animation: kupuTerbang3D 14s ease-in-out infinite;
        will-change: transform, opacity;
    }

    .animasi-sayap-kupu {
        transform-box: fill-box;
        transform-origin: center;
        animation: sayapKupu 0.38s ease-in-out infinite;
    }

    /* === ENGINE SINEMA 3D SCROLL-REVEAL, SWAY & PARALAKS (TERINSPIRASI 2.5D/3D MOTION) === */
    html.mode-autoscroll {
        scroll-behavior: auto !important;
    }

    @keyframes ayunKananOrganik {

        0%,
        100% {
            transform: perspective(900px) rotateZ(-4deg) rotateY(-6deg) translate3d(0, 0, 14px);
        }

        50% {
            transform: perspective(900px) rotateZ(4.5deg) rotateY(8deg) translate3d(4px, -6px, 24px);
        }
    }

    @keyframes ayunKiriOrganik {

        0%,
        100% {
            transform: perspective(900px) scaleX(-1) rotateZ(-4deg) rotateY(-6deg) translate3d(0, 0, 14px);
        }

        50% {
            transform: perspective(900px) scaleX(-1) rotateZ(4.5deg) rotateY(8deg) translate3d(-4px, -6px, 24px);
        }
    }

    @keyframes bingkaiHeroMuncul {
        0% {
            opacity: 0;
            transform: perspective(1200px) scale(0.9) translateZ(-40px);
        }

        100% {
            opacity: 1;
            transform: perspective(1200px) scale(1) translateZ(0);
        }
    }

    .ayun-kanan {
        transform-origin: bottom left;
        animation: ayunKananOrganik 8.5s ease-in-out infinite;
    }

    .ayun-kiri {
        transform-origin: bottom right;
        animation: ayunKiriOrganik 9s ease-in-out infinite;
    }

    .bingkai-hero-aktif {
        animation: bingkaiHeroMuncul 1.15s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .lapis-paralaks-scroll {
        transform: translate3d(0, calc(var(--sy, 0) * var(--sp, 0.06) * -1px), var(--pz, 0px));
    }

    .scroll-scrub-kiri {
        transform: translate3d(calc(var(--scrub, 0) * -22px), 0, 0);
    }

    .scroll-scrub-kanan {
        transform: translate3d(calc(var(--scrub, 0) * 22px), 0, 0);
    }

    /* Kit Reveal 60fps Berbasis Scroll Dua Arah (Aktif Saat Scroll Bawah & Kembali Scroll Atas, Reset Instan di Luar Layar) */
    html.lenis,
    html.lenis body {
        height: auto;
    }

    .lenis.lenis-smooth {
        scroll-behavior: auto !important;
    }

    .lenis.lenis-smooth [data-lenis-prevent] {
        overscroll-behavior: contain;
    }

    body.sinema-gsap-aktif [data-gsap] {
        will-change: transform, opacity;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-rise:not([data-gsap]) {
        opacity: 0;
        transform: translate3d(0, 26px, 0);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-rise:not([data-gsap]).fx-dari-atas {
        transform: translate3d(0, -24px, 0);
    }

    body.siap-3d .fx-rise-down:not([data-gsap]) {
        opacity: 0;
        transform: translate3d(0, -20px, 0);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-rise-down:not([data-gsap]).fx-dari-atas {
        transform: translate3d(0, 22px, 0);
    }

    body.siap-3d .fx-scale-in:not([data-gsap]) {
        opacity: 0;
        transform: translate3d(0, 16px, 0) scale(0.93);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-scale-in:not([data-gsap]).fx-dari-atas {
        transform: translate3d(0, -16px, 0) scale(0.93);
    }

    body.siap-3d .fx-scale-out:not([data-gsap]) {
        opacity: 0;
        transform: scale(1.06);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-slide-left:not([data-gsap]) {
        opacity: 0;
        transform: translate3d(-28px, 0, 0);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-slide-right:not([data-gsap]) {
        opacity: 0;
        transform: translate3d(28px, 0, 0);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-flip-in:not([data-gsap]) {
        opacity: 0;
        transform: perspective(1000px) rotateY(-12deg) translate3d(0, 18px, 0) scale(0.96);
        transition: none;
        backface-visibility: hidden;
    }

    body.siap-3d .fx-flip-in:not([data-gsap]).fx-dari-atas {
        transform: perspective(1000px) rotateY(12deg) translate3d(0, -18px, 0) scale(0.96);
    }

    body.siap-3d .fx-rise:not([data-gsap]).active,
    body.siap-3d .fx-rise-down:not([data-gsap]).active,
    body.siap-3d .fx-scale-in:not([data-gsap]).active,
    body.siap-3d .fx-scale-out:not([data-gsap]).active,
    body.siap-3d .fx-slide-left:not([data-gsap]).active,
    body.siap-3d .fx-slide-right:not([data-gsap]).active,
    body.siap-3d .fx-flip-in:not([data-gsap]).active {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
        transition:
            opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1),
            transform 0.72s cubic-bezier(0.16, 1, 0.3, 1),
            box-shadow 0.18s ease;
    }

    body.siap-3d .fx-selesai.active {
        transition: box-shadow 0.18s ease, border-color 0.18s ease, background-color 0.15s ease, color 0.15s ease;
    }

    .polaroid-3d-kiri {
        transform: rotate(-1.6deg);
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease;
    }

    .polaroid-3d-kanan {
        transform: rotate(1.6deg);
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease;
    }

    .polaroid-3d-kiri:hover,
    .polaroid-3d-kanan:hover {
        transform: perspective(900px) rotate(0deg) translateY(-4px) scale(1.02);
    }

    .slideshow-sinema-img {
        opacity: 0;
        transform: translate3d(0, 0, 0) scale(1);
        z-index: 0;
        will-change: opacity, transform;
        backface-visibility: hidden;
        transition:
            opacity 1.85s cubic-bezier(0.37, 0, 0.22, 1),
            transform 7.4s cubic-bezier(0.25, 0.1, 0.25, 1),
            filter 0.65s ease;
    }

    .slideshow-sinema-img.is-aktif-awal {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
        z-index: 2;
        transition: filter 0.65s ease;
    }

    .slideshow-sinema-img.is-aktif {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1.065);
        z-index: 2;
    }

    .slideshow-sinema-img.is-sebelum {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1.065);
        z-index: 1;
        transition:
            transform 7.4s cubic-bezier(0.25, 0.1, 0.25, 1),
            filter 0.65s ease;
    }

    .slideshow-sinema-img.is-diam {
        opacity: 0;
        transform: translate3d(0, 0, 0) scale(1);
        z-index: 0;
        transition: none;
    }

    .alur-titik {
        transition:
            transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.45s ease;
    }

    .alur-titik.is-terlewati {
        background: linear-gradient(180deg, #6E2C2C 0%, #4A1717 100%);
        color: #FAF4E8;
        border-color: #E7C87D;
        transform: scale(1.12);
        box-shadow: 0 0 0 6px rgba(197, 155, 67, 0.24), 0 10px 20px -6px rgba(74, 23, 23, 0.48);
    }

    .alur-kartu {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease,
            opacity 0.5s ease;
    }

    .alur-kartu.is-aktif-alur {
        border-color: rgba(197, 155, 67, 0.95);
        box-shadow: 0 24px 48px -16px rgba(90, 30, 30, 0.32), 0 0 0 1px rgba(231, 200, 125, 0.45);
        transform: translate3d(0, -3px, 0);
    }

    .alur-akhir {
        transition:
            transform 0.5s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.45s ease,
            box-shadow 0.5s ease,
            opacity 0.45s ease;
    }

    .alur-akhir.is-terlewati {
        transform: scale(1.1);
        box-shadow: 0 0 0 8px rgba(197, 155, 67, 0.24), 0 12px 24px -6px rgba(74, 23, 23, 0.5);
    }

    .pilar-mahkota {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.55s ease;
    }

    .pilar-mahkota .pilar-mahkota-bintang {
        transition:
            transform 0.7s cubic-bezier(0.22, 1, 0.36, 1),
            background-color 0.45s ease,
            border-color 0.45s ease;
    }

    .pilar-mahkota.is-menyala {
        transform: scale(1.12);
    }

    .pilar-mahkota.is-menyala .pilar-mahkota-bintang {
        transform: rotate(90deg);
        background-color: #0E3A36;
        border-color: #E6D19C;
        box-shadow: 0 0 0 6px rgba(197, 160, 89, 0.24), 0 8px 20px -4px rgba(14, 58, 54, 0.48);
    }

    .pilar-mahkota.is-menyala .pilar-mahkota-bintang-2 {
        transform: rotate(135deg);
        background-color: #16564F;
        border-color: #F3E5AB;
    }

    .pilar-mahkota.is-menyala .pilar-mahkota-angka {
        color: #F3E5AB;
    }

    .pilar-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-kartu.is-aktif-pilar {
        border-color: rgba(197, 160, 89, 0.95);
        box-shadow: 0 24px 48px -18px rgba(14, 58, 54, 0.3), 0 0 0 1px rgba(230, 209, 156, 0.52);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.55s ease;
    }

    .pilar-akhir.is-menyala {
        transform: scale(1.12);
        box-shadow: 0 0 0 8px rgba(197, 160, 89, 0.25), 0 12px 26px -6px rgba(14, 58, 54, 0.52);
    }

    .pilar-celestial-orb {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-celestial-orb.is-menyala {
        background: radial-gradient(circle at 35% 30%, #FFF8DC 0%, #DFBC6A 58%, #A6792C 100%);
        color: #08101E;
        border-color: #FFF3C4;
        transform: scale(1.12);
        box-shadow: 0 0 0 6px rgba(217, 182, 100, 0.2), 0 0 24px rgba(243, 229, 171, 0.58);
    }

    .pilar-celestial-sinar {
        transform-origin: left center;
        transform: scaleX(0.35);
        opacity: 0.35;
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.45s ease;
    }

    .pilar-celestial-orb.is-menyala + .pilar-celestial-sinar {
        transform: scaleX(1);
        opacity: 1;
    }

    .pilar-celestial-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-celestial-kartu.is-aktif-pilar {
        border-color: rgba(243, 229, 171, 0.78);
        box-shadow: 0 24px 48px -16px rgba(0, 0, 0, 0.88), 0 0 28px -6px rgba(217, 182, 100, 0.34);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-celestial-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-celestial-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-celestial-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-celestial-akhir.is-menyala {
        background: radial-gradient(circle at 35% 30%, #FFF8DC 0%, #DFBC6A 60%, #9E7227 100%);
        color: #08101E;
        transform: scale(1.12);
        box-shadow: 0 0 0 7px rgba(217, 182, 100, 0.22), 0 0 26px rgba(243, 229, 171, 0.58);
    }

    .pilar-noir-berlian {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-noir-berlian.is-menyala {
        background: linear-gradient(135deg, #FFF3C4 0%, #D4AF37 55%, #9B741B 100%);
        color: #09090B;
        border-color: #FFF7D6;
        transform: scale(1.14);
        box-shadow: 0 0 0 5px rgba(212, 175, 55, 0.2), 0 0 22px rgba(243, 229, 171, 0.52);
    }

    .pilar-noir-sinar {
        transform-origin: right center;
        transform: scaleX(0.35);
        opacity: 0.32;
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.45s ease;
    }

    .pilar-noir-berlian.is-menyala + .pilar-noir-sinar {
        transform: scaleX(1);
        opacity: 1;
    }

    .pilar-noir-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-noir-kartu.is-aktif-pilar {
        border-color: rgba(243, 229, 171, 0.82);
        box-shadow: 0 24px 48px -16px rgba(0, 0, 0, 0.92), 0 0 26px -6px rgba(212, 175, 55, 0.36);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-noir-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-noir-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-noir-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-noir-akhir.is-menyala {
        background: linear-gradient(135deg, #FFF3C4 0%, #D4AF37 55%, #9B741B 100%);
        color: #09090B;
        transform: scale(1.14);
        box-shadow: 0 0 0 6px rgba(212, 175, 55, 0.22), 0 0 24px rgba(243, 229, 171, 0.55);
    }

    .pilar-ivory-segel {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-ivory-segel.is-menyala {
        background: linear-gradient(145deg, #B58F5E 0%, #8F6A3F 58%, #6D4E2B 100%);
        color: #FDFBF7;
        border-color: #E7D5BA;
        transform: scale(1.14);
        box-shadow: 0 0 0 6px rgba(158, 123, 79, 0.18), 0 12px 24px -8px rgba(59, 46, 37, 0.45);
    }

    .pilar-ivory-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-ivory-kartu.is-aktif-pilar {
        border-color: rgba(158, 123, 79, 0.85);
        box-shadow: 0 26px 52px -20px rgba(59, 46, 37, 0.28), 0 0 0 1px rgba(198, 167, 125, 0.45);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-ivory-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-ivory-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-ivory-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-ivory-akhir.is-menyala {
        background: linear-gradient(145deg, #B58F5E 0%, #8F6A3F 58%, #6D4E2B 100%);
        color: #FDFBF7;
        transform: scale(1.12);
        box-shadow: 0 0 0 7px rgba(158, 123, 79, 0.18), 0 14px 26px -8px rgba(59, 46, 37, 0.45);
    }

    .pilar-burgundy-segel {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-burgundy-segel.is-menyala {
        background: linear-gradient(145deg, #7A2136 0%, #571727 56%, #340C16 100%);
        color: #F5E6C4;
        border-color: #E6C88C;
        transform: scale(1.14);
        box-shadow: 0 0 0 6px rgba(111, 31, 51, 0.2), 0 12px 24px -8px rgba(42, 10, 19, 0.52);
    }

    .pilar-burgundy-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-burgundy-kartu.is-aktif-pilar {
        border-color: rgba(111, 31, 51, 0.72);
        box-shadow: 0 26px 52px -20px rgba(42, 10, 19, 0.32), 0 0 0 1px rgba(230, 200, 140, 0.55);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-burgundy-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-burgundy-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-burgundy-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-burgundy-akhir.is-menyala {
        background: linear-gradient(145deg, #7A2136 0%, #571727 56%, #340C16 100%);
        color: #F5E6C4;
        transform: scale(1.12);
        box-shadow: 0 0 0 7px rgba(111, 31, 51, 0.2), 0 14px 26px -8px rgba(42, 10, 19, 0.52);
    }

    .pilar-midnight-segel {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-midnight-segel.is-menyala {
        background: linear-gradient(145deg, #F4F8FF 0%, #DCE6F5 54%, #9FB6D9 100%);
        color: #071022;
        border-color: #FFFFFF;
        transform: scale(1.14);
        box-shadow: 0 0 0 6px rgba(197, 212, 234, 0.22), 0 0 24px rgba(220, 230, 245, 0.55);
    }

    .pilar-midnight-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-midnight-kartu.is-aktif-pilar {
        border-color: rgba(220, 230, 245, 0.78);
        box-shadow: 0 26px 52px -18px rgba(4, 9, 20, 0.88), 0 0 26px -6px rgba(197, 212, 234, 0.32);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-midnight-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-midnight-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-midnight-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-midnight-akhir.is-menyala {
        background: linear-gradient(145deg, #F4F8FF 0%, #DCE6F5 54%, #9FB6D9 100%);
        color: #071022;
        transform: scale(1.12);
        box-shadow: 0 0 0 7px rgba(197, 212, 234, 0.22), 0 0 26px rgba(220, 230, 245, 0.58);
    }

    .pilar-emerald-segel {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-emerald-segel.is-menyala {
        background: linear-gradient(145deg, #F7E8C3 0%, #E5C98B 54%, #B89348 100%);
        color: #071D17;
        border-color: #FFF8E6;
        transform: scale(1.14);
        box-shadow: 0 0 0 6px rgba(229, 201, 139, 0.24), 0 0 24px rgba(244, 228, 188, 0.56);
    }

    .pilar-emerald-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-emerald-kartu.is-aktif-pilar {
        border-color: rgba(244, 228, 188, 0.8);
        box-shadow: 0 26px 52px -18px rgba(4, 16, 12, 0.88), 0 0 26px -6px rgba(229, 201, 139, 0.34);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-emerald-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-emerald-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-emerald-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-emerald-akhir.is-menyala {
        background: linear-gradient(145deg, #F7E8C3 0%, #E5C98B 54%, #B89348 100%);
        color: #071D17;
        transform: scale(1.12);
        box-shadow: 0 0 0 7px rgba(229, 201, 139, 0.24), 0 0 26px rgba(244, 228, 188, 0.58);
    }

    .pilar-pearl-segel {
        transition:
            transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            border-color 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-pearl-segel.is-menyala {
        background: linear-gradient(145deg, #333E50 0%, #1E2530 58%, #12171F 100%);
        color: #FFFFFF;
        border-color: #FFFFFF;
        transform: scale(1.14);
        box-shadow: 0 0 0 6px rgba(141, 153, 171, 0.28), 0 12px 24px -6px rgba(30, 37, 48, 0.45);
    }

    .pilar-pearl-kartu {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.5s ease,
            box-shadow 0.55s ease;
    }

    .pilar-pearl-kartu.is-aktif-pilar {
        border-color: rgba(85, 97, 115, 0.55);
        box-shadow: 0 24px 48px -18px rgba(30, 37, 48, 0.24), 0 0 22px -6px rgba(141, 153, 171, 0.32);
        transform: translate3d(0, -3px, 0);
    }

    .pilar-pearl-kartu .pilar-potret-img {
        transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        transform: scale(1.07);
    }

    .pilar-pearl-kartu.is-menyala .pilar-potret-img {
        transform: scale(1);
    }

    .pilar-pearl-akhir {
        transition:
            transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.45s ease,
            color 0.45s ease,
            box-shadow 0.55s ease;
    }

    .pilar-pearl-akhir.is-menyala {
        background: linear-gradient(145deg, #333E50 0%, #1E2530 58%, #12171F 100%);
        color: #FFFFFF;
        transform: scale(1.12);
        box-shadow: 0 0 0 7px rgba(141, 153, 171, 0.28), 0 12px 24px -6px rgba(30, 37, 48, 0.45);
    }

    @keyframes alurNadiEmas {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.72;
        }

        50% {
            transform: scale(1.65);
            opacity: 0;
        }
    }

    .alur-penanda-cincin {
        animation: alurNadiEmas 2.2s ease-out infinite;
    }

    @keyframes bungaPenutupAyun {

        0%,
        100% {
            transform: scale(1.02) rotate(-1.7deg) translate3d(0, 0, 0);
        }

        50% {
            transform: scale(1.055) rotate(1.7deg) translate3d(0, -5px, 0);
        }
    }

    @keyframes bungaPenutupAyunBalik {

        0%,
        100% {
            transform: scale(1.01) rotate(2.4deg) translate3d(0, 0, 0);
        }

        50% {
            transform: scale(1.045) rotate(-2.4deg) translate3d(0, -6px, 0);
        }
    }

    .bunga-penutup-ayun {
        transform-origin: bottom center;
        animation: bungaPenutupAyun 5.8s ease-in-out infinite;
        will-change: transform;
    }

    .bunga-penutup-ayun-balik {
        transform-origin: bottom center;
        animation: bungaPenutupAyunBalik 7s ease-in-out infinite;
        will-change: transform;
    }

    @media (prefers-reduced-motion: reduce) {

        .alur-penanda-cincin,
        .bunga-penutup-ayun,
        .bunga-penutup-ayun-balik {
            animation: none !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .slideshow-sinema-img,
        .slideshow-sinema-img.is-aktif,
        .slideshow-sinema-img.is-sebelum {
            transform: none !important;
            transition: opacity 0.6s ease !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .animasi-nafas,
        .animasi-goyang,
        .animasi-melayang,
        .animasi-bintang,
        .animasi-kilau,
        .animasi-kelopak-jatuh,
        .animasi-kunang,
        .animasi-debu-emas,
        .animasi-bintang-jatuh,
        .animasi-orbit,
        .animasi-orbit-balik,
        .animasi-segel,
        .animasi-awan,
        .animasi-marquee,
        .animasi-ayun-3d,
        .animasi-ayun-3d-balik,
        .animasi-kelopak-3d,
        .animasi-burung,
        .animasi-kepak,
        .animasi-sinar,
        .ayun-kanan,
        .ayun-kiri,
        .bingkai-hero-aktif,
        .diorama-kamera-3d,
        .diorama-latar-3d,
        .diorama-latar-basic,
        .sayap-kiri-3d,
        .sayap-kanan-3d,
        .sudut-terbang-kiri-3d,
        .sudut-terbang-kanan-3d,
        .diorama-bingkai-3d,
        .diorama-bingkai-basic,
        .portal-crest-ledak,
        .animasi-kupu-3d,
        .animasi-sayap-kupu,
        .jawa-sapu-kiri,
        .jawa-sapu-kanan,
        .jawa-latar-dolly,
        .jawa-pendopo-masuk,
        .jawa-janur-kiri,
        .jawa-janur-kanan,
        .jawa-bunga-masuk,
        .jawa-bingkai-masuk,
        .jawa-teks-masuk,
        .jawa-burung-terbang,
        .efek-shimmer-kartu::after {
            animation: none !important;
        }

        .jawa-sapu-kiri,
        .jawa-sapu-kanan {
            opacity: 0 !important;
        }

        body.siap-3d .masuk-3d,
        body.siap-3d .fx-rise,
        body.siap-3d .fx-rise-down,
        body.siap-3d .fx-scale-in,
        body.siap-3d .fx-scale-out,
        body.siap-3d .fx-slide-left,
        body.siap-3d .fx-slide-right,
        body.siap-3d .fx-flip-in {
            opacity: 1 !important;
            transform: none !important;
        }

        .scroll-scrub-kiri,
        .scroll-scrub-kanan,
        .lapis-paralaks-scroll {
            transform: none !important;
        }
    }

    .buku-tamu-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(191, 161, 95, 0.48) transparent;
    }

    .buku-tamu-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .buku-tamu-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .buku-tamu-scroll::-webkit-scrollbar-thumb {
        background: rgba(191, 161, 95, 0.42);
        border-radius: 9999px;
    }

    .buku-tamu-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(191, 161, 95, 0.72);
    }

    /* === KUNCI SKALA ANTI-ZOOM KOLOM UNDANGAN TENGAH (TAMPILAN WEB/DESKTOP) === */
    html.desktop-triptych [data-tata-letak-tema] {
        display: flex !important;
    }

    html.desktop-triptych [data-tata-letak-tema]>aside {
        display: flex !important;
        flex: 1 1 0% !important;
        min-width: 0 !important;
        position: sticky !important;
        top: 0 !important;
        height: 100vh !important;
        height: 100dvh !important;
        align-items: center !important;
        justify-content: center !important;
        padding-top: var(--tinggi-bar-demo-viewport, 0px) !important;
    }

    /* Kolom luar tidak memakai zoom agar elemen position:fixed di dalamnya tidak terkena bug koordinat Chrome 128+ */
    html.desktop-triptych [data-kolom-undangan] {
        box-sizing: content-box !important;
        width: var(--lebar-kolom-viewport, 460px) !important;
        flex-shrink: 0 !important;
        border-left-width: 1px !important;
        border-right-width: 1px !important;
    }

    html.desktop-triptych [data-kolom-undangan]>[data-progres-undangan] {
        width: var(--lebar-kolom-viewport, 460px) !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    html.desktop-triptych [data-kolom-undangan]>[data-latar-undangan] {
        width: var(--lebar-kolom-viewport, 460px) !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    html.desktop-triptych [data-kolom-undangan]>[data-latar-undangan]>[data-latar-zoom] {
        width: var(--lebar-kolom-undangan, 460px) !important;
        height: var(--tinggi-layar-inv, 100dvh) !important;
        zoom: var(--inv-zoom, 1);
    }

    html.desktop-triptych [data-kolom-undangan]>[data-transisi-sampul],
    html.desktop-triptych [data-kolom-undangan]>[data-intro-pembuka] {
        width: var(--lebar-kolom-viewport, 460px) !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
        height: auto !important;
        padding-top: var(--tinggi-bar-demo-viewport, 0px) !important;
    }

    html.desktop-triptych [data-kolom-undangan]>[data-transisi-sampul]>div,
    html.desktop-triptych [data-kolom-undangan]>[data-intro-pembuka]>div {
        width: var(--lebar-kolom-undangan, 460px) !important;
        height: var(--tinggi-tirai-dalam-inv, 100%) !important;
        zoom: var(--inv-zoom, 1);
    }

    html.desktop-triptych [data-kolom-undangan]>main[data-panggung-3d] {
        width: var(--lebar-kolom-undangan, 460px) !important;
        zoom: var(--inv-zoom, 1);
        padding-top: var(--tinggi-bar-demo-inv, 0px) !important;
    }

    /* Jaga tinggi hero diorama tetap proporsional 1 layar normal saat browser di-zoom in/out */
    html.desktop-triptych [data-kolom-undangan] section[data-diorama-3d].h-dvh {
        height: var(--tinggi-layar-inv, 100dvh) !important;
    }

    html.desktop-triptych [data-kolom-undangan] section[data-diorama-3d][class*="min-h-[96dvh]"] {
        min-height: calc(var(--tinggi-layar-inv, 100dvh) * 0.96) !important;
    }

    html.desktop-triptych [data-kolom-undangan] section[data-diorama-3d][class*="min-h-[96dvh]"]>div {
        min-height: calc(var(--tinggi-layar-inv, 100dvh) * 0.96 - 2rem) !important;
    }

    /* === TATA LETAK PANGGUNG TABLET (KOLOM PORTRAIT TERPUSAT + SAYAP ARTWORK KIRI & KANAN) === */
    @media (min-width: 680px) and (max-width: 1023px) {
        html:not(.desktop-triptych):not(.tablet-stage) [data-tata-letak-tema] {
            display: flex !important;
        }

        html:not(.desktop-triptych):not(.tablet-stage) [data-tata-letak-tema]>aside {
            display: flex !important;
            flex: 1 1 0% !important;
            min-width: 0 !important;
            position: sticky !important;
            top: 0 !important;
            height: 100vh !important;
            height: 100dvh !important;
            align-items: center !important;
            justify-content: center !important;
            padding-top: 0 !important;
        }

        html:not(.desktop-triptych):not(.tablet-stage) [data-tata-letak-tema]>aside>.lapis-3d.z-20 {
            display: none !important;
        }

        html:not(.desktop-triptych):not(.tablet-stage) [data-kolom-undangan] {
            box-sizing: content-box !important;
            width: 440px !important;
            flex-shrink: 0 !important;
            border-left-width: 1px !important;
            border-right-width: 1px !important;
        }

        html:not(.desktop-triptych):not(.tablet-stage) [data-kolom-undangan]>[data-progres-undangan],
        html:not(.desktop-triptych):not(.tablet-stage) [data-kolom-undangan]>[data-latar-undangan],
        html:not(.desktop-triptych):not(.tablet-stage) [data-kolom-undangan]>[data-transisi-sampul],
        html:not(.desktop-triptych):not(.tablet-stage) [data-kolom-undangan]>[data-intro-pembuka] {
            width: 440px !important;
            left: 0 !important;
            right: 0 !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }
    }

    /* === KUNCI SKALA ANTI-ZOOM MODE TABLET (KUNJUNGAN LANGSUNG) === */
    html.tablet-stage [data-tata-letak-tema] {
        display: flex !important;
    }

    html.tablet-stage [data-tata-letak-tema]>aside {
        display: flex !important;
        flex: 1 1 0% !important;
        min-width: 0 !important;
        position: sticky !important;
        top: 0 !important;
        height: 100vh !important;
        height: 100dvh !important;
        align-items: center !important;
        justify-content: center !important;
        padding-top: var(--tinggi-bar-demo-viewport, 0px) !important;
    }

    html.tablet-stage [data-tata-letak-tema]>aside>.lapis-3d.z-20 {
        display: none !important;
    }

    html.tablet-stage [data-kolom-undangan] {
        box-sizing: content-box !important;
        width: var(--lebar-kolom-viewport, 440px) !important;
        flex-shrink: 0 !important;
        border-left-width: 1px !important;
        border-right-width: 1px !important;
    }

    html.tablet-stage [data-kolom-undangan]>[data-progres-undangan],
    html.tablet-stage [data-kolom-undangan]>[data-latar-undangan] {
        width: var(--lebar-kolom-viewport, 440px) !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    html.tablet-stage [data-kolom-undangan]>[data-latar-undangan] {
        top: 0 !important;
        bottom: 0 !important;
    }

    html.tablet-stage [data-kolom-undangan]>[data-latar-undangan]>[data-latar-zoom] {
        width: var(--lebar-kolom-undangan, 440px) !important;
        height: var(--tinggi-layar-inv, 100dvh) !important;
        zoom: var(--inv-zoom, 1);
    }

    html.tablet-stage [data-kolom-undangan]>[data-transisi-sampul],
    html.tablet-stage [data-kolom-undangan]>[data-intro-pembuka] {
        width: var(--lebar-kolom-viewport, 440px) !important;
        top: 0 !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
        height: auto !important;
        padding-top: var(--tinggi-bar-demo-viewport, 0px) !important;
    }

    html.tablet-stage [data-kolom-undangan]>[data-transisi-sampul]>div,
    html.tablet-stage [data-kolom-undangan]>[data-intro-pembuka]>div {
        width: var(--lebar-kolom-undangan, 440px) !important;
        height: var(--tinggi-tirai-dalam-inv, 100%) !important;
        zoom: var(--inv-zoom, 1);
    }

    html.tablet-stage [data-kolom-undangan]>main[data-panggung-3d] {
        width: var(--lebar-kolom-undangan, 440px) !important;
        zoom: var(--inv-zoom, 1);
        padding-top: var(--tinggi-bar-demo-inv, 0px) !important;
    }

    html.tablet-stage [data-kolom-undangan] .jawa-hero-layar-penuh,
    html.tablet-stage [data-kolom-undangan] .rustic-hero-layar-penuh,
    html.tablet-stage [data-kolom-undangan] .syari-hero-layar-penuh,
    html.tablet-stage [data-kolom-undangan] .celestial-hero-layar-penuh,
    html.tablet-stage [data-kolom-undangan] section[data-diorama-3d].h-dvh {
        height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
    }

    /* === INTRO PEMBUKA SERAGAM CLEAN & SLOW FADE (SELURUH TEMA, 60FPS GPU-COMPOSITED) === */
    @keyframes introBingkaiMasuk {
        0% {
            opacity: 0;
            transform: scale(0.96);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes introElemenNaik {
        0% {
            opacity: 0;
            transform: translate3d(0, 20px, 0);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes introMonogramMekar {
        0% {
            opacity: 0;
            transform: scale(0.84) translate3d(0, 14px, 0);
        }

        100% {
            opacity: 1;
            transform: scale(1) translate3d(0, 0, 0);
        }
    }

    @keyframes introNamaDariKiri {
        0% {
            opacity: 0;
            transform: translate3d(-18px, 6px, 0);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes introNamaDariKanan {
        0% {
            opacity: 0;
            transform: translate3d(18px, 6px, 0);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes introAmpMekar {
        0% {
            opacity: 0;
            transform: scale(0.72);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes introGarisBentang {
        0% {
            opacity: 0;
            transform: scaleX(0);
        }

        100% {
            opacity: 1;
            transform: scaleX(1);
        }
    }

    @keyframes introPendarNafas {

        0%,
        100% {
            opacity: 0.72;
            transform: scale(0.98);
        }

        50% {
            opacity: 1;
            transform: scale(1.04);
        }
    }

    .intro-pembuka-tirai {
        will-change: opacity;
        backface-visibility: hidden;
    }

    .intro-pembuka-tirai .intro-pendar {
        animation: introPendarNafas 4s ease-in-out infinite;
    }

    /* Tahan seluruh elemen pada opacity 0 hingga .intro-mulai aktif (setelah layar siap/spinner hilang) */
    .intro-pembuka-tirai .intro-bingkai,
    .intro-pembuka-tirai .intro-tahap-1,
    .intro-pembuka-tirai .intro-tahap-2,
    .intro-pembuka-tirai .intro-nama-pria,
    .intro-pembuka-tirai .intro-nama-amp,
    .intro-pembuka-tirai .intro-nama-wanita,
    .intro-pembuka-tirai .intro-garis,
    .intro-pembuka-tirai .intro-tanggal,
    .intro-pembuka-tirai .intro-petunjuk {
        opacity: 0;
    }

    .intro-pembuka-tirai.intro-mulai .intro-bingkai {
        animation: introBingkaiMasuk 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-tahap-1 {
        animation: introElemenNaik 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-tahap-2 {
        animation: introMonogramMekar 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.52s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-nama-pria {
        animation: introNamaDariKiri 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.86s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-nama-amp {
        animation: introAmpMekar 0.75s cubic-bezier(0.16, 1, 0.3, 1) 1.02s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-nama-wanita {
        animation: introNamaDariKanan 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.86s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-garis {
        transform-origin: center;
        animation: introGarisBentang 0.85s cubic-bezier(0.22, 1, 0.36, 1) 1.22s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-tanggal {
        animation: introElemenNaik 0.8s cubic-bezier(0.22, 1, 0.36, 1) 1.42s both;
    }

    .intro-pembuka-tirai.intro-mulai .intro-petunjuk {
        animation: introElemenNaik 0.7s ease 1.68s both;
    }

    /* Transisi Keluar Seragam: Fade-Out Lambat & Halus Menuju Sampul (1.35s) */
    .intro-pembuka-tirai[data-intro-keluar="fade-halus"] {
        transition: opacity 1.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .intro-pembuka-tirai[data-intro-keluar="fade-halus"] .intro-pusat {
        transition:
            opacity 1.05s cubic-bezier(0.22, 1, 0.36, 1),
            transform 1.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .intro-pembuka-tirai.intro-keluar {
        pointer-events: none;
    }

    .intro-pembuka-tirai.intro-keluar[data-intro-keluar="fade-halus"] {
        opacity: 0;
    }

    .intro-pembuka-tirai.intro-keluar[data-intro-keluar="fade-halus"] .intro-pusat {
        opacity: 0;
        transform: translate3d(0, -10px, 0) scale(0.985);
    }

    .intro-pembuka-tirai.intro-selesai,
    .intro-pembuka-tirai.intro-selesai * {
        animation: none !important;
    }

    /* === KOREOGRAFI TEKS HERO TEMA ADAT (MENYATU & BERLAPIS, 60FPS GPU-COMPOSITED) === */
    @keyframes adatHeroPendarMasuk {
        0% {
            opacity: 0;
            transform: scale(0.72);
        }

        55% {
            opacity: 1;
            transform: scale(1.03);
        }

        100% {
            opacity: 0.9;
            transform: scale(1);
        }
    }

    @keyframes adatHeroEyebrowMasuk {
        0% {
            opacity: 0;
            transform: translate3d(0, -12px, 0) scale(0.95);
            filter: blur(3px);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0px);
        }
    }

    @keyframes adatHeroNamaKiri {
        0% {
            opacity: 0;
            transform: translate3d(-24px, 10px, 0) scale(0.94);
            filter: blur(5px);
        }

        60% {
            opacity: 1;
            filter: blur(0.4px);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0px);
        }
    }

    @keyframes adatHeroNamaKanan {
        0% {
            opacity: 0;
            transform: translate3d(24px, 10px, 0) scale(0.94);
            filter: blur(5px);
        }

        60% {
            opacity: 1;
            filter: blur(0.4px);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0px);
        }
    }

    @keyframes adatHeroAmpMekar {
        0% {
            opacity: 0;
            transform: scale(0.42) rotate(-14deg);
            filter: blur(3px);
        }

        68% {
            opacity: 1;
            transform: scale(1.08) rotate(2deg);
            filter: blur(0px);
        }

        100% {
            opacity: 1;
            transform: scale(1) rotate(0deg);
            filter: blur(0px);
        }
    }

    @keyframes adatHeroGarisBentang {
        0% {
            opacity: 0;
            transform: scaleX(0);
        }

        100% {
            opacity: 1;
            transform: scaleX(1);
        }
    }

    @keyframes adatHeroInfoNaik {
        0% {
            opacity: 0;
            transform: translate3d(0, 14px, 0) scale(0.97);
            filter: blur(3px);
        }

        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0px);
        }
    }

    @keyframes adatHeroKilauSapu {
        0% {
            opacity: 0;
            transform: translate3d(-125%, 0, 0) skewX(-18deg);
        }

        24% {
            opacity: 0.95;
        }

        76% {
            opacity: 0.85;
        }

        100% {
            opacity: 0;
            transform: translate3d(175%, 0, 0) skewX(-18deg);
        }
    }

    .adat-hero-teks {
        --adat-jeda-awal: 0s;
        --adat-pendar: rgba(230, 201, 135, 0.24);
        --adat-kilau: rgba(255, 246, 214, 0.34);
    }

    .adat-hero-teks.adat-hero-teks-jeda {
        --adat-jeda-awal: 0.72s;
    }

    .adat-hero-teks.adat-hero-teks-sunda25d {
        --adat-jeda-awal: 2.75s;
    }

    .adat-hero-teks-diam {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.45s ease;
    }

    .adat-hero-teks-aktif {
        opacity: 1;
    }

    .adat-hero-teks-diam .adat-hero-pendar,
    .adat-hero-teks-diam .adat-hero-eyebrow,
    .adat-hero-teks-diam .adat-hero-nama-pria,
    .adat-hero-teks-diam .adat-hero-amp,
    .adat-hero-teks-diam .adat-hero-garis-kiri,
    .adat-hero-teks-diam .adat-hero-garis-kanan,
    .adat-hero-teks-diam .adat-hero-nama-wanita,
    .adat-hero-teks-diam .adat-hero-info,
    .adat-hero-teks-diam .adat-hero-gulir,
    .adat-hero-teks-diam .adat-hero-kilau-sapu,
    .adat-hero-teks-sunda25d .adat-hero-pendar,
    .adat-hero-teks-sunda25d .adat-hero-eyebrow,
    .adat-hero-teks-sunda25d .adat-hero-nama-pria,
    .adat-hero-teks-sunda25d .adat-hero-amp,
    .adat-hero-teks-sunda25d .adat-hero-garis-kiri,
    .adat-hero-teks-sunda25d .adat-hero-garis-kanan,
    .adat-hero-teks-sunda25d .adat-hero-nama-wanita,
    .adat-hero-teks-sunda25d .adat-hero-info,
    .adat-hero-teks-sunda25d .adat-hero-gulir,
    .adat-hero-teks-sunda25d .adat-hero-kilau-sapu {
        opacity: 0;
        animation: none;
    }

    .adat-hero-pendar {
        background: radial-gradient(ellipse 68% 58% at 50% 48%, var(--adat-pendar) 0%, transparent 74%);
        filter: blur(8px);
    }

    .adat-hero-kilau-wadah {
        -webkit-mask-image: radial-gradient(ellipse 76% 68% at 50% 50%, #000 32%, transparent 100%);
        mask-image: radial-gradient(ellipse 76% 68% at 50% 50%, #000 32%, transparent 100%);
    }

    .adat-hero-kilau-sapu {
        background: linear-gradient(90deg, transparent 0%, var(--adat-kilau) 50%, transparent 100%);
        opacity: 0;
    }

    .adat-hero-teks-aktif .adat-hero-pendar,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-pendar {
        animation: adatHeroPendarMasuk 1.45s cubic-bezier(0.16, 1, 0.3, 1) var(--adat-jeda-awal) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-eyebrow,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-eyebrow {
        animation: adatHeroEyebrowMasuk 0.95s cubic-bezier(0.16, 1, 0.3, 1) calc(var(--adat-jeda-awal) + 0.06s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-nama-pria,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-nama-pria {
        animation: adatHeroNamaKiri 1.15s cubic-bezier(0.16, 1, 0.3, 1) calc(var(--adat-jeda-awal) + 0.22s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-nama-wanita,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-nama-wanita {
        animation: adatHeroNamaKanan 1.15s cubic-bezier(0.16, 1, 0.3, 1) calc(var(--adat-jeda-awal) + 0.38s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-amp,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-amp {
        animation: adatHeroAmpMekar 0.95s cubic-bezier(0.16, 1, 0.3, 1) calc(var(--adat-jeda-awal) + 0.44s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-garis-kiri,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-garis-kiri {
        transform-origin: right center;
        animation: adatHeroGarisBentang 0.85s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--adat-jeda-awal) + 0.56s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-garis-kanan,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-garis-kanan {
        transform-origin: left center;
        animation: adatHeroGarisBentang 0.85s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--adat-jeda-awal) + 0.56s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-kilau-sapu,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-kilau-sapu {
        animation: adatHeroKilauSapu 1.35s cubic-bezier(0.25, 0.1, 0.25, 1) calc(var(--adat-jeda-awal) + 0.84s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-info,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-info {
        animation: adatHeroInfoNaik 0.95s cubic-bezier(0.16, 1, 0.3, 1) calc(var(--adat-jeda-awal) + 0.78s) both;
        will-change: transform, opacity;
    }

    .adat-hero-teks-aktif .adat-hero-gulir,
    .cinema-aktif .adat-hero-teks-sunda25d .adat-hero-gulir {
        animation: adatHeroInfoNaik 0.85s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--adat-jeda-awal) + 1.02s) both;
        will-change: transform, opacity;
    }

    @media (prefers-reduced-motion: reduce) {
        .intro-pembuka-tirai {
            display: none !important;
        }

        .adat-hero-teks,
        .adat-hero-teks-aktif,
        .adat-hero-teks .adat-hero-pendar,
        .adat-hero-teks .adat-hero-eyebrow,
        .adat-hero-teks .adat-hero-nama-pria,
        .adat-hero-teks .adat-hero-amp,
        .adat-hero-teks .adat-hero-garis-kiri,
        .adat-hero-teks .adat-hero-garis-kanan,
        .adat-hero-teks .adat-hero-nama-wanita,
        .adat-hero-teks .adat-hero-info,
        .adat-hero-teks .adat-hero-gulir {
            animation: none !important;
            transition: none !important;
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
        }

        .adat-hero-teks-diam {
            opacity: 0 !important;
        }

        .adat-hero-teks .adat-hero-kilau-sapu {
            display: none !important;
        }
    }
</style>
@if (request()->boolean('kanvas'))
    <style>
        @media (max-width: 1023px) {

            html,
            body {
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            html::-webkit-scrollbar,
            body::-webkit-scrollbar {
                display: none;
            }
        }
    </style>
@endif
<script>
    (function() {
        if (window.self !== window.top) {
            return;
        }

        const root = document.documentElement;
        const KUNCI_OS_DPR = 'sesitemu_os_dpr_v1';

        function hitungSkalaOs(dpr, lebarLuar, lebarDalam) {
            if (lebarLuar > 0 && lebarDalam > 0) {
                const rasioLuar = lebarLuar / lebarDalam;
                if (Math.abs(rasioLuar - 1) <= 0.03) {
                    return dpr;
                }
                const estimasi = dpr / rasioLuar;
                const dibulatkan = Math.round(estimasi * 4) / 4;
                if (dibulatkan >= 1 && dibulatkan <= 3 && Math.abs(estimasi - dibulatkan) <= 0.14) {
                    return dibulatkan;
                }
            }
            return null;
        }

        function ambilSkalaOs(dpr, lebarLuar, lebarDalam) {
            const terhitung = hitungSkalaOs(dpr, lebarLuar, lebarDalam);
            if (terhitung !== null) {
                try {
                    sessionStorage.setItem(KUNCI_OS_DPR, String(terhitung));
                } catch (e) {}
                return terhitung;
            }
            try {
                const tersimpan = Number.parseFloat(sessionStorage.getItem(KUNCI_OS_DPR) || '');
                if (Number.isFinite(tersimpan) && tersimpan >= 1 && tersimpan <= 3) {
                    return tersimpan;
                }
            } catch (e) {}
            return 1;
        }

        function sinkronkanSkalaUndangan() {
            const lebarDalam = window.innerWidth || root.clientWidth || 0;
            const lebarKlien = root.clientWidth || lebarDalam;
            const tinggiDalam = window.innerHeight || root.clientHeight || 0;
            const dpr = window.devicePixelRatio || 1;

            let lebarLuar = window.outerWidth || 0;
            const availW = window.screen && window.screen.availWidth ? window.screen.availWidth : 0;
            if (availW > 0 && lebarLuar > availW && lebarLuar - availW <= 32) {
                lebarLuar = availW;
            }

            const osDpr = ambilSkalaOs(dpr, lebarLuar, lebarDalam);
            let browserZoom = osDpr > 0 ? dpr / osDpr : 1;

            if (Math.abs(browserZoom - 1) < 0.015) {
                browserZoom = 1;
            }
            browserZoom = Math.max(0.25, Math.min(4, browserZoom));

            const lebarTanpaZoom = lebarDalam * browserZoom;
            const tinggiTanpaZoom = tinggiDalam * browserZoom;

            if (lebarTanpaZoom >= 1024) {
                const invZoom = Number((1 / browserZoom).toFixed(4));
                const kolomEl = document.querySelector('[data-kolom-undangan]');
                const lebarLg = Number.parseInt(kolomEl?.dataset.lebarLg || '460', 10) || 460;
                const lebarXl = Number.parseInt(kolomEl?.dataset.lebarXl || '490', 10) || 490;
                const lebarKolom = lebarTanpaZoom >= 1280 ? lebarXl : lebarLg;
                const lebarViewport = Math.min(Math.max(320, lebarKlien - 2), lebarKolom * invZoom);

                const barEl = document.querySelector('[data-bar-pratinjau]');
                const tinggiBarViewport = barEl ? Math.ceil(barEl.getBoundingClientRect().height) : 0;
                const tinggiBarInv = tinggiBarViewport / invZoom;
                const tinggiSampulDalam = Math.max(320, (tinggiDalam - tinggiBarViewport) / invZoom);

                root.classList.remove('tablet-stage');
                root.classList.add('desktop-triptych');
                root.style.setProperty('--browser-zoom', browserZoom.toFixed(4));
                root.style.setProperty('--inv-zoom', String(invZoom));
                root.style.setProperty('--lebar-kolom-undangan', `${lebarKolom}px`);
                root.style.setProperty('--lebar-kolom-viewport', `${lebarViewport.toFixed(2)}px`);
                root.style.setProperty('--tinggi-layar-inv', `${Math.round(tinggiTanpaZoom)}px`);
                root.style.setProperty('--tinggi-bar-demo-viewport', `${tinggiBarViewport}px`);
                root.style.setProperty('--tinggi-bar-demo-inv', `${tinggiBarInv.toFixed(2)}px`);
                root.style.setProperty('--tinggi-tirai-dalam-inv', `${tinggiSampulDalam.toFixed(2)}px`);
            } else if (lebarTanpaZoom >= 680) {
                const invZoom = Number((1 / browserZoom).toFixed(4));
                const lebarKolom = 440;
                const lebarViewport = Math.min(Math.max(320, lebarKlien - 2), lebarKolom * invZoom);

                const barEl = document.querySelector('[data-bar-pratinjau]');
                const tinggiBarViewport = barEl ? Math.ceil(barEl.getBoundingClientRect().height) : 0;
                const tinggiBarInv = tinggiBarViewport / invZoom;
                const tinggiSampulDalam = Math.max(320, (tinggiDalam - tinggiBarViewport) / invZoom);

                root.classList.remove('desktop-triptych');
                root.classList.add('tablet-stage');
                root.style.setProperty('--browser-zoom', browserZoom.toFixed(4));
                root.style.setProperty('--inv-zoom', String(invZoom));
                root.style.setProperty('--lebar-kolom-undangan', `${lebarKolom}px`);
                root.style.setProperty('--lebar-kolom-viewport', `${lebarViewport.toFixed(2)}px`);
                root.style.setProperty('--tinggi-layar-inv', `${Math.round(tinggiTanpaZoom)}px`);
                root.style.setProperty('--tinggi-bar-demo-viewport', `${tinggiBarViewport}px`);
                root.style.setProperty('--tinggi-bar-demo-inv', `${tinggiBarInv.toFixed(2)}px`);
                root.style.setProperty('--tinggi-tirai-dalam-inv', `${tinggiSampulDalam.toFixed(2)}px`);
            } else {
                root.classList.remove('desktop-triptych', 'tablet-stage');
                root.style.removeProperty('--browser-zoom');
                root.style.removeProperty('--inv-zoom');
                root.style.removeProperty('--lebar-kolom-undangan');
                root.style.removeProperty('--lebar-kolom-viewport');
                root.style.removeProperty('--tinggi-layar-inv');
                root.style.removeProperty('--tinggi-bar-demo-viewport');
                root.style.removeProperty('--tinggi-bar-demo-inv');
                root.style.removeProperty('--tinggi-tirai-dalam-inv');
            }
        }

        sinkronkanSkalaUndangan();
        window.addEventListener('resize', sinkronkanSkalaUndangan, {
            passive: true
        });
        window.addEventListener('load', sinkronkanSkalaUndangan);
        document.addEventListener('DOMContentLoaded', () => {
            sinkronkanSkalaUndangan();
            const barEl = document.querySelector('[data-bar-pratinjau]');
            if (barEl && 'ResizeObserver' in window) {
                new ResizeObserver(sinkronkanSkalaUndangan).observe(barEl);
            }
        });

        let mediaDpr = null;

        function pantauDpr() {
            if (mediaDpr && mediaDpr.removeEventListener) {
                mediaDpr.removeEventListener('change', saatDprBerubah);
            }
            if (window.matchMedia) {
                mediaDpr = window.matchMedia(`(resolution: ${window.devicePixelRatio}dppx)`);
                if (mediaDpr.addEventListener) {
                    mediaDpr.addEventListener('change', saatDprBerubah);
                }
            }
        }

        function saatDprBerubah() {
            sinkronkanSkalaUndangan();
            pantauDpr();
        }
        pantauDpr();
    })();
</script>
