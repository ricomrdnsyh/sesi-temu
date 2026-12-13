@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Tanpa latar solid agar latar sketsa Melayu tampil alami di balik kartu Amplop Digital --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative z-10 py-12 px-5">
        <div
            class="relative z-10 overflow-hidden rounded-3xl border-2 border-[#D4A23E]/85 bg-gradient-to-b from-[#FFFDF8]/95 via-[#FCF8F0]/95 to-[#F3E9D6]/95 backdrop-blur-[2px] px-6 py-9 text-center text-[#4A1710] shadow-[0_24px_52px_-14px_rgba(32,8,5,0.58)] space-y-4 kartu-3d">
            <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#D4A23E]/45"></span>
            <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-75">
            <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-75">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#234B36]">Tanda Kasih</p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.35rem] sm:text-[2.6rem] tracking-[0.01em] text-[#54160D] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-40 mx-auto pt-1 opacity-95">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#5A2D24] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Namun apabila berkenan menyampaikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="melayu-tombol-marun inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#F5DC93]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'melayu-serumpun'])
                @endif
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#4A130C] via-[#5C180F] to-[#3B0E08] text-[#FCF8F0] py-14 px-5 overflow-hidden">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-20"
        style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-95 z-20"
        style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
    </div>
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.15] melayu-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-72">
    <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-72">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetMelayu['rumahCrest'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-32 sm:w-36 mx-auto drop-shadow-[0_6px_16px_rgba(24,5,3,0.65)]">
            <h2 data-gsap="mekar"
                class="font-serif text-3xl sm:text-4xl font-bold tracking-[0.06em] text-[#FFFDF8] leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Ucapan Doa') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#F5E6D0]/90 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan tahniah, doa restu, serta konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#F0CF7B]/70 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-3xl bg-[#FFFDF8]/97 p-5 sm:p-6 text-[#4A1710] shadow-2xl border-2 border-[#F0CF7B] overflow-hidden kartu-3d">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-4 py-2.5 text-sm"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-3.5 py-2.5 text-sm">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-3.5 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-4 py-2.5 text-sm"
                                    placeholder="Tulis ucapan tahniah &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="melayu-tombol-serumpun w-full rounded-xl px-6 py-3 text-sm font-semibold transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat" class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#D4A23E]/35 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#54160D]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#234B36]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-xl p-4 border bg-[#FCF8F0]/85 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#234B36]/70 ring-1 ring-[#D4A23E]/70' : 'border-[#D4A23E]/35'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#54160D]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#234B36]/12 text-[#234B36]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#5A2D24] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#9E7022]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                        <div class="rounded-2xl border border-amber-300/70 bg-amber-50/95 p-5 text-[#4A1710] space-y-3">
                            <p class="text-sm font-bold">Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci</p>
                            <p class="text-xs opacity-75 leading-relaxed">
                                Formulir konfirmasi kehadiran dan pengiriman ucapan doa baru dapat diisi tamu
                                setelah undangan dibayar dan diaktifkan.
                            </p>
                            @if ($undangan->bolehDipratinjauOleh(auth()->user()))
                                <a href="{{ route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']) }}"
                                    class="melayu-tombol-marun inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold transition">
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Nama Lengkap</label>
                                <input type="text" name="nama_tamu"
                                    value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                    required placeholder="Masukkan nama Anda"
                                    class="mt-1.5 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-4 py-2.5 text-sm">
                            </div>

                            <div class="grid grid-cols-1 gap-3.5" :class="statusKehadiran === 'hadir' ? 'sm:grid-cols-2' : 'sm:grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Konfirmasi Kehadiran</label>
                                    <select name="status_kehadiran" data-select2-variant="inherit"
                                        x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                        class="mt-1.5 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-3.5 py-2.5 text-sm">
                                        <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>InsyaAllah Hadir</option>
                                        <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                        <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Jumlah Tamu</label>
                                    <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                        min="1" max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1.5 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-3.5 py-2.5 text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#54160D]/85">Ucapan &amp; Doa Restu</label>
                                <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan doa terbaik untuk kedua mempelai..."
                                    class="mt-1.5 w-full rounded-xl border border-[#D4A23E]/60 bg-[#FFFDF8] px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                            </div>

                            <button type="submit"
                                class="melayu-tombol-serumpun w-full rounded-xl px-6 py-3 text-sm font-semibold transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                        </form>
                    @endif

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#D4A23E]/35 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#54160D]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-xl p-4 border border-[#D4A23E]/35 bg-[#FCF8F0]/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#54160D]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#234B36]/12 text-[#234B36]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5A2D24] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#5A2D24]/70">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-xl p-4 border border-[#D4A23E]/35 bg-[#FCF8F0]/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#54160D]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#234B36]/12 text-[#234B36]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5A2D24] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#9E7022]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#6E1F14]/45 bg-[#FFFDF8] px-4 py-1.5 text-[11px] font-semibold text-[#6E1F14] hover:bg-[#54160D] hover:text-[#F5DC93] transition cursor-pointer disabled:opacity-50">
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
    {{-- Tanpa latar solid agar latar sketsa Melayu tampil alami di balik kartu Doa Pengantin & Turut Mengundang --}}
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($undangan->fiturAktif('doa_pengantin'))
            <div data-section-doa-pengantin="melayu-serumpun"
                class="relative z-10 overflow-hidden rounded-3xl border-2 border-[#D4A23E]/85 bg-[#FFFDF8]/95 backdrop-blur-[2px] px-6 py-10 text-center text-[#4A1710] shadow-[0_24px_52px_-14px_rgba(32,8,5,0.58)] space-y-4 kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#D4A23E]/40"></span>
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-70">
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-70">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-xl sm:text-2xl font-bold uppercase tracking-[0.12em] text-[#54160D]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-40 mx-auto opacity-95">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="relative z-10 text-xl sm:text-2xl leading-loose text-[#54160D]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="relative z-10 text-xs italic text-[#234B36]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10" class="relative z-10 text-xs sm:text-sm text-[#5A2D24] leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="melayu-serumpun"
                class="relative z-10 overflow-hidden rounded-3xl border-2 border-[#D4A23E]/85 bg-[#FFFDF8]/95 backdrop-blur-[2px] px-6 py-10 text-center text-[#4A1710] shadow-[0_24px_52px_-14px_rgba(32,8,5,0.58)] space-y-6 kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#D4A23E]/40"></span>
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-70">
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-70">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-xl sm:text-2xl font-bold uppercase tracking-[0.12em] text-[#54160D]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-40 mx-auto opacity-95">
                </div>

                @if (!empty($turutPria))
                    <div class="relative z-10 space-y-1.5">
                        <p data-gsap="kiri" class="text-[10.5px] font-bold uppercase tracking-[0.26em] text-[#234B36]">Keluarga Mempelai Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#5A2D24]">
                            @foreach ($turutPria as $baris)
                                <li data-gsap="teks" data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutWanita))
                    <div class="relative z-10 space-y-1.5 {{ !empty($turutPria) ? 'pt-4 border-t border-[#D4A23E]/40' : '' }}">
                        <p data-gsap="kanan" class="text-[10.5px] font-bold uppercase tracking-[0.26em] text-[#234B36]">Keluarga Mempelai Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#5A2D24]">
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

{{-- Penutup: Model Medali Pelaminan & Warkah Pamit Melayu (Panggung Hijau Serumpun-Marun + Cameo Potret Bertindih Kartu Gading Emas) --}}
<section data-layout-penutup="melayu-serumpun"
    class="relative text-[#FCF8F0] bg-gradient-to-b from-[#1A3B2A] via-[#3A140E] to-[#2B0905] overflow-hidden">
    {{-- Pita Tenun Songket Pucuk Rebung Pembatas Atas --}}
    <div aria-hidden="true" class="pointer-events-none relative z-30 h-2.5 w-full opacity-95"
        style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
    </div>

    {{-- Latar Songket Gelap & Pendar Emas Diraja --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.18] melayu-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 16%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 16%, rgba(0,0,0,0.92) 86%, transparent 100%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-10 h-80 z-0"
        style="background: radial-gradient(ellipse 78% 60% at 50% 35%, rgba(245,220,147,0.2) 0%, rgba(217,167,62,0.08) 48%, transparent 76%);">
    </div>

    {{-- Semburat Bunga Raya & Melati Melayu di Sudut Atas --}}
    <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-3 -left-2 z-10 w-24 sm:w-28 opacity-85">
    <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-3 -right-2 z-10 w-24 sm:w-28 -scale-x-100 opacity-85">

    <div class="relative z-20 mx-auto max-w-[396px] px-5 pt-10 pb-12 text-center">
        {{-- Mahkota Rumah Adat Melayu & Lencana Terima Kasih --}}
        <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-5">
            <img src="{{ $asetMelayu['rumahCrest'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-32 sm:w-36 opacity-95 drop-shadow-[0_6px_16px_rgba(16,4,2,0.75)] animasi-ayun-3d">

            <div class="flex items-center justify-center gap-2.5 w-full max-w-[260px]">
                <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#F5DC93]/85"></span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#F5DC93]/80 bg-[#2E0A05]/80 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.32em] text-[#F5DC93] shadow-sm">
                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5DC93]"></span>
                    <span>{{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</span>
                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5DC93]"></span>
                </span>
                <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#F5DC93]/85"></span>
            </div>
        </div>

        {{-- Bagian Atas: Medali Cameo Oval Berbingkai Emas Ganda & Bunga Raya --}}
        @if (!$tanpaFoto && !empty($urlFotoPenutup))
            <div class="relative z-20 mx-auto flex flex-col items-center">
                <div data-gsap="potret" class="relative w-[244px] sm:w-[264px] aspect-[4/4.5]">
                    {{-- Pendar Emas Lembut di Balik Medali --}}
                    <div aria-hidden="true" class="pointer-events-none absolute -inset-3 rounded-full melayu-pendar-aura"
                        style="background: radial-gradient(ellipse at center, rgba(245,220,147,0.28) 0%, rgba(168,54,28,0.12) 56%, transparent 76%);">
                    </div>

                    {{-- Ring Luar Garis Putus Emas Diraja --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -inset-2 rounded-[999px] border border-dashed border-[#F5DC93]/65">
                    </div>

                    {{-- Bingkai Cameo Emas Ganda Berlapis Marun --}}
                    <div class="relative w-full h-full rounded-[999px] p-[3.5px] bg-gradient-to-b from-[#FFF2C2] via-[#D9A73E] to-[#966818] shadow-[0_22px_46px_-10px_rgba(14,3,2,0.85)]">
                        <div class="relative w-full h-full rounded-[999px] p-[3.5px] bg-[#4A130C]">
                            <div class="relative w-full h-full rounded-[999px] overflow-hidden bg-[#2E0A05]">
                                <img src="{{ $urlFotoPenutup }}"
                                    alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-[50%_18%]">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: linear-gradient(180deg, rgba(45,10,6,0.06) 0%, rgba(45,10,6,0) 64%, rgba(45,10,6,0.34) 100%);">
                                </div>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-[5px] rounded-[999px] ring-1 ring-inset ring-[#FFF6D6]/40"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Rangkaian Bunga Raya & Melati Memeluk Lengkung Dasar Cameo --}}
                    <img src="{{ $asetMelayu['bungaBawah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        data-gsap="bunga-mekar" data-gsap-delay="0.08"
                        class="pointer-events-none absolute -bottom-6 left-1/2 -translate-x-1/2 z-30 w-[114%] max-w-none drop-shadow-[0_10px_18px_rgba(16,4,2,0.72)]">
                </div>
            </div>
        @else
            {{-- Mode Tanpa Foto: Medali Monogram Songket Hijau-Emas --}}
            <div data-gsap="mekar" class="relative z-20 mx-auto flex flex-col items-center">
                <div class="relative flex h-32 w-32 items-center justify-center rounded-full p-[3px] bg-gradient-to-b from-[#FFF2C2] via-[#D9A73E] to-[#966818] shadow-[0_16px_34px_rgba(14,3,2,0.72)]">
                    <div class="relative flex h-full w-full flex-col items-center justify-center rounded-full border border-[#F5DC93]/55 bg-gradient-to-b from-[#234B36] via-[#1B3B2A] to-[#12291D] text-[#FFFDF8]">
                        <span class="text-[7.5px] font-bold uppercase tracking-[0.26em] text-[#F5DC93]">Serumpun</span>
                        <div class="mt-0.5 inline-flex items-baseline gap-1 font-serif text-2xl font-bold tracking-[0.1em] leading-none">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-2xl font-normal text-[#F5DC93]">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </div>
                    </div>
                </div>
                <img src="{{ $asetMelayu['bungaBawah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none relative z-30 -mt-5 w-52 opacity-95 drop-shadow-[0_8px_16px_rgba(16,4,2,0.72)]">
            </div>
        @endif

        {{-- Bagian Bawah: Warkah Pamit Lontar Gading Bertindih Anggun di Bawah Medali Cameo --}}
        <div data-gsap="kartu"
            class="relative z-10 {{ !$tanpaFoto && !empty($urlFotoPenutup) ? '-mt-7' : '-mt-4' }} rounded-[1.85rem] p-[2.5px] bg-gradient-to-b from-[#FFF2C2] via-[#D9A73E] to-[#966818] shadow-[0_28px_56px_-14px_rgba(12,3,2,0.82)] kartu-3d">
            <div class="relative rounded-[1.7rem] overflow-hidden bg-gradient-to-b from-[#FFFDF8] via-[#FAF3E6] to-[#F1E4CD] text-[#4A1710]">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.30] melayu-songket-terang"></div>

                {{-- Siluet Rumah Adat Melayu Halus di Dasar Warkah --}}
                <img src="{{ $asetMelayu['siluetRumah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-x-0 bottom-0 mx-auto w-[92%] opacity-[0.14] mix-blend-multiply"
                    style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.88) 52%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.88) 52%, rgba(0,0,0,1) 100%);">

                {{-- Bingkai Halus & Ukiran Sudut Awan Larat --}}
                <span aria-hidden="true" class="pointer-events-none absolute inset-[6px] rounded-[1.35rem] border border-[#D4A23E]/45"></span>
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute bottom-2 left-2 w-11 -scale-y-100 opacity-75">
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute bottom-2 right-2 w-11 -scale-x-100 -scale-y-100 opacity-75">

                <div class="relative z-10 px-6 {{ !$tanpaFoto && !empty($urlFotoPenutup) ? 'pt-12' : 'pt-8' }} pb-7 space-y-4">
                    <p data-gsap="teks"
                        class="melayu-pantun italic text-[15.5px] sm:text-[16.5px] font-semibold text-[#4A1710] leading-[1.8]">
                        {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami sekeluarga menghaturkan setinggi-tinggi terima kasih. Wassalamu’alaikum Warahmatullahi Wabarakatuh.') }}
                    </p>

                    <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                        <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-36 sm:w-40 opacity-95">
                    </div>

                    <div class="space-y-1.5">
                        <p data-gsap="naik" class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#234B36]">
                            {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                        </p>
                        <div data-gsap="mekar" data-gsap-delay="0.06"
                            class="font-kaligrafi text-[2.95rem] sm:text-[3.3rem] text-[#6E1F14] leading-[1.02] flex flex-col items-center">
                            <span>{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="text-[2rem] sm:text-[2.25rem] text-[#B88424] leading-[0.85] my-0.5">&amp;</span>
                            <span>{{ $undangan->nama_panggilan_wanita }}</span>
                        </div>
                    </div>

                    {{-- Pita Tagar & Tanggal Diraja --}}
                    <div data-gsap="naik" data-gsap-delay="0.1" class="pt-1 flex justify-center">
                        <div class="inline-flex items-center justify-center gap-2.5 flex-wrap rounded-full border border-[#D4A23E]/80 bg-gradient-to-r from-[#1A3B2A] via-[#234B36] to-[#1A3B2A] px-4 py-1.5 shadow-[0_8px_18px_-6px_rgba(24,58,41,0.5)]">
                            <span class="text-[9.5px] font-semibold uppercase tracking-[0.2em] text-[#FFFDF8]">
                                {{ $hashtagPasangan }}
                            </span>
                            @if (!empty($tanggalTitik))
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5DC93]"></span>
                                <span class="text-[9.5px] font-semibold tracking-[0.2em] text-[#F5DC93] tabular-nums">
                                    {{ $tanggalTitik }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Alas Lis Tenun Songket Pucuk Rebung --}}
                <div aria-hidden="true" class="relative z-10 h-2 w-full opacity-95"
                    style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#F0CF7B',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#2E0A05] via-[#3A0E08] to-[#210603] shadow-[0_0_0_2px_#2E0A05] border-t border-[#F0CF7B]/28',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#F5E6D0]/85',
    'kelasAksen' => 'text-[#F0CF7B]',
    'kelasTombol' =>
        'bg-[#FCF8F0]/10 text-[#FCF8F0] border border-[#F0CF7B]/55 hover:-translate-y-0.5 hover:bg-[#234B36] hover:text-[#F5DC93]',
])
