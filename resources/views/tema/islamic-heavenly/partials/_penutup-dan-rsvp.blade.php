@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section data-layout-amplop x-data="{ amplopTerbuka: false }"
        class="relative z-10 px-5 py-12 overflow-hidden">
        <div
            class="relative max-w-md mx-auto rounded-2xl bg-[#0B172A]/90 backdrop-blur-md border border-[#D9B664]/50 px-5 sm:px-6 py-7 shadow-[0_24px_52px_-18px_rgba(0,0,0,0.88)] overflow-hidden kartu-3d">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-[#E5C474]/75 to-transparent"></span>

            <div class="relative z-10 space-y-5">
                <div class="flex items-start justify-between gap-4 text-left">
                    <div class="space-y-1">
                        <p data-gsap="turun" class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#D9B664]">Tanda
                            Kasih</p>
                        <h2 data-gsap="kiri" data-gsap-delay="0.05"
                            class="font-serif text-[1.65rem] sm:text-[1.85rem] font-semibold leading-tight text-white">
                            {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                        </h2>
                    </div>
                    <div data-gsap="mekar"
                        class="shrink-0 h-11 w-11 flex items-center justify-center rounded-xl bg-[#D9B664]/12 border border-[#D9B664]/40 text-[#F3E5AB]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="8" width="18" height="4" rx="1" />
                            <path d="M12 8v13" />
                            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                            <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
                        </svg>
                    </div>
                </div>

                <p data-gsap="teks" class="text-left text-xs sm:text-[13px] text-[#E6EEF8]/78 leading-relaxed">
                    {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:') }}
                </p>

                <div data-gsap="mekar" data-gsap-delay="0.08">
                    <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                        :aria-expanded="amplopTerbuka.toString()"
                        class="celestial-tombol-emas w-full inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-xs font-bold uppercase tracking-[0.16em] transition active:scale-[0.98] cursor-pointer">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="8" width="18" height="4" rx="1" />
                            <path d="M12 8v13" />
                            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                            <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
                        </svg>
                        <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'"></span>
                        <svg class="h-3.5 w-3.5 transition-transform duration-300"
                            :class="amplopTerbuka ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>

                <div x-show="amplopTerbuka" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
                    class="pt-2 space-y-4 text-left panggung-3d">
                    <div class="h-px w-full bg-gradient-to-r from-transparent via-[#D9B664]/40 to-transparent"
                        aria-hidden="true"></div>

                    @foreach ($undangan->daftarAmplop as $amplop)
                        @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                    @endforeach

                    @if ($alamatKado !== '')
                        @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'islamic-heavenly'])
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif

{{-- Perbatasan Kubah Masjid Ottoman: Amplop Digital -> RSVP & Wishes --}}
<div aria-hidden="true" class="relative z-10 -mb-px w-full overflow-hidden leading-none pointer-events-none">
    <svg viewBox="0 0 420 58" preserveAspectRatio="none" class="block h-12 sm:h-14 w-full">
        <path
            d="M0 58 L0 44 Q42 44 64 29 Q86 44 128 42 Q168 38 210 9 Q252 38 292 42 Q334 44 356 29 Q378 44 420 44 L420 58 Z"
            fill="#08101E" />
        <path
            d="M0 44 Q42 44 64 29 Q86 44 128 42 Q168 38 210 9 Q252 38 292 42 Q334 44 356 29 Q378 44 420 44"
            fill="none" stroke="#E5C474" stroke-opacity="0.88" stroke-width="1.6" />
        <path d="M164 41 Q188 34 210 16 Q232 34 256 41" fill="none" stroke="#E5C474" stroke-opacity="0.4"
            stroke-width="1" />
        <line x1="210" y1="2.5" x2="210" y2="9" stroke="#F3E5AB" stroke-width="1.3" />
        <circle cx="210" cy="4.5" r="2.2" fill="#F3E5AB" stroke="#08101E" stroke-width="0.7" />
        <circle cx="64" cy="25" r="1.6" fill="#E5C474" />
        <circle cx="356" cy="25" r="1.6" fill="#E5C474" />
    </svg>
</div>

<section id="buku-tamu"
    class="relative bg-[#08101E] celestial-pola-bintang pt-5 pb-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 68% 18% at 50% 13%, rgba(217,182,100,0.16) 0%, transparent 68%);">
    </div>
    <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-0 left-3 w-11 opacity-85 drop-shadow-[0_6px_14px_rgba(243,229,171,0.34)] celestial-lentera-ayun">
    <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 right-3 w-10 opacity-80 drop-shadow-[0_6px_14px_rgba(243,229,171,0.3)] celestial-lentera-ayun"
        style="animation-delay: 1.5s;">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2.5">
            <div data-gsap="turun" class="flex items-center justify-center gap-3" aria-hidden="true">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#0E1E36] border border-[#E5C474]/75 text-[#F3E5AB] shadow-[0_0_20px_rgba(217,182,100,0.3)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M14.8 3.2A8.6 8.6 0 1 0 20.8 17a7.1 7.1 0 0 1-6-13.8Zm2.9 3.6.7 1.7 1.8.2-1.4 1.2.4 1.8-1.5-.9-1.5.9.4-1.8-1.4-1.2 1.8-.2.7-1.7Z" />
                    </svg>
                </span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
            </div>
            <h2 data-gsap="mekar"
                class="font-serif text-[2.15rem] sm:text-[2.55rem] font-bold uppercase tracking-[0.12em] text-white leading-tight drop-shadow-[0_2px_12px_rgba(243,229,171,0.16)]">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#E6EEF8]/80 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="flex items-center justify-center gap-2 pt-1">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#D9B664]/70"></span>
                <span class="h-1.5 w-1.5 rotate-45 bg-[#E5C474]"></span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#D9B664]/70"></span>
            </div>
        </div>

        <div data-gsap="naik"
            class="mt-7 rounded-2xl bg-[#0D1B2E]/92 border border-[#D9B664]/40 p-5 sm:p-6 shadow-[0_24px_52px_-18px_rgba(0,0,0,0.85)] space-y-5 kartu-3d">
            @if (session('sukses_ucapan'))
                <div data-swal-success="{{ session('sukses_ucapan') }}" hidden aria-hidden="true"></div>
            @endif

            @if ($errors->any())
                <div data-swal-errors="{{ json_encode($errors->all(), JSON_UNESCAPED_UNICODE) }}" hidden
                    aria-hidden="true"></div>
            @endif

            @if (!empty($modeDemo))
                <div x-data="bukuTamuDemo(@js($daftarUcapanAwal), @js($namaTamu))" class="space-y-5">
                    <form @submit.prevent="kirimUcapanDemo()" class="space-y-3.5 text-left">
                        <div>
                            <label
                                class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Nama
                                Tamu</label>
                            <input type="text" x-model="namaTamu" required placeholder="Masukkan nama Anda"
                                class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white placeholder:text-white/35 focus:border-[#F3E5AB] focus:outline-none">
                        </div>
                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Kehadiran</label>
                                <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white">
                                    <option value="hadir">InsyaAllah Hadir</option>
                                    <option value="ragu">Masih Ragu</option>
                                    <option value="tidak_hadir">Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Jumlah</label>
                                <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                    :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white">
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Ucapan
                                &amp; Doa</label>
                            <textarea x-model="ucapanDoa" rows="3" required placeholder="Tuliskan doa terbaik untuk mempelai..."
                                class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white placeholder:text-white/35 focus:border-[#F3E5AB] focus:outline-none"></textarea>
                        </div>
                        <button type="submit"
                            class="celestial-tombol-emas w-full rounded-xl py-3 text-xs font-bold uppercase tracking-[0.16em] transition active:scale-[0.98] cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                        <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                            class="text-xs font-semibold text-rose-300 text-center"></p>
                        <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                            class="rounded-xl bg-emerald-950/70 border border-emerald-400/40 px-3 py-2 text-[11px] font-semibold text-emerald-200 text-center">
                        </p>
                    </form>

                    <div class="pt-4 border-t border-[#D9B664]/20 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-serif text-base font-semibold text-[#F3E5AB]">
                                Doa &amp; Ucapan (<span
                                    x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                            </h3>
                            <span class="text-[9.5px] uppercase tracking-wider text-[#D9B664]/75">Gulir untuk
                                lainnya</span>
                        </div>
                        <div x-ref="daftarUcapanScroll" data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                <div class="rounded-xl bg-[#07101E]/85 border p-3.5 space-y-1.5 transition"
                                    :class="ucapan.baru ? 'border-[#F3E5AB]/70 ring-1 ring-[#D9B664]/45' :
                                        'border-[#D9B664]/20'">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-xs text-[#F3E5AB] flex items-center gap-1.5">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#D9B664]"
                                                aria-hidden="true"></span>
                                            <span x-text="ucapan.nama_tamu"></span>
                                        </p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, true,
                                                'bg-[#D9B664]/15 text-[#D9B664]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs text-[#E6EEF8]/82 leading-relaxed pl-3"
                                        x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#D9B664]/65 pl-3" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @else
                @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                    <div
                        class="rounded-xl bg-[#07101E]/85 border border-[#D9B664]/30 px-4 py-3 text-center text-xs font-semibold text-[#F3E5AB]">
                        Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci
                    </div>
                @else
                    <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }" method="POST"
                        action="{{ route('undangan.ucapan', $undangan->slug) }}" class="space-y-3.5 text-left">
                        @csrf
                        <div>
                            <label
                                class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Nama
                                Tamu</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                required
                                class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white">
                        </div>
                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Kehadiran</label>
                                <select name="status_kehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Jumlah</label>
                                <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                    min="1" max="20" :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white">
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-[#D9B664]">Ucapan
                                &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk mempelai..."
                                class="mt-1.5 w-full rounded-xl border border-[#D9B664]/35 bg-[#07101E] px-3.5 py-2.5 text-sm text-white">{{ old('ucapan_doa') }}</textarea>
                        </div>
                        <button type="submit"
                            class="celestial-tombol-emas w-full rounded-xl py-3 text-xs font-bold uppercase tracking-[0.16em] transition active:scale-[0.98] cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>
                @endif

                @php
                    $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                    $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                @endphp
                <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                    class="pt-4 border-t border-[#D9B664]/20 space-y-3">
                    <h3 class="font-serif text-base font-semibold text-[#F3E5AB]">
                        Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                    </h3>
                    <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                        @forelse ($undangan->bukuTamu as $ucapan)
                            <div class="rounded-xl bg-[#07101E]/85 border border-[#D9B664]/20 p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-xs text-[#F3E5AB] flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D9B664]" aria-hidden="true"></span>
                                        <span>{{ $ucapan->nama_tamu }}</span>
                                    </p>
                                    <span
                                        class="rounded-full bg-[#D9B664]/15 px-2.5 py-0.5 text-[10px] font-semibold text-[#D9B664]">
                                        {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#E6EEF8]/82 leading-relaxed pl-3">
                                    {{ $ucapan->ucapan_doa }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-[#E6EEF8]/60 text-center">Jadilah yang pertama menuliskan doa
                                restu.</p>
                        @endforelse
                        <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                            <div class="rounded-xl bg-[#07101E]/85 border border-[#D9B664]/20 p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-semibold text-xs text-[#F3E5AB] flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D9B664]" aria-hidden="true"></span>
                                        <span x-text="ucapan.nama_tamu"></span>
                                    </p>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                        :class="kelasStatus(ucapan.status_kehadiran, true, 'bg-[#D9B664]/15 text-[#D9B664]')"
                                        x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                </div>
                                <p class="text-xs text-[#E6EEF8]/82 leading-relaxed pl-3" x-text="ucapan.ucapan_doa"></p>
                                <p class="text-[10px] text-[#D9B664]/65 pl-3" x-text="ucapan.waktu"></p>
                            </div>
                        </template>
                    </div>
                    <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                        <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                            class="inline-flex items-center justify-center rounded-full border border-[#D9B664]/45 bg-[#07101E] px-4 py-1.5 text-[11px] font-semibold text-[#F3E5AB] hover:bg-[#D9B664] hover:text-[#07101E] transition cursor-pointer disabled:opacity-50">
                            <span x-text="sedangMemuat ? 'Memuat...' : 'Muat Lebih Banyak'"></span>
                        </button>
                    </div>
                    <p x-show="galatMuat" x-cloak x-text="galatMuat" class="text-[11px] text-rose-300 text-center"></p>
                </div>
            @endif
        </div>
    </div>
</section>

@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    <section class="relative z-10 px-5 py-12 space-y-6">
        @if ($undangan->fiturAktif('doa_pengantin'))
            @php $doaPengantin = $undangan->doaPengantin(); @endphp
            <div data-section-doa-pengantin="celestial"
                class="relative max-w-md mx-auto rounded-[1.75rem] bg-[#0B172A]/88 backdrop-blur-md border border-[#D9B664]/50 px-6 py-9 text-center shadow-[0_24px_50px_-16px_rgba(2,6,14,0.85)] space-y-4 overflow-hidden kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-[#E5C474]/80 to-transparent"></span>
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60"
                    style="background: radial-gradient(ellipse 75% 65% at 50% 50%, rgba(217,182,100,0.11) 0%, transparent 72%);">
                </div>

                <div class="relative z-10 space-y-4">
                    <p data-gsap="turun" class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#D9B664]">Doa
                        Keberkahan</p>
                    <h2 data-gsap="naik"
                        class="font-serif text-2xl sm:text-[1.75rem] font-semibold tracking-[0.06em] text-white">
                        {{ $doaPengantin['judul'] }}
                    </h2>
                    @if ($doaPengantin['arab'] !== '')
                        <p data-gsap="mekar" data-gsap-delay="0.06"
                            class="text-xl sm:text-2xl leading-loose text-[#F3E5AB]"
                            style="font-family: 'Amiri', serif;" dir="rtl">
                            {{ $doaPengantin['arab'] }}
                        </p>
                    @endif
                    @if ($doaPengantin['latin'] !== '')
                        <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs italic text-[#D9B664]">
                            &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                        </p>
                    @endif
                    <p data-gsap="teks" data-gsap-delay="0.10"
                        class="text-xs sm:text-[13px] text-[#E6EEF8]/82 leading-relaxed max-w-sm mx-auto">
                        {{ $doaPengantin['isi'] }}
                    </p>
                </div>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="celestial"
                class="relative max-w-md mx-auto rounded-[1.75rem] bg-[#0B172A]/88 backdrop-blur-md border border-[#D9B664]/50 p-6 text-center shadow-[0_24px_50px_-16px_rgba(2,6,14,0.85)] space-y-4 overflow-hidden kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-[#E5C474]/80 to-transparent"></span>
                <div class="space-y-1">
                    <p data-gsap="turun" class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#D9B664]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik" class="font-serif text-xl sm:text-2xl font-semibold text-white">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>

                <div
                    class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-[#D9B664]/25 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri" class="py-3 sm:py-1 sm:pr-4 space-y-1.5">
                            <p class="font-bold uppercase tracking-[0.22em] text-[#D9B664] text-[9.5px]">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#E6EEF8]/85 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06" class="py-3 sm:py-1 sm:pl-4 space-y-1.5">
                            <p class="font-bold uppercase tracking-[0.22em] text-[#D9B664] text-[9.5px]">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#E6EEF8]/85 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

<section data-layout-penutup="celestial" class="relative bg-[#060E1B] border-t border-[#D9B664]/25 overflow-hidden">
    @if ($urlFotoPenutup)
        <div data-gsap="potret" class="relative w-full h-[23rem] sm:h-[25rem] overflow-hidden bg-[#060E1B]">
            <img src="{{ $urlFotoPenutup }}"
                alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(6,14,27,0.35) 0%, rgba(6,14,27,0) 28%, rgba(6,14,27,0.58) 72%, #060E1B 100%);">
            </div>
        </div>
    @else
        <div data-gsap="potret" class="pt-14 pb-2 flex justify-center">
            <div
                class="relative w-32 h-32 rounded-full border border-dashed border-[#D9B664]/55 flex items-center justify-center">
                <div
                    class="w-24 h-24 rounded-full border border-[#D9B664]/75 bg-gradient-to-b from-[#162C4A] to-[#081220] flex items-center justify-center shadow-xl">
                    <span class="font-serif text-2xl font-semibold text-[#F3E5AB] tracking-wider">
                        {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>
        </div>
    @endif

    <div
        class="relative z-10 max-w-md mx-auto px-6 {{ $urlFotoPenutup ? 'pt-3' : 'pt-6' }} pb-36 sm:pb-40 text-center space-y-4">
        <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#D9B664]/60"></span>
            <svg viewBox="0 0 24 24" class="w-4 h-4 text-[#E5C474]" fill="currentColor">
                <path d="M14.7 3.2a8.4 8.4 0 1 0 6.1 14.1 7.1 7.1 0 0 1-9.3-9.3 8.3 8.3 0 0 1 3.2-4.8Z" />
                <path d="M18.4 5.2l.55 1.45 1.45.55-1.45.55-.55 1.45-.55-1.45-1.45-.55 1.45-.55.55-1.45Z" />
            </svg>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#D9B664]/60"></span>
        </div>

        <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#D9B664]">
            {{ $undangan->teksKustom('judul_penutup', 'Jazakumullahu Khairan') }}
        </p>

        <p data-gsap="teks" class="text-xs sm:text-[13px] text-[#E6EEF8]/82 leading-relaxed max-w-xs mx-auto">
            {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami ucapkan terima kasih. Wassalamu’alaikum Warahmatullahi Wabarakatuh.') }}
        </p>

        <div class="pt-3 space-y-1.5">
            <p data-gsap="naik" class="text-[9.5px] font-semibold uppercase tracking-[0.3em] text-[#D9B664]/80">
                {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
            </p>
            <p data-gsap="mekar" data-gsap-delay="0.06"
                class="font-kaligrafi text-[2.95rem] sm:text-5xl text-[#F3E5AB] leading-[1.1] drop-shadow-[0_3px_14px_rgba(0,0,0,0.65)]">
                {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
            </p>
            <p data-gsap="naik" data-gsap-delay="0.10"
                class="pt-1 text-[10px] font-medium uppercase tracking-[0.26em] text-[#E6EEF8]/70">
                {{ $hashtagPasangan }}
            </p>
        </div>
    </div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-10 overflow-hidden">
        <div class="absolute inset-x-0 bottom-0 h-32"
            style="background: radial-gradient(ellipse 80% 90% at 50% 100%, rgba(217,182,100,0.16) 0%, rgba(14,32,58,0.35) 55%, transparent 100%);">
        </div>

        <div data-gsap="bunga-kiri" data-gsap-delay="0.22"
            class="absolute -left-10 -bottom-4 w-[58%]">
            <img src="{{ $asetCelestial['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-auto opacity-55 bunga-penutup-ayun-balik">
        </div>

        <div data-gsap="bunga-kanan" data-gsap-delay="0.28"
            class="absolute -right-10 -bottom-4 w-[58%]">
            <span class="block -scale-x-100">
                <img src="{{ $asetCelestial['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
                    class="w-full h-auto opacity-55 bunga-penutup-ayun-balik">
            </span>
        </div>

        <div data-gsap="bunga-mekar" data-gsap-delay="0.08" class="relative z-10 w-[106%] -ml-[3%] -mb-1">
            <img src="{{ $asetCelestial['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-auto bunga-penutup-ayun drop-shadow-[0_-8px_22px_rgba(4,9,18,0.65)]">
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D9B664',
    'kelasLatar' => 'bg-gradient-to-b from-[#08111F] via-[#060D18] to-[#040912] border-t border-[#D9B664]/30',
    'kelasTeks' => 'text-[#E6EEF8]/80',
    'kelasAksen' => 'text-[#F3E5AB]',
    'kelasTombol' =>
        'bg-white/8 text-[#F3E5AB] border border-[#D9B664]/45 hover:-translate-y-0.5 hover:bg-[#D9B664] hover:text-[#060D18]',
])
