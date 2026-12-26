@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    {{-- Amplop Digital: Tanpa Latar Solid (Latar Istana Hero Terlihat Jelas di Belakang Kartu) --}}
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-4 sm:px-5">
        <div
            class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#DFC378]/92 bg-[#FFFDF6] px-6 py-9 text-center text-[#4E3912] shadow-[0_24px_48px_-20px_rgba(146,108,24,0.24)] space-y-4 kartu-3d overflow-hidden">
            <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 left-1 w-14 sm:w-16 opacity-62">
            <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-1 right-1 w-14 sm:w-16 -scale-x-100 opacity-62">

            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#B38524]">
                    Tanda Kasih
                </p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.4rem] sm:text-[2.6rem] tracking-[0.01em] text-[#4E3912] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <img src="{{ $asetGolden['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-34 mx-auto pt-0.5 opacity-95">
            </div>

            <p data-gsap="teks" data-gsap-delay="0.06"
                class="relative z-10 text-xs sm:text-sm text-[#725620] leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i adalah karunia terindah bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09" class="relative z-10 pt-1">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="golden-tombol-emas golden-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition cursor-pointer active:scale-95">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#FFF8E2]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span x-text="amplopTerbuka ? 'Tutup Amplop Digital' : 'Buka Amplop Digital'">Buka Amplop
                        Digital</span>
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#FFF8E2] transition-transform duration-300"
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
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'golden-floral'])
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Buku Tamu & RSVP: Panggung Soft Butter-Yellow Rose + Kartu Ivory Pearl --}}
<section id="buku-tamu"
    class="relative bg-gradient-to-b from-[#F3DF9F] via-[#EBD185] to-[#E1C26E] shadow-[0_0_0_2px_#F3DF9F] text-[#4E3912] py-14 px-5 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-74 golden-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-75">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-75">

    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetGolden['mahkota'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-34 mx-auto opacity-95 drop-shadow-xs">
            <h2 data-gsap="mekar"
                class="golden-serif text-3xl sm:text-4xl font-bold uppercase tracking-[0.12em] text-[#4A350E] leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#5A4215] max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#9E741C]/65 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FFFDF6]/97 p-5 sm:p-6 text-[#4E3912] shadow-[0_24px_48px_-16px_rgba(124,88,18,0.28)] border border-[#CFA84C]/80 overflow-hidden kartu-3d">
            <img src="{{ $asetGolden['latar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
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
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Nama Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-4 py-2.5 text-sm text-[#4E3912] focus:border-[#C2922B] focus:outline-none"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-3.5 py-2.5 text-sm text-[#4E3912] focus:border-[#C2922B] focus:outline-none">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                        :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-3.5 py-2.5 text-sm text-[#4E3912] focus:border-[#C2922B] focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Ucapan &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-4 py-2.5 text-sm text-[#4E3912] focus:border-[#C2922B] focus:outline-none"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-[#D9AE47] via-[#C2922B] to-[#D9AE47] px-6 py-3 text-sm font-semibold text-[#FFFDF6] shadow-md hover:brightness-105 transition cursor-pointer active:scale-[0.99]">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center"></p>
                        </form>

                        <div class="pt-5 border-t border-[#DFC378]/65 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="golden-serif text-base font-bold text-[#4E3912]">
                                    Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#B38524]">Gulir untuk lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/95 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#C2922B]/80 ring-1 ring-[#F3DF9F]' : 'border-[#DFC378]/60'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#4E3912]" x-text="ucapan.nama_tamu"></p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#F5E4AE]/65 text-[#6E4F16]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#725620] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#B38524]" x-text="ucapan.waktu"></p>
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
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Nama Lengkap</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                required placeholder="Nama Anda"
                                class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-4 py-2.5 text-sm text-[#4E3912]">
                        </div>

                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Kehadiran</label>
                                <select name="status_kehadiran" data-select2-variant="inherit"
                                    x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-3.5 py-2.5 text-sm text-[#4E3912]">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir</option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Hadir</option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Jumlah</label>
                                <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}"
                                    min="1" max="20" :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-3.5 py-2.5 text-sm text-[#4E3912]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#5C4312]">Ucapan &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required placeholder="Tulis ucapan &amp; doa terbaik..."
                                class="mt-1 w-full rounded-xl border border-[#DFC378]/85 bg-white px-4 py-2.5 text-sm text-[#4E3912]">{{ old('ucapan_doa') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-[#D9AE47] via-[#C2922B] to-[#D9AE47] px-6 py-3 text-sm font-semibold text-[#FFFDF6] shadow-md hover:brightness-105 transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>

                    @php
                        $totalUcapanTampil =
                            (int) ($totalBukuTamu ?? ($undangan->buku_tamu_count ?? $undangan->bukuTamu->count()));
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#DFC378]/65 space-y-3">
                        <h3 class="golden-serif text-base font-bold text-[#4E3912]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div class="rounded-2xl p-4 border border-[#DFC378]/60 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4E3912]">{{ $ucapan->nama_tamu }}</p>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#F5E4AE]/65 text-[#6E4F16]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#725620] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#725620]/75">Jadilah yang pertama memberikan doa restu.</p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#DFC378]/60 bg-white/95 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4E3912]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#F5E4AE]/65 text-[#6E4F16]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#725620] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#B38524]" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#C2922B]/50 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#5C4312] hover:bg-[#C2922B] hover:text-white transition cursor-pointer disabled:opacity-50">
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
    {{-- Doa Pengantin & Turut Mengundang: Tanpa Latar Solid (Latar Istana Hero Terlihat Jelas) --}}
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
            <div data-section-doa-pengantin="golden"
                class="relative max-w-md mx-auto rounded-[2rem] border-[1.5px] border-[#DFC378]/92 bg-gradient-to-b from-[#FFFDF6] via-[#FBF6E6] to-[#FAF1D4] px-6 py-8 text-center shadow-[0_24px_48px_-20px_rgba(146,108,24,0.24)] kartu-3d space-y-3.5 overflow-hidden">
                <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -left-2 w-15 -scale-y-100 opacity-50">
                <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -bottom-2 -right-2 w-15 -scale-x-100 -scale-y-100 opacity-50">

                <div data-gsap="turun" class="relative z-10">
                    <img src="{{ $asetGolden['garland'] }}" alt="" loading="lazy" decoding="async"
                        class="w-38 mx-auto opacity-95 animasi-melayang">
                </div>
                <p data-gsap="mekar"
                    class="relative z-10 text-[10px] font-bold uppercase tracking-[0.36em] text-[#B38524]">
                    Doa Restu
                </p>
                <h2 data-gsap="naik"
                    class="relative z-10 golden-serif text-[1.85rem] sm:text-[2.1rem] font-bold text-[#4E3912] leading-tight">
                    {{ $doaPengantin['judul'] }}
                </h2>
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.05"
                        class="relative z-10 text-xl leading-loose text-[#4E3912]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 golden-serif italic text-sm sm:text-[15px] font-bold text-[#946A17] leading-relaxed">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <div data-gsap="garis" class="relative z-10 flex items-center justify-center gap-3 px-10"
                    aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#DFC378]"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#C2922B]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#DFC378]"></span>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.1"
                    class="relative z-10 text-xs text-[#725620] leading-relaxed max-w-xs mx-auto">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="golden"
                class="relative max-w-md mx-auto rounded-[2rem] bg-gradient-to-b from-[#FAF1D4] via-[#FBF6E6] to-[#FFFDF6] border-[1.5px] border-[#DFC378]/92 px-6 py-8 text-center text-[#4E3912] shadow-[0_24px_48px_-20px_rgba(146,108,24,0.24)] kartu-3d space-y-4 overflow-hidden">
                <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 left-0 w-18 opacity-55">
                <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 right-0 w-18 -scale-x-100 opacity-55">

                <div class="relative z-10 space-y-1">
                    <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5 drop-shadow-xs">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#B38524]">
                        Keluarga Besar</p>
                    <h2 data-gsap="naik"
                        class="golden-serif text-[1.85rem] sm:text-[2.1rem] font-bold text-[#4E3912] leading-tight">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}</h2>
                </div>
                <div
                    class="relative z-10 grid grid-cols-1 {{ !empty($turutPria) && !empty($turutWanita) ? 'sm:grid-cols-2' : '' }} gap-3 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri"
                            class="rounded-2xl bg-white/95 border border-[#DFC378]/75 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#4E3912] text-[10px] pb-1.5 border-b border-[#DFC378]/55">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#725620] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" data-gsap-delay="0.06"
                            class="rounded-2xl bg-white/95 border border-[#DFC378]/75 p-4 space-y-1 shadow-2xs">
                            <p
                                class="font-bold uppercase tracking-wider text-[#B38524] text-[10px] pb-1.5 border-b border-[#DFC378]/55">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#725620] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Panggung Soft Butter-Yellow Rose + Bingkai Keepsake Ivory & Mekar Mawar Kuning --}}
<section data-layout-penutup="golden"
    class="relative z-10 bg-gradient-to-b from-[#F3DF9F] via-[#EAD083] to-[#DFBD66] text-[#4E3912] px-5 pt-12 pb-36 sm:pb-40 overflow-hidden border-t border-[#FFFDF6]/65">
    @if ($urlFotoPenutup)
        <img src="{{ $urlFotoPenutup }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.08] mix-blend-multiply scale-105 blur-[2px]">
    @endif
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-72 golden-pola-gelap"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 78% 48% at 50% 28%, rgba(255,253,246,0.46) 0%, rgba(255,248,220,0.16) 46%, transparent 74%);">
    </div>

    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -left-2 w-24 opacity-78 z-10">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute -top-1 -right-2 w-24 -scale-x-100 opacity-78 z-10">

    <div class="relative z-20 max-w-md mx-auto text-center space-y-7">
        <div class="space-y-2">
            <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(146,108,24,0.22)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#9E741C]/80"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#6E4F16]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#9E741C]/80"></span>
            </div>
        </div>

        {{-- Bingkai Keepsake Kaca-Emas Ganda + Plakat Ivory Pearl & Segel Monogram --}}
        <div data-gsap="potret" class="relative mx-auto max-w-[304px] py-2">
            {{-- Ornamen Ranting, Daun Emas & Mawar Memeluk Sudut Bingkai --}}
            <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-2.5 -left-3.5 w-20 z-30 drop-shadow-[0_8px_16px_rgba(124,88,18,0.26)]">
            <img src="{{ $asetGolden['bungaAksen'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -top-4 -right-4 w-18 z-30 drop-shadow-[0_8px_16px_rgba(124,88,18,0.28)] animasi-melayang">
            <img src="{{ $asetGolden['merak'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -bottom-3 -left-4 w-20 z-30 drop-shadow-[0_10px_18px_rgba(124,88,18,0.26)]">
            <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute -bottom-2.5 -right-3.5 w-18 z-30 -scale-x-100 -scale-y-100 drop-shadow-[0_8px_16px_rgba(124,88,18,0.26)]">

            {{-- Bezel Luar Kaca Ivory-Emas Berkilau --}}
            <div
                class="relative rounded-[1.85rem] p-2.5 border border-[#FFFDF6]/85 bg-gradient-to-b from-white/55 via-[#FFFDF6]/35 to-[#FAF0CE]/40 backdrop-blur-xs shadow-[0_26px_52px_-16px_rgba(124,88,18,0.34)] kartu-3d">
                {{-- Pin Sudut Berlian Emas --}}
                <span aria-hidden="true" class="pointer-events-none absolute top-2 left-2 h-1.5 w-1.5 rotate-45 bg-[#C2922B]/80"></span>
                <span aria-hidden="true" class="pointer-events-none absolute top-2 right-2 h-1.5 w-1.5 rotate-45 bg-[#C2922B]/80"></span>
                <span aria-hidden="true" class="pointer-events-none absolute bottom-2 left-2 h-1.5 w-1.5 rotate-45 bg-[#C2922B]/80"></span>
                <span aria-hidden="true" class="pointer-events-none absolute bottom-2 right-2 h-1.5 w-1.5 rotate-45 bg-[#C2922B]/80"></span>

                {{-- Kartu Keepsake Ivory Pearl di Dalam Bezel --}}
                <div
                    class="relative rounded-[1.3rem] bg-gradient-to-b from-[#FFFFFF] via-[#FFFDF7] to-[#FAF1D4] p-2.5 pb-4 border border-[#DFC378]/90 shadow-[0_14px_30px_-10px_rgba(124,88,18,0.24)]">
                    <div class="relative overflow-hidden rounded-[0.95rem] aspect-[4/3.65] bg-[#E8D08B]">
                        @if ($urlFotoPenutup)
                            <img src="{{ $urlFotoPenutup }}"
                                alt="Foto Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_22%]">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-b from-[#F5E4AE] via-[#EBD185] to-[#DFBE65] text-[#4E3912] flex flex-col items-center justify-center gap-1.5">
                                <span class="text-[9px] uppercase tracking-[0.3em] text-[#6E4F16]">
                                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                                </span>
                                <span class="golden-serif text-4xl font-bold tracking-wider text-[#4A350E]">
                                    {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        @endif
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-[0.65rem] border border-[#FFFDF6]/65"></span>
                    </div>

                    {{-- Segel Monogram Melayang di Batas Bawah Foto --}}
                    <div class="relative z-20 -mt-4 flex justify-center">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#DFB74E] via-[#C2922B] to-[#A4781B] border-2 border-[#FFFDF6] px-4 py-1 text-[10px] golden-serif font-bold tracking-[0.2em] text-[#FFFDF6] shadow-[0_8px_18px_-5px_rgba(124,88,18,0.42)]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-sm font-normal text-[#FAF0CE] leading-none">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </span>
                    </div>

                    {{-- Pita Catatan Kecil di Kaki Kartu Keepsake --}}
                    <div class="pt-2.5 px-3 text-center space-y-0.5">
                        <div class="flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#CFA84C]"></span>
                            <p class="golden-serif italic text-[11.5px] font-semibold text-[#5C4312]">
                                Forever Grateful
                            </p>
                            <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#CFA84C]"></span>
                        </div>
                        <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#B38524]">
                            {{ $undangan->nama_panggilan_pria }} &bull; {{ $undangan->nama_panggilan_wanita }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-20 space-y-4 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetGolden['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_10px_rgba(146,108,24,0.2)] animasi-melayang">
            </div>

            <p data-gsap="teks"
                class="golden-serif italic text-[13.5px] sm:text-[14.5px] text-[#4E3912] leading-[1.9] max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran serta doa restu Bapak/Ibu/Saudara/i, kami mengucapkan terima kasih yang setulus-tulusnya.') }}
            </p>

            <div data-gsap="garis" class="flex items-center justify-center gap-3 px-12 pt-0.5" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9E741C]/75"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#9E741C]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9E741C]/75"></span>
            </div>

            <div class="space-y-2 pt-1">
                <p data-gsap="naik" class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#6E4F16]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[3.2rem] sm:text-[3.55rem] text-[#4A350E] leading-[1.06] drop-shadow-[0_2px_10px_rgba(255,253,246,0.55)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <div data-gsap="naik" data-gsap-delay="0.10" class="pt-1">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-[#CFA84C]/75 bg-[#FFFDF6]/82 backdrop-blur-xs px-4 py-1 text-[10.5px] font-semibold uppercase tracking-[0.2em] text-[#5C4312]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C2922B]"></span>
                        <span>{{ $hashtagPasangan }}</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C2922B]"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div data-gsap="bunga-mekar" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute -bottom-1 inset-x-0 w-full z-20 origin-bottom">
        <img src="{{ $asetGolden['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
            class="block w-full drop-shadow-[0_-6px_14px_rgba(146,108,24,0.2)]">
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => false,
    'warnaOrnamen' => '#C2922B',
    'kelasLatar' => 'bg-gradient-to-b from-[#FAF3DC] via-[#FDF9EE] to-[#FFFDF8] border-t border-[#DFC378]/70',
    'kelasTeks' => 'text-[#4E3912]',
    'kelasAksen' => 'text-[#9E731A]',
    'kelasTombol' =>
        'bg-white text-[#4E3912] border border-[#DFC378]/85 shadow-xs hover:-translate-y-0.5 hover:bg-[#F5E4AE]/60 hover:border-[#C2922B]',
])
