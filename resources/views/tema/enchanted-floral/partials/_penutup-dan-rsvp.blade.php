@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C6B389]/75 bg-[#F5FAF7] px-6 py-9 text-center text-[#3F6050] shadow-[0_24px_48px_-20px_rgba(65,98,82,0.34)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-45">
            <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-45">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#C95A82]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] tracking-[0.01em] text-[#3F6050] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetEnchanted['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-32 mx-auto pt-0.5 opacity-90">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#5B7C6B] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="enchanted-tombol-jade enchanted-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#DFCCA4]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#DFCCA4] transition-transform duration-300"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'enchanted-floral'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Model Tema Adat (Panggung Peacock-Jade Gelap + Kartu Mutiara Bersih) --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#446555] via-[#537564] to-[#385848] shadow-[0_0_0_2px_#446555] text-[#F5FAF7] py-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 enchanted-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-38">
    <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-38">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetEnchanted['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-32 mx-auto opacity-95 drop-shadow-xs">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#DCECE6]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#F2A6C0]/70 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#F8FCFA]/97 p-5 sm:p-6 text-[#3F6050] shadow-2xl border border-[#C6B389]/65 overflow-hidden kartu-3d">
            <img src="{{ $asetEnchanted['latar'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async"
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
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Nama
                                    Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#C6B389]/55 bg-white px-4 py-2.5 text-sm text-[#3F6050] focus:border-[#6B8D7C] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3"
                                :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#C6B389]/55 bg-white px-3.5 py-2.5 text-sm text-[#3F6050] focus:border-[#6B8D7C] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#C6B389]/55 bg-white px-3.5 py-2.5 text-sm text-[#3F6050] focus:border-[#6B8D7C] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Ucapan
                                    &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#C6B389]/55 bg-white px-4 py-2.5 text-sm text-[#3F6050] focus:border-[#6B8D7C] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#3F6050] px-6 py-3 text-sm font-semibold text-[#F5FAF7] hover:bg-[#375747] transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center">
                            </p>
                        </form>

                        <div class="pt-5 border-t border-[#C6B389]/40 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#3F6050]">
                                    Doa &amp; Ucapan (<span
                                        x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#C95A82]">Gulir untuk
                                    lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#6B8D7C]/60 ring-1 ring-[#C6B389]/70' :
                                            'border-[#C6B389]/42'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#3F6050]" x-text="ucapan.nama_tamu">
                                            </p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false,
                                                    'bg-[#3F6050]/10 text-[#3F6050]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#5B7C6B] leading-relaxed"
                                            x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#C95A82]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div
                            class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#3F6050] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#3F6050] px-4 py-2 text-xs font-semibold text-[#F5FAF7] hover:bg-[#375747] transition">
                                    Bayar &amp; Aktifkan Undangan &rarr;
                                </a>
                            @endif
                        </div>
                    @else
                        <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }" action="{{ route('undangan.ucapan', $undangan->slug) }}"
                            method="POST" class="space-y-4 text-left">
                            @csrf
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Nama
                                    Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#C6B389]/55 bg-white px-4 py-2.5 text-sm text-[#3F6050]">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Konfirmasi
                                        Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#C6B389]/55 bg-white px-3.5 py-2.5 text-sm text-[#3F6050]">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir
                                        </option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Jumlah
                                        Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#C6B389]/55 bg-white px-3.5 py-2.5 text-sm text-[#3F6050]">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#3F6050]/80">Ucapan
                                    &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#C6B389]/55 bg-white px-4 py-2.5 text-sm text-[#3F6050]">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#3F6050] px-6 py-3 text-sm font-semibold text-[#F5FAF7] hover:bg-[#375747] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil =
                            (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})" class="mt-7 pt-5 border-t border-[#C6B389]/40 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#3F6050]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#C6B389]/42 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#3F6050]">{{ $ucapan->nama_tamu }}</p>
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#3F6050]/10 text-[#3F6050]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5B7C6B] leading-relaxed">
                                        {{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#5B7C6B]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#C6B389]/42 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#3F6050]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false,
                                                'bg-[#3F6050]/10 text-[#3F6050]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5B7C6B] leading-relaxed"
                                        x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#C95A82]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#3F6050]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#3F6050] hover:bg-[#3F6050] hover:text-white transition cursor-pointer disabled:opacity-50">
                                <span x-text="sedangMemuat ? 'Memuat...' : 'Muat Lebih Banyak'"></span>
                            </button>
                        </div>
                        <p x-show="galatMuat" x-cloak x-text="galatMuat"
                            class="text-[11px] text-rose-700 text-center"></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    {{-- Doa Pengantin & Turut Mengundang: Tanpa Latar Solid (Latar Hero Terlihat Jelas di Belakang Kartu) --}}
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
            {{-- Doa Pengantin: Lembar Doa Vellum Hibiscus-Pearl --}}
            <div data-section-doa-pengantin="enchanted"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#C6B389]/75 bg-gradient-to-b from-[#F5FAF7] via-[#F5FAF7] to-[#FDF2F6] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(65,98,82,0.34)] kartu-3d space-y-3.5 overflow-hidden">
                <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-32">
                <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-32">

                <div data-gsap="turun" class="relative z-10">
                    <img src="{{ $asetEnchanted['garland'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-95 animasi-melayang">
                </div>
                <p data-gsap="mekar"
                    class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#C95A82]">
                    Doa Restu
                </p>
                <h2 data-gsap="naik"
                    class="relative z-10 enchanted-serif text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#3F6050] leading-tight">
                    {{ $doaPengantin['judul'] }}
                </h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05"
                        class="relative z-10 text-xl leading-loose text-[#3F6050]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 enchanted-serif italic text-base sm:text-[17px] font-semibold text-[#608271] leading-relaxed">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C6B389]/60"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C95A82]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C6B389]/60"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.1"
                    class="relative z-10 text-xs text-[#5B7C6B] leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            {{-- Turut Mengundang: Kartu Keluarga Pastel Celadon-Mint --}}
            <div data-section-turut-mengundang="enchanted"
                class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#E3EFEA] via-[#EFF7F4] to-[#F5FAF7] border-[1.5px] border-[#C6B389]/75 px-6 py-8 text-center text-[#3F6050] shadow-[0_24px_48px_-20px_rgba(65,98,82,0.34)] kartu-3d space-y-4 overflow-hidden">
                <img src="{{ $asetEnchanted['kanopi'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute -top-2 inset-x-0 w-full opacity-40">

                <div class="relative z-10 space-y-1">
                    <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" data-gsap="turun" class="w-34 mx-auto pb-0.5 drop-shadow-xs">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#C95A82]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik"
                        class="enchanted-serif text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#3F6050] leading-tight">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div
                    class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri"
                            class="rounded-2xl bg-white/92 border border-[#C6B389]/35 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#608271] text-[10px] pb-1.5 border-b border-[#C6B389]/25">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#5B7C6B] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06"
                            class="rounded-2xl bg-white/92 border border-[#C6B389]/35 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#B84C74] text-[10px] pb-1.5 border-b border-[#C6B389]/25">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#5B7C6B] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Panggung Paviliun Kaca Misty Celadon + Cermin Oktagonal Mutiara-Emas & Pita Kaca Terima Kasih --}}
<section data-layout-penutup="enchanted"
    class="relative z-10 bg-gradient-to-b from-[#547665] via-[#466757] to-[#345243] text-[#F5FAF7] px-4 sm:px-5 pt-8 pb-28 sm:pb-32 overflow-hidden border-t border-[#DFCCA4]/55">
    {{-- Siluet Halus Paviliun Kaca Hero + Pola Filigree Celadon + Kanopi Daun Atas --}}
    <img src="{{ $asetEnchanted['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
        decoding="async"
        class="pointer-events-none absolute inset-0 z-0 w-full h-full object-cover object-center opacity-[0.18] mix-blend-luminosity scale-105">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-62 enchanted-pola-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 46% at 50% 28%, rgba(255,250,240,0.26) 0%, rgba(242,166,192,0.14) 48%, rgba(36,58,47,0.52) 100%);">
    </div>
    <img src="{{ $asetEnchanted['kanopi'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-40 z-10">
    <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -left-2 w-20 opacity-52 z-10">
    <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -right-2 w-20 -scale-x-100 opacity-52 z-10">

    <div class="relative z-20 max-w-md mx-auto text-center space-y-4">
        {{-- Tajuk Mahkota Pembuka Penutup --}}
        <div class="space-y-1">
            <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async" data-gsap="turun"
                class="w-28 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(36,58,47,0.52)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#DFCCA4]/85"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#F2E5C6]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#DFCCA4]/85"></span>
            </div>
        </div>

        {{-- Cermin Paviliun Oktagonal Mutiara-Emas Besar (Siluet Unik Enchanted Floral) --}}
        <div data-gsap="potret" class="relative mx-auto max-w-[292px] pb-2.5">
            {{-- Pendar Cahaya Mutiara di Balik Cermin --}}
            <div aria-hidden="true" class="pointer-events-none absolute -inset-4"
                style="background: radial-gradient(ellipse at center, rgba(255,250,240,0.34) 0%, rgba(242,166,192,0.16) 52%, transparent 74%);">
            </div>

            {{-- Ranting Hibiscus & Mawar Memeluk Sudut Miring Cermin --}}
            <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async"
                class="pointer-events-none absolute -top-3 -right-3 w-22 z-30 -scale-x-100 drop-shadow-[0_8px_16px_rgba(30,48,39,0.5)]">
            <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async"
                class="pointer-events-none absolute -bottom-1 -left-3 w-22 z-30 -scale-y-100 drop-shadow-[0_8px_16px_rgba(30,48,39,0.5)]">

            {{-- Lapisan Bingkai Luar Oktagonal Mutiara-Champagne --}}
            <div class="relative drop-shadow-[0_22px_38px_rgba(24,44,34,0.62)] kartu-3d">
                <div class="p-2 bg-gradient-to-b from-[#FFFFFF] via-[#F5FAF7] to-[#DFCCA4]"
                    style="clip-path: polygon(11% 0%, 89% 0%, 100% 10%, 100% 90%, 89% 100%, 11% 100%, 0% 90%, 0% 10%);">
                    <div class="p-[2px] bg-gradient-to-b from-[#DFCCA4] via-[#C6B389] to-[#DFCCA4]"
                        style="clip-path: polygon(10.5% 0%, 89.5% 0%, 100% 9.5%, 100% 90.5%, 89.5% 100%, 10.5% 100%, 0% 90.5%, 0% 9.5%);">
                        <div class="relative aspect-[4/3.85] w-full overflow-hidden bg-[#385748]"
                            style="clip-path: polygon(10.2% 0%, 89.8% 0%, 100% 9.2%, 100% 90.8%, 89.8% 100%, 10.2% 100%, 0% 90.8%, 0% 9.2%);">
                            @if ($urlFotoPenutup)
                                <img src="{{ $urlFotoPenutup }}"
                                    alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-[50%_18%]">
                            @else
                                <div
                                    class="w-full h-full bg-gradient-to-b from-[#668877] via-[#4D6F5E] to-[#345243] text-[#F5FAF7] flex flex-col items-center justify-center gap-1.5">
                                    <span class="text-[9px] uppercase tracking-[0.3em] text-[#DFCCA4]">
                                        {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                                    </span>
                                    <span class="font-serif text-4xl font-bold tracking-wider text-white">
                                        {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Segel Pita Monogram Hibiscus Pink Melayang di Tepi Bawah Cermin --}}
            <div class="absolute -bottom-1 inset-x-0 flex justify-center z-40">
                <span data-gsap="mekar"
                    class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#B84C74] via-[#CE628B] to-[#B84C74] border-2 border-[#FFFDF9] ring-1 ring-[#DFCCA4]/80 px-4.5 py-0.5 text-[10px] font-serif font-bold tracking-[0.22em] text-white shadow-[0_10px_22px_-6px_rgba(145,48,86,0.62)] whitespace-nowrap">
                    <span>{{ $undangan->inisialPria() }}</span>
                    <span class="font-kaligrafi text-sm font-normal text-[#FCE0EA] leading-none">&amp;</span>
                    <span>{{ $undangan->inisialWanita() }}</span>
                </span>
            </div>
        </div>

        {{-- Pita Kaca Ucapan Terima Kasih & Tipografi Terbuka di Atas Panggung Celadon --}}
        <div class="relative z-20 space-y-2.5 px-1">
            <div data-gsap="turun">
                <img src="{{ $asetEnchanted['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="w-26 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(30,48,39,0.48)] animasi-melayang">
            </div>

            <div data-gsap="teks"
                class="relative mx-auto max-w-[324px] rounded-2xl border border-[#DFCCA4]/55 bg-white/[0.11] backdrop-blur-sm px-4 py-2.5 shadow-[0_12px_26px_-14px_rgba(24,44,34,0.52)]">
                <span aria-hidden="true"
                    class="absolute top-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#DFCCA4]/85"></span>
                <span aria-hidden="true"
                    class="absolute top-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#DFCCA4]/85"></span>
                <span aria-hidden="true"
                    class="absolute bottom-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#F2A6C0]/85"></span>
                <span aria-hidden="true"
                    class="absolute bottom-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#F2A6C0]/85"></span>
                <p class="enchanted-serif italic text-[13.5px] sm:text-[14px] text-[#F6FBF8] leading-[1.6]">
                    {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami menghaturkan terima kasih yang sebesar-besarnya.') }}
                </p>
            </div>

            <div class="space-y-1 pt-0.5">
                <p data-gsap="naik" class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#F4B4CA]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.85rem] text-white leading-[1.08] drop-shadow-[0_6px_18px_rgba(24,44,34,0.68)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <div data-gsap="naik" data-gsap-delay="0.10" class="pt-0.5">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-[#DFCCA4]/60 bg-white/[0.12] backdrop-blur-xs px-3.5 py-0.5 text-[9.5px] font-semibold uppercase tracking-[0.2em] text-[#F6FBF8]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F2A6C0]"></span>
                        <span>{{ $hashtagPasangan }}</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F2A6C0]"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetEnchanted['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-10px_22px_rgba(24,44,34,0.52)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#DFCCA4',
    'kelasLatar' => 'bg-gradient-to-b from-[#567867] via-[#446555] to-[#314F40] border-t border-[#C6B389]/40',
    'kelasTeks' => 'text-[#F5FAF7]/85',
    'kelasAksen' => 'text-[#F2E5C6]',
    'kelasTombol' =>
        'bg-white/12 text-[#F5FAF7] border border-[#DFCCA4]/45 hover:-translate-y-0.5 hover:bg-white hover:text-[#3F6050]',
])
