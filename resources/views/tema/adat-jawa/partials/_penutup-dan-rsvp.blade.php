@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-5">
        <div
            class="relative overflow-hidden rounded-[22px] border-[3px] border-[#D7BB83] bg-[#FFFAF5]/94 px-6 py-9 text-center text-[#2B180F] shadow-2xl space-y-4 kartu-3d">
            <img src="{{ $asetJawa['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-60">
            <img src="{{ $asetJawa['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-60">
            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#8C6823]">Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] tracking-[0.01em] text-[#472A1C] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto pt-1 opacity-85">
            </div>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="jawa-tombol-emas inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'adat-jawa'])
                @endif
            </div>
        </div>
    </section>
@endif

    <section id="buku-tamu" class="relative bg-[#472A1C] shadow-[0_0_0_2px_#472A1C] text-[#FFFAF5] py-14 px-5 overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.05]"
            style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
        </div>
        <img src="{{ $asetJawa['wayangKiri'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-6 -left-2 w-20 sm:w-24 opacity-[0.18]"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
        <img src="{{ $asetJawa['wayangKanan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-6 -right-2 w-20 sm:w-24 opacity-[0.18]"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
        <div class="relative z-10 max-w-md mx-auto">
            <div class="text-center space-y-2">
                <img src="{{ $asetJawa['gunungan'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                    class="w-14 mx-auto">
                <h2 data-gsap="mekar"
                    class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                    {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs text-[#FFFAF5]/80 max-w-xs mx-auto leading-relaxed">
                    Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                    konfirmasi kehadiran.
                </p>
                <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#D7BB83]/55 pt-1"></div>
            </div>

            <div data-gsap="naik"
                class="mt-7 relative rounded-[22px] bg-[#FFFAF5]/95 p-5 sm:p-6 text-[#2B180F] shadow-2xl border border-[#D7BB83]/50 overflow-hidden kartu-3d">
                <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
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
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Nama
                                        Lengkap</label>
                                    <input type="text" x-model="namaTamu" required
                                        class="mt-1 w-full rounded-xl border border-[#472A1C]/20 bg-white px-4 py-2.5 text-sm"
                                        placeholder="Nama Anda">
                                </div>
                                <div class="grid gap-3"
                                    :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                    <div>
                                        <label
                                            class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Kehadiran</label>
                                        <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                            @change="statusKehadiran = $event.target.value"
                                            class="mt-1 w-full rounded-xl border border-[#472A1C]/20 bg-white px-3.5 py-2.5 text-sm">
                                            <option value="hadir">Hadir</option>
                                            <option value="ragu">Masih Ragu</option>
                                            <option value="tidak_hadir">Tidak Hadir</option>
                                        </select>
                                    </div>
                                    <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                        <label
                                            class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Jumlah</label>
                                        <input type="number" x-model.number="jumlahTamu" min="1"
                                            max="20" :required="statusKehadiran === 'hadir'"
                                            :disabled="statusKehadiran !== 'hadir'"
                                            class="mt-1 w-full rounded-xl border border-[#472A1C]/20 bg-white px-3.5 py-2.5 text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Ucapan
                                        &amp; Doa</label>
                                    <textarea x-model="ucapanDoa" rows="3" required
                                        class="mt-1 w-full rounded-xl border border-[#472A1C]/20 bg-white px-4 py-2.5 text-sm"
                                        placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                                </div>
                                <button type="submit"
                                    class="w-full rounded-xl bg-[#472A1C] px-6 py-3 text-sm font-semibold text-[#F3E5AB] hover:bg-[#382015] transition cursor-pointer">
                                    Kirim Konfirmasi &amp; Doa
                                </button>
                                <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                    class="text-xs text-rose-700 font-semibold text-center"></p>
                                <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                    class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center">
                                </p>
                            </form>

                            <div class="pt-5 border-t border-[#472A1C]/15 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="font-serif text-lg font-bold text-[#472A1C]">
                                        Doa &amp; Ucapan (<span
                                            x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                    </h3>
                                    <span class="text-[10px] uppercase tracking-wider text-[#8C6823]">Gulir untuk
                                        lainnya</span>
                                </div>
                                <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                    class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                    <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                        <div class="rounded-2xl p-4 border bg-white/85 space-y-1.5 transition"
                                            :class="ucapan.baru ? 'border-[#472A1C]/60 ring-1 ring-[#D7BB83]/60' :
                                                'border-[#D7BB83]/40'">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="font-semibold text-sm text-[#2B180F]"
                                                    x-text="ucapan.nama_tamu"></p>
                                                <span
                                                    class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                    :class="kelasStatus(ucapan.status_kehadiran, false,
                                                        'bg-[#472A1C]/10 text-[#472A1C]')"
                                                    x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed"
                                                x-text="ucapan.ucapan_doa"></p>
                                            <p class="text-[10px] text-[#8C6823]/80" x-text="ucapan.waktu"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        @else
                            @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                                <div
                                    class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#2B180F] space-y-3">
                                    <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                                    <p class="text-xs opacity-75 leading-relaxed">
                                        Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                        setelah undangan dibayar dan diaktifkan.
                                    </p>
                                    @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                        <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#472A1C] px-4 py-2 text-xs font-semibold text-[#F3E5AB] hover:bg-[#382015] transition">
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
                                            class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Nama
                                            Lengkap</label>
                                        <input type="text" name="nama_tamu"
                                            value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                            required placeholder="Masukkan nama Anda"
                                            class="mt-1.5 w-full rounded-xl border border-[#472A1C]/20 bg-white px-4 py-2.5 text-sm">
                                    </div>

                                    <div class="grid grid-cols-1 gap-3.5"
                                        :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                        <div>
                                            <label
                                                class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Konfirmasi
                                                Kehadiran</label>
                                            <select name="status_kehadiran" data-select2-variant="inherit"
                                                x-model="statusKehadiran"
                                                @change="statusKehadiran = $event.target.value"
                                                class="mt-1.5 w-full rounded-xl border border-[#472A1C]/20 bg-white px-3.5 py-2.5 text-sm">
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
                                                class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Jumlah
                                                Tamu</label>
                                            <input type="number" name="jumlah_tamu"
                                                value="{{ old('jumlah_tamu', 1) }}" min="1" max="20"
                                                :required="statusKehadiran === 'hadir'"
                                                :disabled="statusKehadiran !== 'hadir'"
                                                class="mt-1.5 w-full rounded-xl border border-[#472A1C]/20 bg-white px-3.5 py-2.5 text-sm">
                                        </div>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-semibold uppercase tracking-wider text-[#472A1C]/80">Ucapan
                                            &amp; Doa Restu</label>
                                        <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                            class="mt-1.5 w-full rounded-xl border border-[#472A1C]/20 bg-white px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                                    </div>

                                    <button type="submit"
                                        class="w-full rounded-xl bg-[#472A1C] px-6 py-3 text-sm font-semibold text-[#F3E5AB] hover:bg-[#382015] transition cursor-pointer">
                                        Kirim Konfirmasi &amp; Doa
                                    </button>
                                </form>
                            @endif

                            @php
                                $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                                $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                            @endphp
                            <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                                class="mt-7 pt-5 border-t border-[#472A1C]/15 space-y-3">
                                <h3 class="font-serif text-lg font-bold text-[#472A1C]">
                                    Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                                </h3>
                                <div data-lenis-prevent
                                    class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                    @forelse ($undangan->bukuTamu as $ucapan)
                                        <div
                                            class="rounded-2xl p-4 border border-[#D7BB83]/40 bg-white/80 space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="font-semibold text-sm text-[#2B180F]">
                                                    {{ $ucapan->nama_tamu }}
                                                </p>
                                                <span
                                                    class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#472A1C]/10 text-[#472A1C]">
                                                    {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                                </span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed">
                                                {{ $ucapan->ucapan_doa }}</p>
                                        </div>
                                    @empty
                                        <p class="text-xs text-[#472A1C]/65">Jadilah yang pertama memberikan doa restu.
                                        </p>
                                    @endforelse
                                    <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                        <div class="rounded-2xl p-4 border border-[#D7BB83]/40 bg-white/80 space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="font-semibold text-sm text-[#2B180F]" x-text="ucapan.nama_tamu"></p>
                                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                    :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#472A1C]/10 text-[#472A1C]')"
                                                    x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                            </div>
                                            <p class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                            <p class="text-[10px] text-[#8C6823]/80" x-text="ucapan.waktu"></p>
                                        </div>
                                    </template>
                                </div>
                                <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                                    <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                        class="inline-flex items-center justify-center rounded-full border border-[#472A1C]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#472A1C] hover:bg-[#472A1C] hover:text-[#F3E5AB] transition cursor-pointer disabled:opacity-50">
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
            <div data-section-doa-pengantin="keraton"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#D7BB83] bg-[#FFFAF5]/94 px-6 py-10 text-center text-[#2B180F] shadow-xl space-y-4 kartu-3d">
                <img src="{{ $asetJawa['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-55">
                <img src="{{ $asetJawa['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-55">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#2B180F]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-36 mx-auto opacity-80">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="text-xl sm:text-2xl leading-loose text-[#472A1C]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs italic text-[#8C6823]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="keraton"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#D7BB83] bg-[#FFFAF5]/94 px-6 py-10 text-center text-[#2B180F] shadow-xl space-y-6 kartu-3d">
                <img src="{{ $asetJawa['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-55">
                <img src="{{ $asetJawa['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-55">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#2B180F]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-80">
                </div>

                @if (!empty($turutWanita))
                    <div class="space-y-1.5">
                        <p data-gsap="kiri" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#8C6823]">
                            Pihak Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#472A1C]/90">
                            @foreach ($turutWanita as $baris)
                                <li data-gsap="teks"
                                    data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutPria))
                    <div class="space-y-1.5 {{ !empty($turutWanita) ? 'pt-4 border-t border-[#D7BB83]/45' : '' }}">
                        <p data-gsap="kanan" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#8C6823]">
                            Pihak Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#472A1C]/90">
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

<section data-layout-penutup="keraton"
    class="relative px-6 pt-20 pb-32 overflow-hidden text-[#FFFBF4]">
    {{-- Transisi latar lembut bertahap dari kabut gading menuju panggung sogan gelap bertekstur batik --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: linear-gradient(180deg, rgba(53,29,18,0) 0%, rgba(53,29,18,0.16) 12%, rgba(53,29,18,0.52) 26%, rgba(53,29,18,0.86) 42%, #351D12 58%, #2B180F 100%);">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.05]"
        style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 18%, rgba(0,0,0,0.95) 52%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 18%, rgba(0,0,0,0.95) 52%, rgba(0,0,0,0.95) 100%);">
    </div>

    {{-- Garis bingkai panggung tipis prada emas yang muncul halus dari gradasi atas --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-4 top-10 bottom-8 rounded-[2rem] border border-[#D7BB83]/40 z-10"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.55) 18%, #000 34%, #000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.55) 18%, #000 34%, #000 100%);">
    </div>
    <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-10 left-2 w-24 opacity-35 z-10">
    <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-10 right-2 w-24 -scale-x-100 opacity-35 z-10">

    <div class="relative z-20 max-w-sm mx-auto text-center">
        {{-- Potret Medali Oval Keraton yang Rapi & Lega (Tanpa Tertimpa Teks) --}}
        <div data-gsap="potret" class="relative mx-auto w-[212px] sm:w-[228px] aspect-[4/4.7] flex items-center justify-center">
            {{-- Pendar hangat emas di belakang medali --}}
            <div aria-hidden="true" class="pointer-events-none absolute -inset-4 rounded-[50%]"
                style="background: radial-gradient(ellipse at center, rgba(232,202,131,0.22) 0%, rgba(232,202,131,0) 70%);">
            </div>

            {{-- Lengkungan janur halus mengapit sisi kiri & kanan medali --}}
            <div data-gsap="bunga-kiri" data-gsap-delay="0.08"
                class="pointer-events-none absolute -bottom-3 -left-14 w-24 sm:w-28 z-0">
                <img src="{{ $asetJawa['janur'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-full opacity-75 drop-shadow-[0_8px_16px_rgba(18,9,4,0.45)] jawa-ayun-halus">
            </div>
            <div data-gsap="bunga-kanan" data-gsap-delay="0.08"
                class="pointer-events-none absolute -bottom-3 -right-14 w-24 sm:w-28 z-0">
                <span class="block w-full -scale-x-100 opacity-75">
                    <img src="{{ $asetJawa['janur'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-full drop-shadow-[0_8px_16px_rgba(18,9,4,0.45)] jawa-ayun-halus">
                </span>
            </div>

            {{-- Mahkota Gunungan Wayang bertengger manis di puncak oval --}}
            <div class="pointer-events-none absolute -top-6 inset-x-0 flex justify-center z-30">
                <div data-gsap="turun" data-gsap-delay="0.08">
                    <img src="{{ $asetJawa['gunungan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-10 sm:w-11 drop-shadow-[0_6px_14px_rgba(14,7,3,0.75)] animasi-ayun-3d">
                </div>
            </div>

            {{-- Cincin ganda prada emas di sekeliling oval --}}
            <span aria-hidden="true"
                class="pointer-events-none absolute -inset-2.5 rounded-[50%] border border-dashed border-[#E8CA83]/50 z-10"></span>
            <span aria-hidden="true"
                class="pointer-events-none absolute -inset-1 rounded-[50%] border border-[#E8CA83]/75 z-10"></span>

            @if (!$tanpaFoto && !empty($urlFotoPenutup))
                <div
                    class="relative z-20 w-full h-full rounded-[50%] overflow-hidden border-2 border-[#F3E5AB]/85 bg-[#2B180F] shadow-[0_22px_44px_-12px_rgba(10,5,2,0.8)]">
                    <img src="{{ $urlFotoPenutup }}"
                        alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        data-gsap-scrub="foto" loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top">
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-0 rounded-[50%] shadow-[inset_0_0_24px_rgba(24,12,6,0.35)]">
                    </div>
                </div>
            @else
                <div
                    class="relative z-20 w-full h-full rounded-[50%] border-2 border-[#E8CA83]/85 bg-gradient-to-b from-[#5A3523] via-[#3E2215] to-[#24120A] shadow-[0_22px_44px_-12px_rgba(10,5,2,0.8)] flex flex-col items-center justify-center gap-1.5 text-[#F3E5AB]">
                    <span class="text-[8.5px] font-semibold uppercase tracking-[0.32em] text-[#D7BB83]">Pawiwahan</span>
                    <span class="font-serif text-4xl font-bold tracking-wider">
                        {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Blok Ucapan Matur Nuwun dengan Ruang Bernapas Lega --}}
        <div class="mt-8 space-y-4 px-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E8CA83]/80"></span>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E8CA83]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#E8CA83]">
                    {{ $undangan->teksKustom('judul_penutup', 'Matur Nuwun') }}
                </p>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E8CA83]"></span>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E8CA83]/80"></span>
            </div>

            <p data-gsap="teks"
                class="text-xs sm:text-[13px] text-[#FFF8EC]/88 leading-relaxed max-w-[295px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu yang Bapak/Ibu/Saudara/i berikan, kami ucapkan terima kasih. Semoga Allah SWT senantiasa melimpahkan rahmat dan berkah-Nya kepada kita semua.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-12 pt-1" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E8CA83]/50"></span>
                <span class="w-1 h-1 rotate-45 bg-[#E8CA83]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E8CA83]/50"></span>
            </div>

            <div class="pt-0.5 space-y-1.5">
                <p data-gsap="naik" class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#E8CA83]/88">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[2.75rem] sm:text-5xl text-[#FFFBF4] leading-[1.12] drop-shadow-[0_3px_14px_rgba(14,7,3,0.75)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <p data-gsap="naik" data-gsap-delay="0.10"
                    class="inline-block rounded-full border border-[#E8CA83]/45 bg-[#1D0F08]/65 px-4 py-1 text-[10px] font-medium uppercase tracking-[0.24em] text-[#F3E5AB]">
                    {{ $hashtagPasangan }}
                </p>
            </div>
        </div>
    </div>

    {{-- Hamparan Bunga Sogan Menutup Bagian Bawah dengan Jarak Lega --}}
    <div data-gsap="bunga-mekar" data-gsap-delay="0.06" class="pointer-events-none absolute -bottom-2 inset-x-0 w-full z-[25]">
        <img src="{{ $asetJawa['bungaDepan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-full opacity-95 drop-shadow-[0_-8px_18px_rgba(18,9,4,0.5)] bunga-penutup-ayun">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D7BB83',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#472A1C] via-[#3A2116] to-[#2C180F] shadow-[0_0_0_2px_#472A1C] border-t border-[#D7BB83]/35',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#FFFAF5]/85',
    'kelasAksen' => 'text-[#E5C98E]',
    'kelasTombol' =>
        'bg-[#FFFAF5]/10 text-[#F3E5AB] border border-[#D7BB83]/45 hover:-translate-y-0.5 hover:bg-[#D7BB83] hover:text-[#2B180F]',
])
