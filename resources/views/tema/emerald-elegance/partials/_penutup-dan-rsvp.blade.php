@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section id="elegan-amplop" data-layout-amplop data-kartu-tumpuk x-data="{ amplopTerbuka: false }"
        class="emerald-kartu-tumpuk relative bg-[#0B2A22] px-4 pt-12 pb-28 overflow-hidden">
        <div
            class="relative max-w-md mx-auto rounded-[1.65rem] bg-gradient-to-b from-[#133F33] via-[#0E3127] to-[#081F18] border border-[#E5C98B]/48 px-5 sm:px-6 pt-7 pb-8 text-center shadow-2xl kartu-3d efek-shimmer-kartu">
            <div class="relative z-10 space-y-5">
                <div class="space-y-1.5">
                    <p data-gsap="turun" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                        Tanda Kasih</p>
                    <h2 data-gsap="naik" data-gsap-delay="0.05"
                        class="emerald-font-judul text-3xl sm:text-[2.25rem] font-bold text-white">
                        {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="text-xs text-[#E7F0EB]/82 leading-relaxed max-w-xs mx-auto">
                        {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah. Apabila berkenan memberikan tanda kasih, dapat melalui:') }}
                    </p>
                </div>

                <div data-gsap="mekar" data-gsap-delay="0.10">
                    <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                        :aria-expanded="amplopTerbuka.toString()"
                        class="emerald-tombol-emas inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.16em] transition active:scale-95 cursor-pointer">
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
                    <div class="h-px w-full bg-gradient-to-r from-transparent via-[#E5C98B]/45 to-transparent"
                        aria-hidden="true"></div>

                    @foreach ($undangan->daftarAmplop as $amplop)
                        @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                    @endforeach

                    @if ($alamatKado !== '')
                        @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'emerald-elegance'])
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu" data-kartu-tumpuk
    class="emerald-kartu-tumpuk relative bg-[#F4F7F4] px-4 pt-13 pb-28 border-b border-[#C7AE76]/55 overflow-hidden text-[#0B2A22]">
    <div class="max-w-md mx-auto">
        <div class="text-center space-y-2 mb-6">
            <div data-gsap="turun"
                class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#0B2A22] border border-[#E5C98B]/60 shadow-sm">
                <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-8 h-8 object-contain opacity-95">
            </div>
            <h2 data-gsap="mekar" data-gsap-delay="0.05"
                class="emerald-font-judul text-3xl sm:text-4xl font-bold uppercase tracking-[0.1em] text-[#0B2A22]">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.08"
                class="text-xs text-[#2F4D44]/82 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta konfirmasi
                kehadiran.
            </p>
        </div>

        <div data-gsap="naik"
            class="rounded-2xl bg-white border border-[#C7AE76]/60 p-5 sm:p-6 shadow-xl space-y-5 kartu-3d">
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
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Nama
                                Tamu</label>
                            <input type="text" x-model="namaTamu" required placeholder="Masukkan nama Anda"
                                class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">
                        </div>
                        <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Kehadiran</label>
                                <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">
                                    <option value="hadir">Hadir</option>
                                    <option value="ragu">Masih Ragu</option>
                                    <option value="tidak_hadir">Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Jumlah</label>
                                <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                    :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Ucapan
                                &amp; Doa</label>
                            <textarea x-model="ucapanDoa" rows="3" required
                                placeholder="Tuliskan ucapan &amp; doa terbaik untuk kedua mempelai..."
                                class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]"></textarea>
                        </div>
                        <button type="submit"
                            class="emerald-tombol-zamrud w-full rounded-full py-3 text-xs font-bold uppercase tracking-[0.18em] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                        <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                            class="text-xs font-semibold text-rose-700 text-center"></p>
                        <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                            class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] font-semibold text-emerald-800 text-center">
                        </p>
                    </form>

                    <div class="pt-4 border-t border-[#C7AE76]/55 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="emerald-font-judul text-base font-bold tracking-wider text-[#0B2A22]">
                                Doa &amp; Ucapan (<span
                                    x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                            </h3>
                            <span class="text-[10px] uppercase tracking-wider text-[#1D5646]">Gulir untuk
                                lainnya</span>
                        </div>
                        <div x-ref="daftarUcapanScroll" data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                <div class="rounded-xl bg-[#F4F7F4] border p-3.5 space-y-1.5 transition"
                                    :class="ucapan.baru ? 'border-[#144336]/70 ring-1 ring-[#1D5646]/30' :
                                        'border-[#C7AE76]/55'">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-xs text-[#0B2A22]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false,
                                                'bg-[#144336]/12 text-[#144336]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs text-[#2F4D44]/85 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#1D5646]/80" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @else
                @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                    <div
                        class="rounded-xl bg-[#F4F7F4] border border-[#C7AE76]/60 px-4 py-3 text-center text-xs font-semibold text-[#0F352A]">
                        Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci
                    </div>
                @else
                    <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }" method="POST"
                        action="{{ route('undangan.ucapan', $undangan->slug) }}" class="space-y-3.5 text-left">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Nama
                                Tamu</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}" required
                                class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">
                        </div>
                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Kehadiran</label>
                                <select name="status_kehadiran" x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir</option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Berhalangan</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Jumlah</label>
                                <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                    min="1" max="20" :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#144336]">Ucapan
                                &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required
                                placeholder="Tuliskan ucapan &amp; doa terbaik untuk kedua mempelai..."
                                class="mt-1 w-full rounded-xl border border-[#C7AE76]/65 bg-[#F4F7F4] px-3.5 py-2.5 text-sm text-[#0B2A22]">{{ old('ucapan_doa') }}</textarea>
                        </div>
                        <button type="submit"
                            class="emerald-tombol-zamrud w-full rounded-full py-3 text-xs font-bold uppercase tracking-[0.18em] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>
                @endif

                @php
                    $totalUcapanTampil =
                        (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                    $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                @endphp
                <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})" class="pt-4 border-t border-[#C7AE76]/55 space-y-3">
                    <h3 class="emerald-font-judul text-base font-bold tracking-wider text-[#0B2A22]">Doa &amp; Ucapan
                        (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)</h3>
                    <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                        @forelse ($undangan->bukuTamu as $ucapan)
                            <div class="rounded-xl bg-[#F4F7F4] border border-[#C7AE76]/55 p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-xs text-[#0B2A22]">{{ $ucapan->nama_tamu }}</p>
                                    <span
                                        class="rounded-full bg-[#144336]/12 px-2.5 py-0.5 text-[10px] font-semibold text-[#144336]">
                                        {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#2F4D44]/85 leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-[#2F4D44]/65 text-center">Jadilah yang pertama memberikan doa restu.
                            </p>
                        @endforelse
                        <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                            <div class="rounded-xl bg-[#F4F7F4] border border-[#C7AE76]/55 p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-xs text-[#0B2A22]" x-text="ucapan.nama_tamu"></p>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                        :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#144336]/12 text-[#144336]')"
                                        x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                </div>
                                <p class="text-xs text-[#2F4D44]/85 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                <p class="text-[10px] text-[#1D5646]/80" x-text="ucapan.waktu"></p>
                            </div>
                        </template>
                    </div>
                    <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                        <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                            class="inline-flex items-center justify-center rounded-full border border-[#1D5646]/45 bg-[#F4F7F4] px-4 py-1.5 text-[11px] font-semibold text-[#0B2A22] hover:bg-[#0B2A22] hover:text-[#F4E4BC] transition cursor-pointer disabled:opacity-50">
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
        class="emerald-kartu-tumpuk relative bg-[#0B2A22] px-4 pt-12 pb-28 space-y-6 overflow-hidden">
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
            <div data-section-doa-pengantin="emerald"
                class="relative max-w-md mx-auto rounded-[1.65rem] bg-gradient-to-b from-[#133F33] via-[#0E3127] to-[#081F18] border border-[#E5C98B]/48 p-6 text-center shadow-xl kartu-3d space-y-3.5">
                <img data-gsap="turun" src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true"
                    loading="lazy" decoding="async" class="w-11 h-11 mx-auto object-contain opacity-95">
                <p data-gsap="mekar" class="text-[10px] font-semibold uppercase tracking-[0.36em] text-[#E5C98B]">
                    Doa Restu</p>
                <h2 data-gsap="naik" class="emerald-font-judul text-2xl sm:text-3xl font-bold text-white">
                    {{ $doaPengantin['judul'] }}</h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05" class="text-xl leading-loose text-[#F4E4BC]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="font-serif italic text-sm sm:text-[15px] text-[#F4E4BC] leading-relaxed max-w-xs mx-auto">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                    <span class="h-px flex-1 bg-[#E5C98B]/45"></span>
                    <span class="text-[9px] text-[#E5C98B]">&#10022;</span>
                    <span class="h-px flex-1 bg-[#E5C98B]/45"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs text-[#E7F0EB]/82 leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="emerald"
                class="max-w-md mx-auto rounded-[1.65rem] bg-[#133F33]/88 border border-[#E5C98B]/42 p-6 text-center text-[#F6F8F5] shadow-xl kartu-3d space-y-4">
                <div class="space-y-1">
                    <p data-gsap="turun" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik" data-gsap-delay="0.05"
                        class="emerald-font-judul text-2xl font-bold text-white">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri" data-gsap-delay="0.08"
                            class="rounded-xl bg-[#071D17]/70 border border-[#E5C98B]/32 p-3.5 space-y-1">
                            <p
                                class="font-bold uppercase tracking-wider text-[#E5C98B] text-[10px] pb-1 border-b border-[#E5C98B]/24">
                                Pihak {{ $undangan->nama_panggilan_pria }}</p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#E7F0EB]/88 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.10"
                            class="rounded-xl bg-[#071D17]/70 border border-[#E5C98B]/32 p-3.5 space-y-1">
                            <p
                                class="font-bold uppercase tracking-wider text-[#E5C98B] text-[10px] pb-1 border-b border-[#E5C98B]/24">
                                Pihak {{ $undangan->nama_panggilan_wanita }}</p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#E7F0EB]/88 leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

<div data-kartu-tumpuk class="emerald-kartu-tumpuk bg-[#071D17]">
    <section data-layout-penutup="emerald" data-penutup-sinematik-elegan="emerald"
        class="relative px-4 pt-9 pb-11 overflow-hidden">
        @if ($urlFotoPenutup)
            <article
                class="relative max-w-md mx-auto min-h-[520px] rounded-2xl overflow-hidden border border-[#E5C98B]/48 shadow-[0_28px_60px_-16px_rgba(3,14,11,0.92)] flex flex-col justify-between bg-[#0B2A22] kartu-3d efek-shimmer-kartu">
                <img src="{{ $urlFotoPenutup }}"
                    alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                    loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(7,29,23,0.46) 0%, rgba(7,29,23,0.08) 34%, rgba(11,42,34,0.76) 64%, rgba(5,21,16,0.97) 100%);">
                </div>

                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-xl border border-[#E5C98B]/34 z-10"></span>

                <div data-gsap="turun" class="relative z-20 pt-6 px-6 flex items-center justify-between gap-2">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-[#071D17]/68 backdrop-blur-md border border-[#E5C98B]/48 px-3 py-1 text-[9.5px] font-semibold uppercase tracking-[0.26em] text-[#F4E4BC]">
                        <span class="text-[8px] text-[#E5C98B]">&#10022;</span>
                        <span>{{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}</span>
                    </span>
                    <span
                        class="rounded-full bg-[#071D17]/68 backdrop-blur-md border border-[#E5C98B]/38 px-3 py-1 text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#F4E4BC]">
                        {{ $tanggalTitik }}
                    </span>
                </div>

                <div class="relative z-20 mt-auto pt-24 pb-7 px-6 text-center space-y-4 text-[#F6F8F5]">
                    <div data-gsap="garis" class="flex items-center justify-center gap-3 px-6" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/72"></span>
                        <span class="text-[9px] text-[#E5C98B]">&#10022;</span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/72"></span>
                    </div>

                    <div class="space-y-1.5">
                        <p data-gsap="naik"
                            class="text-[9.5px] font-semibold uppercase tracking-[0.36em] text-[#E5C98B]">
                            {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] text-[#E7F0EB]/88 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.') }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-[#E5C98B]/28 flex flex-col items-center space-y-1.5">
                        <p data-gsap="naik" data-gsap-delay="0.1"
                            class="text-[9.5px] uppercase tracking-[0.28em] text-[#E5C98B]/85">
                            {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                        <p data-gsap="mekar" data-gsap-delay="0.13"
                            class="font-kaligrafi text-[2.75rem] sm:text-5xl text-white leading-tight drop-shadow">
                            {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                        </p>
                        <p data-gsap="naik" data-gsap-delay="0.16"
                            class="text-[10.5px] uppercase tracking-[0.24em] text-[#F4E4BC]/80">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </article>
        @else
            <article
                class="relative max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#133F33] via-[#0C2E25] to-[#081F18] border border-[#E5C98B]/48 px-6 py-11 text-center shadow-2xl space-y-5 kartu-3d efek-shimmer-kartu">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-xl border border-[#E5C98B]/24"></span>
                <div data-gsap="potret" class="relative z-10 mx-auto w-24 h-24 flex items-center justify-center">
                    <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true"
                        class="w-24 h-24 object-contain opacity-95">
                    <span
                        class="absolute emerald-font-judul text-sm font-bold tracking-widest text-[#F4E4BC]">{{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}</span>
                </div>
                <div class="relative z-10 space-y-2">
                    <p data-gsap="mekar" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                        {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}</p>
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#E7F0EB]/86 leading-relaxed max-w-xs mx-auto">
                        {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada malam bahagia kami.') }}
                    </p>
                </div>
                <div class="relative z-10 pt-3 border-t border-[#E5C98B]/28 space-y-1.5">
                    <p data-gsap="naik" data-gsap-delay="0.1"
                        class="text-[9.5px] uppercase tracking-[0.28em] text-[#E5C98B]/85">
                        {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}</p>
                    <p data-gsap="mekar" data-gsap-delay="0.13"
                        class="font-kaligrafi text-5xl text-white leading-tight">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                    <p data-gsap="naik" data-gsap-delay="0.16"
                        class="text-[10.5px] uppercase tracking-[0.24em] text-[#F4E4BC]/78">
                        {{ $hashtagPasangan }}
                    </p>
                </div>
            </article>
        @endif
    </section>

    @include('komponen-undangan.footer-tema', [
        'gelap' => true,
        'warnaOrnamen' => '#E5C98B',
        'kelasLatar' =>
            'bg-gradient-to-b from-[#0E3127] via-[#082019] to-[#04120E] border-t border-[#E5C98B]/38 pb-28',
        'kelasTeks' => 'text-[#E7F0EB]/82',
        'kelasAksen' => 'text-[#F4E4BC]',
        'kelasTombol' =>
            'bg-white/6 text-[#F4E4BC] border border-[#E5C98B]/45 hover:-translate-y-0.5 hover:bg-[#E5C98B] hover:text-[#071D17]',
    ])
</div>
