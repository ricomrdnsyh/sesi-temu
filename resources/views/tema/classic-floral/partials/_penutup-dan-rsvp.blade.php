@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C8B07E]/75 bg-[#FBF9F5] px-6 py-9 text-center text-[#28392D] shadow-[0_24px_48px_-20px_rgba(32,48,37,0.34)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-45">
            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-45">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#B36D82]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] tracking-[0.01em] text-[#28392D] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-32 mx-auto pt-0.5 opacity-90">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#4F6354] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Tanpa mengurangi rasa hormat, bagi Bapak/Ibu/Saudara/i yang ingin memberikan tanda kasih untuk kami, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="classic-tombol-botani classic-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#EFE5CE]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#EFE5CE] transition-transform duration-300"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'classic-floral'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Model Tema Adat (Panggung Hijau Sage Gelap + Kartu Porselen Bersih) --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#2B3E31] via-[#324738] to-[#26372C] shadow-[0_0_0_2px_#2B3E31] text-[#FBF9F5] py-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 classic-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-38">
    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-38">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetClassic['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-32 mx-auto opacity-95 drop-shadow-xs">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#E4EDE5]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#DFCCA4]/70 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FBF9F5]/97 p-5 sm:p-6 text-[#28392D] shadow-2xl border border-[#C8B07E]/65 overflow-hidden kartu-3d">
            <img src="{{ $asetClassic['latar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#28392D] focus:border-[#3E5544] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#28392D] focus:border-[#3E5544] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#28392D] focus:border-[#3E5544] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#28392D] focus:border-[#3E5544] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#2E4234] px-6 py-3 text-sm font-semibold text-[#FBF9F5] hover:bg-[#233428] transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#C8B07E]/40 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#28392D]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#B36D82]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#3E5544]/60 ring-1 ring-[#C8B07E]/70' : 'border-[#C8B07E]/42'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#28392D]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#2E4234]/10 text-[#2E4234]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#4F6354] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#B36D82]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#28392D] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#2E4234] px-4 py-2 text-xs font-semibold text-[#FBF9F5] hover:bg-[#233428] transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#28392D]">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#28392D]">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#28392D]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#28392D]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#28392D]">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#2E4234] px-6 py-3 text-sm font-semibold text-[#FBF9F5] hover:bg-[#233428] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#C8B07E]/40 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#28392D]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#C8B07E]/42 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#28392D]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#2E4234]/10 text-[#2E4234]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#4F6354] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#4F6354]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#C8B07E]/42 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#28392D]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#2E4234]/10 text-[#2E4234]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#4F6354] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#B36D82]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#2E4234]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#2E4234] hover:bg-[#2E4234] hover:text-white transition cursor-pointer disabled:opacity-50">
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
            {{-- Doa Pengantin: Lembar Doa Vellum Blush-Ivory Berhias Garland & Kupu-Kupu --}}
            <div data-section-doa-pengantin="klasik"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#C8B07E]/75 bg-gradient-to-b from-[#FBF9F5] via-[#FBF9F5] to-[#F7EFF4] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(32,48,37,0.34)] kartu-3d space-y-3.5 overflow-hidden">
                    <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-4 right-4 w-8 opacity-80 animasi-melayang">
                    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-32">
                    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-32">

                    <div data-gsap="turun" class="relative z-10">
                        <img src="{{ $asetClassic['garland'] }}" alt="" loading="lazy" decoding="async"
                            class="w-36 mx-auto opacity-95 animasi-melayang">
                    </div>
                    <p data-gsap="mekar" class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#B36D82]">
                        Doa Restu
                    </p>
                    <h2 data-gsap="naik" class="relative z-10 classic-serif-halus text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#28392D] leading-tight">
                        {{ $doaPengantin['judul'] }}
                    </h2>
                    @if ($doaPengantin['arab'] !== '')
                        <p data-gsap="mekar" data-gsap-delay="0.05" class="relative z-10 text-xl leading-loose text-[#28392D]"
                            style="font-family: 'Amiri', serif;" dir="rtl">
                            {{ $doaPengantin['arab'] }}
                        </p>
                    @endif
                    @if ($doaPengantin['latin'] !== '')
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="relative z-10 classic-serif-halus italic text-base sm:text-[17px] font-semibold text-[#3E5544] leading-relaxed">
                            &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                        </p>
                    @endif
                    <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C8B07E]/60"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#B36D82]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C8B07E]/60"></span>
                    </div>
                    <p data-gsap="teks" data-gsap-delay="0.1" class="relative z-10 text-xs text-[#54695A] leading-relaxed max-w-xs mx-auto">
                        {{ $doaPengantin['isi'] }}
                    </p>
                </div>
            @endif

            @if ($adaTurutMengundang)
                {{-- Turut Mengundang: Kartu Kehormatan Keluarga Pastel Eucalyptus-Sage --}}
                <div data-section-turut-mengundang="klasik"
                    class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#EFF4EE] via-[#F6F9F5] to-[#FBF9F5] border-[1.5px] border-[#C8B07E]/75 px-6 py-8 text-center text-[#28392D] shadow-[0_24px_48px_-20px_rgba(32,48,37,0.34)] kartu-3d space-y-4 overflow-hidden">
                    <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="pointer-events-none absolute -top-2 inset-x-0 w-full opacity-35">

                    <div class="relative z-10 space-y-1">
                        <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-26 mx-auto pb-0.5 drop-shadow-xs">
                        <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#B36D82]">
                            Keluarga Besar</p>
                        <h2 data-gsap="naik" class="classic-serif-halus text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#28392D] leading-tight">
                            {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                    </div>
                    <div class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                        @if (!empty($turutPria))
                            <div data-gsap="kiri"
                                class="rounded-2xl bg-white/90 border border-[#C8B07E]/35 p-4 space-y-1 shadow-2xs">
                                <p class="font-bold uppercase tracking-wider text-[#3E5544] text-[10px] pb-1.5 border-b border-[#C8B07E]/25">
                                    Pihak {{ $undangan->nama_panggilan_pria }}
                                </p>
                                @foreach ($turutPria as $baris)
                                    <p class="text-[#54695A] leading-relaxed">{{ $baris }}</p>
                                @endforeach
                            </div>
                        @endif
                        @if (!empty($turutWanita))
                            <div data-gsap="kanan" data-gsap-delay="0.06"
                                class="rounded-2xl bg-white/90 border border-[#C8B07E]/35 p-4 space-y-1 shadow-2xs">
                                <p class="font-bold uppercase tracking-wider text-[#965469] text-[10px] pb-1.5 border-b border-[#C8B07E]/25">
                                    Pihak {{ $undangan->nama_panggilan_wanita }}
                                </p>
                                @foreach ($turutWanita as $baris)
                                    <p class="text-[#54695A] leading-relaxed">{{ $baris }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
    </section>
@endif

{{-- Penutup: Vinyet Taman Konservatori dengan Kubah Sage Gelap, Segel Monogram & Bunga Foreground --}}
<section data-layout-penutup="klasik"
    class="relative z-10 bg-gradient-to-b from-[#FBF9F5] via-[#F6F1F5] to-[#EFECE5] px-4 pt-10 pb-6 overflow-hidden border-t border-[#C8B07E]/35">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-70 classic-kertas-halus"></div>
    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -left-2 w-22 opacity-48 z-0">
    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -right-2 w-22 -scale-x-100 opacity-48 z-0">

    {{-- Tajuk Mahkota Pembuka Penutup --}}
    <div class="relative z-10 max-w-md mx-auto text-center space-y-1.5 pb-6">
        <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            data-gsap="turun" class="w-30 mx-auto opacity-95 drop-shadow-xs">
        <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
            <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#C8B07E]"></span>
            <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#B36D82]">
                {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
            </p>
            <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#C8B07E]"></span>
        </div>
    </div>

    <div
        class="relative z-10 max-w-md mx-auto rounded-t-[10.5rem] rounded-b-[2.2rem] bg-white border border-[#C8B07E]/58 text-center shadow-[0_26px_54px_-20px_rgba(36,53,41,0.28)] kartu-3d overflow-hidden">
        {{-- Panggung Kubah Atas Hijau Sage Gelap Kontras agar Bingkai Bunga & Potret Menonjol --}}
        <div
            class="relative bg-gradient-to-b from-[#334739] via-[#415948] to-[#546F5C] pt-10 pb-8 px-6 overflow-hidden">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 classic-pola-gelap"></div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-x-3 top-3 bottom-0 rounded-t-[9.6rem] border-t border-x border-[#EDE0C2]/40">
            </div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 68% 62% at 50% 48%, rgba(255,249,238,0.26) 0%, transparent 72%);">
            </div>
            <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-35">
            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-20 right-6 w-9 opacity-90 z-20 animasi-melayang">
            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-28 left-5 w-7 opacity-80 -scale-x-100 z-20 animasi-melayang">

            @if ($urlFotoPenutup)
                <div data-gsap="potret"
                    class="relative z-10 mx-auto w-[232px] sm:w-[252px] aspect-[780/960] flex items-center justify-center">
                    <div
                        class="absolute inset-x-[12.5%] top-[8.5%] bottom-[11.5%] rounded-t-[10rem] rounded-b-[1.35rem] overflow-hidden bg-[#243629] shadow-[0_18px_36px_-10px_rgba(16,28,20,0.52)]">
                        <img src="{{ $urlFotoPenutup }}"
                            alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                    </div>
                    <img src="{{ $asetClassic['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                        loading="lazy" decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_12px_24px_rgba(14,24,17,0.34)]">
                </div>
            @else
                <div data-gsap="potret"
                    class="relative z-10 mx-auto w-[206px] sm:w-[222px] aspect-[780/960] flex items-center justify-center">
                    <div
                        class="absolute inset-x-[12.5%] top-[8.5%] bottom-[11.5%] rounded-t-[10rem] rounded-b-[1.35rem] overflow-hidden bg-gradient-to-b from-[#2B3E31] via-[#223227] to-[#19261D] text-[#FBF9F5] flex flex-col items-center justify-center gap-1 shadow-md">
                        <span
                            class="text-[9px] uppercase tracking-[0.28em] text-[#EFE5CE]">{{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</span>
                        <span class="font-serif text-4xl font-bold tracking-wider text-white">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                    <img src="{{ $asetClassic['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                        loading="lazy" decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_12px_24px_rgba(14,24,17,0.34)]">
                </div>
            @endif

            {{-- Lengkungan Halus Membuka Tubuh Kartu Putih --}}
            <svg aria-hidden="true" viewBox="0 0 420 26" preserveAspectRatio="none"
                class="pointer-events-none absolute -bottom-0.5 inset-x-0 w-full h-5 sm:h-6 z-20">
                <path d="M 0,28 L 0,20 Q 210,-4 420,20 L 420,28 Z" fill="#FFFFFF" />
                <path d="M 0,20 Q 210,-4 420,20" fill="none" stroke="#DFCCA4" stroke-width="1.3" opacity="0.72" />
            </svg>
        </div>

        {{-- Segel Monogram Mengapung di Pertemuan Kubah & Ucapan Penutup --}}
        <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
            <span
                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#3A5040] via-[#4C6653] to-[#3A5040] border border-[#EDE0C2]/80 px-4 py-1 text-[10px] font-serif font-bold tracking-[0.18em] text-[#FBF9F5] shadow-[0_8px_18px_-6px_rgba(32,48,37,0.45)]">
                <span>{{ $undangan->inisialPria() }}</span>
                <span class="font-kaligrafi text-sm font-normal text-[#E6BBC9] leading-none">&amp;</span>
                <span>{{ $undangan->inisialWanita() }}</span>
            </span>
        </div>

        <div class="relative z-10 bg-white px-6 pt-4 pb-32 sm:pb-36 space-y-4">
            <div data-gsap="turun">
                <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-32 mx-auto opacity-95 animasi-melayang">
            </div>
            <p data-gsap="teks" class="text-xs sm:text-sm text-[#54695A] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10 pt-0.5" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C8B07E]/60"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#B36D82]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C8B07E]/60"></span>
            </div>

            <div class="pt-1">
                <p data-gsap="naik" class="text-[10px] uppercase tracking-[0.28em] text-[#54695A]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="mt-1.5 font-kaligrafi text-5xl text-[#28392D] leading-tight">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <p data-gsap="naik" data-gsap-delay="0.10"
                    class="mt-1 text-[11px] uppercase tracking-[0.22em] text-[#B36D82]">{{ $hashtagPasangan }}</p>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetClassic['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-6px_14px_rgba(40,57,45,0.18)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#DFCCA4',
    'kelasLatar' => 'bg-gradient-to-b from-[#384D3D] via-[#2F4134] to-[#26362A] border-t border-[#C8B07E]/40',
    'kelasTeks' => 'text-[#FBF9F5]/85',
    'kelasAksen' => 'text-[#EFE5CE]',
    'kelasTombol' =>
        'bg-white/12 text-[#FBF9F5] border border-[#C8B07E]/45 hover:-translate-y-0.5 hover:bg-white hover:text-[#28392D]',
])
