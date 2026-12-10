@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-5">
        <div
            class="relative overflow-hidden rounded-[22px] border-[3px] border-[#C9A23F] bg-[#F8F7F4]/95 px-6 py-9 text-center text-[#1A1A1E] shadow-2xl space-y-4 kartu-3d">
            <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-60">
            <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-60">
            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#8E6F24]">Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] tracking-[0.01em] text-[#18181B] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto pt-1 opacity-85">
            </div>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-sm text-[#3A3A42] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="pusaka-tombol-emas inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'jawa-pusaka'])
                @endif
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu"
    class="relative bg-[#18181B] shadow-[0_0_0_2px_#18181B] text-[#F5F3EC] py-14 px-5 overflow-hidden">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.10] pusaka-kawung-pola"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetPusaka['wayangKiri'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-6 -left-2 w-20 sm:w-24 opacity-[0.18]"
        style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
    <img src="{{ $asetPusaka['wayangKanan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-6 -right-2 w-20 sm:w-24 opacity-[0.18]"
        style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetPusaka['gunungan'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-14 mx-auto">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-[#FAF8F2] leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#F5F3EC]/82 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#D4AF37]/55 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#F8F7F4]/96 p-5 sm:p-6 text-[#1A1A1E] shadow-2xl border border-[#D4AF37]/55 overflow-hidden kartu-3d">
            <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.08] grayscale">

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
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Nama
                                    Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#18181B]/20 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3"
                                :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#18181B]/20 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1"
                                        max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#18181B]/20 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Ucapan
                                    &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#18181B]/20 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#18181B] px-6 py-3 text-sm font-semibold text-[#F6E9BC] hover:bg-[#111113] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center">
                            </p>
                        </form>

                        <div class="pt-5 border-t border-[#18181B]/15 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#18181B]">
                                    Doa &amp; Ucapan (<span
                                        x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#8E6F24]">Gulir untuk
                                    lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/88 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#18181B]/60 ring-1 ring-[#D4AF37]/60' :
                                            'border-[#C9A23F]/40'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#1A1A1E]"
                                                x-text="ucapan.nama_tamu"></p>
                                            <span
                                                class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false,
                                                    'bg-[#18181B]/10 text-[#18181B]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#3A3A42] leading-relaxed"
                                            x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#8E6F24]/85" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div
                            class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#1A1A1E] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#18181B] px-4 py-2 text-xs font-semibold text-[#F6E9BC] hover:bg-[#111113] transition">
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
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#18181B]/20 bg-white px-4 py-2.5 text-sm">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Konfirmasi
                                        Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#18181B]/20 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir
                                        </option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat
                                            Hadir
                                        </option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Jumlah
                                        Tamu</label>
                                    <input type="number" name="jumlah_tamu"
                                        value="{{ old('jumlah_tamu', 1) }}" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#18181B]/20 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#18181B]/80">Ucapan
                                    &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#18181B]/20 bg-white px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#18181B] px-6 py-3 text-sm font-semibold text-[#F6E9BC] hover:bg-[#111113] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#18181B]/15 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#18181B]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div
                                    class="rounded-2xl p-4 border border-[#C9A23F]/40 bg-white/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#1A1A1E]">
                                            {{ $ucapan->nama_tamu }}
                                        </p>
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#18181B]/10 text-[#18181B]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#3A3A42] leading-relaxed">
                                        {{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#3A3A42]/70">Jadilah yang pertama memberikan doa restu.
                                </p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#C9A23F]/40 bg-white/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#1A1A1E]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#18181B]/10 text-[#18181B]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#3A3A42] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#8E6F24]/85" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#18181B]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#18181B] hover:bg-[#18181B] hover:text-[#F6E9BC] transition cursor-pointer disabled:opacity-50">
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
            <div data-section-doa-pengantin="pusaka"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#C9A23F] bg-[#F8F7F4]/95 px-6 py-10 text-center text-[#1A1A1E] shadow-xl space-y-4 kartu-3d">
                <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-55">
                <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-55">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#18181B]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-36 mx-auto opacity-80">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="text-xl sm:text-2xl leading-loose text-[#18181B]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs italic text-[#8E6F24]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs sm:text-sm text-[#3A3A42] leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="pusaka"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#C9A23F] bg-[#F8F7F4]/95 px-6 py-10 text-center text-[#1A1A1E] shadow-xl space-y-6 kartu-3d">
                <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-55">
                <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-55">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#18181B]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-80">
                </div>

                @if (!empty($turutWanita))
                    <div class="space-y-1.5">
                        <p data-gsap="kiri" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#8E6F24]">
                            Pihak Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#3A3A42]">
                            @foreach ($turutWanita as $baris)
                                <li data-gsap="teks"
                                    data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutPria))
                    <div class="space-y-1.5 {{ !empty($turutWanita) ? 'pt-4 border-t border-[#C9A23F]/45' : '' }}">
                        <p data-gsap="kanan" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#8E6F24]">
                            Pihak Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#3A3A42]">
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

{{-- Penutup: Kartu Pamit Jawa Pusaka (Editorial Bersih Tanpa Strip Bunga Bawah, selaras Jawa Kusuma) --}}
<section data-layout-penutup="pusaka"
    class="relative px-5 pt-20 pb-16 overflow-hidden text-[#F5F3EC]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: linear-gradient(180deg, rgba(17,17,19,0) 0%, rgba(17,17,19,0.22) 12%, rgba(17,17,19,0.6) 26%, rgba(17,17,19,0.9) 42%, #141416 58%, #0E0E10 100%);">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.14] pusaka-kawung-pola"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 18%, rgba(0,0,0,0.95) 52%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 18%, rgba(0,0,0,0.95) 52%, rgba(0,0,0,0.95) 100%);">
    </div>

    {{-- Aksen mawar monokrom lembut di sudut bawah kiri-kanan latar (selaras Jawa Kusuma) --}}
    <div aria-hidden="true" data-gsap="bunga-kiri" class="pointer-events-none absolute bottom-0 left-0 w-24 sm:w-28 z-10">
        <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full -scale-y-100 opacity-35">
    </div>
    <div aria-hidden="true" data-gsap="bunga-kanan" class="pointer-events-none absolute bottom-0 right-0 w-24 sm:w-28 z-10">
        <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full -scale-x-100 -scale-y-100 opacity-35">
    </div>

    <div class="relative z-20 max-w-[388px] mx-auto">
        <div aria-hidden="true" data-gsap-scrub="kartu-miring"
            class="pointer-events-none absolute -inset-x-1.5 top-3 -bottom-2 rounded-[2rem] border border-[#D4AF37]/38 bg-[#1E1E24]/55 -rotate-[1.1deg]">
        </div>

        <div
            class="relative rounded-[1.85rem] border-2 border-[#D4AF37]/85 bg-[#F8F7F4] text-[#1A1A1E] shadow-[0_28px_60px_-14px_rgba(0,0,0,0.88)] overflow-hidden">

            <div data-gsap="potret" class="relative w-full overflow-hidden bg-[#141416]">
                @if (!$tanpaFoto && !empty($urlFotoPenutup))
                    <div class="relative aspect-[4/3.1] w-full overflow-hidden">
                        <img src="{{ $urlFotoPenutup }}"
                            alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            data-gsap-scrub="foto" loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-[50%_22%]">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(17,17,19,0.10) 0%, rgba(17,17,19,0) 50%, rgba(17,17,19,0.48) 100%);">
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-t-[1.25rem] border border-[#F6E9BC]/40"></span>
                    </div>
                @else
                    <div class="relative py-12 px-6 text-center bg-gradient-to-b from-[#25252B] via-[#18181B] to-[#111113] text-[#F6E9BC] overflow-hidden">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.14] pusaka-kawung-pola"></div>
                        <img src="{{ $asetPusaka['gunungan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="relative z-10 w-12 mx-auto drop-shadow-[0_6px_14px_rgba(0,0,0,0.75)] animasi-ayun-3d">
                        <p class="relative z-10 mt-2.5 text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#D4AF37]">
                            Pawiwahan Agung
                        </p>
                    </div>
                @endif
            </div>

            <div data-gsap="mekar" class="relative z-30 -mt-7 flex justify-center">
                <div
                    class="relative flex items-center justify-center w-14 h-14 rounded-full bg-gradient-to-br from-[#2B2B31] via-[#18181B] to-[#0E0E10] border-2 border-[#D4AF37] shadow-[0_10px_24px_-6px_rgba(0,0,0,0.72)] ring-4 ring-[#F8F7F4]">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-1 rounded-full border border-dashed border-[#F6E9BC]/55"></span>
                    <span class="font-serif text-[13px] font-bold tracking-[0.06em] text-[#F6E9BC] leading-none">
                        {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>

            <div class="relative px-6 pt-4 pb-8 text-center overflow-hidden">
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b border-l border-[#C9A23F]/65 rounded-bl-sm"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b border-r border-[#C9A23F]/65 rounded-br-sm"></span>

                <div class="relative z-10 space-y-4">
                    <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9A23F]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#8E6F24]">
                            {{ $undangan->teksKustom('judul_penutup', 'Matur Nuwun') }}
                        </p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9A23F]"></span>
                    </div>

                    <p data-gsap="teks"
                        class="text-xs sm:text-[13px] text-[#3A3A42] leading-[1.78] max-w-[300px] mx-auto">
                        {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu yang Bapak/Ibu/Saudara/i berikan, kami ucapkan terima kasih. Semoga Allah SWT senantiasa melimpahkan rahmat dan berkah-Nya kepada kita semua.') }}
                    </p>

                    <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10 pt-1" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C9A23F]/70"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#8E6F24]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C9A23F]/70"></span>
                    </div>

                    <div class="space-y-1.5">
                        <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#8E6F24]">
                            {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                        </p>
                        <p data-gsap="mekar" data-gsap-delay="0.06"
                            class="font-kaligrafi text-[2.55rem] sm:text-[2.85rem] text-[#18181B] leading-[1.1]">
                            {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                        </p>
                        <div data-gsap="naik" data-gsap-delay="0.10" class="pt-1">
                            <span
                                class="inline-block rounded-full bg-[#18181B] border border-[#D4AF37]/70 px-4 py-1 text-[9.5px] font-semibold uppercase tracking-[0.24em] text-[#F6E9BC] shadow-sm">
                                {{ $hashtagPasangan }}
                            </span>
                        </div>
                    </div>

                    <div data-gsap="mekar" aria-hidden="true" class="pt-2 flex justify-center">
                        <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-44 sm:w-48 opacity-85">
                    </div>
                </div>
            </div>
        </div>

        {{-- Mahkota Gunungan Emas Penutup Tenang di Bawah Kartu --}}
        <div data-gsap="naik" data-gsap-delay="0.08" class="mt-8 flex items-center justify-center gap-4">
            <span aria-hidden="true" class="h-px w-14 bg-gradient-to-r from-transparent to-[#D4AF37]/55"></span>
            <img src="{{ $asetPusaka['gunungan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-9 opacity-90 drop-shadow-[0_4px_12px_rgba(0,0,0,0.85)]">
            <span aria-hidden="true" class="h-px w-14 bg-gradient-to-l from-transparent to-[#D4AF37]/55"></span>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D4AF37',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#0E0E10] via-[#161619] to-[#0A0A0C] shadow-[0_0_0_2px_#0E0E10] border-t border-[#D4AF37]/25',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#F5F3EC]/85',
    'kelasAksen' => 'text-[#D4AF37]',
    'kelasTombol' =>
        'bg-[#F5F3EC]/10 text-[#F6E9BC] border border-[#D4AF37]/45 hover:-translate-y-0.5 hover:bg-[#D4AF37] hover:text-[#141416]',
])
