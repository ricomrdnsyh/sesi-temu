@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section id="elegan-amplop" data-layout-amplop data-kartu-tumpuk x-data="{ amplopTerbuka: false }"
        class="pearl-kartu-tumpuk relative bg-[#EBF0F7] px-4 pt-12 pb-28 overflow-hidden text-[#1E2530]">
        <div
            class="relative max-w-md mx-auto rounded-[1.65rem] bg-white border border-[#C2CDD9] px-5 sm:px-6 pt-7 pb-8 text-center shadow-xl kartu-3d efek-shimmer-kartu">
            <div class="relative z-10 space-y-5">
                <div class="space-y-1.5">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#556173]">
                        Tanda Kasih</p>
                    <h2 data-gsap="naik" data-gsap-delay="0.05"
                        class="pearl-font-judul text-3xl sm:text-[2.15rem] font-normal text-[#161B24]">
                        {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="text-xs text-[#3F4A5C]/85 leading-relaxed max-w-xs mx-auto">
                        {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:') }}
                    </p>
                </div>

                <div data-gsap="mekar" data-gsap-delay="0.10">
                    <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                        :aria-expanded="amplopTerbuka.toString()"
                        class="pearl-tombol-slate inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.16em] transition active:scale-95 cursor-pointer">
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                    <div class="h-px w-full bg-gradient-to-r from-transparent via-[#B8C4D4] to-transparent"
                        aria-hidden="true"></div>

                    @foreach ($undangan->daftarAmplop as $amplop)
                        @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                    @endforeach

                    @if ($alamatKado !== '')
                        @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'pearl-elegance'])
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu" data-kartu-tumpuk
    class="pearl-kartu-tumpuk relative bg-[#F7F9FC] px-4 pt-13 pb-28 border-b border-[#C7D0DC]/65 overflow-hidden text-[#1E2530]">
    <div class="max-w-md mx-auto">
        <div class="text-center space-y-2 mb-6">
            <div data-gsap="turun"
                class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#1E2530] border border-[#C7D0DC] shadow-sm">
                <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-8 h-8 object-contain opacity-95">
            </div>
            <h2 data-gsap="mekar" data-gsap-delay="0.05"
                class="pearl-font-judul text-3xl sm:text-4xl font-normal uppercase tracking-[0.1em] text-[#161B24]">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.08"
                class="text-xs text-[#3F4A5C]/85 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta konfirmasi
                kehadiran.
            </p>
        </div>

        <div data-gsap="naik"
            class="rounded-2xl bg-white border border-[#C2CDD9] p-5 sm:p-6 shadow-xl space-y-5 kartu-3d">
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
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Nama
                                Tamu</label>
                            <input type="text" x-model="namaTamu" required placeholder="Masukkan nama Anda"
                                class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">
                        </div>
                        <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Kehadiran</label>
                                <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">
                                    <option value="hadir">Hadir</option>
                                    <option value="ragu">Masih Ragu</option>
                                    <option value="tidak_hadir">Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Jumlah</label>
                                <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                    :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Ucapan
                                &amp; Doa</label>
                            <textarea x-model="ucapanDoa" rows="3" required
                                placeholder="Tuliskan ucapan &amp; doa terbaik untuk kedua mempelai..."
                                class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]"></textarea>
                        </div>
                        <button type="submit"
                            class="pearl-tombol-slate w-full rounded-full py-3 text-xs font-bold uppercase tracking-[0.18em] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                        <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                            class="text-xs font-semibold text-rose-700 text-center"></p>
                        <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                            class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] font-semibold text-emerald-800 text-center">
                        </p>
                    </form>

                    <div class="pt-4 border-t border-[#DCE3ED] space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="pearl-font-judul text-base font-normal tracking-wider text-[#161B24]">
                                Doa &amp; Ucapan (<span
                                    x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                            </h3>
                            <span class="text-[10px] uppercase tracking-wider text-[#556173]">Gulir untuk
                                lainnya</span>
                        </div>
                        <div x-ref="daftarUcapanScroll" data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                <div class="rounded-xl bg-[#F7F9FC] border p-3.5 space-y-1.5 transition"
                                    :class="ucapan.baru ? 'border-[#2D3646]/70 ring-1 ring-[#556173]/30' :
                                        'border-[#D4DDE8]'">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-xs text-[#161B24]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false,
                                                'bg-[#1E2530]/10 text-[#1E2530]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs text-[#3F4A5C] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#556173]/85" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @else
                @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                    <div
                        class="rounded-xl bg-[#F7F9FC] border border-[#C2CDD9] px-4 py-3 text-center text-xs font-semibold text-[#1E2530]">
                        Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci
                    </div>
                @else
                    <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }" method="POST"
                        action="{{ route('undangan.ucapan', $undangan->slug) }}" class="space-y-3.5 text-left">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Nama
                                Tamu</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}" required
                                class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">
                        </div>
                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Kehadiran</label>
                                <select name="status_kehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir</option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Jumlah</label>
                                <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                    min="1" max="20" :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#2D3646]">Ucapan
                                &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required
                                placeholder="Tuliskan ucapan &amp; doa terbaik untuk kedua mempelai..."
                                class="mt-1 w-full rounded-xl border border-[#C2CDD9] bg-[#F7F9FC] px-3.5 py-2.5 text-sm text-[#1E2530]">{{ old('ucapan_doa') }}</textarea>
                        </div>
                        <button type="submit"
                            class="pearl-tombol-slate w-full rounded-full py-3 text-xs font-bold uppercase tracking-[0.18em] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>
                @endif

                @php
                    $totalUcapanTampil =
                        (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                    $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                @endphp
                <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})" class="pt-4 border-t border-[#DCE3ED] space-y-3">
                    <h3 class="pearl-font-judul text-base font-normal tracking-wider text-[#161B24]">Doa &amp; Ucapan
                        (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)</h3>
                    <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                        @forelse ($undangan->bukuTamu as $ucapan)
                            <div class="rounded-xl bg-[#F7F9FC] border border-[#D4DDE8] p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-xs text-[#161B24]">{{ $ucapan->nama_tamu }}</p>
                                    <span
                                        class="rounded-full bg-[#1E2530]/10 px-2.5 py-0.5 text-[10px] font-semibold text-[#1E2530]">
                                        {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#3F4A5C] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-[#556173] text-center">Jadilah yang pertama memberikan doa restu.
                            </p>
                        @endforelse
                        <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                            <div class="rounded-xl bg-[#F7F9FC] border border-[#D4DDE8] p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-xs text-[#161B24]" x-text="ucapan.nama_tamu"></p>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                        :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#1E2530]/10 text-[#1E2530]')"
                                        x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                </div>
                                <p class="text-xs text-[#3F4A5C] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                <p class="text-[10px] text-[#556173]/85" x-text="ucapan.waktu"></p>
                            </div>
                        </template>
                    </div>
                    <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                        <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                            class="inline-flex items-center justify-center rounded-full border border-[#8D99AB] bg-[#F7F9FC] px-4 py-1.5 text-[11px] font-semibold text-[#1E2530] hover:bg-[#1E2530] hover:text-white transition cursor-pointer disabled:opacity-50">
                            <span x-text="sedangMemuat ? 'Memuat...' : 'Muat Lebih Banyak'"></span>
                        </button>
                    </div>
                    <p x-show="galatMuat" x-cloak x-text="galatMuat" class="text-[11px] text-rose-700 text-center">
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    <section data-kartu-tumpuk
        class="pearl-kartu-tumpuk relative bg-[#EBF0F7] px-4 pt-12 pb-28 space-y-6 overflow-hidden text-[#1E2530]">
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
            <div data-section-doa-pengantin="pearl"
                class="relative max-w-md mx-auto rounded-[1.65rem] bg-white border border-[#C2CDD9] p-6 text-center shadow-xl kartu-3d space-y-3.5">
                <div data-gsap="turun"
                    class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#1E2530] border border-[#C7D0DC] shadow-sm">
                    <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-8 h-8 object-contain opacity-95">
                </div>
                <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#556173]">
                    Doa Restu</p>
                <h2 data-gsap="naik" class="pearl-font-judul text-2xl sm:text-3xl font-normal text-[#161B24]">
                    {{ $doaPengantin['judul'] }}</h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05" class="text-xl leading-loose text-[#1E2530]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="font-serif italic text-sm sm:text-[15px] text-[#2D3646] leading-relaxed max-w-xs mx-auto">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                    <span class="h-px flex-1 bg-[#B8C4D4]"></span>
                    <span class="pearl-orb h-2 w-2 rounded-full"></span>
                    <span class="h-px flex-1 bg-[#B8C4D4]"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs text-[#3F4A5C] leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="pearl"
                class="max-w-md mx-auto rounded-[1.65rem] bg-[#1E2530] border border-[#3F4A5C] p-6 text-center text-[#F7F9FC] shadow-xl kartu-3d space-y-4">
                <div class="space-y-1">
                    <p data-gsap="turun" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#C7D0DC]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik" data-gsap-delay="0.05"
                        class="pearl-font-judul text-2xl font-normal text-white">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri" data-gsap-delay="0.08"
                            class="rounded-xl bg-white/6 border border-[#C7D0DC]/25 p-3.5 space-y-1">
                            <p
                                class="font-bold uppercase tracking-wider text-[#C7D0DC] text-[10px] pb-1 border-b border-white/14">
                                Pihak {{ $undangan->nama_panggilan_pria }}</p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#DCE3ED]/88 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.10"
                            class="rounded-xl bg-white/6 border border-[#C7D0DC]/25 p-3.5 space-y-1">
                            <p
                                class="font-bold uppercase tracking-wider text-[#C7D0DC] text-[10px] pb-1 border-b border-white/14">
                                Pihak {{ $undangan->nama_panggilan_wanita }}</p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#DCE3ED]/88 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

<div data-kartu-tumpuk class="pearl-kartu-tumpuk bg-[#F7F9FC]">
    <section data-layout-penutup="pearl" data-penutup-sinematik-elegan="pearl"
        class="relative px-4 pt-9 pb-11 overflow-hidden">
        @if ($urlFotoPenutup)
            <article
                class="relative max-w-md mx-auto min-h-[520px] rounded-2xl overflow-hidden border border-[#C2CDD9] shadow-[0_28px_56px_-18px_rgba(30,37,48,0.34)] flex flex-col justify-between bg-[#1E2530] kartu-3d efek-shimmer-kartu">
                <img src="{{ $urlFotoPenutup }}"
                    alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                    loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(22,27,36,0.38) 0%, rgba(22,27,36,0.06) 34%, rgba(22,27,36,0.72) 64%, rgba(15,19,26,0.96) 100%);">
                </div>

                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-xl border border-white/32 z-10"></span>

                <div data-gsap="turun" class="relative z-20 pt-6 px-6 flex items-center justify-between gap-2">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#161B24]/68 backdrop-blur-md border border-white/40 px-3 py-1 text-[9.5px] font-semibold uppercase tracking-[0.26em] text-white">
                        <span class="pearl-orb h-2 w-2 rounded-full"></span>
                        <span>{{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}</span>
                    </span>
                    <span
                        class="rounded-full bg-[#161B24]/68 backdrop-blur-md border border-white/35 px-3 py-1 text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#DCE3ED]">
                        {{ $tanggalTitik }}
                    </span>
                </div>

                <div class="relative z-20 mt-auto pt-24 pb-7 px-6 text-center space-y-4 text-white">
                    <div data-gsap="garis" class="flex items-center justify-center gap-3 px-6" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-white/70"></span>
                        <span class="pearl-orb h-2 w-2 rounded-full"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-white/70"></span>
                    </div>

                    <div class="space-y-1.5">
                        <p data-gsap="naik"
                            class="text-[9.5px] font-semibold uppercase tracking-[0.36em] text-[#DCE3ED]">
                            {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] text-white/88 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.') }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-white/24 flex flex-col items-center space-y-1.5">
                        <p data-gsap="naik" data-gsap-delay="0.1"
                            class="text-[9.5px] uppercase tracking-[0.28em] text-[#DCE3ED]/85">
                            {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                        <p data-gsap="mekar" data-gsap-delay="0.13"
                            class="font-kaligrafi text-[2.75rem] sm:text-5xl text-white leading-tight drop-shadow">
                            {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                        </p>
                        <p data-gsap="naik" data-gsap-delay="0.16"
                            class="text-[10.5px] uppercase tracking-[0.24em] text-[#DCE3ED]/80">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </article>
        @else
            <article
                class="relative max-w-md mx-auto rounded-2xl bg-white border border-[#C2CDD9] px-6 py-11 text-center shadow-xl space-y-5 kartu-3d efek-shimmer-kartu text-[#1E2530]">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-xl border border-[#DCE3ED]"></span>
                <div data-gsap="potret" class="relative z-10 mx-auto w-24 h-24 rounded-full bg-gradient-to-b from-[#2B3444] to-[#161B24] border border-[#C7D0DC] shadow-md flex items-center justify-center">
                    <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true"
                        class="w-22 h-22 object-contain opacity-95">
                    <span
                        class="absolute pearl-font-judul text-sm font-semibold tracking-widest text-white">{{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}</span>
                </div>
                <div class="relative z-10 space-y-2">
                    <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#556173]">
                        {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</p>
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#3F4A5C] leading-relaxed max-w-xs mx-auto">
                        {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.') }}
                    </p>
                </div>
                <div class="relative z-10 pt-3 border-t border-[#DCE3ED] space-y-1.5">
                    <p data-gsap="naik" data-gsap-delay="0.1"
                        class="text-[9.5px] uppercase tracking-[0.28em] text-[#556173]">
                        {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                    <p data-gsap="mekar" data-gsap-delay="0.13"
                        class="font-kaligrafi text-5xl text-[#161B24] leading-tight">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                    <p data-gsap="naik" data-gsap-delay="0.16"
                        class="text-[10.5px] uppercase tracking-[0.24em] text-[#556173]">
                        {{ $hashtagPasangan }}
                    </p>
                </div>
            </article>
        @endif
    </section>

    @include('komponen-undangan.footer-tema', [
        'gelap' => true,
        'warnaOrnamen' => '#C7D0DC',
        'kelasLatar' =>
            'bg-gradient-to-b from-[#232B38] via-[#181E28] to-[#10141B] border-t border-[#C7D0DC]/35 pb-28',
        'kelasTeks' => 'text-[#DCE3ED]/82',
        'kelasAksen' => 'text-white',
        'kelasTombol' =>
            'bg-white/6 text-white border border-[#C7D0DC]/40 hover:-translate-y-0.5 hover:bg-white hover:text-[#161B24]',
    ])
</div>
