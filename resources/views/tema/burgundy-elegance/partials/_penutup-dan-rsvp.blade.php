@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section id="elegan-amplop" data-layout-amplop data-kartu-tumpuk x-data="{ amplopTerbuka: false }"
        class="burgundy-kartu-tumpuk relative bg-[#F7EFE6] px-4 pt-12 pb-28 overflow-hidden text-[#2A0E16]">
        <div
            class="relative max-w-md mx-auto rounded-[1.65rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F2E5D7] border border-[#C49B56]/65 px-5 sm:px-6 pt-7 pb-8 text-center shadow-[0_24px_48px_-20px_rgba(42,10,19,0.28)] kartu-3d">
            <div class="relative z-10 space-y-5">
                <div class="space-y-1.5">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#7A2136]">
                        Tanda Kasih</p>
                    <h2 data-gsap="naik" data-gsap-delay="0.05"
                        class="burgundy-font-judul text-3xl sm:text-[2.2rem] font-bold text-[#2A0E16]">
                        {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="text-xs text-[#2A0E16]/76 leading-relaxed max-w-xs mx-auto">
                        {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:') }}
                    </p>
                </div>

                <div data-gsap="mekar" data-gsap-delay="0.10">
                    <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                        :aria-expanded="amplopTerbuka.toString()"
                        class="burgundy-tombol-velvet inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.16em] transition active:scale-95 cursor-pointer">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#E6C88C]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="8" width="18" height="4" rx="1" />
                            <path d="M12 8v13" />
                            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                            <path
                                d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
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
                    class="pt-2 space-y-4 text-left panggung-3d">
                    <div class="h-px w-full bg-gradient-to-r from-transparent via-[#C49B56]/50 to-transparent"
                        aria-hidden="true"></div>

                    @foreach ($undangan->daftarAmplop as $amplop)
                        @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                    @endforeach

                    @if ($alamatKado !== '')
                        @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'burgundy-elegance'])
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu" data-kartu-tumpuk
    class="burgundy-kartu-tumpuk relative bg-[#2B0A13] px-4 pt-13 pb-28 border-b border-[#E6C88C]/25 overflow-hidden">
    <div class="max-w-md mx-auto">
        <div class="text-center space-y-2 mb-6">
            <img src="{{ $asetBurgundy['crest'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-11 h-11 mx-auto object-contain opacity-95">
            <h2 data-gsap="mekar" data-gsap-delay="0.05"
                class="burgundy-font-judul text-3xl sm:text-4xl font-bold uppercase tracking-[0.1em] text-[#F5E6C4]">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.08"
                class="text-xs text-[#FBF6F0]/80 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta konfirmasi
                kehadiran.
            </p>
        </div>

        <div data-gsap="naik"
            class="rounded-2xl bg-[#380E19]/92 border border-[#E6C88C]/55 p-5 sm:p-6 shadow-2xl space-y-5 kartu-3d">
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
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Nama
                                Tamu</label>
                            <input type="text" x-model="namaTamu" required placeholder="Masukkan nama Anda"
                                class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">
                        </div>
                        <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Kehadiran</label>
                                <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">
                                    <option value="hadir">Hadir</option>
                                    <option value="ragu">Masih Ragu</option>
                                    <option value="tidak_hadir">Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Jumlah</label>
                                <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                    :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Ucapan
                                &amp; Doa</label>
                            <textarea x-model="ucapanDoa" rows="3" required
                                placeholder="Tuliskan ucapan &amp; doa terbaik untuk kedua mempelai..."
                                class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white"></textarea>
                        </div>
                        <button type="submit"
                            class="burgundy-tombol-emas w-full rounded-full py-3 text-xs font-bold uppercase tracking-[0.18em] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                        <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                            class="text-xs font-semibold text-rose-300 text-center"></p>
                        <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                            class="rounded-xl bg-emerald-950/75 border border-emerald-400/40 px-3 py-2 text-[11px] font-semibold text-emerald-200 text-center">
                        </p>
                    </form>

                    <div class="pt-4 border-t border-[#E6C88C]/25 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="burgundy-font-judul text-base font-bold tracking-wider text-[#F5E6C4]">
                                Doa &amp; Ucapan (<span
                                    x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                            </h3>
                            <span class="text-[10px] uppercase tracking-wider text-[#E6C88C]/85">Gulir untuk
                                lainnya</span>
                        </div>
                        <div x-ref="daftarUcapanScroll" data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                <div class="rounded-xl bg-[#1F070D]/78 border p-3.5 space-y-1.5 transition"
                                    :class="ucapan.baru ? 'border-[#F5E6C4]/70 ring-1 ring-[#E6C88C]/45' :
                                        'border-[#E6C88C]/25'">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-xs text-[#F5E6C4]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, true,
                                                'border border-[#E6C88C]/40 text-[#E6C88C]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs text-[#FBF6F0]/84 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#E6C88C]/75" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @else
                @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                    <div
                        class="rounded-xl bg-[#1F070D]/75 border border-[#E6C88C]/40 px-4 py-3 text-center text-xs font-semibold text-[#F5E6C4]">
                        Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci
                    </div>
                @else
                    <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }" method="POST"
                        action="{{ route('undangan.ucapan', $undangan->slug) }}" class="space-y-3.5 text-left">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Nama
                                Tamu</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}" required
                                class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">
                        </div>
                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Kehadiran</label>
                                <select name="status_kehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir</option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Jumlah</label>
                                <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                    min="1" max="20" :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#E6C88C]">Ucapan
                                &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required
                                placeholder="Tuliskan ucapan &amp; doa terbaik untuk kedua mempelai..."
                                class="mt-1 w-full rounded-xl border border-[#E6C88C]/45 bg-[#22070E] px-3.5 py-2.5 text-sm text-white">{{ old('ucapan_doa') }}</textarea>
                        </div>
                        <button type="submit"
                            class="burgundy-tombol-emas w-full rounded-full py-3 text-xs font-bold uppercase tracking-[0.18em] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>
                @endif

                @php
                    $totalUcapanTampil =
                        (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                    $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                @endphp
                <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})" class="pt-4 border-t border-[#E6C88C]/25 space-y-3">
                    <h3 class="burgundy-font-judul text-base font-bold tracking-wider text-[#F5E6C4]">Doa &amp; Ucapan
                        (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)</h3>
                    <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                        @forelse ($undangan->bukuTamu as $ucapan)
                            <div class="rounded-xl bg-[#1F070D]/75 border border-[#E6C88C]/25 p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-xs text-[#F5E6C4]">{{ $ucapan->nama_tamu }}</p>
                                    <span
                                        class="rounded-full border border-[#E6C88C]/40 px-2.5 py-0.5 text-[10px] font-semibold text-[#E6C88C]">
                                        {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#FBF6F0]/84 leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-[#FBF6F0]/65 text-center">Jadilah yang pertama memberikan doa restu.
                            </p>
                        @endforelse
                        <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                            <div class="rounded-xl bg-[#1F070D]/75 border border-[#E6C88C]/25 p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-xs text-[#F5E6C4]" x-text="ucapan.nama_tamu"></p>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                        :class="kelasStatus(ucapan.status_kehadiran, true, 'border border-[#E6C88C]/40 text-[#E6C88C]')"
                                        x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                </div>
                                <p class="text-xs text-[#FBF6F0]/84 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                <p class="text-[10px] text-[#E6C88C]/75" x-text="ucapan.waktu"></p>
                            </div>
                        </template>
                    </div>
                    <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                        <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                            class="inline-flex items-center justify-center rounded-full border border-[#E6C88C]/45 bg-[#1F070D]/75 px-4 py-1.5 text-[11px] font-semibold text-[#F5E6C4] hover:bg-[#E6C88C] hover:text-[#260910] transition cursor-pointer disabled:opacity-50">
                            <span x-text="sedangMemuat ? 'Memuat...' : 'Muat Lebih Banyak'"></span>
                        </button>
                    </div>
                    <p x-show="galatMuat" x-cloak x-text="galatMuat" class="text-[11px] text-rose-300 text-center">
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    <section data-kartu-tumpuk
        class="burgundy-kartu-tumpuk relative bg-[#F7EFE6] px-4 pt-12 pb-28 space-y-6 overflow-hidden text-[#2A0E16]">
        @if ($undangan->fiturAktif('doa_pengantin'))
            @php
                $doaPengantin = $undangan->doaPengantin([
                    'arab' => '',
                    'latin' =>
                        'Semoga Tuhan Yang Maha Kuasa senantiasa melimpahkan kasih, kedamaian, dan keberkahan dalam setiap langkah rumah tangga yang dibangun bersama.',
                    'isi' =>
                        'Kiranya ikatan suci ini menjadi awal perjalanan hidup yang rukun, saling menguatkan dalam suka maupun duka, serta membawa kebahagiaan abadi.',
                ]);
            @endphp
            <div data-section-doa-pengantin="velvet"
                class="relative max-w-md mx-auto rounded-[1.65rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F2E5D7] border border-[#C49B56]/60 p-6 text-center shadow-xl kartu-3d space-y-3.5">
                <img data-gsap="turun" src="{{ $asetBurgundy['crest'] }}" alt="" aria-hidden="true"
                    loading="lazy" decoding="async" class="w-11 h-11 mx-auto object-contain opacity-90">
                <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#7A2136]">
                    Doa Restu</p>
                <h2 data-gsap="naik" class="burgundy-font-judul text-2xl sm:text-3xl font-bold text-[#2A0E16]">
                    {{ $doaPengantin['judul'] }}</h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05" class="text-xl leading-loose text-[#2A0E16]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="font-serif italic text-sm sm:text-[15px] text-[#4A1220] leading-relaxed max-w-xs mx-auto">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                    <span class="h-px flex-1 bg-[#C49B56]/60"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#6F1F33]"></span>
                    <span class="h-px flex-1 bg-[#C49B56]/60"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs text-[#2A0E16]/78 leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="velvet"
                class="max-w-md mx-auto rounded-[1.65rem] bg-gradient-to-b from-[#45111E] to-[#2B0A13] border border-[#E6C88C]/55 p-6 text-center text-[#FBF6F0] shadow-xl kartu-3d space-y-4">
                <div class="space-y-1">
                    <p data-gsap="turun" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E6C88C]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik" data-gsap-delay="0.05"
                        class="burgundy-font-judul text-2xl font-bold text-[#F5E6C4]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri" data-gsap-delay="0.08"
                            class="rounded-xl bg-[#1D070C]/65 border border-[#E6C88C]/35 p-3.5 space-y-1">
                            <p
                                class="font-bold uppercase tracking-wider text-[#E6C88C] text-[10px] pb-1 border-b border-[#E6C88C]/25">
                                Pihak {{ $undangan->nama_panggilan_pria }}</p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#FBF6F0]/86 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.10"
                            class="rounded-xl bg-[#1D070C]/65 border border-[#E6C88C]/35 p-3.5 space-y-1">
                            <p
                                class="font-bold uppercase tracking-wider text-[#E6C88C] text-[10px] pb-1 border-b border-[#E6C88C]/25">
                                Pihak {{ $undangan->nama_panggilan_wanita }}</p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#FBF6F0]/86 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

<div data-kartu-tumpuk class="burgundy-kartu-tumpuk bg-[#1D070C]">
    <section data-layout-penutup="velvet" data-penutup-sinematik-elegan="burgundy"
        class="relative px-4 pt-9 pb-11 overflow-hidden">
        @if ($urlFotoPenutup)
            <article
                class="relative max-w-md mx-auto min-h-[520px] rounded-2xl overflow-hidden border border-[#E6C88C]/50 shadow-[0_28px_60px_-16px_rgba(12,2,5,0.92)] flex flex-col justify-between bg-[#260910] kartu-3d efek-shimmer-kartu">
                <img src="{{ $urlFotoPenutup }}"
                    alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                    loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(29,7,12,0.44) 0%, rgba(29,7,12,0.08) 34%, rgba(38,9,16,0.74) 64%, rgba(26,5,10,0.97) 100%);">
                </div>

                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-xl border border-[#E6C88C]/35 z-10"></span>

                <div data-gsap="turun" class="relative z-20 pt-6 px-6 flex items-center justify-between gap-2">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#1D070C]/68 backdrop-blur-md border border-[#E6C88C]/45 px-3 py-1 text-[9.5px] font-semibold uppercase tracking-[0.26em] text-[#F5E6C4]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#E6C88C]"></span>
                        <span>{{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}</span>
                    </span>
                    <span
                        class="rounded-full bg-[#1D070C]/68 backdrop-blur-md border border-[#E6C88C]/35 px-3 py-1 text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#E6C88C]">
                        {{ $tanggalTitik }}
                    </span>
                </div>

                <div class="relative z-20 mt-auto pt-24 pb-7 px-6 text-center space-y-4 text-[#FBF6F0]">
                    <div data-gsap="garis" class="flex items-center justify-center gap-3 px-6" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E6C88C]/70"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#E6C88C]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E6C88C]/70"></span>
                    </div>

                    <div class="space-y-1.5">
                        <p data-gsap="naik"
                            class="text-[9.5px] font-semibold uppercase tracking-[0.36em] text-[#E6C88C]">
                            {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] text-[#FBF6F0]/88 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.') }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-[#E6C88C]/25 flex flex-col items-center space-y-1.5">
                        <p data-gsap="naik" data-gsap-delay="0.1"
                            class="text-[9.5px] uppercase tracking-[0.28em] text-[#E6C88C]/85">
                            {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                        <p data-gsap="mekar" data-gsap-delay="0.13"
                            class="font-kaligrafi text-[2.75rem] sm:text-5xl text-[#F5E6C4] leading-tight drop-shadow">
                            {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                        </p>
                        <p data-gsap="naik" data-gsap-delay="0.16"
                            class="text-[10.5px] uppercase tracking-[0.24em] text-[#FBF6F0]/78">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </article>
        @else
            <article
                class="relative max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#45111E] via-[#320C16] to-[#23080F] border border-[#E6C88C]/50 px-6 py-11 text-center shadow-2xl space-y-5 kartu-3d efek-shimmer-kartu">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-xl border border-[#E6C88C]/25"></span>
                <div data-gsap="potret" class="relative z-10 mx-auto w-24 h-24 flex items-center justify-center">
                    <img src="{{ $asetBurgundy['crest'] }}" alt="" aria-hidden="true"
                        class="w-24 h-24 object-contain opacity-95">
                    <span
                        class="absolute burgundy-font-judul text-base font-bold tracking-widest text-[#F5E6C4]">{{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}</span>
                </div>
                <div class="relative z-10 space-y-2">
                    <p data-gsap="mekar" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E6C88C]">
                        {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</p>
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#FBF6F0]/84 leading-relaxed max-w-xs mx-auto">
                        {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.') }}
                    </p>
                </div>
                <div class="relative z-10 pt-3 border-t border-[#E6C88C]/25 space-y-1.5">
                    <p data-gsap="naik" data-gsap-delay="0.1"
                        class="text-[9.5px] uppercase tracking-[0.28em] text-[#E6C88C]/85">
                        {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                    <p data-gsap="mekar" data-gsap-delay="0.13"
                        class="font-kaligrafi text-5xl text-[#F5E6C4] leading-tight">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                    <p data-gsap="naik" data-gsap-delay="0.16"
                        class="text-[10.5px] uppercase tracking-[0.24em] text-[#FBF6F0]/75">
                        {{ $hashtagPasangan }}
                    </p>
                </div>
            </article>
        @endif
    </section>

    @include('komponen-undangan.footer-tema', [
        'gelap' => true,
        'warnaOrnamen' => '#E6C88C',
        'kelasLatar' =>
            'bg-gradient-to-b from-[#2B0A13] via-[#1F070D] to-[#140408] border-t border-[#E6C88C]/40 pb-28',
        'kelasTeks' => 'text-[#FBF6F0]/82',
        'kelasAksen' => 'text-[#F5E6C4]',
        'kelasTombol' =>
            'bg-white/6 text-[#F5E6C4] border border-[#E6C88C]/45 hover:-translate-y-0.5 hover:bg-[#E6C88C] hover:text-[#260910]',
    ])
</div>
