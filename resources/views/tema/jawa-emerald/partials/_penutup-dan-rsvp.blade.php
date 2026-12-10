@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-5">
        <div
            class="relative overflow-hidden rounded-[22px] border-[3px] border-[#D4B46A] bg-[#FAF6EC]/95 px-6 py-9 text-center text-[#102E25] shadow-2xl space-y-4 kartu-3d">
            <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-60">
            <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-60">
            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#8C6D2E]">Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] tracking-[0.01em] text-[#0C2B22] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto pt-1 opacity-85">
            </div>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-sm text-[#234A3E]/85 leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="emerald-tombol-emas inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 transition-transform duration-300"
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
                class="pt-4 space-y-4 text-left panggung-3d">
                @foreach ($undangan->daftarAmplop as $amplop)
                    @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                @endforeach

                @if ($alamatKado !== '')
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'jawa-emerald'])
                @endif
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu" class="relative bg-[#0C2B22] shadow-[0_0_0_2px_#0C2B22] text-[#FAF6EC] py-14 px-5 overflow-hidden">
    <img src="{{ $asetEmerald['latarGerbang'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.045]"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%);">
    <img src="{{ $asetEmerald['wayangKiri'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-6 -left-2 w-20 sm:w-24 opacity-[0.18]"
        style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
    <img src="{{ $asetEmerald['wayangKanan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-6 -right-2 w-20 sm:w-24 opacity-[0.18]"
        style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetEmerald['gununganEmas'] }}" alt="" data-gsap="turun" class="w-14 mx-auto">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#FAF6EC]/80 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#D4B46A]/60 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FAF6EC]/96 p-5 sm:p-6 text-[#102E25] shadow-2xl border border-[#D4B46A]/55 overflow-hidden kartu-3d">
            <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-10">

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
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Nama
                                    Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3"
                                :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1"
                                        max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Ucapan
                                    &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#0C2B22] px-6 py-3 text-sm font-semibold text-[#F2E2B2] hover:bg-[#081F18] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center">
                            </p>
                        </form>

                        <div class="pt-5 border-t border-[#0C2B22]/15 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#0C2B22]">
                                    Doa &amp; Ucapan (<span
                                        x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#8C6D2E]">Gulir untuk
                                    lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/85 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#0C2B22]/60 ring-1 ring-[#D4B46A]/65' :
                                            'border-[#D4B46A]/45'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#09211A]"
                                                x-text="ucapan.nama_tamu"></p>
                                            <span
                                                class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false,
                                                    'bg-[#0C2B22]/10 text-[#0C2B22]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#234A3E]/90 leading-relaxed"
                                            x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#8C6D2E]/85" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div
                            class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#102E25] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0C2B22] px-4 py-2 text-xs font-semibold text-[#F2E2B2] hover:bg-[#081F18] transition">
                                    Bayar &amp; Aktifkan Undangan &rarr;
                                </a>
                            @endif
                        </div>
                    @else
                        <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }"
                            action="{{ route('undangan.ucapan', $undangan->slug) }}" method="POST"
                            class="space-y-4">
                            @csrf
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-4 py-2.5 text-sm">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Konfirmasi
                                        Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Jumlah
                                        Tamu</label>
                                    <input type="number" name="jumlah_tamu"
                                        value="{{ old('jumlah_tamu', 1) }}" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#0C2B22]/85">Ucapan
                                    &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#0C2B22]/20 bg-white px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#0C2B22] px-6 py-3 text-sm font-semibold text-[#F2E2B2] hover:bg-[#081F18] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#0C2B22]/15 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#0C2B22]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div
                                    class="rounded-2xl p-4 border border-[#D4B46A]/45 bg-white/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#09211A]">
                                            {{ $ucapan->nama_tamu }}
                                        </p>
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#0C2B22]/10 text-[#0C2B22]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#234A3E]/90 leading-relaxed">
                                        {{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#234A3E]/70">Jadilah yang pertama memberikan doa restu.
                                </p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#D4B46A]/45 bg-white/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#09211A]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#0C2B22]/10 text-[#0C2B22]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#234A3E]/90 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#8C6D2E]/85" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#0C2B22]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#0C2B22] hover:bg-[#0C2B22] hover:text-[#F2E2B2] transition cursor-pointer disabled:opacity-50">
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

@php $doaPengantin = $undangan->doaPengantin(); @endphp
@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    <section class="relative py-12 px-5 space-y-6">
        @if ($undangan->fiturAktif('doa_pengantin'))
            <div data-section-doa-pengantin="emerald"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#D4B46A] bg-[#FAF6EC]/95 px-6 py-10 text-center text-[#102E25] shadow-xl space-y-4 kartu-3d">
                <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-55">
                <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-55">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#09211A]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-36 mx-auto opacity-80">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="text-xl sm:text-2xl leading-loose text-[#0C2B22]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs italic text-[#8C6D2E]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs sm:text-sm text-[#234A3E]/85 leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="emerald"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#D4B46A] bg-[#FAF6EC]/95 px-6 py-10 text-center text-[#102E25] shadow-xl space-y-6 kartu-3d">
                <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-55">
                <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-55">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#09211A]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-80">
                </div>

                @if (!empty($turutWanita))
                    <div class="space-y-1.5">
                        <p data-gsap="kiri" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#8C6D2E]">
                            Pihak Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#234A3E]/90">
                            @foreach ($turutWanita as $baris)
                                <li data-gsap="teks"
                                    data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutPria))
                    <div class="space-y-1.5 {{ !empty($turutWanita) ? 'pt-4 border-t border-[#D4B46A]/45' : '' }}">
                        <p data-gsap="kanan" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#8C6D2E]">
                            Pihak Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#234A3E]/90">
                            @foreach ($turutPria as $baris)
                                <li data-gsap="teks"
                                    data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </section>
@endif

<section data-layout-penutup="emerald" class="relative px-4 pt-12 pb-28 overflow-hidden">
    {{-- Transisi latar lembut dari kabut lembah ke malam hijau zamrud menuju footer --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: linear-gradient(180deg, rgba(12,43,34,0) 0%, rgba(12,43,34,0.32) 18%, rgba(12,43,34,0.88) 44%, #0C2B22 64%, #071D17 100%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute top-4 left-1/2 -translate-x-1/2 w-72 h-40 rounded-full z-0"
        style="background: radial-gradient(ellipse at center, rgba(212,180,106,0.22) 0%, rgba(212,180,106,0) 72%);">
    </div>

    {{-- Mahkota sulur prada emas di puncak kubah penutup (tanpa bunga pojok terpotong) --}}
    <div data-gsap="turun" aria-hidden="true" class="relative z-20 flex justify-center -mb-5 pointer-events-none">
        <svg viewBox="0 0 220 44" fill="none" class="w-48 sm:w-52 text-[#E5C987] drop-shadow-[0_4px_12px_rgba(4,16,12,0.55)]">
            <path d="M18 38 C52 34 74 14 110 14 C146 14 168 34 202 38" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" />
            <path d="M44 37 C68 32 84 20 110 20 C136 20 152 32 176 37" stroke="currentColor" stroke-width="0.9" opacity="0.65" stroke-linecap="round" />
            <path d="M98 14 C103 10 107 6 110 2 C113 6 117 10 122 14" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
            <polygon points="110,6 116,14 110,22 104,14" fill="#0C2B22" stroke="#F2E2B2" stroke-width="1.35" />
            <polygon points="110,10.5 113,14 110,17.5 107,14" fill="#F2E2B2" />
            <circle cx="72" cy="24" r="2.2" fill="#F2E2B2" />
            <circle cx="148" cy="24" r="2.2" fill="#F2E2B2" />
            <circle cx="18" cy="38" r="2" fill="currentColor" />
            <circle cx="202" cy="38" r="2" fill="currentColor" />
        </svg>
    </div>

    <div
        class="relative z-10 max-w-md mx-auto rounded-t-[10.5rem] rounded-b-[2.1rem] bg-gradient-to-b from-[#164235] via-[#0C2B22] to-[#071D17] text-[#FAF6EC] border-2 border-[#D4B46A]/85 shadow-[0_28px_60px_-16px_rgba(4,14,10,0.82)] overflow-hidden kartu-3d">
        {{-- Garis bingkai kubah prada emas menerus utuh dari puncak hingga dasar kartu --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-2.5 rounded-t-[9.75rem] rounded-b-[1.5rem] border border-[#E5C987]/50 z-20">
        </div>

        {{-- Tekstur batik & siluet samar bernuansa zamrud --}}
        <img src="{{ $asetEmerald['latarGerbang'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.045]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 28%, rgba(0,0,0,0.85) 62%, transparent 100%); mask-image: linear-gradient(180deg, transparent 28%, rgba(0,0,0,0.85) 62%, transparent 100%);">

        @if (!$tanpaFoto && !empty($urlFotoPenutup))
            <div data-gsap="potret" class="relative p-2.5 sm:p-3 pb-0">
                <div class="relative overflow-hidden rounded-t-[9.7rem] bg-[#071D17]">
                    <img src="{{ $urlFotoPenutup }}"
                        alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        data-gsap-scrub="foto" loading="lazy" decoding="async"
                        class="w-full h-[22.5rem] sm:h-[24.5rem] object-cover object-top">
                    {{-- Gradasi halus meleburkan potret langsung ke badan kartu zamrud tanpa garis potong --}}
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(7,29,23,0.12) 0%, rgba(7,29,23,0) 40%, rgba(12,43,34,0.48) 72%, rgba(12,43,34,0.92) 90%, #0C2B22 100%);">
                    </div>
                </div>
            </div>
        @else
            <div data-gsap="potret" class="pt-16 pb-2 flex justify-center">
                <div
                    class="relative w-36 h-44 rounded-t-[6rem] rounded-b-2xl border-2 border-[#E5C987]/75 bg-gradient-to-b from-[#1B4F3F]/85 to-[#071D17] flex flex-col items-center justify-center shadow-xl">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-1.5 rounded-t-[5.4rem] rounded-b-xl border border-[#F2E2B2]/32"></span>
                    <span class="font-serif text-4xl font-bold text-[#F2E2B2] tracking-wider">
                        {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>
        @endif

        <div class="relative z-10 px-7 {{ !$tanpaFoto && !empty($urlFotoPenutup) ? '-mt-9 pt-0' : 'pt-4' }} pb-16 text-center space-y-4">
            <div data-gsap="mekar"
                class="mx-auto inline-flex items-center justify-center rounded-full bg-[#0C2B22] border border-[#E5C987]/80 px-3.5 py-2 shadow-[0_10px_24px_rgba(4,16,12,0.75)]">
                <img src="{{ $asetEmerald['gununganEmas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 opacity-95 animasi-ayun-3d">
            </div>

            <div data-gsap="turun" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C987]/75"></span>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E5C987]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#E5C987]">
                    {{ $undangan->teksKustom('judul_penutup', 'Matur Nuwun') }}
                </p>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E5C987]"></span>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C987]/75"></span>
            </div>

            <p data-gsap="teks" class="text-xs sm:text-[13px] text-[#FAF6EC]/90 leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu yang Bapak/Ibu/Saudara/i berikan, kami ucapkan terima kasih. Semoga Allah SWT senantiasa melimpahkan rahmat dan berkah-Nya kepada kita semua.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10 pt-1" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C987]/55"></span>
                <span class="w-1 h-1 rotate-45 bg-[#E5C987]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C987]/55"></span>
            </div>

            <div class="pt-0.5 space-y-1.5">
                <p data-gsap="naik" class="text-[10px] font-semibold uppercase tracking-[0.28em] text-[#E5C987]/88">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[2.65rem] sm:text-5xl text-white leading-[1.12] drop-shadow-[0_3px_12px_rgba(4,16,12,0.58)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <p data-gsap="naik" data-gsap-delay="0.10"
                    class="inline-block rounded-full border border-[#E5C987]/45 bg-[#071D17]/75 px-3.5 py-1 text-[10px] font-medium uppercase tracking-[0.22em] text-[#F2E2B2]">
                    {{ $hashtagPasangan }}
                </p>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.06" class="pointer-events-none absolute -bottom-2 inset-x-0 w-full z-[25]">
        <img src="{{ $asetEmerald['bungaDepan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-full opacity-98 drop-shadow-[0_-8px_18px_rgba(5,18,14,0.48)] bunga-penutup-ayun">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D4B46A',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#0C2B22] via-[#09211A] to-[#061611] shadow-[0_0_0_2px_#0C2B22] border-t border-[#D4B46A]/35',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#FAF6EC]/85',
    'kelasAksen' => 'text-[#E5C987]',
    'kelasTombol' =>
        'bg-[#FAF6EC]/10 text-[#F2E2B2] border border-[#D4B46A]/45 hover:-translate-y-0.5 hover:bg-[#D4B46A] hover:text-[#09211A]',
])
