@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Konservatori Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C9AE94]/85 bg-[#FAF6F0] px-6 py-9 text-center text-[#4E372A] shadow-[0_24px_48px_-20px_rgba(78,55,42,0.34)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-48">
            <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-48">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#C67342]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.35rem] sm:text-[2.55rem] tracking-[0.01em] text-[#4E372A] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-32 mx-auto pt-0.5 opacity-90">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#6E5343] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="vintage-tombol-sepia vintage-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#E5B48A]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#E5B48A] transition-transform duration-300"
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
                class="relative z-10 pt-3 space-y-3.5 text-left panggung-3d">
                @foreach ($undangan->daftarAmplop as $amplop)
                    @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                @endforeach

                @if ($alamatKado !== '')
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'vintage-floral'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Model Tema Adat (Panggung Espresso-Sepia + Kartu Perkamen Hangat) --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#3E2B20] via-[#4C3427] to-[#2B1C14] shadow-[0_0_0_2px_#3E2B20] text-[#FAF6F0] py-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 vintage-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-40">
    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-40">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetVintage['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-32 mx-auto opacity-95 drop-shadow-xs">
            <h2 data-gsap="mekar"
                class="vintage-serif text-3xl sm:text-4xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#F2E5D6]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#E5B48A]/75 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FCF9F4]/97 p-5 sm:p-6 text-[#4E372A] shadow-2xl border border-[#C9AE94]/75 overflow-hidden kartu-3d">
            <img src="{{ $asetVintage['latar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.08]">

            <div class="relative z-10">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-4 py-2.5 text-sm text-[#4E372A] focus:border-[#6E4E3B] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-3.5 py-2.5 text-sm text-[#4E372A] focus:border-[#6E4E3B] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-3.5 py-2.5 text-sm text-[#4E372A] focus:border-[#6E4E3B] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-4 py-2.5 text-sm text-[#4E372A] focus:border-[#6E4E3B] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#4E372A] px-6 py-3 text-sm font-semibold text-[#FAF6F0] hover:bg-[#3A271D] transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#C9AE94]/50 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="vintage-serif text-base font-bold text-[#4E372A]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#C67342]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#C67342]/60 ring-1 ring-[#E5B48A]/75' : 'border-[#C9AE94]/50'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#4E372A]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#4E372A]/10 text-[#4E372A]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#6E5343] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#C67342]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#4E372A] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#4E372A] px-4 py-2 text-xs font-semibold text-[#FAF6F0] hover:bg-[#3A271D] transition">
                                    Bayar &amp; Aktifkan Undangan &rarr;
                                </a>
                            @endif
                        </div>
                    @else
                        <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }"
                            action="{{ route('undangan.ucapan', $undangan->slug) }}" method="POST"
                            class="space-y-4 text-left">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-4 py-2.5 text-sm text-[#4E372A]">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-3.5 py-2.5 text-sm text-[#4E372A]">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-3.5 py-2.5 text-sm text-[#4E372A]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4E372A]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#C9AE94]/70 bg-white px-4 py-2.5 text-sm text-[#4E372A]">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#4E372A] px-6 py-3 text-sm font-semibold text-[#FAF6F0] hover:bg-[#3A271D] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil =
                            (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#C9AE94]/50 space-y-3">
                        <h3 class="vintage-serif text-base font-bold text-[#4E372A]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#C9AE94]/50 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4E372A]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#4E372A]/10 text-[#4E372A]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#6E5343] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#6E5343]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#C9AE94]/50 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4E372A]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#4E372A]/10 text-[#4E372A]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#6E5343] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#C67342]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#4E372A]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#4E372A] hover:bg-[#4E372A] hover:text-white transition cursor-pointer disabled:opacity-50">
                                <span x-text="sedangMemuat ? 'Memuat...' : 'Muat Lebih Banyak'"></span>
                            </button>
                        </div>
                        <p x-show="galatMuat" x-cloak x-text="galatMuat" class="text-[11px] text-rose-700 text-center"></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    {{-- Doa Pengantin & Turut Mengundang: Tanpa Latar Solid (Latar Konservatori Hero Terlihat Jelas di Belakang Kartu) --}}
    <section class="relative z-10 px-4 sm:px-5 py-12 space-y-6 overflow-hidden">
        @if ($undangan->fiturAktif('doa_pengantin'))
            @php
                $doaPengantin = $undangan->doaPengantin([
                    'arab' => '',
                    'latin' => 'Bārakallāhu laka wa bāraka ‘alaika wa jama‘a bainakumā fī khair.',
                    'isi' =>
                        'Semoga Allah memberkahi kalian berdua di kala suka maupun duka, serta senantiasa menghimpun kalian dalam kebaikan, ketenteraman, dan kasih sayang hingga akhir hayat.',
                ]);
            @endphp
            <div data-section-doa-pengantin="vintage"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#C9AE94]/85 bg-gradient-to-b from-[#FFFDF9] via-[#FAF6F0] to-[#F0E5D7] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(78,55,42,0.32)] kartu-3d space-y-3.5 overflow-hidden">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-36">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-36">

                <div data-gsap="turun" class="relative z-10">
                    <img src="{{ $asetVintage['garland'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-95 animasi-melayang">
                </div>
                <p data-gsap="mekar"
                    class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#C67342]">
                    Doa Restu
                </p>
                <h2 data-gsap="naik"
                    class="relative z-10 vintage-serif text-[1.85rem] sm:text-[2.1rem] font-bold text-[#4E372A] leading-tight">
                    {{ $doaPengantin['judul'] }}
                </h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05"
                        class="relative z-10 text-xl leading-loose text-[#4E372A]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 vintage-serif italic text-sm sm:text-[15px] font-bold text-[#6E4E3B] leading-relaxed">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C67342]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.1"
                    class="relative z-10 text-xs text-[#6E5343] leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="vintage"
                class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#F0E5D7] via-[#FAF6F0] to-[#FFFDF9] border-[1.5px] border-[#C9AE94]/85 px-6 py-8 text-center text-[#4E372A] shadow-[0_24px_48px_-20px_rgba(78,55,42,0.32)] kartu-3d space-y-4 overflow-hidden">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 left-0 w-18 opacity-40">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 right-0 w-18 -scale-x-100 opacity-40">

                <div class="relative z-10 space-y-1">
                    <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" data-gsap="turun" class="w-34 mx-auto pb-0.5 drop-shadow-xs">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#C67342]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik"
                        class="vintage-serif text-[1.85rem] sm:text-[2.1rem] font-bold text-[#4E372A] leading-tight">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div
                    class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri"
                            class="rounded-2xl bg-white/94 border border-[#C9AE94]/55 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#4E372A] text-[10px] pb-1.5 border-b border-[#C9AE94]/40">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#6E5343] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06"
                            class="rounded-2xl bg-white/94 border border-[#C9AE94]/55 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#C67342] text-[10px] pb-1.5 border-b border-[#C9AE94]/40">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#6E5343] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Panggung Senja Konservatori Espresso-Sepia dengan Medali Oval Pasangan, Kupu-Kupu & Taman Mawar Bawah --}}
<section data-layout-penutup="vintage"
    class="relative z-10 bg-gradient-to-b from-[#493326] via-[#3A271D] to-[#261912] text-[#FAF6F0] px-5 pt-10 pb-32 sm:pb-36 overflow-hidden border-t border-[#E5B48A]/45">
    @if ($urlFotoPenutup)
        <img src="{{ $urlFotoPenutup }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.11] mix-blend-luminosity scale-105 blur-[2px]">
    @endif
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-65 vintage-pola-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 78% 46% at 50% 28%, rgba(229,180,138,0.22) 0%, rgba(180,152,148,0.08) 46%, transparent 74%), linear-gradient(180deg, rgba(38,25,18,0.30) 0%, rgba(38,25,18,0.10) 48%, rgba(38,25,18,0.72) 100%);">
    </div>

    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -left-2 w-24 opacity-42 z-10">
    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -right-2 w-24 -scale-x-100 opacity-42 z-10">

    <div class="relative z-20 max-w-md mx-auto text-center space-y-5">
        <div class="space-y-1.5">
            <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-32 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(20,12,8,0.58)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#E5B48A]/80"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#E5B48A]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#E5B48A]/80"></span>
            </div>
        </div>

        {{-- Bingkai Pusaka Victoria Berpinggir Perkamen & Ukiran Sudut Kuningan + Segel Monogram Tembaga --}}
        <div data-gsap="potret" class="relative mx-auto max-w-[308px] py-2">
            {{-- Pendar Cahaya Hangat di Balik Bingkai --}}
            <div aria-hidden="true" class="pointer-events-none absolute -inset-4"
                style="background: radial-gradient(ellipse at center, rgba(229,180,138,0.28) 0%, rgba(198,115,66,0.10) 52%, transparent 74%);">
            </div>

            {{-- Ornamen Eksklusif Vintage: Mawar Sudut Kiri-Atas, Kupu-Kupu Kanan-Atas & Poppy Aprikot Kiri-Bawah --}}
            <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-3 -left-3 w-18 z-30 opacity-88 drop-shadow-[0_8px_14px_rgba(20,12,8,0.55)]">
            <img src="{{ $asetVintage['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-4 -right-2.5 w-14 z-30 drop-shadow-[0_8px_14px_rgba(20,12,8,0.58)] animasi-melayang">
            <img src="{{ $asetVintage['aksenBunga'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -bottom-3 -left-3.5 w-20 z-30 drop-shadow-[0_10px_18px_rgba(20,12,8,0.58)]">

            {{-- Lembar Perkamen Ganda Berbingkai Filigree Kuningan --}}
            <div
                class="relative rounded-[1.55rem] bg-gradient-to-b from-[#FAF1E4] via-[#FFFDF8] to-[#E9D4BC] p-3 pb-3.5 border border-[#E5B48A]/85 shadow-[0_30px_58px_-18px_rgba(14,8,4,0.88)] kartu-3d">
                {{-- Garis Bingkai Perkamen Tipis di Dalam --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-1.5 rounded-[1.2rem] border border-[#C69367]/45"></div>

                {{-- 4 Siku Ukiran Filigree Victoria di Keempat Sudut Bingkai --}}
                <svg aria-hidden="true" viewBox="0 0 28 28"
                    class="pointer-events-none absolute top-2 left-2 w-6 h-6 text-[#B67A4B] z-20">
                    <path d="M2 16 V4 Q2 2 4 2 H16 M2 9 Q7 9 9 2 M6 6 h2 v2 h-2 z" fill="none" stroke="currentColor"
                        stroke-width="1.35" stroke-linecap="round" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 28 28"
                    class="pointer-events-none absolute top-2 right-2 w-6 h-6 text-[#B67A4B] -scale-x-100 z-20">
                    <path d="M2 16 V4 Q2 2 4 2 H16 M2 9 Q7 9 9 2 M6 6 h2 v2 h-2 z" fill="none" stroke="currentColor"
                        stroke-width="1.35" stroke-linecap="round" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 28 28"
                    class="pointer-events-none absolute bottom-2 left-2 w-6 h-6 text-[#B67A4B] -scale-y-100 z-20">
                    <path d="M2 16 V4 Q2 2 4 2 H16 M2 9 Q7 9 9 2 M6 6 h2 v2 h-2 z" fill="none" stroke="currentColor"
                        stroke-width="1.35" stroke-linecap="round" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 28 28"
                    class="pointer-events-none absolute bottom-2 right-2 w-6 h-6 text-[#B67A4B] -scale-x-100 -scale-y-100 z-20">
                    <path d="M2 16 V4 Q2 2 4 2 H16 M2 9 Q7 9 9 2 M6 6 h2 v2 h-2 z" fill="none" stroke="currentColor"
                        stroke-width="1.35" stroke-linecap="round" />
                </svg>

                {{-- Jendela Potret Berbingkai Kuningan Bevel (Rasio 4:3.25) --}}
                <div
                    class="relative rounded-[1.05rem] p-[3px] bg-gradient-to-br from-[#D6A577] via-[#F2DEC6] to-[#B07346] shadow-[inset_0_1px_2px_rgba(255,255,255,0.7)]">
                    <div class="relative overflow-hidden rounded-[0.88rem] aspect-[4/3.25] bg-[#2B1C14]">
                        @if ($urlFotoPenutup)
                            <img src="{{ $urlFotoPenutup }}"
                                alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[56%_28%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 88% 88% at 50% 45%, transparent 58%, rgba(38,25,18,0.28) 100%);">
                            </div>
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-b from-[#6E4E3B] via-[#4E372A] to-[#2B1C14] text-[#FAF6F0] flex flex-col items-center justify-center gap-1.5">
                                <span class="text-[9px] uppercase tracking-[0.3em] text-[#E5B48A]">
                                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                                </span>
                                <span class="vintage-serif text-4xl font-bold tracking-wider text-white">
                                    {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        @endif
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-[0.65rem] border border-[#FAF6F0]/45"></span>
                    </div>
                </div>

                {{-- Pelat Ukiran Bawah Perkamen + Segel Monogram Tembaga --}}
                <div class="relative z-20 mt-2.5 flex items-center justify-center gap-2.5 px-5">
                    <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C69367]/75"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#8E5332] via-[#B46E44] to-[#8E5332] border border-[#F5DFC5] px-3.5 py-0.5 text-[9.5px] font-serif font-bold tracking-[0.22em] text-[#FFFDF9] shadow-[0_6px_14px_-4px_rgba(78,44,24,0.55)] whitespace-nowrap">
                        <span>{{ $undangan->inisialPria() }}</span>
                        <span class="font-kaligrafi text-sm font-normal text-[#F7DCC0] leading-none">&amp;</span>
                        <span>{{ $undangan->inisialWanita() }}</span>
                    </span>
                    <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C69367]/75"></span>
                </div>
            </div>
        </div>

        <div class="relative z-20 space-y-3.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-30 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(20,12,8,0.52)] animasi-melayang">
            </div>

            <p data-gsap="teks"
                class="vintage-serif italic text-[13.5px] sm:text-[14.5px] text-[#F2E5D6]/92 leading-[1.85] max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami mengucapkan terima kasih yang setulus-tulusnya.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-12 pt-0.5" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5B48A]/65"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#E5B48A]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5B48A]/65"></span>
            </div>

            <div class="space-y-1.5 pt-0.5">
                <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#E5B48A]/85">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[3rem] sm:text-[3.35rem] text-white leading-[1.06] drop-shadow-[0_6px_18px_rgba(20,12,8,0.75)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <div data-gsap="naik" data-gsap-delay="0.10" class="pt-0.5">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-[#E5B48A]/48 bg-white/[0.08] backdrop-blur-xs px-4 py-1 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#FAF6F0]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5B48A]"></span>
                        <span>{{ $hashtagPasangan }}</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5B48A]"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetVintage['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-8px_20px_rgba(16,9,5,0.52)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#E5B48A',
    'kelasLatar' => 'bg-gradient-to-b from-[#3A271D] via-[#2B1C14] to-[#1D120D] border-t border-[#E5B48A]/40',
    'kelasTeks' => 'text-[#FAF6F0]/85',
    'kelasAksen' => 'text-[#E5B48A]',
    'kelasTombol' =>
        'bg-white/12 text-[#FAF6F0] border border-[#E5B48A]/45 hover:-translate-y-0.5 hover:bg-white hover:text-[#4E372A]',
])
