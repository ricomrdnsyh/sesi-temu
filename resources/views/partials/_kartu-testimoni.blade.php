@php
    $adalahKloning = (bool) ($kloning ?? false);
    $potongTeks = (bool) ($potongIsi ?? true);
    $kelasTambahan = (string) ($kelasArtikel ?? '');
    $slotDesktop = $slotDesktop ?? null;
    $infoHeader = array_values(array_filter([
        !empty($item['keterangan']) ? trim((string) $item['keterangan']) : null,
        !empty($item['tanggal_label']) ? trim((string) $item['tanggal_label']) : null,
    ]));
    $subHeaderKartu = !empty($infoHeader) ? implode(' · ', $infoHeader) : 'Pasangan SesiTemu';
@endphp

<article
    @if ($slotDesktop !== null) data-slot-desktop="{{ $slotDesktop }}" @endif
    @if ($adalahKloning) aria-hidden="true" @endif
    class="group relative overflow-hidden rounded-2xl bg-gradient-to-b from-[#FFFFFF] via-[#FDFBF7] to-[#F7F1E4] p-2.5 sm:p-3 text-charcoal ring-1 ring-[#E5D3A7]/70 shadow-[0_18px_38px_-16px_rgba(10,20,15,0.55)] flex flex-col transition-all duration-300 ease-out hover:-translate-y-2 hover:ring-[#E8CB8B] hover:shadow-[0_28px_54px_-16px_rgba(10,20,15,0.68)] {{ $kelasTambahan }}"
>
    <span aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-[#F5E4BC]/35 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></span>

    <div class="relative flex-1 rounded-xl bg-white/95 border border-champagne/40 px-5 py-5 sm:px-6 sm:py-5 flex flex-col justify-between gap-4 transition-all duration-300 group-hover:border-champagne/80 group-hover:bg-white">
        <span aria-hidden="true"
            class="pointer-events-none absolute top-2 left-2 h-2.5 w-2.5 border-t border-l border-champagne/55 rounded-tl-[2px] transition-colors duration-300 group-hover:border-champagne"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute top-2 right-2 h-2.5 w-2.5 border-t border-r border-champagne/55 rounded-tr-[2px] transition-colors duration-300 group-hover:border-champagne"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute bottom-2 left-2 h-2.5 w-2.5 border-b border-l border-champagne/55 rounded-bl-[2px] transition-colors duration-300 group-hover:border-champagne"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute bottom-2 right-2 h-2.5 w-2.5 border-b border-r border-champagne/55 rounded-br-[2px] transition-colors duration-300 group-hover:border-champagne"></span>

        <div class="space-y-3.5">
            <div class="flex items-start justify-between gap-2.5">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <span
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sage text-[#FDFBF7] text-xs font-bold tracking-wider ring-2 ring-champagne/35 ring-offset-2 ring-offset-white shadow-xs shrink-0 select-none transition-all duration-300 group-hover:scale-105 group-hover:bg-[#3A4F45] group-hover:ring-champagne/80">
                        {{ $item['inisial'] }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="font-logo text-[16px] sm:text-[17px] font-bold text-charcoal leading-tight truncate transition-colors duration-300 group-hover:text-sage">
                            {{ $item['nama_tampilan'] }}
                        </p>
                        <p class="mt-0.5 text-[11px] font-medium text-charcoal/50 truncate">
                            {{ $subHeaderKartu }}
                        </p>
                    </div>
                </div>

                <div
                    class="inline-flex items-center gap-0.5 pt-1 shrink-0"
                    @if (! $adalahKloning) aria-label="Rating {{ $item['rating'] }} dari 5 bintang" @else aria-hidden="true" @endif
                >
                    @for ($b = 1; $b <= 5; $b++)
                        <svg class="h-3.5 w-3.5 {{ $b <= $item['rating'] ? 'text-[#D8A33E]' : 'text-charcoal/15' }}"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                        </svg>
                    @endfor
                </div>
            </div>

            <div aria-hidden="true" class="flex items-center gap-2">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent via-champagne/40 to-champagne/25"></span>
                <span class="h-1.5 w-1.5 rotate-45 bg-champagne/55 transition-colors duration-300 group-hover:bg-champagne"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent via-champagne/40 to-champagne/25"></span>
            </div>

            <p class="text-[13.5px] sm:text-[14px] text-charcoal/85 leading-[1.75] {{ $potongTeks ? 'line-clamp-5' : '' }}">
                &ldquo;{{ $item['isi'] }}&rdquo;
            </p>
        </div>

        <div class="pt-3 border-t border-champagne/25 flex items-center justify-between gap-2 text-[11px]">
            @if (!empty($item['nama_tema']))
                <span
                    class="inline-flex items-center rounded-full bg-[#F8F4EB] px-2.5 py-0.5 font-semibold text-sage border border-champagne/30 truncate max-w-[68%] transition-colors duration-300 group-hover:bg-sage group-hover:text-white group-hover:border-sage">
                    <span class="truncate">{{ $item['nama_tema'] }}</span>
                </span>
            @else
                <span class="text-charcoal/50 font-medium">Pengguna SesiTemu</span>
            @endif

            <span class="inline-flex items-center gap-1 text-sage/85 font-semibold shrink-0">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>
                <span>Terverifikasi</span>
            </span>
        </div>
    </div>
</article>
