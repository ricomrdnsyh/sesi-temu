@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Pelataran Air Mancur Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#9BB9D2]/80 bg-[#F6F9FB] px-6 py-9 text-center text-[#1E3752] shadow-[0_24px_48px_-20px_rgba(30,55,82,0.34)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-48">
            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-48">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#3A6799]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] tracking-[0.01em] text-[#1E3752] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetSapphire['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-32 mx-auto pt-0.5 opacity-90">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#3B5570] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="sapphire-tombol-royal sapphire-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#D6E4EF]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#D6E4EF] transition-transform duration-300"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'sapphire-floral'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Model Tema Adat (Panggung Royal Sapphire Gelap + Kartu Porselen Biru) --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#192E45] via-[#223C59] to-[#112133] shadow-[0_0_0_2px_#192E45] text-[#F6F9FB] py-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 sapphire-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-40">
    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-40">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetSapphire['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-32 mx-auto opacity-95 drop-shadow-xs">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#E4EEF5]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#EDE3CC]/75 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#F8FBFC]/97 p-5 sm:p-6 text-[#1E3752] shadow-2xl border border-[#9BB9D2]/68 overflow-hidden kartu-3d">
            <img src="{{ $asetSapphire['latar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-4 py-2.5 text-sm text-[#1E3752] focus:border-[#274666] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-3.5 py-2.5 text-sm text-[#1E3752] focus:border-[#274666] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-3.5 py-2.5 text-sm text-[#1E3752] focus:border-[#274666] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-4 py-2.5 text-sm text-[#1E3752] focus:border-[#274666] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#1E3752] px-6 py-3 text-sm font-semibold text-[#F6F9FB] hover:bg-[#132436] transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#9BB9D2]/45 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#1E3752]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#3A6799]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#274666]/60 ring-1 ring-[#9BB9D2]/75' : 'border-[#9BB9D2]/45'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#1E3752]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#1E3752]/10 text-[#1E3752]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#3B5570] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#3A6799]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#1E3752] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#1E3752] px-4 py-2 text-xs font-semibold text-[#F6F9FB] hover:bg-[#132436] transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-4 py-2.5 text-sm text-[#1E3752]">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-3.5 py-2.5 text-sm text-[#1E3752]">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-3.5 py-2.5 text-sm text-[#1E3752]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#1E3752]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#9BB9D2]/65 bg-white px-4 py-2.5 text-sm text-[#1E3752]">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#1E3752] px-6 py-3 text-sm font-semibold text-[#F6F9FB] hover:bg-[#132436] transition cursor-pointer">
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
                        class="mt-7 pt-5 border-t border-[#9BB9D2]/45 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#1E3752]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#9BB9D2]/45 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#1E3752]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#1E3752]/10 text-[#1E3752]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#3B5570] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#3B5570]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#9BB9D2]/45 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#1E3752]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#1E3752]/10 text-[#1E3752]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#3B5570] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#3A6799]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#1E3752]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#1E3752] hover:bg-[#1E3752] hover:text-white transition cursor-pointer disabled:opacity-50">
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
    {{-- Doa Pengantin & Turut Mengundang: Tanpa Latar Solid (Latar Pelataran Hero Terlihat Jelas di Belakang Kartu) --}}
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
            <div data-section-doa-pengantin="sapphire"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#9BB9D2]/80 bg-gradient-to-b from-[#FFFFFF] via-[#F6F9FB] to-[#E7EFF5] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(30,55,82,0.34)] kartu-3d space-y-3.5 overflow-hidden">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-34">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-34">

                <div data-gsap="turun" class="relative z-10">
                    <img src="{{ $asetSapphire['garland'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-95 animasi-melayang">
                </div>
                <p data-gsap="mekar"
                    class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#3A6799]">
                    Doa Restu
                </p>
                <h2 data-gsap="naik"
                    class="relative z-10 sapphire-serif text-[2rem] sm:text-[2.25rem] font-semibold text-[#1E3752] leading-tight">
                    {{ $doaPengantin['judul'] }}
                </h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05"
                        class="relative z-10 text-xl leading-loose text-[#1E3752]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 sapphire-serif italic text-base sm:text-[17px] font-semibold text-[#274666] leading-relaxed">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9BB9D2]/70"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C9B282]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9BB9D2]/70"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.1"
                    class="relative z-10 text-xs text-[#3B5570] leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="sapphire"
                class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#E7EFF5] via-[#F6F9FB] to-[#FFFFFF] border-[1.5px] border-[#9BB9D2]/80 px-6 py-8 text-center text-[#1E3752] shadow-[0_24px_48px_-20px_rgba(30,55,82,0.34)] kartu-3d space-y-4 overflow-hidden">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 left-0 w-18 opacity-40">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 right-0 w-18 -scale-x-100 opacity-40">

                <div class="relative z-10 space-y-1">
                    <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" data-gsap="turun" class="w-34 mx-auto pb-0.5 drop-shadow-xs">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#3A6799]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik"
                        class="sapphire-serif text-[2rem] sm:text-[2.25rem] font-semibold text-[#1E3752] leading-tight">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div
                    class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri"
                            class="rounded-2xl bg-white/94 border border-[#9BB9D2]/45 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#1E3752] text-[10px] pb-1.5 border-b border-[#9BB9D2]/32">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#3B5570] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06"
                            class="rounded-2xl bg-white/94 border border-[#9BB9D2]/45 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#3A6799] text-[10px] pb-1.5 border-b border-[#9BB9D2]/32">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#3B5570] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Panggung Senja Royal Sapphire dengan Polaroid Kenangan Porselen, Mawar Watercolor 3D & Taman Mawar Bawah --}}
<section data-layout-penutup="sapphire"
    class="relative z-10 bg-gradient-to-b from-[#1B344F] via-[#14273D] to-[#0D1B2B] text-[#F6F9FB] px-5 pt-12 pb-36 sm:pb-40 overflow-hidden border-t border-[#DFCFA9]/45">
    {{-- Latar Gema Foto Halus + Pola Toile Perak + Pendar Cahaya Porselen --}}
    @if ($urlFotoPenutup)
        <img src="{{ $urlFotoPenutup }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.11] mix-blend-luminosity scale-105 blur-[2px]">
    @endif
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-65 sapphire-pola-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 78% 46% at 50% 28%, rgba(183,207,226,0.22) 0%, rgba(237,227,204,0.08) 46%, transparent 74%), linear-gradient(180deg, rgba(13,27,43,0.32) 0%, rgba(13,27,43,0.12) 48%, rgba(13,27,43,0.72) 100%);">
    </div>

    {{-- Ranting Mawar Biru di Sudut Luar Atas --}}
    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -left-2 w-24 opacity-42 z-10">
    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -right-2 w-24 -scale-x-100 opacity-42 z-10">

    <div class="relative z-20 max-w-md mx-auto text-center space-y-7">
        {{-- Tajuk Mahkota & Eyebrow Terima Kasih --}}
        <div class="space-y-2">
            <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-34 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(6,14,24,0.58)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#DFCFA9]/80"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#E6D6B0]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#DFCFA9]/80"></span>
            </div>
        </div>

        {{-- Polaroid Kenangan Porselen Gading Miring Halus + Pin Segel Monogram + Mawar Watercolor 3D --}}
        <div data-gsap="potret" class="relative mx-auto max-w-[292px] pt-3 pb-2">
            {{-- Segel Lilin Monogram Menggantung di Puncak Polaroid --}}
            <div aria-hidden="true"
                class="pointer-events-none absolute -top-2.5 left-1/2 -translate-x-1/2 z-30 flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#2B4E73] via-[#1B3552] to-[#102236] border-2 border-[#DFCFA9] ring-4 ring-[#172E47] shadow-[0_10px_22px_-4px_rgba(6,14,24,0.82)]">
                <span class="absolute inset-1 rounded-full border border-dashed border-[#DFCFA9]/45"></span>
                <span class="inline-flex items-baseline gap-0.5 font-serif text-[10px] font-bold text-[#F6F9FB] leading-none">
                    <span>{{ $undangan->inisialPria() }}</span>
                    <span class="font-kaligrafi text-xs font-normal text-[#EDE3CC]">&amp;</span>
                    <span>{{ $undangan->inisialWanita() }}</span>
                </span>
            </div>

            {{-- Mawar Biru Watercolor 3D Timbul di Sudut Kiri Atas & Kanan Bawah Polaroid --}}
            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-2 -left-5 w-24 z-30 drop-shadow-[0_10px_18px_rgba(6,14,24,0.55)]">
            <img src="{{ $asetSapphire['aksenMawar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -bottom-3 -right-4 w-18 z-30 drop-shadow-[0_10px_18px_rgba(6,14,24,0.58)] animasi-melayang">

            {{-- Bingkai Kartu Polaroid Porselen Gading --}}
            <div
                class="group relative -rotate-[1.6deg] hover:rotate-0 transition-transform duration-700 rounded-[1.35rem] bg-gradient-to-b from-[#FCFBF7] via-[#F7FAFC] to-[#EDF3F8] p-3 pb-5 border border-[#DFCFA9]/90 shadow-[0_32px_64px_-16px_rgba(4,10,18,0.88)] kartu-3d">
                <div class="relative overflow-hidden rounded-[0.95rem] aspect-[4/4.2] bg-[#132436]">
                    @if ($urlFotoPenutup)
                        <img src="{{ $urlFotoPenutup }}"
                            alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(16,33,52,0.08) 0%, transparent 45%, rgba(16,33,52,0.28) 100%);">
                        </div>
                    @else
                        <div
                            class="w-full h-full bg-gradient-to-b from-[#2A4C70] via-[#1B3552] to-[#112133] text-[#F6F9FB] flex flex-col items-center justify-center gap-1.5">
                            <span class="text-[9px] uppercase tracking-[0.3em] text-[#EDE3CC]">
                                {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                            </span>
                            <span class="font-serif text-4xl font-bold tracking-wider text-white">
                                {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    @endif
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-2 rounded-[0.65rem] border border-[#F5ECDA]/45"></span>
                </div>

                {{-- Catatan Tulis Tangan di Kaki Polaroid (Tengah Rapi Tanpa Bertabrakan dengan Mawar Sudut) --}}
                <div class="pt-3.5 px-2 text-center space-y-1 text-[#1E3752]">
                    <p class="font-kaligrafi text-[1.65rem] leading-none text-[#18304B]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                    <p class="text-[8px] font-bold uppercase tracking-[0.3em] text-[#8A7146]">
                        Forever &amp; Always
                    </p>
                </div>
            </div>
        </div>

        {{-- Tipografi Ucapan Penutup Langsung di Atas Panggung Beludru Royal Sapphire --}}
        <div class="relative z-20 space-y-4 px-2 pt-1">
            <div data-gsap="turun">
                <img src="{{ $asetSapphire['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-34 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(6,14,24,0.52)] animasi-melayang">
            </div>

            <p data-gsap="teks"
                class="sapphire-serif italic text-[14.5px] sm:text-[15.5px] text-[#E6EFF7]/92 leading-[1.88] max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami mengucapkan terima kasih yang setulus-tulusnya.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-12 pt-0.5" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#DFCFA9]/65"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#DFCFA9]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#DFCFA9]/65"></span>
            </div>

            <div class="space-y-2 pt-1">
                <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#D6E4EF]/80">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[3.15rem] sm:text-[3.5rem] text-white leading-[1.06] drop-shadow-[0_6px_18px_rgba(6,14,24,0.75)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <div data-gsap="naik" data-gsap-delay="0.10" class="pt-1">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-[#DFCFA9]/48 bg-white/[0.08] backdrop-blur-xs px-4 py-1 text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#F3EAD4]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCFA9]"></span>
                        <span>{{ $hashtagPasangan }}</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCFA9]"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Taman Mawar Biru & Gading Watercolor Mekar di Tepi Paling Bawah --}}
    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetSapphire['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-8px_20px_rgba(4,10,18,0.52)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D6E4EF',
    'kelasLatar' => 'bg-gradient-to-b from-[#1E3752] via-[#162A40] to-[#101F30] border-t border-[#9BB9D2]/42',
    'kelasTeks' => 'text-[#F6F9FB]/85',
    'kelasAksen' => 'text-[#EDE3CC]',
    'kelasTombol' =>
        'bg-white/12 text-[#F6F9FB] border border-[#D6E4EF]/45 hover:-translate-y-0.5 hover:bg-white hover:text-[#1E3752]',
])
