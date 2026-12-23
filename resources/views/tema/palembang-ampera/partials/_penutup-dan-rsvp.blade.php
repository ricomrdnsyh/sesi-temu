@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Kartu Watikah Gading Berlis Tumpal Emas di Atas Latar Hero --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C89B3C]/90 bg-[#FFFDF9]/96 px-6 py-9 text-center text-[#4A121C] shadow-[0_24px_48px_-20px_rgba(48,6,13,0.34)] space-y-4 kartu-3d overflow-hidden">
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-88 palembang-lis-tumpal" style="background-size: 30px 16px;"></div>

            <div class="relative z-10 space-y-1 pt-2">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#A67C2E]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.4rem] sm:text-[2.6rem] tracking-[0.01em] text-[#4A121C] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetPalembang['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-42 mx-auto pt-0.5 opacity-96">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#6E4A45] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="palembang-tombol-marun palembang-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#F8E3A0]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#F8E3A0] transition-transform duration-300"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'palembang-ampera'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Panggung Beludru Marun Songket Emas + Kartu Watikah Gading --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#4A0B15] via-[#5E101D] to-[#380710] shadow-[0_0_0_2px_#4A0B15] text-[#FFF8E8] py-14 px-5 overflow-hidden border-y border-[#E8C56E]/60">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-80 palembang-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 16%, rgba(0,0,0,0.92) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 16%, rgba(0,0,0,0.92) 84%, transparent 100%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-10 palembang-lis-tumpal"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] z-10 palembang-lis-tumpal-bawah"></div>

    <div class="relative z-10 max-w-md mx-auto pt-2">
        <div class="text-center space-y-2">
            <img src="{{ $asetPalembang['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-42 mx-auto opacity-96 drop-shadow-[0_4px_12px_rgba(16,2,4,0.75)]">
            <h2 data-gsap="mekar"
                class="palembang-serif text-3xl sm:text-4xl font-bold uppercase tracking-[0.12em] text-[#FFFBF0] leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#F5E6C8]/90 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#E8C56E]/85 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FFFDF9]/98 p-5 sm:p-6 text-[#4A121C] shadow-[0_22px_48px_-18px_rgba(16,2,4,0.68)] border-[1.5px] border-[#E8C56E]/88 overflow-hidden kartu-3d">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 palembang-songket-terang"></div>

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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-4 py-2.5 text-sm text-[#4A121C] focus:border-[#8B1D2C] focus:bg-white focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-3.5 py-2.5 text-sm text-[#4A121C] focus:border-[#8B1D2C] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-3.5 py-2.5 text-sm text-[#4A121C] focus:border-[#8B1D2C] focus:bg-white focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-4 py-2.5 text-sm text-[#4A121C] focus:border-[#8B1D2C] focus:bg-white focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-[#8F1B2B] via-[#6B1120] to-[#8F1B2B] border border-[#E8C56E]/75 px-6 py-3 text-sm font-semibold text-[#FFF8E8] hover:brightness-105 transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#C89B3C]/55 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="palembang-serif text-base font-bold text-[#4A121C]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#A67C2E]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-[#FDFBF6] space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#8B1D2C]/75 ring-1 ring-[#F4DFC0]/90' : 'border-[#C89B3C]/55'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#4A121C]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#8B1D2C]/14 text-[#6E1420]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#6E4A45] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#A67C2E]" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }"
                        @if (!empty($rsvpHanyaPratinjau)) data-pratinjau-rsvp="1" inert aria-disabled="true" title="Mode pratinjau — formulir RSVP hanya untuk tampilan" @else action="{{ route('undangan.ucapan', $undangan->slug) }}" method="POST" @endif
                        class="space-y-3.5 text-left">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Nama Lengkap</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                required placeholder="Nama Anda"
                                class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-4 py-2.5 text-sm text-[#4A121C]">
                        </div>

                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Kehadiran</label>
                                <select name="status_kehadiran" data-select2-variant="inherit"
                                    x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-3.5 py-2.5 text-sm text-[#4A121C]">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir</option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Hadir</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Jumlah</label>
                                <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                    min="1" max="20" :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-3.5 py-2.5 text-sm text-[#4A121C]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#4A121C]/85">Ucapan &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required placeholder="Tulis ucapan &amp; doa terbaik..."
                                class="mt-1 w-full rounded-xl border border-[#C89B3C]/80 bg-[#FDFBF6] px-4 py-2.5 text-sm text-[#4A121C]">{{ old('ucapan_doa') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-[#8F1B2B] via-[#6B1120] to-[#8F1B2B] border border-[#E8C56E]/75 px-6 py-3 text-sm font-semibold text-[#FFF8E8] hover:brightness-105 transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>

                    @php
                        $totalUcapanTampil =
                            (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#C89B3C]/55 space-y-3">
                        <h3 class="palembang-serif text-base font-bold text-[#4A121C]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#C89B3C]/55 bg-[#FDFBF6] space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4A121C]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#8B1D2C]/14 text-[#6E1420]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#6E4A45] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#6E4A45]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#C89B3C]/55 bg-[#FDFBF6] space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4A121C]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#8B1D2C]/14 text-[#6E1420]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#6E4A45] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#A67C2E]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#C89B3C]/80 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#4A121C] hover:bg-[#FAF4E8] transition cursor-pointer disabled:opacity-50">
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
    {{-- Doa Pengantin & Turut Mengundang: Kartu Watikah Gading Songket di Atas Latar Hero --}}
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
            <div data-section-doa-pengantin="palembang"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#C89B3C]/90 bg-gradient-to-b from-[#FFFDF9] via-[#FBF6EC] to-[#F4E9D6] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(48,6,13,0.34)] kartu-3d space-y-3.5 overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-85 palembang-lis-tumpal" style="background-size: 30px 16px;"></div>
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[16px] opacity-85 palembang-lis-tumpal-bawah" style="background-size: 30px 16px;"></div>

                <div data-gsap="turun" class="relative z-10 pt-2">
                    <img src="{{ $asetPalembang['garland'] }}" alt="" loading="lazy" decoding="async"
                        class="w-44 mx-auto opacity-96 animasi-melayang">
                </div>
                <p data-gsap="mekar"
                    class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#A67C2E]">
                    Doa Restu
                </p>
                <h2 data-gsap="naik"
                    class="relative z-10 palembang-serif text-[1.85rem] sm:text-[2.1rem] font-bold text-[#4A121C] leading-tight">
                    {{ $doaPengantin['judul'] }}
                </h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05"
                        class="relative z-10 text-xl leading-loose text-[#4A121C]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 palembang-serif italic text-sm sm:text-[15px] font-bold text-[#8B1D2C] leading-relaxed">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C89B3C]"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#8B1D2C]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C89B3C]"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.1"
                    class="relative z-10 text-xs text-[#6E4A45] leading-relaxed max-w-xs mx-auto pb-1">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="palembang"
                class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#F4E9D6] via-[#FBF6EC] to-[#FFFDF9] border-[1.5px] border-[#C89B3C]/90 px-6 py-8 text-center text-[#4A121C] shadow-[0_24px_48px_-20px_rgba(48,6,13,0.34)] kartu-3d space-y-4 overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-85 palembang-lis-tumpal" style="background-size: 30px 16px;"></div>

                <div class="relative z-10 space-y-1 pt-2">
                    <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" data-gsap="turun" class="w-42 mx-auto pb-0.5 drop-shadow-xs">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#A67C2E]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik"
                        class="palembang-serif text-[1.85rem] sm:text-[2.1rem] font-bold text-[#4A121C] leading-tight">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div
                    class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri"
                            class="rounded-2xl bg-white/95 border border-[#C89B3C]/70 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#A67C2E] text-[10px] pb-1.5 border-b border-[#C89B3C]/45">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#6E4A45] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06"
                            class="rounded-2xl bg-white/95 border border-[#C89B3C]/70 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#8B1D2C] text-[10px] pb-1.5 border-b border-[#C89B3C]/45">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#6E4A45] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Panggung Beludru Marun Songket Emas + Bingkai Keepsake & Rumah Limas Palembang --}}
<section data-layout-penutup="palembang"
    class="relative z-10 bg-gradient-to-b from-[#4A0B15] via-[#5E101D] to-[#2E050C] text-[#FFF8E8] px-5 pt-14 pb-24 sm:pb-28 overflow-hidden border-t border-[#E8C56E]/65">
    @if ($urlFotoPenutup)
        <img src="{{ $urlFotoPenutup }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.10] scale-105 blur-[2px]">
    @endif
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-82 palembang-songket-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 78% 48% at 50% 28%, rgba(244,220,148,0.20) 0%, rgba(139,29,44,0.16) 46%, transparent 74%);">
    </div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-10 palembang-lis-tumpal"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] z-20 palembang-lis-tumpal-bawah"></div>

    <div class="relative z-20 max-w-md mx-auto text-center space-y-7 pt-2">
        <div class="space-y-2">
            <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-42 mx-auto opacity-96 drop-shadow-[0_4px_12px_rgba(16,2,4,0.75)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#F4DC94]/90"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#F4DC94]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#F4DC94]/90"></span>
            </div>
        </div>

        <div data-gsap="potret" class="relative mx-auto max-w-[304px] py-2">
            <img src="{{ $asetPalembang['limas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -bottom-4 -left-5 w-28 z-30 drop-shadow-[0_8px_16px_rgba(16,2,4,0.75)]">

            <div
                class="relative rounded-[1.85rem] p-2.5 border border-[#E8C56E]/80 bg-[#2A050B]/70 backdrop-blur-xs shadow-[0_24px_48px_-16px_rgba(16,2,4,0.75)] kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute top-2 left-2 h-1.5 w-1.5 rotate-45 bg-[#F4DC94]"></span>
                <span aria-hidden="true" class="pointer-events-none absolute top-2 right-2 h-1.5 w-1.5 rotate-45 bg-[#F4DC94]"></span>
                <span aria-hidden="true" class="pointer-events-none absolute bottom-2 left-2 h-1.5 w-1.5 rotate-45 bg-[#F4DC94]"></span>
                <span aria-hidden="true" class="pointer-events-none absolute bottom-2 right-2 h-1.5 w-1.5 rotate-45 bg-[#F4DC94]"></span>

                <div
                    class="relative rounded-[1.3rem] bg-[#FFFDF9] p-2.5 pb-4 border border-[#E8C56E]/90 shadow-[0_12px_26px_-10px_rgba(16,2,4,0.5)]">
                    <div class="relative overflow-hidden rounded-[0.95rem] aspect-[4/3.65] bg-[#3B0811]">
                        @if ($urlFotoPenutup)
                            <img src="{{ $urlFotoPenutup }}"
                                alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_18%]">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-b from-[#5E101D] via-[#4A0B15] to-[#2E050C] text-[#F8E3A0] flex flex-col items-center justify-center gap-1.5">
                                <span class="text-[9px] uppercase tracking-[0.3em] text-[#F4DC94]">
                                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                                </span>
                                <span class="palembang-serif text-4xl font-bold tracking-wider text-[#FFFBF0]">
                                    {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        @endif
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-[0.65rem] border border-[#F4DC94]/60"></span>
                    </div>

                    <div class="relative z-20 -mt-4 flex justify-center">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#8F1B2B] via-[#6B1120] to-[#4B0A15] border-2 border-[#E8C56E] px-4 py-1 text-[10px] palembang-serif font-bold tracking-[0.2em] text-[#F8E3A0] shadow-[0_8px_18px_-5px_rgba(48,6,13,0.65)]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-sm font-normal text-[#FFFBF0] leading-none">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </span>
                    </div>

                    <div class="pt-2.5 px-3 text-center space-y-0.5">
                        <div class="flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#C89B3C]"></span>
                            <p class="palembang-serif italic text-[11.5px] font-semibold text-[#4A121C]">
                                Forever Grateful
                            </p>
                            <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#C89B3C]"></span>
                        </div>
                        <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#8B1D2C]">
                            {{ $undangan->nama_panggilan_pria }} &bull; {{ $undangan->nama_panggilan_wanita }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-20 space-y-4 px-2">
            <p data-gsap="teks"
                class="palembang-serif italic text-[13.5px] sm:text-[14.5px] text-[#F5E6C8] leading-[1.9] max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami mengucapkan terima kasih yang setulus-tulusnya.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-12 pt-0.5" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#F4DC94]/80"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#F4DC94]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#F4DC94]/80"></span>
            </div>

            <div class="space-y-2 pt-1">
                <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#F4DC94]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[3.2rem] sm:text-[3.55rem] text-[#FFFBF0] leading-[1.06] drop-shadow-[0_4px_16px_rgba(16,2,4,0.8)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <div data-gsap="naik" data-gsap-delay="0.10" class="pt-1">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-[#E8C56E]/80 bg-[#2A050B]/80 backdrop-blur-xs px-4 py-1 text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#F8E3A0]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F4DC94]"></span>
                        <span>{{ $hashtagPasangan }}</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F4DC94]"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#E8C56E',
    'kelasLatar' => 'bg-gradient-to-b from-[#2E050C] via-[#240409] to-[#1A0307] border-t border-[#E8C56E]/45',
    'kelasTeks' => 'text-[#F5E6C8]/85',
    'kelasAksen' => 'text-[#F4DC94]',
    'kelasTombol' =>
        'bg-[#4A0B15] text-[#F8E3A0] border border-[#E8C56E]/65 hover:-translate-y-0.5 hover:bg-[#5E101D]',
])
