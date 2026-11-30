@php
    $halamanAktifFooter = (string) ($halamanAktif ?? '');
@endphp

<footer
    class="relative overflow-hidden pt-10 sm:pt-12 pb-24 md:pb-8 px-4 sm:px-6 lg:px-8 bg-[#FAF7F0] text-charcoal">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-champagne/55 to-transparent">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute -top-24 right-12 w-72 h-72 rounded-full bg-champagne/10 blur-3xl">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute -bottom-24 left-8 w-64 h-64 rounded-full bg-sage/8 blur-3xl">
    </div>

    <div class="relative max-w-7xl mx-auto">
        <div
            class="pb-8 border-b border-champagne/25 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div
                class="flex flex-col sm:flex-row items-center sm:items-center gap-4 sm:gap-6 text-center sm:text-left">
                <a href="{{ route('beranda') }}" class="inline-flex items-center shrink-0 group">
                    <img src="{{ asset('logo/logo-editorial.webp') }}" alt="Logo SesiTemu"
                        class="h-14 sm:h-[4.25rem] w-auto object-contain transition-transform duration-200 group-hover:scale-[1.03]">
                </a>

                <div aria-hidden="true"
                    class="hidden sm:block h-14 w-px shrink-0 bg-gradient-to-b from-transparent via-champagne/45 to-transparent">
                </div>

                <p class="text-xs sm:text-[13px] text-charcoal/70 leading-relaxed max-w-sm">
                    Platform undangan digital modern. Susun draft gratis dengan galeri ringan WebP, RSVP
                    tamu, amplop digital, dan link personal WhatsApp.
                </p>
            </div>

            <div class="flex flex-col items-center lg:items-end space-y-3">
                <p
                    class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#8A6D33]">
                    <span class="h-1.5 w-1.5 rounded-full bg-champagne"></span>
                    <span>Ikuti Kami</span>
                </p>

                <div class="grid grid-cols-2 gap-2.5 w-full sm:w-auto">
                    <a href="https://www.instagram.com/sesitemu.id" target="_blank" rel="noopener"
                        aria-label="Instagram SesiTemu"
                        class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-2.5 ring-1 ring-champagne/25 shadow-2xs hover:ring-[#E1306C]/45 hover:-translate-y-0.5 transition">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#FDF2F7] text-[#C13584] ring-1 ring-[#E1306C]/15">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                </svg>
                            </span>
                            <div class="min-w-0 leading-tight text-left">
                                <span
                                    class="block text-xs font-semibold text-charcoal group-hover:text-[#C13584] transition">Instagram</span>
                                <span class="block text-[11px] text-charcoal/55 truncate">@sesitemu.id</span>
                            </div>
                        </div>
                        <svg class="w-3.5 h-3.5 shrink-0 text-charcoal/30 group-hover:text-[#C13584] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </a>

                    <a href="https://www.tiktok.com/@sesitemu.id" target="_blank" rel="noopener"
                        aria-label="TikTok SesiTemu"
                        class="group flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-2.5 ring-1 ring-champagne/25 shadow-2xs hover:ring-charcoal/35 hover:-translate-y-0.5 transition">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-charcoal/6 text-charcoal ring-1 ring-charcoal/10">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.87a8.16 8.16 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.3Z" />
                                </svg>
                            </span>
                            <div class="min-w-0 leading-tight text-left">
                                <span
                                    class="block text-xs font-semibold text-charcoal group-hover:text-black transition">TikTok</span>
                                <span class="block text-[11px] text-charcoal/55 truncate">@sesitemu.id</span>
                            </div>
                        </div>
                        <svg class="w-3.5 h-3.5 shrink-0 text-charcoal/30 group-hover:text-charcoal group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7" />
                            <path d="M7 7h10v10" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div
            class="pt-5 md:pr-14 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <p class="text-xs text-charcoal/55">
                &copy; {{ now()->format('Y') }} <span class="font-semibold text-[#1D3B2C]">SesiTemu.id</span>.
                Seluruh hak cipta dilindungi.
            </p>
            <nav aria-label="Tautan Legal"
                class="flex flex-wrap items-center justify-center sm:justify-end gap-x-4 gap-y-1 text-xs font-medium text-charcoal/70">
                <a href="{{ route('halaman.kebijakan-privasi') }}"
                    class="{{ $halamanAktifFooter === 'privasi' ? 'text-sage font-semibold underline underline-offset-4' : 'hover:text-sage hover:underline underline-offset-4' }} transition">
                    Kebijakan Privasi
                </a>
                <span aria-hidden="true" class="text-champagne/60">&bull;</span>
                <a href="{{ route('halaman.syarat-ketentuan') }}"
                    class="{{ $halamanAktifFooter === 'syarat' ? 'text-sage font-semibold underline underline-offset-4' : 'hover:text-sage hover:underline underline-offset-4' }} transition">
                    Syarat &amp; Ketentuan
                </a>
            </nav>
        </div>
    </div>
</footer>
