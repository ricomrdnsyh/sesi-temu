<div
    data-selendang-transisi="emerald"
    aria-hidden="true"
    :class="undanganTerbuka ? 'emerald-pita-cahaya-aktif' : 'opacity-0'"
    class="pointer-events-none fixed inset-x-0 bottom-0 mx-auto w-full lg:w-[460px] xl:w-[490px] h-44 z-[45]"
    style="background: linear-gradient(180deg, rgba(244,228,188,0) 0%, rgba(229,201,139,0.44) 48%, rgba(29,86,70,0.28) 72%, rgba(7,29,23,0) 100%);"
></div>

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col items-center justify-between overflow-hidden bg-[#071D17]">
        <img
            src="{{ $pakaiFotoSampul ? $urlFotoSampul : $urlFotoLatar }}"
            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
            fetchpriority="high"
            decoding="sync"
            class="absolute inset-0 w-full h-full object-cover {{ $pakaiFotoSampul ? 'object-top scale-[1.03] animasi-nafas' : 'object-center scale-105 opacity-42 animasi-nafas' }}"
        >

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: {{ $pakaiFotoSampul
                ? 'linear-gradient(180deg, rgba(7,29,23,0.88) 0%, rgba(11,42,34,0.34) 26%, rgba(11,42,34,0.10) 48%, rgba(11,42,34,0.58) 70%, rgba(7,29,23,0.95) 89%, #051510 100%)'
                : 'linear-gradient(180deg, rgba(7,29,23,0.92) 0%, rgba(16,52,41,0.74) 48%, rgba(5,21,16,0.97) 100%)' }};"
        ></div>

        <div aria-hidden="true" class="pointer-events-none absolute inset-3.5 z-10 rounded-2xl border border-[#E5C98B]/42">
            <span class="absolute -top-px -left-px h-5 w-5 rounded-tl-2xl border-t-2 border-l-2 border-[#F4E4BC]"></span>
            <span class="absolute -top-px -right-px h-5 w-5 rounded-tr-2xl border-t-2 border-r-2 border-[#F4E4BC]"></span>
            <span class="absolute -bottom-px -left-px h-5 w-5 rounded-bl-2xl border-b-2 border-l-2 border-[#F4E4BC]"></span>
            <span class="absolute -bottom-px -right-px h-5 w-5 rounded-br-2xl border-b-2 border-r-2 border-[#F4E4BC]"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            <div class="emerald-isi-sampul emerald-tirai-masuk-1 relative z-20 w-full px-8 pt-10 sm:pt-12 text-center space-y-2 text-[#F6F8F5]">
                <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true" class="w-11 h-11 mx-auto object-contain opacity-95 drop-shadow">
                <p class="text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>
                <h1 class="emerald-font-judul text-[2.35rem] sm:text-[2.7rem] font-bold tracking-[0.04em] leading-[1.06] text-white drop-shadow-[0_4px_18px_rgba(0,0,0,0.68)]">
                    {{ $undangan->nama_panggilan_pria }}
                    <span class="font-kaligrafi text-3xl sm:text-4xl font-normal text-[#E5C98B] mx-1">&amp;</span>
                    {{ $undangan->nama_panggilan_wanita }}
                </h1>
                <div class="flex items-center justify-center gap-3 pt-0.5">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C98B]/80"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.28em] text-[#F4E4BC]">
                        {{ $tanggalTitik }}
                    </p>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C98B]/80"></span>
                </div>
            </div>

            <div class="flex-1 min-h-0" aria-hidden="true"></div>

            <div class="emerald-isi-sampul emerald-tirai-masuk-2 relative z-20 w-full px-8 pb-9 sm:pb-10 text-center space-y-4">
                <div class="space-y-3">
                    <div class="relative mx-auto w-full max-w-[300px] rounded-xl border border-[#E5C98B]/60 bg-[#081F18]/74 backdrop-blur-md px-5 py-3 shadow-[0_12px_28px_-14px_rgba(0,0,0,0.82)] space-y-1">
                        <span aria-hidden="true" class="pointer-events-none absolute top-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute top-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute bottom-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute bottom-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[10px] font-medium tracking-[0.06em] text-[#E7F0EB]/90 whitespace-nowrap">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="emerald-font-judul text-xl sm:text-2xl font-bold text-white leading-snug">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="bukaUndangan()"
                        class="emerald-tombol-emas inline-flex items-center justify-center gap-2.5 rounded-full px-8 py-3 text-xs font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>
                </div>

                <p class="text-[10px] italic text-[#E7F0EB]/72 leading-relaxed max-w-[260px] mx-auto">
                    {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                </p>
            </div>
        @else
            <div class="emerald-isi-sampul emerald-tirai-masuk-1 relative z-20 flex-1 w-full flex flex-col items-center justify-center px-7 py-10 text-center text-[#F6F8F5]">
                <div class="kartu-3d relative w-full max-w-[330px] rounded-2xl bg-[#0D3026]/92 backdrop-blur-md border border-[#E5C98B]/60 px-7 py-9 shadow-[0_28px_64px_-16px_rgba(3,14,11,0.9)] space-y-5">
                    <span aria-hidden="true" class="pointer-events-none absolute inset-2.5 rounded-xl border border-[#E5C98B]/28"></span>

                    <div class="relative z-10 mx-auto w-24 h-24 flex items-center justify-center">
                        <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true" class="w-24 h-24 object-contain opacity-95">
                        <span class="absolute emerald-font-judul text-base font-bold tracking-widest text-[#F4E4BC]">
                            {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <div class="relative z-10 space-y-1.5">
                        <p class="text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="emerald-font-judul text-3xl sm:text-[2.25rem] font-bold tracking-[0.04em] leading-tight text-white">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="font-kaligrafi text-3xl font-normal text-[#E5C98B] my-0.5 inline-block">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#F4E4BC] pt-1">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="relative z-10 pt-2 space-y-3.5">
                        <div class="relative rounded-xl border border-[#E5C98B]/55 bg-[#071D17]/78 px-4 py-3 space-y-1">
                            <span aria-hidden="true" class="pointer-events-none absolute top-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                            <span aria-hidden="true" class="pointer-events-none absolute top-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                            <span aria-hidden="true" class="pointer-events-none absolute bottom-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                            <span aria-hidden="true" class="pointer-events-none absolute bottom-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#E5C98B]/90"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[9.5px] font-medium tracking-[0.05em] text-[#E7F0EB]/90 whitespace-nowrap">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="emerald-font-judul text-xl font-bold text-white leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="bukaUndangan()"
                            class="emerald-tombol-emas w-full inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 text-xs font-bold uppercase tracking-[0.2em] transition active:scale-95 cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="relative z-10 text-[9.5px] italic text-[#E7F0EB]/70 leading-relaxed">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>
