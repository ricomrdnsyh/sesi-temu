@php
    $varianKado = $varian ?? 'adat-jawa';

    $paletKado = match ($varianKado) {
        'jawa-emerald' => [
            'kartu' => 'rounded-2xl border border-[#D4B46A]/75 bg-gradient-to-br from-[#FFFDF8] via-[#FAF6EC] to-[#EFE6D2] shadow-[0_14px_30px_-12px_rgba(12,43,34,0.26)]',
            'header' => 'bg-gradient-to-r from-[#12392E] via-[#0C2B22] to-[#081F18] border-b border-[#D4B46A]/75',
            'ikonHeader' => 'rounded-full bg-[#D4B46A]/20 border border-[#F2E2B2]/55 text-[#F2E2B2]',
            'judulHeader' => 'text-[#F2E2B2]',
            'titikHeader' => 'bg-[#D4B46A]',
            'watermark' => 'text-[#0C2B22]/[0.07]',
            'labelKecil' => 'text-[#8C6D2E]',
            'namaPenerima' => 'font-serif text-[#0C2B22]',
            'badge' => 'rounded-full border border-[#D4B46A]/65 bg-[#FAF6EC] text-[#0C2B22]',
            'garis' => 'border-[#D4B46A]/65',
            'ikonPin' => 'rounded-full bg-[#0C2B22]/[0.08] border border-[#D4B46A]/55 text-[#8C6D2E]',
            'alamat' => 'text-[#1B3A30]/90',
            'tombol' => 'rounded-xl bg-[#0C2B22] text-[#F2E2B2] border border-[#D4B46A]/60 hover:bg-[#081F18]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'jawa-maroon' => [
            'kartu' => 'rounded-2xl border border-[#CFA654]/75 bg-gradient-to-br from-[#FFFDFB] via-[#FCF7F1] to-[#F3E6DC] shadow-[0_14px_30px_-12px_rgba(74,17,32,0.26)]',
            'header' => 'bg-gradient-to-r from-[#5E1629] via-[#4A1120] to-[#300914] border-b border-[#E5C57B]/75',
            'ikonHeader' => 'rounded-full bg-[#E5C57B]/20 border border-[#F6E6B8]/55 text-[#F6E6B8]',
            'judulHeader' => 'text-[#F6E6B8]',
            'titikHeader' => 'bg-[#E5C57B]',
            'watermark' => 'text-[#4A1120]/[0.07]',
            'labelKecil' => 'text-[#8C6323]',
            'namaPenerima' => 'font-serif text-[#4A1120]',
            'badge' => 'rounded-full border border-[#CFA654]/65 bg-[#FCF7F1] text-[#4A1120]',
            'garis' => 'border-[#CFA654]/65',
            'ikonPin' => 'rounded-full bg-[#4A1120]/[0.08] border border-[#CFA654]/55 text-[#8C6323]',
            'alamat' => 'text-[#3A0E1A]/90',
            'tombol' => 'rounded-xl bg-[#4A1120] text-[#F6E6B8] border border-[#E5C57B]/60 hover:bg-[#380C18]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'jawa-pusaka' => [
            'kartu' => 'rounded-2xl border border-[#C9A23F]/75 bg-gradient-to-br from-[#FFFFFF] via-[#F8F7F4] to-[#ECEAE4] shadow-[0_14px_30px_-12px_rgba(17,17,19,0.24)]',
            'header' => 'bg-gradient-to-r from-[#27272D] via-[#18181B] to-[#0E0E10] border-b border-[#D4AF37]/75',
            'ikonHeader' => 'rounded-full bg-[#D4AF37]/20 border border-[#F6E9BC]/55 text-[#F6E9BC]',
            'judulHeader' => 'text-[#F6E9BC]',
            'titikHeader' => 'bg-[#D4AF37]',
            'watermark' => 'text-[#18181B]/[0.06]',
            'labelKecil' => 'text-[#8E6F24]',
            'namaPenerima' => 'font-serif text-[#18181B]',
            'badge' => 'rounded-full border border-[#C9A23F]/65 bg-[#F8F7F4] text-[#18181B]',
            'garis' => 'border-[#C9A23F]/65',
            'ikonPin' => 'rounded-full bg-[#18181B]/[0.08] border border-[#C9A23F]/55 text-[#8E6F24]',
            'alamat' => 'text-[#3A3A42]',
            'tombol' => 'rounded-xl bg-[#18181B] text-[#F6E9BC] border border-[#D4AF37]/60 hover:bg-[#111113]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'jawa-nila' => [
            'kartu' => 'rounded-2xl border border-[#8DA2BC]/75 bg-gradient-to-br from-[#FFFFFF] via-[#F6F9FC] to-[#E6EFF6] shadow-[0_14px_30px_-12px_rgba(29,47,71,0.22)]',
            'header' => 'bg-gradient-to-r from-[#2B4361] via-[#1D2F47] to-[#152438] border-b border-[#D9A7AE]/75',
            'ikonHeader' => 'rounded-full bg-[#D9A7AE]/20 border border-[#E4BFC5]/60 text-[#F6F9FC]',
            'judulHeader' => 'text-[#F6F9FC]',
            'titikHeader' => 'bg-[#D9A7AE]',
            'watermark' => 'text-[#1D2F47]/[0.06]',
            'labelKecil' => 'text-[#B36B78]',
            'namaPenerima' => 'font-serif text-[#1D2F47]',
            'badge' => 'rounded-full border border-[#8DA2BC]/65 bg-[#F6F9FC] text-[#1D2F47]',
            'garis' => 'border-[#8DA2BC]/60',
            'ikonPin' => 'rounded-full bg-[#1D2F47]/[0.08] border border-[#8DA2BC]/55 text-[#2A415E]',
            'alamat' => 'text-[#31455E]',
            'tombol' => 'rounded-xl bg-[#1D2F47] text-[#F6F9FC] border border-[#8DA2BC]/60 hover:bg-[#152438]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'jawa-tentrem' => [
            'kartu' => 'rounded-2xl border border-[#7A1D26]/70 bg-gradient-to-br from-[#FFFDF8] via-[#FAF4E6] to-[#EFE5D1] shadow-[0_14px_30px_-12px_rgba(36,50,31,0.24)]',
            'header' => 'bg-gradient-to-r from-[#2E3F27] via-[#22301D] to-[#182315] border-b border-[#B98D4F]/75',
            'ikonHeader' => 'rounded-full bg-[#7A1D26]/35 border border-[#E6CDA2]/60 text-[#FAF4E6]',
            'judulHeader' => 'text-[#FAF4E6]',
            'titikHeader' => 'bg-[#D68468]',
            'watermark' => 'text-[#24321F]/[0.06]',
            'labelKecil' => 'text-[#7A1D26]',
            'namaPenerima' => 'font-serif text-[#24321F]',
            'badge' => 'rounded-full border border-[#7A1D26]/55 bg-[#FFFDF8] text-[#7A1D26]',
            'garis' => 'border-[#B98D4F]/60',
            'ikonPin' => 'rounded-full bg-[#24321F]/[0.08] border border-[#B98D4F]/55 text-[#7A1D26]',
            'alamat' => 'text-[#4B5842]',
            'tombol' => 'rounded-xl bg-[#7A1D26] text-[#FAF4E6] border border-[#E6CDA2]/60 hover:bg-[#5E141C]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'adat-betawi' => [
            'kartu' => 'rounded-2xl border border-[#DAA638]/75 bg-gradient-to-br from-[#FFFDF9] via-[#FCF8EE] to-[#F4E8D2] shadow-[0_14px_30px_-12px_rgba(118,45,18,0.24)]',
            'header' => 'bg-gradient-to-r from-[#A8481F] via-[#8F3B19] to-[#6E2C12] border-b border-[#F5D984]/75',
            'ikonHeader' => 'rounded-full bg-[#F5D984]/20 border border-[#F5D984]/55 text-[#F5D984]',
            'judulHeader' => 'text-[#F5D984]',
            'titikHeader' => 'bg-[#F5D984]',
            'watermark' => 'text-[#9E441A]/[0.07]',
            'labelKecil' => 'text-[#C94558]',
            'namaPenerima' => 'font-serif text-[#762D12]',
            'badge' => 'rounded-full border border-[#DAA638]/65 bg-[#FCF8EE] text-[#762D12]',
            'garis' => 'border-[#DAA638]/65',
            'ikonPin' => 'rounded-full bg-[#9E441A]/[0.08] border border-[#DAA638]/55 text-[#2C7A4F]',
            'alamat' => 'text-[#4E2312]/90',
            'tombol' => 'rounded-xl bg-[#8F3B19] text-[#F5D984] border border-[#DAA638]/60 hover:bg-[#6E2C12]',
            'tombolSukses' => 'rounded-xl bg-[#2C7A4F] text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'sunda-kancana', 'sunda-heritage' => [
            'kartu' => 'rounded-2xl border border-[#C59B43]/75 bg-gradient-to-br from-[#FFFDF9] via-[#FAF4E8] to-[#F3E5D0] shadow-[0_14px_30px_-12px_rgba(74,23,23,0.26)]',
            'header' => 'bg-gradient-to-r from-[#602121] via-[#5A1E1E] to-[#4A1717] border-b border-[#C59B43]/75',
            'ikonHeader' => 'rounded-full bg-[#C59B43]/20 border border-[#E7C87D]/55 text-[#F3E5AB]',
            'judulHeader' => 'text-[#F3E5AB]',
            'titikHeader' => 'bg-[#E7C87D]',
            'watermark' => 'text-[#8E6620]/[0.08]',
            'labelKecil' => 'text-[#8E6620]',
            'namaPenerima' => 'font-serif text-[#5A1E1E]',
            'badge' => 'rounded-full border border-[#C59B43]/60 bg-[#FFFBF4] text-[#8E6620]',
            'garis' => 'border-[#C59B43]/70',
            'ikonPin' => 'rounded-full bg-[#5A1E1E]/[0.08] border border-[#C59B43]/50 text-[#8E6620]',
            'alamat' => 'text-[#4A2020]/90',
            'tombol' => 'rounded-xl bg-[#5A1E1E] text-[#F3E5AB] border border-[#C59B43]/55 hover:bg-[#4A1717]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'bali-dewata' => [
            'kartu' => 'rounded-2xl border border-[#C9A043]/75 bg-gradient-to-br from-[#FFFDFC] via-[#FBF5FA] to-[#EFE1EE] shadow-[0_14px_30px_-12px_rgba(58,28,51,0.26)]',
            'header' => 'bg-gradient-to-r from-[#582B4C] via-[#3E1F36] to-[#2B1526] border-b border-[#E8CE82]/75',
            'ikonHeader' => 'rounded-full bg-[#E8CE82]/20 border border-[#F0DA96]/55 text-[#F0DA96]',
            'judulHeader' => 'text-[#F0DA96]',
            'titikHeader' => 'bg-[#E8CE82]',
            'watermark' => 'text-[#5C3450]/[0.08]',
            'labelKecil' => 'text-[#8F6A1E]',
            'namaPenerima' => 'font-serif text-[#3A1C33]',
            'badge' => 'rounded-full border border-[#C9A043]/60 bg-[#FBF6FA] text-[#5C3450]',
            'garis' => 'border-[#C9A043]/65',
            'ikonPin' => 'rounded-full bg-[#3E1F36]/[0.08] border border-[#C9A043]/55 text-[#8F6A1E]',
            'alamat' => 'text-[#4D2E45]/90',
            'tombol' => 'rounded-xl bg-[#3E1F36] text-[#F0DA96] border border-[#C9A043]/60 hover:bg-[#2B1526]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'melayu-serumpun' => [
            'kartu' => 'rounded-2xl border border-[#D4A23E]/75 bg-gradient-to-br from-[#FFFDF9] via-[#FCF8F0] to-[#F3E9D6] shadow-[0_14px_30px_-12px_rgba(84,22,13,0.26)]',
            'header' => 'bg-gradient-to-r from-[#7C2418] via-[#5E1910] to-[#42100A] border-b border-[#F0CF7B]/75',
            'ikonHeader' => 'rounded-full bg-[#F0CF7B]/20 border border-[#F5DC93]/55 text-[#F5DC93]',
            'judulHeader' => 'text-[#F5DC93]',
            'titikHeader' => 'bg-[#F0CF7B]',
            'watermark' => 'text-[#6E1F14]/[0.07]',
            'labelKecil' => 'text-[#234B36]',
            'namaPenerima' => 'font-serif text-[#54160D]',
            'badge' => 'rounded-full border border-[#D4A23E]/65 bg-[#FCF8F0] text-[#6E1F14]',
            'garis' => 'border-[#D4A23E]/65',
            'ikonPin' => 'rounded-full bg-[#234B36]/[0.09] border border-[#D4A23E]/55 text-[#234B36]',
            'alamat' => 'text-[#5A2D24]/90',
            'tombol' => 'rounded-xl bg-[#6E1F14] text-[#F5DC93] border border-[#D4A23E]/60 hover:bg-[#4F150D]',
            'tombolSukses' => 'rounded-xl bg-[#234B36] text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'islami-syari' => [
            'kartu' => 'rounded-2xl border border-[#C5A059]/70 bg-gradient-to-br from-[#FFFFFF] via-[#F5FAF7] to-[#E8F3EC] shadow-[0_14px_30px_-12px_rgba(14,58,54,0.22)]',
            'header' => 'bg-gradient-to-r from-[#16524C] via-[#0E3A36] to-[#0A2B28] border-b border-[#C5A059]/75',
            'ikonHeader' => 'rounded-full bg-[#C5A059]/20 border border-[#E7CE93]/55 text-[#F3E5AB]',
            'judulHeader' => 'text-[#F3E5AB]',
            'titikHeader' => 'bg-[#E7CE93]',
            'watermark' => 'text-[#16524C]/[0.07]',
            'labelKecil' => 'text-[#9E7D40]',
            'namaPenerima' => 'font-serif text-[#0E3A36]',
            'badge' => 'rounded-full border border-[#C5A059]/60 bg-[#F7FBF8] text-[#16524C]',
            'garis' => 'border-[#C5A059]/65',
            'ikonPin' => 'rounded-full bg-[#0E3A36]/[0.08] border border-[#C5A059]/55 text-[#9E7D40]',
            'alamat' => 'text-[#0E3A36]/88',
            'tombol' => 'rounded-xl bg-[#0E3A36] text-[#F3E5AB] border border-[#C5A059]/60 hover:bg-[#0A2B28]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'islamic-heavenly' => [
            'kartu' => 'rounded-2xl border border-[#D9B664]/45 bg-gradient-to-br from-[#102340] via-[#0B192E] to-[#07101E] shadow-[0_18px_36px_-12px_rgba(3,8,18,0.65)]',
            'header' => 'bg-gradient-to-r from-[#163056] via-[#0F2340] to-[#163056] border-b border-[#D9B664]/45',
            'ikonHeader' => 'rounded-full bg-[#D9B664]/18 border border-[#F3E5AB]/45 text-[#F3E5AB]',
            'judulHeader' => 'text-[#F3E5AB]',
            'titikHeader' => 'bg-[#D9B664]',
            'watermark' => 'text-[#D9B664]/[0.08]',
            'labelKecil' => 'text-[#D9B664]',
            'namaPenerima' => 'font-serif text-[#F5F8FC]',
            'badge' => 'rounded-full border border-[#D9B664]/45 bg-[#081220]/80 text-[#F3E5AB]',
            'garis' => 'border-[#D9B664]/35',
            'ikonPin' => 'rounded-full bg-[#D9B664]/15 border border-[#D9B664]/40 text-[#F3E5AB]',
            'alamat' => 'text-[#E6EEF8]/88',
            'tombol' => 'rounded-xl bg-gradient-to-r from-[#DFC078] via-[#C59B43] to-[#DFC078] text-[#091322] hover:brightness-105',
            'tombolSukses' => 'rounded-xl bg-emerald-600 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'luxury-noir' => [
            'kartu' => 'rounded-2xl border border-[#D4AF37]/45 bg-gradient-to-br from-[#1A1822] via-[#121118] to-[#09090D] shadow-[0_18px_38px_-12px_rgba(0,0,0,0.75)]',
            'header' => 'bg-gradient-to-r from-[#23202D] via-[#17151F] to-[#23202D] border-b border-[#D4AF37]/45',
            'ikonHeader' => 'rounded-full bg-[#D4AF37]/16 border border-[#F3E5AB]/45 text-[#F3E5AB]',
            'judulHeader' => 'text-[#F3E5AB]',
            'titikHeader' => 'bg-[#D4AF37]',
            'watermark' => 'text-[#D4AF37]/[0.08]',
            'labelKecil' => 'text-[#D4AF37]',
            'namaPenerima' => 'font-serif text-[#F8F3EA]',
            'badge' => 'rounded-full border border-[#D4AF37]/45 bg-black/55 text-[#F3E5AB]',
            'garis' => 'border-[#D4AF37]/35',
            'ikonPin' => 'rounded-full bg-[#D4AF37]/14 border border-[#D4AF37]/40 text-[#F3E5AB]',
            'alamat' => 'text-[#F5EFE6]/88',
            'tombol' => 'rounded-xl bg-gradient-to-r from-[#E6C775] via-[#C9A23F] to-[#E6C775] text-[#0B0B0F] hover:brightness-105',
            'tombolSukses' => 'rounded-xl bg-emerald-600 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'royal-ivory' => [
            'kartu' => 'rounded-2xl border border-[#9E7B4F]/60 bg-gradient-to-br from-[#FFFDF9] via-[#FAF4EA] to-[#F1E6D6] shadow-[0_14px_30px_-12px_rgba(88,67,43,0.24)]',
            'header' => 'bg-gradient-to-r from-[#6E5538] via-[#58432B] to-[#6E5538] border-b border-[#C8A878]/70',
            'ikonHeader' => 'rounded-full bg-[#E5CFA8]/18 border border-[#E5CFA8]/50 text-[#F5E8D3]',
            'judulHeader' => 'text-[#F5E8D3]',
            'titikHeader' => 'bg-[#DFC397]',
            'watermark' => 'text-[#8C6D46]/[0.08]',
            'labelKecil' => 'text-[#8C6D46]',
            'namaPenerima' => 'font-serif text-[#3B2E25]',
            'badge' => 'rounded-full border border-[#9E7B4F]/50 bg-[#FFFDF9] text-[#7B603F]',
            'garis' => 'border-[#9E7B4F]/50',
            'ikonPin' => 'rounded-full bg-[#58432B]/[0.08] border border-[#9E7B4F]/45 text-[#8C6D46]',
            'alamat' => 'text-[#3B2E25]/88',
            'tombol' => 'rounded-xl bg-[#58432B] text-[#FBF8F3] border border-[#C8A878]/50 hover:bg-[#463421]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'classic-floral' => [
            'kartu' => 'rounded-2xl border border-[#B99E67]/65 bg-gradient-to-br from-[#FFFFFF] via-[#FAF8F4] to-[#EFEBE1] shadow-[0_14px_30px_-12px_rgba(39,55,44,0.22)]',
            'header' => 'bg-gradient-to-r from-[#465D4C] via-[#364A3B] to-[#2B3B2F] border-b border-[#B99E67]/70',
            'ikonHeader' => 'rounded-full bg-[#B99E67]/22 border border-[#EDE0C2]/50 text-[#F2E5C6]',
            'judulHeader' => 'text-[#F2E5C6]',
            'titikHeader' => 'bg-[#E5C6CE]',
            'watermark' => 'text-[#465D4C]/[0.07]',
            'labelKecil' => 'text-[#A95F73]',
            'namaPenerima' => 'font-serif text-[#2C3D31]',
            'badge' => 'rounded-full border border-[#B99E67]/55 bg-[#FAF8F4] text-[#3D5242]',
            'garis' => 'border-[#B99E67]/60',
            'ikonPin' => 'rounded-full bg-[#465D4C]/[0.09] border border-[#B99E67]/50 text-[#A95F73]',
            'alamat' => 'text-[#233027]/88',
            'tombol' => 'rounded-xl bg-[#3D5242] text-[#FAF8F4] border border-[#B99E67]/50 hover:bg-[#2F4034]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'enchanted-floral' => [
            'kartu' => 'rounded-2xl border border-[#C6B389]/65 bg-gradient-to-br from-[#FFFFFF] via-[#F5FAF7] to-[#E6F0EB] shadow-[0_14px_30px_-12px_rgba(25,52,48,0.22)]',
            'header' => 'bg-gradient-to-r from-[#284E49] via-[#1F403C] to-[#17322E] border-b border-[#DFCCA4]/70',
            'ikonHeader' => 'rounded-full bg-[#DFCCA4]/20 border border-[#F2E5C6]/50 text-[#F2E5C6]',
            'judulHeader' => 'text-[#F2E5C6]',
            'titikHeader' => 'bg-[#E89EB7]',
            'watermark' => 'text-[#1F403C]/[0.07]',
            'labelKecil' => 'text-[#B85278]',
            'namaPenerima' => 'font-serif text-[#1B3733]',
            'badge' => 'rounded-full border border-[#C6B389]/55 bg-[#F5FAF7] text-[#1F403C]',
            'garis' => 'border-[#C6B389]/55',
            'ikonPin' => 'rounded-full bg-[#1F403C]/[0.08] border border-[#C6B389]/50 text-[#B85278]',
            'alamat' => 'text-[#294A45]/88',
            'tombol' => 'rounded-xl bg-[#1F403C] text-[#F5FAF7] border border-[#C6B389]/55 hover:bg-[#17322E]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'rose-floral' => [
            'kartu' => 'rounded-2xl border border-[#D8B982]/65 bg-gradient-to-br from-[#FFFFFF] via-[#FBF3F5] to-[#F3E2E8] shadow-[0_14px_30px_-12px_rgba(67,29,44,0.22)]',
            'header' => 'bg-gradient-to-r from-[#5D293E] via-[#4A2031] to-[#381624] border-b border-[#DFCCA4]/70',
            'ikonHeader' => 'rounded-full bg-[#DFCCA4]/20 border border-[#F2E5C6]/50 text-[#F2E5C6]',
            'judulHeader' => 'text-[#F2E5C6]',
            'titikHeader' => 'bg-[#F0B6C8]',
            'watermark' => 'text-[#4A2031]/[0.07]',
            'labelKecil' => 'text-[#B84A6D]',
            'namaPenerima' => 'font-serif text-[#3D1A28]',
            'badge' => 'rounded-full border border-[#D8B982]/55 bg-[#FBF3F5] text-[#4A2031]',
            'garis' => 'border-[#D8B982]/55',
            'ikonPin' => 'rounded-full bg-[#4A2031]/[0.08] border border-[#D8B982]/50 text-[#B84A6D]',
            'alamat' => 'text-[#4E2836]/88',
            'tombol' => 'rounded-xl bg-[#4A2031] text-[#FBF3F5] border border-[#D8B982]/55 hover:bg-[#381624]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'azure-floral' => [
            'kartu' => 'rounded-2xl border border-[#CBC3E4]/75 bg-gradient-to-br from-[#FFFFFF] via-[#F8F6FB] to-[#ECE7F6] shadow-[0_14px_30px_-12px_rgba(53,47,92,0.22)]',
            'header' => 'bg-gradient-to-r from-[#504782] via-[#3A3364] to-[#262044] border-b border-[#D8D1EC]/65',
            'ikonHeader' => 'rounded-full bg-[#EAE4F6]/18 border border-[#F0EBF8]/50 text-[#F0EBF8]',
            'judulHeader' => 'text-[#F0EBF8]',
            'titikHeader' => 'bg-[#E8B8CF]',
            'watermark' => 'text-[#3A3364]/[0.07]',
            'labelKecil' => 'text-[#7365A3]',
            'namaPenerima' => 'font-serif text-[#352F5C]',
            'badge' => 'rounded-full border border-[#CBC3E4]/65 bg-[#F8F6FB] text-[#3A3364]',
            'garis' => 'border-[#CBC3E4]/65',
            'ikonPin' => 'rounded-full bg-[#3A3364]/[0.08] border border-[#CBC3E4]/60 text-[#7365A3]',
            'alamat' => 'text-[#564D78]/88',
            'tombol' => 'rounded-xl bg-[#3A3364] text-[#F8F6FB] border border-[#D8D1EC]/55 hover:bg-[#262044]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'sapphire-floral' => [
            'kartu' => 'rounded-2xl border border-[#B7CFE2]/75 bg-gradient-to-br from-[#FFFFFF] via-[#F6F9FB] to-[#E6EFF5] shadow-[0_14px_30px_-12px_rgba(30,55,82,0.22)]',
            'header' => 'bg-gradient-to-r from-[#2E5278] via-[#1E3752] to-[#132436] border-b border-[#D6E4EF]/65',
            'ikonHeader' => 'rounded-full bg-[#E4EEF5]/18 border border-[#F0F5F9]/50 text-[#F0F5F9]',
            'judulHeader' => 'text-[#F0F5F9]',
            'titikHeader' => 'bg-[#EDE3CC]',
            'watermark' => 'text-[#1E3752]/[0.07]',
            'labelKecil' => 'text-[#3A6799]',
            'namaPenerima' => 'font-serif text-[#1E3752]',
            'badge' => 'rounded-full border border-[#B7CFE2]/65 bg-[#F6F9FB] text-[#1E3752]',
            'garis' => 'border-[#B7CFE2]/65',
            'ikonPin' => 'rounded-full bg-[#1E3752]/[0.08] border border-[#B7CFE2]/60 text-[#3A6799]',
            'alamat' => 'text-[#3B5570]/88',
            'tombol' => 'rounded-xl bg-[#1E3752] text-[#F6F9FB] border border-[#D6E4EF]/55 hover:bg-[#132436]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'vintage-floral' => [
            'kartu' => 'rounded-2xl border border-[#D5BCA7]/80 bg-gradient-to-br from-[#FFFDF9] via-[#FAF6F0] to-[#EFE5D8] shadow-[0_14px_30px_-12px_rgba(78,55,42,0.22)]',
            'header' => 'bg-gradient-to-r from-[#6E4E3B] via-[#533A2C] to-[#3B281E] border-b border-[#E5B48A]/65',
            'ikonHeader' => 'rounded-full bg-[#F5E6D6]/18 border border-[#FAF2E8]/50 text-[#FAF2E8]',
            'judulHeader' => 'text-[#FAF2E8]',
            'titikHeader' => 'bg-[#E5B48A]',
            'watermark' => 'text-[#533A2C]/[0.07]',
            'labelKecil' => 'text-[#C67342]',
            'namaPenerima' => 'font-serif text-[#4E372A]',
            'badge' => 'rounded-full border border-[#D5BCA7]/70 bg-[#FAF6F0] text-[#533A2C]',
            'garis' => 'border-[#D5BCA7]/70',
            'ikonPin' => 'rounded-full bg-[#533A2C]/[0.08] border border-[#D5BCA7]/60 text-[#C67342]',
            'alamat' => 'text-[#664C3E]/90',
            'tombol' => 'rounded-xl bg-[#533A2C] text-[#FAF6F0] border border-[#E5B48A]/55 hover:bg-[#3B281E]',
            'tombolSukses' => 'rounded-xl bg-[#5E6E4E] text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
        'editorial-monokrom' => [
            'kartu' => 'border border-[#18181B] bg-[#FAF9F6] shadow-[0_14px_30px_-14px_rgba(24,24,27,0.22)]',
            'header' => 'bg-[#18181B] border-b border-[#18181B]',
            'ikonHeader' => 'border border-white/30 bg-white/10 text-white',
            'judulHeader' => 'ed-mono text-white',
            'titikHeader' => 'bg-white/75',
            'watermark' => 'text-[#18181B]/[0.05]',
            'labelKecil' => 'ed-mono text-[#71717A]',
            'namaPenerima' => 'font-serif text-[#18181B]',
            'badge' => 'ed-mono border border-[#18181B]/30 bg-white text-[#18181B]',
            'garis' => 'border-[#18181B]/25',
            'ikonPin' => 'border border-[#18181B]/25 bg-white text-[#18181B]',
            'alamat' => 'text-[#3F3F46]',
            'tombol' => 'ed-mono bg-[#18181B] text-white border border-[#18181B] hover:bg-white hover:text-[#18181B]',
            'tombolSukses' => 'ed-mono bg-emerald-700 text-white border border-emerald-700',
            'judulTeks' => 'GIFT SHIPPING ADDRESS',
            'labelPenerima' => 'RECIPIENT',
            'badgeTeks' => 'PHYSICAL GIFT',
            'salinTeks' => 'COPY ADDRESS',
            'tersalinTeks' => 'ADDRESS COPIED!',
            'mono' => true,
        ],
        default => [
            'kartu' => 'rounded-2xl border border-[#D7BB83]/75 bg-gradient-to-br from-[#FFFDF9] via-[#FAF2E6] to-[#F3E5D0] shadow-[0_14px_30px_-12px_rgba(43,24,15,0.28)]',
            'header' => 'bg-gradient-to-r from-[#3A2014] via-[#472A1C] to-[#3A2014] border-b border-[#D7BB83]/75',
            'ikonHeader' => 'rounded-full bg-[#D7BB83]/20 border border-[#E6C987]/50 text-[#F3E5AB]',
            'judulHeader' => 'text-[#F3E5AB]',
            'titikHeader' => 'bg-[#D7BB83]',
            'watermark' => 'text-[#8C6823]/[0.08]',
            'labelKecil' => 'text-[#8C6823]',
            'namaPenerima' => 'font-serif text-[#2B180F]',
            'badge' => 'rounded-full border border-[#D7BB83]/60 bg-[#FFFAF5] text-[#8C6823]',
            'garis' => 'border-[#D7BB83]/70',
            'ikonPin' => 'rounded-full bg-[#472A1C]/[0.08] border border-[#D7BB83]/50 text-[#8C6823]',
            'alamat' => 'text-[#472A1C]/90',
            'tombol' => 'rounded-xl bg-[#472A1C] text-[#F3E5AB] border border-[#D7BB83]/50 hover:bg-[#3A2014]',
            'tombolSukses' => 'rounded-xl bg-emerald-700 text-white',
            'judulTeks' => 'Alamat Pengiriman Kado',
            'labelPenerima' => 'Penerima',
            'badgeTeks' => 'Kado Fisik',
            'salinTeks' => 'Salin Alamat',
            'tersalinTeks' => 'Alamat Tersalin!',
            'mono' => false,
        ],
    };
@endphp

<div data-kartu-alamat-kado="{{ $varianKado }}" x-data="{ alamatTersalin: false }"
    class="relative overflow-hidden text-left kartu-3d {{ $paletKado['kartu'] }}">
    <div class="relative flex items-center justify-between gap-2 px-4 py-2.5 {{ $paletKado['header'] }}">
        <div class="flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center {{ $paletKado['ikonHeader'] }}"
                aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="8" width="18" height="4" rx="1" />
                    <path d="M12 8v13" />
                    <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                    <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
                </svg>
            </span>
            <p class="text-[10px] font-bold uppercase tracking-[0.22em] {{ $paletKado['judulHeader'] }}">
                {{ $paletKado['judulTeks'] }}
            </p>
        </div>
        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 {{ $paletKado['titikHeader'] }}"></span>
    </div>

    <div class="relative px-4 sm:px-5 py-4 space-y-3">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"
            class="pointer-events-none absolute -bottom-2 -right-2 w-20 h-20 {{ $paletKado['watermark'] }}">
            <rect x="3" y="8" width="18" height="4" rx="1" />
            <path d="M12 8v13" />
            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
            <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
        </svg>

        <div class="relative z-10 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-[9px] font-bold uppercase tracking-[0.22em] {{ $paletKado['labelKecil'] }}">
                    {{ $paletKado['labelPenerima'] }}
                </p>
                <p class="text-sm sm:text-[15px] font-bold leading-snug truncate {{ $paletKado['namaPenerima'] }}">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
            </div>
            <span
                class="shrink-0 px-2.5 py-0.5 text-[9px] font-semibold uppercase tracking-[0.16em] {{ $paletKado['badge'] }}">
                {{ $paletKado['badgeTeks'] }}
            </span>
        </div>

        <div aria-hidden="true" class="border-t border-dashed {{ $paletKado['garis'] }}"></div>

        <div class="relative z-10 flex items-start gap-2.5">
            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center {{ $paletKado['ikonPin'] }}"
                aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                </svg>
            </span>
            <p class="text-xs sm:text-[13px] leading-relaxed {{ $paletKado['alamat'] }}">
                {{ $alamatKado }}
            </p>
        </div>

        <div class="relative z-10 pt-1">
            <button type="button"
                @click="(window.SesiTemuSalinTeks ? window.SesiTemuSalinTeks(@js($alamatKado)) : Promise.resolve(navigator.clipboard?.writeText(@js($alamatKado)))).then(() => { alamatTersalin = true; setTimeout(() => alamatTersalin = false, 2200); })"
                class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 text-[11px] font-semibold {{ $paletKado['mono'] ? 'uppercase tracking-[0.2em]' : 'tracking-wide' }} shadow-sm transition active:scale-[0.98] cursor-pointer"
                :class="alamatTersalin ? @js($paletKado['tombolSukses']) : @js($paletKado['tombol'])">
                <svg x-show="!alamatTersalin" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                </svg>
                <svg x-show="alamatTersalin" x-cloak class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
                <span x-show="!alamatTersalin">{{ $paletKado['salinTeks'] }}</span>
                <span x-show="alamatTersalin" x-cloak>{{ $paletKado['tersalinTeks'] }}</span>
            </button>
        </div>
    </div>
</div>
