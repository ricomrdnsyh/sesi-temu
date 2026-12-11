@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-5">
        <div
            class="relative overflow-hidden rounded-[22px] border-[3px] border-[#8DA2BC] bg-[#FAFDFE]/96 px-6 py-9 text-center text-[#1D2F47] shadow-2xl space-y-4 kartu-3d">
            <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-55">
            <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-55">
            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#B36B78]">Tanda Kasih</p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] tracking-[0.01em] text-[#1D2F47] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto pt-1 opacity-85">
            </div>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#31455E] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="nila-tombol-utama inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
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
                class="relative z-10 pt-4 space-y-4 text-left panggung-3d">
                @foreach ($undangan->daftarAmplop as $amplop)
                    @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                @endforeach

                @if ($alamatKado !== '')
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'jawa-nila'])
                @endif
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu"
    class="relative bg-[#1D2F47] shadow-[0_0_0_2px_#1D2F47] text-[#F6F9FC] py-14 px-5 overflow-hidden">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.12] nila-kawung-pola"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-40">
    <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-40">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetNila['gunungan'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-13 mx-auto">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#DCE7F2]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#D9A7AE]/65 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FAFDFE]/96 p-5 sm:p-6 text-[#1D2F47] shadow-2xl border border-[#8DA2BC]/65 overflow-hidden kartu-3d">
            <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.07]">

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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#1D2F47] px-6 py-3 text-sm font-semibold text-[#F6F9FC] hover:bg-[#152438] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat" class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#8DA2BC]/35 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#1D2F47]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#B36B78]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/92 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#1D2F47]/60 ring-1 ring-[#D9A7AE]/70' : 'border-[#8DA2BC]/45'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#1D2F47]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#1D2F47]/10 text-[#1D2F47]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#31455E] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#B36B78]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#1D2F47] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#1D2F47] px-4 py-2 text-xs font-semibold text-[#F6F9FC] hover:bg-[#152438] transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-4 py-2.5 text-sm">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5" :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1D2F47]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#8DA2BC]/55 bg-white px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#1D2F47] px-6 py-3 text-sm font-semibold text-[#F6F9FC] hover:bg-[#152438] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#8DA2BC]/35 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#1D2F47]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#8DA2BC]/45 bg-white/90 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#1D2F47]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#1D2F47]/10 text-[#1D2F47]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#31455E] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#31455E]/70">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#8DA2BC]/45 bg-white/90 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#1D2F47]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#1D2F47]/10 text-[#1D2F47]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#31455E] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#B36B78]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#1D2F47]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#1D2F47] hover:bg-[#1D2F47] hover:text-white transition cursor-pointer disabled:opacity-50">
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
            <div data-section-doa-pengantin="nila"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#8DA2BC] bg-[#FAFDFE]/96 px-6 py-10 text-center text-[#1D2F47] shadow-xl space-y-4 kartu-3d">
                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-50">
                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-50">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#1D2F47]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-36 mx-auto opacity-80">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="text-xl sm:text-2xl leading-loose text-[#1D2F47]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs italic text-[#B36B78]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10" class="text-xs sm:text-sm text-[#31455E] leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="nila"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#8DA2BC] bg-[#FAFDFE]/96 px-6 py-10 text-center text-[#1D2F47] shadow-xl space-y-6 kartu-3d">
                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-50">
                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-50">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#1D2F47]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-80">
                </div>

                @if (!empty($turutWanita))
                    <div class="space-y-1.5">
                        <p data-gsap="kiri" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#B36B78]">Pihak Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#31455E]">
                            @foreach ($turutWanita as $baris)
                                <li data-gsap="teks" data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutPria))
                    <div class="space-y-1.5 {{ !empty($turutWanita) ? 'pt-4 border-t border-[#8DA2BC]/45' : '' }}">
                        <p data-gsap="kanan" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#B36B78]">Pihak Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#31455E]">
                            @foreach ($turutPria as $baris)
                                <li data-gsap="teks" data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Panggung Kameo Beludru Nila & Cahaya Purnama Blush (Tanpa Kartu Putih & Tanpa Teks Menimpa Foto) --}}
<section data-layout-penutup="nila" class="relative text-[#F6F9FC]">
    {{-- Transisi Kubah Lengkung Mulus: Transparan di Atas (Menyatu dengan Latar Seksi Sebelumnya) & #1D314B di Bawah --}}
    <div aria-hidden="true" class="pointer-events-none relative z-20 w-full leading-none -mb-px">
        <svg viewBox="0 0 480 34" preserveAspectRatio="none" class="block w-full h-7 sm:h-8">
            <path d="M0 34 L0 26 Q120 26 180 14 Q240 2 300 14 Q360 26 480 26 L480 34 Z" fill="#1D314B" />
            <path d="M0 26 Q120 26 180 14 Q240 2 300 14 Q360 26 480 26" fill="none" stroke="#D9A7AE"
                stroke-width="1.5" />
            <path d="M0 22 Q120 22 180 10 Q240 -2 300 10 Q360 22 480 22" fill="none" stroke="#8DA2BC"
                stroke-width="0.75" opacity="0.65" />
        </svg>
    </div>

    <div class="relative pt-7 pb-14 px-5 overflow-hidden bg-gradient-to-b from-[#1D314B] via-[#17283E] to-[#132133]">
        {{-- Latar Batik Kawung, Tekstur Gebyok Samar (Memudar Halus dari Kubah Atas) & Pendar Purnama Blush --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0 opacity-[0.14] nila-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 2%, rgba(0,0,0,0.95) 22%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 2%, rgba(0,0,0,0.95) 22%, rgba(0,0,0,0.95) 84%, transparent 100%);">
        </div>
        <img src="{{ $asetNila['gebyokNila'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 z-0 w-full h-full object-cover object-top opacity-[0.09]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 20%, rgba(0,0,0,0.9) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 20%, rgba(0,0,0,0.9) 86%, transparent 100%);">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-6 h-96 z-0"
            style="background: radial-gradient(circle at 50% 45%, rgba(217,167,174,0.26) 0%, rgba(141,162,188,0.12) 42%, transparent 72%);">
        </div>

        {{-- Sudut Ukiran Perak Halus Menyatu di Bawah Bahu Kubah --}}
        <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 left-2.5 z-10 w-12 opacity-40">
        <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 right-2.5 z-10 w-12 -scale-x-100 opacity-40">

        <div class="relative z-20 mx-auto max-w-[396px] pt-2 text-center space-y-6">
        {{-- Tajuk Pembuka Penutup --}}
        <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#E4BFC5]"></span>
            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#E4BFC5]">
                {{ $undangan->teksKustom('judul_penutup', 'Matur Nuwun') }}
            </p>
            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#E4BFC5]"></span>
        </div>

        {{-- Potret Kameo Oval Bercahaya (Lebih Lega & Gagah) dengan Karangan Anggrek Berayun --}}
        @if (!$tanpaFoto && !empty($urlFotoPenutup))
            <div class="relative mx-auto w-[278px] sm:w-[298px] pt-1 pb-5">
                <div data-gsap="potret" class="relative w-full">
                    {{-- Cincin Halo Ganda Perak & Blush --}}
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -inset-x-3 -top-3 -bottom-3 rounded-full border border-dashed border-[#E4BFC5]/55"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -inset-x-1.5 -top-1.5 -bottom-1.5 rounded-full border border-[#B8C7D9]/45"></span>

                    <div
                        class="relative aspect-[4/4.65] w-full overflow-hidden rounded-full border-[3px] border-[#DCE7F2]/90 bg-[#132133] shadow-[0_26px_56px_-14px_rgba(4,10,20,0.88)]">
                        <img src="{{ $urlFotoPenutup }}"
                            alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            data-gsap-scrub="foto" loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-[50%_20%] scale-[1.08]">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(19,33,51,0.06) 0%, rgba(19,33,51,0) 62%, rgba(19,33,51,0.34) 100%);">
                        </div>
                    </div>
                </div>

                {{-- Karangan Anggrek Blush-Nila Mekar Halus Memeluk Lengkungan Bawah Kameo --}}
                <div data-gsap="bunga-mekar" data-gsap-delay="0.12" aria-hidden="true"
                    class="pointer-events-none absolute -bottom-4 -inset-x-6 z-20 w-[calc(100%+48px)] max-w-none origin-bottom">
                    <img src="{{ $asetNila['anggrekBawah'] }}" alt="" loading="lazy" decoding="async"
                        class="block w-full nila-anggrek-ayun drop-shadow-[0_10px_18px_rgba(5,12,24,0.65)]">
                </div>
            </div>
        @else
            <div data-gsap="mekar" class="py-3 flex justify-center">
                <img src="{{ $asetNila['gunungan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-14 opacity-95 drop-shadow-[0_8px_18px_rgba(5,12,24,0.75)] animasi-ayun-3d">
            </div>
        @endif

        {{-- Tipografi Ucapan & Tanda Tangan Langsung di Atas Beludru Nila Gelap (Kontras Tajam, Tanpa Kartu Putih) --}}
        <div class="relative pt-2 space-y-5">
            <p data-gsap="teks"
                class="text-xs sm:text-[13.5px] text-[#E6EFF7]/92 leading-[1.85] max-w-[318px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu yang Bapak/Ibu/Saudara/i berikan, kami ucapkan terima kasih. Semoga Allah SWT senantiasa melimpahkan rahmat dan berkah-Nya kepada kita semua.') }}
            </p>

            <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-44 sm:w-48 opacity-90 drop-shadow-[0_4px_12px_rgba(6,13,24,0.7)]">
            </div>

            <div class="space-y-1.5">
                <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E4BFC5]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[3.1rem] sm:text-[3.45rem] text-white leading-[1.06] drop-shadow-[0_6px_22px_rgba(5,12,24,0.85)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
            </div>

            {{-- Medali Monogram & Hashtag Porselen-Blush --}}
            <div data-gsap="naik" data-gsap-delay="0.1" class="pt-1 flex items-center justify-center gap-3">
                <span
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E4BFC5]/80 bg-white/10 backdrop-blur-xs font-serif text-[11px] font-bold text-white shadow-md">
                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                </span>
                <span aria-hidden="true" class="h-4 w-px bg-[#B8C7D9]/40"></span>
                <span class="text-[10px] font-semibold uppercase tracking-[0.26em] text-[#E4BFC5]">
                    {{ $hashtagPasangan }}
                </span>
            </div>
        </div>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D9A7AE',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#152438] via-[#1B2D44] to-[#111D2D] shadow-[0_0_0_2px_#152438] border-t border-[#8DA2BC]/30',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#DCE7F2]/85',
    'kelasAksen' => 'text-[#E4BFC5]',
    'kelasTombol' =>
        'bg-[#F6F9FC]/10 text-[#F6F9FC] border border-[#D9A7AE]/50 hover:-translate-y-0.5 hover:bg-[#D9A7AE] hover:text-[#1D2F47]',
])
