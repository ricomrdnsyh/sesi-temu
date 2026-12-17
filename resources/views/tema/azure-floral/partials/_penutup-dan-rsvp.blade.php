@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Kastil Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#BCB2DC]/80 bg-[#F8F6FB] px-6 py-9 text-center text-[#352F5C] shadow-[0_24px_48px_-20px_rgba(52,46,87,0.34)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-48">
            <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-48">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#7365A3]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] tracking-[0.01em] text-[#352F5C] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetAzure['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-32 mx-auto pt-0.5 opacity-90">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#564D78] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i merupakan anugerah terindah bagi kami. Namun apabila bermaksud menyampaikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="azure-tombol-sapphire azure-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#D8D1EC]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#D8D1EC] transition-transform duration-300"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'azure-floral'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Model Tema Adat (Panggung Twilight Sapphire Gelap + Kartu Porselen Embun) --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#322C56] via-[#423A70] to-[#231E3E] shadow-[0_0_0_2px_#322C56] text-[#F8F6FB] py-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 azure-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-40">
    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-40">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetAzure['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-32 mx-auto opacity-95 drop-shadow-xs">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#EAE4F6]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#E8B8CF]/75 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FAF9FD]/97 p-5 sm:p-6 text-[#352F5C] shadow-2xl border border-[#BCB2DC]/68 overflow-hidden kartu-3d">
            <img src="{{ $asetAzure['latar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-4 py-2.5 text-sm text-[#352F5C] focus:border-[#554B8A] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-3.5 py-2.5 text-sm text-[#352F5C] focus:border-[#554B8A] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-3.5 py-2.5 text-sm text-[#352F5C] focus:border-[#554B8A] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-4 py-2.5 text-sm text-[#352F5C] focus:border-[#554B8A] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#3C3568] px-6 py-3 text-sm font-semibold text-[#F8F6FB] hover:bg-[#2A244A] transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#BCB2DC]/45 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#352F5C]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#7365A3]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#554B8A]/60 ring-1 ring-[#BCB2DC]/75' : 'border-[#BCB2DC]/45'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#352F5C]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#3C3568]/10 text-[#3C3568]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#564D78] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#7365A3]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#352F5C] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#3C3568] px-4 py-2 text-xs font-semibold text-[#F8F6FB] hover:bg-[#2A244A] transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-4 py-2.5 text-sm text-[#352F5C]">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-3.5 py-2.5 text-sm text-[#352F5C]">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-3.5 py-2.5 text-sm text-[#352F5C]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#352F5C]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#BCB2DC]/65 bg-white px-4 py-2.5 text-sm text-[#352F5C]">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#3C3568] px-6 py-3 text-sm font-semibold text-[#F8F6FB] hover:bg-[#2A244A] transition cursor-pointer">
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
                        class="mt-7 pt-5 border-t border-[#BCB2DC]/45 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#352F5C]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#BCB2DC]/45 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#352F5C]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#3C3568]/10 text-[#3C3568]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#564D78] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#564D78]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#BCB2DC]/45 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#352F5C]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#3C3568]/10 text-[#3C3568]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#564D78] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#7365A3]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#3C3568]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#3C3568] hover:bg-[#3C3568] hover:text-white transition cursor-pointer disabled:opacity-50">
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
    {{-- Doa Pengantin & Turut Mengundang: Tanpa Latar Solid (Latar Kastil Hero Terlihat Jelas di Belakang Kartu) --}}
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
            <div data-section-doa-pengantin="azure"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#BCB2DC]/80 bg-gradient-to-b from-[#FFFFFF] via-[#F8F6FB] to-[#EFEAF7] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(52,46,87,0.34)] kartu-3d space-y-3.5 overflow-hidden">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-34">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-34">

                <div data-gsap="turun" class="relative z-10">
                    <img src="{{ $asetAzure['garland'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-95 animasi-melayang">
                </div>
                <p data-gsap="mekar"
                    class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#7365A3]">
                    Doa Restu
                </p>
                <h2 data-gsap="naik"
                    class="relative z-10 azure-serif text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#352F5C] leading-tight">
                    {{ $doaPengantin['judul'] }}
                </h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05"
                        class="relative z-10 text-xl leading-loose text-[#352F5C]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 azure-serif italic text-base sm:text-[17px] font-semibold text-[#534A87] leading-relaxed">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#BCB2DC]/70"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#B36188]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#BCB2DC]/70"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.1"
                    class="relative z-10 text-xs text-[#564D78] leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="azure"
                class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#EFEAF7] via-[#F8F6FB] to-[#FFFFFF] border-[1.5px] border-[#BCB2DC]/80 px-6 py-8 text-center text-[#352F5C] shadow-[0_24px_48px_-20px_rgba(52,46,87,0.34)] kartu-3d space-y-4 overflow-hidden">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 left-0 w-18 opacity-40">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 right-0 w-18 -scale-x-100 opacity-40">

                <div class="relative z-10 space-y-1">
                    <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" data-gsap="turun" class="w-34 mx-auto pb-0.5 drop-shadow-xs">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#7365A3]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik"
                        class="azure-serif text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#352F5C] leading-tight">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div
                    class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri"
                            class="rounded-2xl bg-white/94 border border-[#BCB2DC]/45 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#3C3568] text-[10px] pb-1.5 border-b border-[#BCB2DC]/32">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#564D78] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06"
                            class="rounded-2xl bg-white/94 border border-[#BCB2DC]/45 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#7365A3] text-[10px] pb-1.5 border-b border-[#BCB2DC]/32">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#564D78] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Vinyet Kastil Azure dengan Kubah Twilight Sapphire, Kartus Mutiara, Segel Monogram & Bunga Foreground --}}
<section data-layout-penutup="azure"
    class="relative z-10 bg-gradient-to-b from-[#F8F6FB] via-[#F2EEF9] to-[#E5DFF2] px-4 pt-10 pb-6 overflow-hidden border-t border-[#BCB2DC]/42">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-70 azure-kertas-embun"></div>
    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -left-2 w-22 opacity-50 z-0">
    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -right-2 w-22 -scale-x-100 opacity-50 z-0">

    <div class="relative z-10 max-w-md mx-auto text-center space-y-1.5 pb-6">
        <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            data-gsap="turun" class="w-34 mx-auto opacity-95 drop-shadow-xs">
        <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
            <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#BCB2DC]"></span>
            <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7365A3]">
                {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
            </p>
            <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#BCB2DC]"></span>
        </div>
    </div>

    <div
        class="relative z-10 max-w-md mx-auto rounded-t-[10.5rem] rounded-b-[2.2rem] bg-white border border-[#BCB2DC]/68 text-center shadow-[0_26px_54px_-20px_rgba(52,46,87,0.28)] kartu-3d overflow-hidden">
        <div
            class="relative bg-gradient-to-b from-[#2E2852] via-[#3F386C] to-[#564C8C] pt-7 pb-6 px-2 overflow-hidden">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 azure-pola-gelap"></div>
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-x-3 top-3 bottom-0 rounded-t-[9.6rem] border-t border-x border-[#D8D1EC]/45">
            </div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 68% 62% at 50% 48%, rgba(214,207,232,0.24) 0%, transparent 72%);">
            </div>

            @if ($urlFotoPenutup)
                <div data-gsap="potret"
                    class="relative z-10 mx-auto w-[322px] sm:w-[342px] -my-7 aspect-[720/960] flex items-center justify-center">
                    <div
                        class="absolute inset-x-[22.8%] top-[19.2%] bottom-[19.2%] rounded-[44%_44%_26%_26%/36%_36%_18%_18%] overflow-hidden bg-[#282247] shadow-[0_18px_36px_-10px_rgba(22,18,43,0.62)]">
                        <img src="{{ $urlFotoPenutup }}"
                            alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                    </div>
                    <img src="{{ $asetAzure['bingkaiSampul'] }}" alt="" aria-hidden="true"
                        loading="lazy" decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_12px_24px_rgba(22,18,43,0.42)]">
                </div>
            @else
                <div data-gsap="potret"
                    class="relative z-10 mx-auto w-[304px] sm:w-[324px] -my-7 aspect-[720/960] flex items-center justify-center">
                    <div
                        class="absolute inset-x-[22.8%] top-[19.2%] bottom-[19.2%] rounded-[44%_44%_26%_26%/36%_36%_18%_18%] overflow-hidden bg-gradient-to-b from-[#4A427C] via-[#36305E] to-[#231E3E] text-[#F8F6FB] flex flex-col items-center justify-center gap-1 shadow-md">
                        <span
                            class="text-[8.5px] uppercase tracking-[0.26em] text-[#D8D1EC]">{{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</span>
                        <span class="font-serif text-3xl font-bold tracking-wider text-white">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                    <img src="{{ $asetAzure['bingkaiSampul'] }}" alt="" aria-hidden="true"
                        loading="lazy" decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_12px_24px_rgba(22,18,43,0.42)]">
                </div>
            @endif

            <svg aria-hidden="true" viewBox="0 0 420 26" preserveAspectRatio="none"
                class="pointer-events-none absolute -bottom-0.5 inset-x-0 w-full h-5 sm:h-6 z-20">
                <path d="M 0,28 L 0,20 Q 210,-4 420,20 L 420,28 Z" fill="#FFFFFF" />
                <path d="M 0,20 Q 210,-4 420,20" fill="none" stroke="#D8D1EC" stroke-width="1.3" opacity="0.78" />
            </svg>
        </div>

        <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
            <span
                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#2E2852] via-[#4C437E] to-[#2E2852] border border-[#D8D1EC]/80 px-4 py-1 text-[10px] font-serif font-bold tracking-[0.18em] text-[#F8F6FB] shadow-[0_8px_18px_-6px_rgba(30,25,54,0.52)]">
                <span>{{ $undangan->inisialPria() }}</span>
                <span class="font-kaligrafi text-sm font-normal text-[#E8B8CF] leading-none">&amp;</span>
                <span>{{ $undangan->inisialWanita() }}</span>
            </span>
        </div>

        <div class="relative z-10 bg-white px-6 pt-4 pb-32 sm:pb-36 space-y-4">
            <div data-gsap="turun">
                <img src="{{ $asetAzure['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-32 mx-auto opacity-95 animasi-melayang">
            </div>
            <p data-gsap="teks" class="text-xs sm:text-sm text-[#564D78] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami menghaturkan terima kasih yang tulus dan mendalam.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10 pt-0.5" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#BCB2DC]/70"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#B36188]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#BCB2DC]/70"></span>
            </div>

            <div class="pt-1">
                <p data-gsap="naik" class="text-[10px] uppercase tracking-[0.28em] text-[#564D78]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="mt-1.5 font-kaligrafi text-5xl text-[#352F5C] leading-tight">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <p data-gsap="naik" data-gsap-delay="0.10"
                    class="mt-1 text-[11px] uppercase tracking-[0.22em] text-[#7365A3]">{{ $hashtagPasangan }}</p>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetAzure['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-6px_14px_rgba(52,46,87,0.22)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#D8D1EC',
    'kelasLatar' => 'bg-gradient-to-b from-[#3C3568] via-[#2E2852] to-[#1E1938] border-t border-[#BCB2DC]/42',
    'kelasTeks' => 'text-[#F8F6FB]/85',
    'kelasAksen' => 'text-[#EAE4F6]',
    'kelasTombol' =>
        'bg-white/12 text-[#F8F6FB] border border-[#D8D1EC]/45 hover:-translate-y-0.5 hover:bg-white hover:text-[#352F5C]',
])
