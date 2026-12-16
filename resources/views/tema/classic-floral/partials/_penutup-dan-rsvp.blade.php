@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C8B07E]/75 bg-[#FBF9F5] px-6 py-9 text-center text-[#435529] shadow-[0_24px_48px_-20px_rgba(70,89,44,0.34)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-45">
            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-45">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#B36D82]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] tracking-[0.01em] text-[#435529] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-32 mx-auto pt-0.5 opacity-90">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#627646] leading-relaxed max-w-xs mx-auto">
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
    class="relative bg-gradient-to-b from-[#46582B] via-[#4E6231] to-[#415328] shadow-[0_0_0_2px_#46582B] text-[#FBF9F5] py-14 px-5 overflow-hidden">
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
            class="mt-7 relative rounded-[22px] bg-[#FBF9F5]/97 p-5 sm:p-6 text-[#435529] shadow-2xl border border-[#C8B07E]/65 overflow-hidden kartu-3d">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#435529] focus:border-[#5D723E] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#435529] focus:border-[#5D723E] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#435529] focus:border-[#5D723E] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#435529] focus:border-[#5D723E] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#495C2D] px-6 py-3 text-sm font-semibold text-[#FBF9F5] hover:bg-[#3D4E25] transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#C8B07E]/40 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#435529]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#B36D82]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#5D723E]/60 ring-1 ring-[#C8B07E]/70' : 'border-[#C8B07E]/42'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#435529]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#495C2D]/10 text-[#495C2D]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#627646] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#B36D82]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#435529] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#495C2D] px-4 py-2 text-xs font-semibold text-[#FBF9F5] hover:bg-[#3D4E25] transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#435529]">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5"
                                :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#435529]">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-3.5 py-2.5 text-sm text-[#435529]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#435529]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#C8B07E]/55 bg-white px-4 py-2.5 text-sm text-[#435529]">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-[#495C2D] px-6 py-3 text-sm font-semibold text-[#FBF9F5] hover:bg-[#3D4E25] transition cursor-pointer">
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
                        <h3 class="font-serif text-lg font-bold text-[#435529]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#C8B07E]/42 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#435529]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#495C2D]/10 text-[#495C2D]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#627646] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#627646]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#C8B07E]/42 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#435529]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#495C2D]/10 text-[#495C2D]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#627646] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#B36D82]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#495C2D]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#495C2D] hover:bg-[#495C2D] hover:text-white transition cursor-pointer disabled:opacity-50">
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
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#C8B07E]/75 bg-gradient-to-b from-[#FBF9F5] via-[#FBF9F5] to-[#F7EFF4] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(70,89,44,0.34)] kartu-3d space-y-3.5 overflow-hidden">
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
                    <h2 data-gsap="naik" class="relative z-10 classic-serif-halus text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#435529] leading-tight">
                        {{ $doaPengantin['judul'] }}
                    </h2>
                    @if ($doaPengantin['arab'] !== '')
                        <p data-gsap="mekar" data-gsap-delay="0.05" class="relative z-10 text-xl leading-loose text-[#435529]"
                            style="font-family: 'Amiri', serif;" dir="rtl">
                            {{ $doaPengantin['arab'] }}
                        </p>
                    @endif
                    @if ($doaPengantin['latin'] !== '')
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="relative z-10 classic-serif-halus italic text-base sm:text-[17px] font-semibold text-[#5D723E] leading-relaxed">
                            &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                        </p>
                    @endif
                    <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C8B07E]/60"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#B36D82]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C8B07E]/60"></span>
                    </div>
                    <p data-gsap="teks" data-gsap-delay="0.1" class="relative z-10 text-xs text-[#6F8450] leading-relaxed max-w-xs mx-auto">
                        {{ $doaPengantin['isi'] }}
                    </p>
                </div>
            @endif

            @if ($adaTurutMengundang)
                {{-- Turut Mengundang: Kartu Kehormatan Keluarga Pastel Eucalyptus-Sage --}}
                <div data-section-turut-mengundang="klasik"
                    class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#EFF4EE] via-[#F6F9F5] to-[#FBF9F5] border-[1.5px] border-[#C8B07E]/75 px-6 py-8 text-center text-[#435529] shadow-[0_24px_48px_-20px_rgba(70,89,44,0.34)] kartu-3d space-y-4 overflow-hidden">
                    <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="pointer-events-none absolute -top-2 inset-x-0 w-full opacity-35">

                    <div class="relative z-10 space-y-1">
                        <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-26 mx-auto pb-0.5 drop-shadow-xs">
                        <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#B36D82]">
                            Keluarga Besar</p>
                        <h2 data-gsap="naik" class="classic-serif-halus text-[2.1rem] sm:text-[2.35rem] font-semibold text-[#435529] leading-tight">
                            {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                    </div>
                    <div class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                        @if (!empty($turutPria))
                            <div data-gsap="kiri"
                                class="rounded-2xl bg-white/90 border border-[#C8B07E]/35 p-4 space-y-1 shadow-2xs">
                                <p class="font-bold uppercase tracking-wider text-[#5D723E] text-[10px] pb-1.5 border-b border-[#C8B07E]/25">
                                    Pihak {{ $undangan->nama_panggilan_pria }}
                                </p>
                                @foreach ($turutPria as $baris)
                                    <p class="text-[#6F8450] leading-relaxed">{{ $baris }}</p>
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
                                    <p class="text-[#6F8450] leading-relaxed">{{ $baris }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
    </section>
@endif

{{-- Penutup: Panggung Taman Zaitun Matahari + Potret Panorama Berbingkai Gading & Plakat Surat Terima Kasih --}}
<section data-layout-penutup="klasik"
    class="relative z-10 bg-gradient-to-b from-[#556937] via-[#4A5D2E] to-[#3B4C24] text-[#FBF9F5] px-4 sm:px-5 pt-12 pb-36 sm:pb-40 overflow-hidden border-t border-[#DFCCA4]/55">
    {{-- Siluet Halus Taman Marmer Hero + Pola Damask Zaitun + Untaian Wisteria --}}
    <img src="{{ $asetClassic['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute inset-0 z-0 w-full h-full object-cover object-center opacity-[0.16] mix-blend-luminosity scale-105">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-60 classic-pola-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 48% at 50% 28%, rgba(255,249,235,0.22) 0%, rgba(230,187,201,0.10) 48%, rgba(44,57,26,0.52) 100%);">
    </div>
    <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-35 z-10">
    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -left-2 w-22 opacity-52 z-10">
    <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -right-2 w-22 -scale-x-100 opacity-52 z-10">

    <div class="relative z-20 max-w-md mx-auto text-center">
        {{-- Tajuk Mahkota Pembuka Penutup --}}
        <div class="space-y-2 pb-6">
            <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-32 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(40,52,22,0.48)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#EFE0C1]/85"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#F2E5C6]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#EFE0C1]/85"></span>
            </div>
        </div>

        {{-- Potret Panorama Lanskap Berbingkai Gading-Emas + Kupu-Kupu Pastel --}}
        <div data-gsap="potret" class="relative z-10 mx-auto max-w-[344px]">
            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-4 -right-2 w-10 opacity-95 z-30 drop-shadow animasi-melayang">
            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-6 -left-3 w-8 opacity-85 -scale-x-100 z-30 drop-shadow animasi-melayang">

            <div
                class="relative rounded-[1.75rem] p-2 bg-gradient-to-b from-[#FFFDF9] via-[#FAF6EC] to-[#E8DEC7] border border-[#DFCCA4]/90 shadow-[0_26px_52px_-16px_rgba(36,47,20,0.62)] kartu-3d">
                <div class="relative overflow-hidden rounded-[1.28rem] aspect-[16/11] bg-[#415328]">
                    @if ($urlFotoPenutup)
                        <img src="{{ $urlFotoPenutup }}"
                            alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-[50%_24%]">
                    @else
                        <div
                            class="w-full h-full bg-gradient-to-b from-[#6B804C] via-[#536735] to-[#3E4F26] text-[#FBF9F5] flex flex-col items-center justify-center gap-1.5">
                            <span class="text-[9px] uppercase tracking-[0.3em] text-[#EFE5CE]">
                                {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                            </span>
                            <span class="classic-serif-halus text-4xl font-bold tracking-wider text-white">
                                {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    @endif
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-2 rounded-[0.95rem] border border-[#FFFDF9]/58"></span>
                </div>
            </div>
        </div>

        {{-- Plakat Surat Ucapan Gading-Krem Menumpuk Lembut di Bawah Potret --}}
        <div class="relative z-20 -mt-5 mx-2 sm:mx-3">
            {{-- Segel Monogram Zaitun-Emas di Puncak Plakat Surat --}}
            <div data-gsap="mekar" class="relative z-30 flex justify-center -mb-3.5">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#4E6231] via-[#637844] to-[#4E6231] border-2 border-[#FFFDF9] ring-1 ring-[#C8B07E]/85 px-4.5 py-1 text-[10.5px] classic-serif-halus font-bold tracking-[0.2em] text-[#FBF9F5] shadow-[0_10px_22px_-6px_rgba(36,47,20,0.58)]">
                    <span>{{ $undangan->inisialPria() }}</span>
                    <span class="font-kaligrafi text-sm font-normal text-[#F0C7D4] leading-none">&amp;</span>
                    <span>{{ $undangan->inisialWanita() }}</span>
                </span>
            </div>

            <div
                class="relative rounded-[1.85rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF7F0] to-[#F3EEE2] border-[1.5px] border-[#C8B07E]/85 px-6 pt-7 pb-7 text-center text-[#435529] shadow-[0_26px_54px_-18px_rgba(36,47,20,0.55)] overflow-hidden space-y-3.5">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 classic-kertas-halus"></div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2 rounded-[1.42rem] border border-[#C8B07E]/42"></div>
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-35">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-35">

                <div data-gsap="turun" class="relative z-10">
                    <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-30 mx-auto opacity-95 animasi-melayang">
                </div>

                <p data-gsap="teks"
                    class="relative z-10 classic-serif-halus italic text-[14px] sm:text-[15px] text-[#556937] leading-[1.82] max-w-[290px] mx-auto">
                    {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu.') }}
                </p>

                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10 pt-0.5"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C8B07E]/75"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#B36D82]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C8B07E]/75"></span>
                </div>

                <div class="relative z-10 space-y-1.5 pt-0.5">
                    <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#6D824E]">
                        {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                    </p>
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[2.95rem] sm:text-[3.3rem] text-[#3F5127] leading-[1.06]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                    <div data-gsap="naik" data-gsap-delay="0.10" class="pt-1">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-[#C8B07E]/65 bg-[#F2F6EC] px-4 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9E596E]">
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#B36D82]"></span>
                            <span>{{ $hashtagPasangan }}</span>
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#B36D82]"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetClassic['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-8px_20px_rgba(36,47,20,0.42)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#DFCCA4',
    'kelasLatar' => 'bg-gradient-to-b from-[#566B38] via-[#4A5D2E] to-[#405227] border-t border-[#C8B07E]/40',
    'kelasTeks' => 'text-[#FBF9F5]/85',
    'kelasAksen' => 'text-[#EFE5CE]',
    'kelasTombol' =>
        'bg-white/12 text-[#FBF9F5] border border-[#C8B07E]/45 hover:-translate-y-0.5 hover:bg-white hover:text-[#435529]',
])
