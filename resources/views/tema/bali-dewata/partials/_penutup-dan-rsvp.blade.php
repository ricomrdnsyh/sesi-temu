@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Tanpa latar solid agar foto latar paralaks Bali tampil alami di balik kartu Amplop Digital --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative z-10 py-12 px-5">
        <div
            class="relative z-10 overflow-hidden rounded-3xl border-2 border-[#C9A043]/85 bg-gradient-to-b from-[#FFFDFC]/95 via-[#FAF3F8]/95 to-[#EFE1EE]/95 backdrop-blur-[2px] px-6 py-9 text-center text-[#3A1C33] shadow-[0_24px_52px_-14px_rgba(14,5,12,0.58)] space-y-4 kartu-3d">
            <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#C9A043]/45"></span>
            <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-75">
            <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-75">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#8F6A1E]">Tanda Kasih</p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.3rem] sm:text-[2.55rem] tracking-[0.01em] text-[#3A1C33] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-40 mx-auto pt-1 opacity-95">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#54324C] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Apabila berkenan memberikan tanda kasih, dapat disalurkan melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="bali-tombol-plum inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#F0DA96]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop Digital</span>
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'bali-dewata'])
                @endif
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#2E1529] via-[#3A1C33] to-[#261122] text-[#FBF6FA] py-14 px-5 overflow-hidden">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-20"
        style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-95 z-20"
        style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.14] bali-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-65">
    <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-65">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetBali['puraMeru'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-28 sm:w-32 mx-auto drop-shadow-[0_6px_16px_rgba(10,3,9,0.65)]">
            <h2 data-gsap="mekar"
                class="font-serif text-3xl sm:text-4xl font-semibold uppercase tracking-[0.14em] text-[#FFFBF5] leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#F1DFEE]/88 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#E8CE82]/65 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-3xl bg-[#FFFDFC]/97 p-5 sm:p-6 text-[#3A1C33] shadow-2xl border-2 border-[#E8CE82] overflow-hidden kartu-3d">
            <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-4 py-2.5 text-sm"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-3.5 py-2.5 text-sm">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-3.5 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-4 py-2.5 text-sm"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="bali-tombol-plum w-full rounded-xl px-6 py-3 text-sm font-semibold transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat" class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#C9A043]/35 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#3A1C33]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#8F6A1E]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-xl p-4 border bg-[#FAF3F8]/80 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#5C3450]/70 ring-1 ring-[#C9A043]/70' : 'border-[#C9A043]/35'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#3A1C33]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#3A1C33]/10 text-[#3A1C33]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#54324C] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#8F6A1E]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#3A1C33] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="bali-tombol-plum inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-4 py-2.5 text-sm">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5" :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-3.5 py-2.5 text-sm">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Astungkara Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3A1C33]/80">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#C9A043]/55 bg-[#FFFDFC] px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="bali-tombol-plum w-full rounded-xl px-6 py-3 text-sm font-semibold transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#C9A043]/35 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#3A1C33]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-xl p-4 border border-[#C9A043]/35 bg-[#FAF3F8]/80 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#3A1C33]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#3A1C33]/10 text-[#3A1C33]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#54324C] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#54324C]/70">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-xl p-4 border border-[#C9A043]/35 bg-[#FAF3F8]/80 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#3A1C33]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#3A1C33]/10 text-[#3A1C33]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#54324C] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#8F6A1E]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#5C3450]/45 bg-[#FFFDFC] px-4 py-1.5 text-[11px] font-semibold text-[#5C3450] hover:bg-[#3A1C33] hover:text-[#F0DA96] transition cursor-pointer disabled:opacity-50">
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
    {{-- Tanpa warna latar solid agar foto latar paralaks Bali tampil alami di balik kartu Doa Pengantin & Turut Mengundang --}}
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($undangan->fiturAktif('doa_pengantin'))
            <div data-section-doa-pengantin="bali-dewata"
                class="relative z-10 overflow-hidden rounded-3xl border-2 border-[#C9A043]/85 bg-[#FFFDFC]/95 backdrop-blur-[2px] px-6 py-10 text-center text-[#3A1C33] shadow-[0_24px_52px_-14px_rgba(14,5,12,0.58)] space-y-4 kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#C9A043]/40"></span>
                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-70">
                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-70">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-xl sm:text-2xl font-bold uppercase tracking-[0.14em] text-[#3A1C33]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-40 mx-auto opacity-95">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="relative z-10 text-xl sm:text-2xl leading-loose text-[#3A1C33]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="relative z-10 text-xs italic text-[#8F6A1E]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10" class="relative z-10 text-xs sm:text-sm text-[#54324C] leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="bali-dewata"
                class="relative z-10 overflow-hidden rounded-3xl border-2 border-[#C9A043]/85 bg-[#FFFDFC]/95 backdrop-blur-[2px] px-6 py-10 text-center text-[#3A1C33] shadow-[0_24px_52px_-14px_rgba(14,5,12,0.58)] space-y-6 kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#C9A043]/40"></span>
                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-70">
                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-70">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-xl sm:text-2xl font-bold uppercase tracking-[0.14em] text-[#3A1C33]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-40 mx-auto opacity-95">
                </div>

                @if (!empty($turutPria))
                    <div class="relative z-10 space-y-1.5">
                        <p data-gsap="kiri" class="text-[10.5px] font-bold uppercase tracking-[0.26em] text-[#8F6A1E]">Keluarga Mempelai Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#54324C]">
                            @foreach ($turutPria as $baris)
                                <li data-gsap="teks" data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutWanita))
                    <div class="relative z-10 space-y-1.5 {{ !empty($turutPria) ? 'pt-4 border-t border-[#C9A043]/40' : '' }}">
                        <p data-gsap="kanan" class="text-[10.5px] font-bold uppercase tracking-[0.26em] text-[#8F6A1E]">Keluarga Mempelai Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#54324C]">
                            @foreach ($turutWanita as $baris)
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

{{-- Penutup: Poster Senja Pura Dewata Full-Bleed Sinematik (Potret Penuh Utuh di Atas Meleleh ke Beludru Plum-Prada) --}}
<section data-layout-penutup="bali-dewata" class="relative text-[#FBF6FA] bg-[#160813] overflow-hidden">
    {{-- Pita Tenun Songket Bali Pembatas Atas --}}
    <div aria-hidden="true" class="pointer-events-none relative z-30 h-2.5 w-full opacity-95"
        style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
    </div>

    <div class="relative overflow-hidden bg-gradient-to-b from-[#230E1E] via-[#1B0A18] to-[#130610]">
        {{-- Bingkai Editorial Prada Emas Mengelilingi Seluruh Poster + 4 Sudut Ukiran Patra Punggel --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-3 z-20 rounded-[1.45rem] border border-[#F0DA96]/42"></div>
        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3.5 left-3.5 z-20 w-11 opacity-80">
        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3.5 right-3.5 z-20 w-11 -scale-x-100 opacity-80">
        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-3.5 left-3.5 z-20 w-11 -scale-y-100 opacity-70">
        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-3.5 right-3.5 z-20 w-11 -scale-x-100 -scale-y-100 opacity-70">

        {{-- Bagian Atas: Panggung Potret Penuh Tanpa Terhalang Kartu (Wajah & Mahkota Terlihat Jelas 100%) --}}
        @if (!$tanpaFoto && !empty($urlFotoPenutup))
            <div class="relative w-full aspect-[4/4.35] max-h-[460px] overflow-hidden bg-[#1D0B19]">
                <div data-gsap="potret" class="absolute inset-0 z-0">
                    <img src="{{ $urlFotoPenutup }}"
                        alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-[50%_20%]">
                </div>

                {{-- Gradasi Halus Tepi Atas & Bawah: Tengah Foto Tetap Terang Jernih --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[1]"
                    style="background: linear-gradient(180deg, rgba(24,9,21,0.68) 0%, rgba(24,9,21,0.12) 22%, rgba(24,9,21,0) 48%, rgba(27,10,24,0.22) 72%, rgba(27,10,24,0.88) 92%, #1B0A18 100%);">
                </div>

                {{-- Lencana Matur Suksma Ringkas di Tepi Atas Foto --}}
                <div data-gsap="turun" class="relative z-10 flex justify-center pt-7">
                    <div class="inline-flex items-center justify-center gap-2.5 rounded-full border border-[#F0DA96]/70 bg-[#1B0A18]/72 backdrop-blur-xs px-4 py-1 shadow-md">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                        <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#F0DA96]">
                            {{ $undangan->teksKustom('judul_penutup', 'Matur Suksma') }}
                        </p>
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                    </div>
                </div>
            </div>
        @else
            {{-- Varian Mode Tanpa Foto: Lanskap Pura Ulun Danu & Mahkota Meru Emas --}}
            <div class="relative px-6 pt-10 pb-4 text-center overflow-hidden">
                <img src="{{ $asetBali['latarBali'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-0 z-0 w-full h-full object-cover object-top opacity-32"
                    style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.45) 68%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.45) 68%, transparent 100%);">
                <div class="relative z-10 space-y-3">
                    <img src="{{ $asetBali['puraMeru'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-32 sm:w-36 mx-auto opacity-95 drop-shadow-[0_6px_18px_rgba(10,3,9,0.85)] animasi-ayun-3d">
                    <div data-gsap="turun" class="inline-flex items-center justify-center gap-2.5 rounded-full border border-[#F0DA96]/65 bg-[#1B0A18]/75 px-4 py-1">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                        <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#F0DA96]">
                            {{ $undangan->teksKustom('judul_penutup', 'Matur Suksma') }}
                        </p>
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Rangkaian Anggrek & Kamboja Bali Memeluk Horison Sambungan Foto -> Beludru Plum --}}
        <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
            class="pointer-events-none relative z-20 flex justify-center {{ !$tanpaFoto && !empty($urlFotoPenutup) ? '-mt-10 sm:-mt-12' : 'pt-2' }} px-8">
            <img src="{{ $asetBali['anggrekBawah'] }}" alt="" loading="lazy" decoding="async"
                class="w-60 sm:w-64 opacity-95 drop-shadow-[0_10px_20px_rgba(8,2,7,0.85)]">
        </div>

        {{-- Bagian Bawah: Permadani Beludru Royal Plum Menyatu Langsung dengan Horison Foto --}}
        <div class="relative z-10 px-7 pt-3 pb-11 text-center overflow-hidden">
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-0 opacity-[0.16] bali-songket-gelap"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 22%, rgba(0,0,0,0.92) 85%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 22%, rgba(0,0,0,0.92) 85%, transparent 100%);">
            </div>
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-56 z-0"
                style="background: radial-gradient(ellipse 78% 60% at 50% 25%, rgba(232,206,130,0.14) 0%, transparent 72%);">
            </div>

            <div class="relative z-10 mx-auto max-w-[336px] space-y-4">
                <p data-gsap="teks"
                    class="bali-sloka italic text-[15.5px] sm:text-[16.5px] font-medium text-[#FFFBF5]/94 leading-[1.8]">
                    {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami sekeluarga menghaturkan terima kasih. Om Shanti, Shanti, Shanti Om.') }}
                </p>

                <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-0.5">
                    <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-95 drop-shadow-[0_4px_10px_rgba(10,3,9,0.75)]">
                </div>

                <div class="space-y-1 pt-0.5">
                    <p data-gsap="naik" class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#E8CE82]">
                        {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                    </p>
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.25rem] sm:text-[3.6rem] text-[#FFFBF5] leading-[1.02] drop-shadow-[0_6px_22px_rgba(10,3,9,0.9)]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                </div>

                {{-- Segel Monogram Oktagonal Dewata Nawa Sanga & Tagar Pasangan --}}
                <div data-gsap="naik" data-gsap-delay="0.1"
                    class="pt-2 flex items-center justify-center gap-2.5 flex-wrap">
                    <span class="inline-flex h-8 w-8 items-center justify-center bg-gradient-to-br from-[#F0DA96] via-[#C9A043] to-[#8F6A1E] p-[1.5px] shadow-md"
                        style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                        <span class="flex h-full w-full items-center justify-center bg-[#2B1526] font-serif text-[9px] font-bold text-[#F0DA96]"
                            style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                            {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                        </span>
                    </span>
                    <span class="text-[10px] font-semibold uppercase tracking-[0.24em] text-[#F0DA96]">
                        {{ $hashtagPasangan }}
                    </span>
                    @if (!empty($tanggalTitik))
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E8CE82]/75"></span>
                        <span class="text-[9.5px] font-semibold tracking-[0.22em] text-[#F1DFEE]/85 tabular-nums">
                            {{ $tanggalTitik }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#E8CE82',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#1E0D1B] via-[#261122] to-[#140712] shadow-[0_0_0_2px_#1E0D1B] border-t border-[#E8CE82]/28',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#F1DFEE]/85',
    'kelasAksen' => 'text-[#E8CE82]',
    'kelasTombol' =>
        'bg-[#FBF6FA]/10 text-[#FBF6FA] border border-[#E8CE82]/50 hover:-translate-y-0.5 hover:bg-[#5C3450] hover:text-[#F0DA96]',
])
