@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section data-layout-amplop x-data="{ amplopTerbuka: false }" class="relative py-12 px-5">
        <div
            class="relative overflow-hidden rounded-[22px] border-[3px] border-[#DAA638] bg-[#FFFDF8]/96 px-6 py-9 text-center text-[#4E1C0A] shadow-2xl space-y-4 kartu-3d">
            <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 left-2 w-14 sm:w-16 opacity-65">
            <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none absolute top-2 right-2 w-14 sm:w-16 -scale-x-100 opacity-65">
            <div class="relative z-10 space-y-1">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#C94558]">Tanda Kasih</p>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] tracking-[0.01em] text-[#762D12] leading-tight">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}</h2>
                <img src="{{ $asetBetawi['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto pt-1 opacity-85">
            </div>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-sm text-[#5E2813]/85 leading-relaxed max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu Bapak/Ibu/Saudara/i merupakan kado terindah bagi kami. Namun apabila ingin memberikan tanda kasih, dapat melalui:') }}
            </p>

            <div data-gsap="mekar" data-gsap-delay="0.09">
                <button type="button" @click="amplopTerbuka = !amplopTerbuka; window.SesiTemuSinema?.refresh(360)"
                    :aria-expanded="amplopTerbuka.toString()"
                    class="betawi-tombol-emas inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.14em] transition active:scale-95 cursor-pointer">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
                class="pt-4 space-y-4 text-left panggung-3d">
                @foreach ($undangan->daftarAmplop as $amplop)
                    @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                @endforeach

                @if ($alamatKado !== '')
                    @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'adat-betawi'])
                @endif
            </div>
        </div>
    </section>
@endif

<section id="buku-tamu"
    class="relative bg-[#7D3214] shadow-[0_0_0_2px_#7D3214] text-[#FCF8EE] py-14 px-5 overflow-hidden">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.10]"
        style="background-image: url('{{ $asetBetawi['batikPucuk'] }}'); background-size: 300px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
    </div>
    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-3 left-3 w-16 sm:w-20 opacity-45">
    <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-3 right-3 w-16 sm:w-20 -scale-x-100 opacity-45">
    <div class="relative z-10 max-w-md mx-auto">
        <div class="text-center space-y-2">
            <img src="{{ $asetBetawi['kembangKelapa'] }}" alt="" data-gsap="turun" loading="lazy" decoding="async"
                class="w-28 mx-auto">
            <h2 data-gsap="mekar"
                class="font-serif text-4xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-white leading-tight">
                {{ $undangan->teksKustom('judul_buku_tamu', 'RSVP & Wishes') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#FCF8EE]/85 max-w-xs mx-auto leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta
                konfirmasi kehadiran.
            </p>
            <div data-gsap="garis" aria-hidden="true" class="mx-auto w-24 h-px bg-[#F5D984]/65 pt-1"></div>
        </div>

        <div data-gsap="naik"
            class="mt-7 relative rounded-[22px] bg-[#FFFDF8]/96 p-5 sm:p-6 text-[#4E1C0A] shadow-2xl border border-[#DAA638]/65 overflow-hidden kartu-3d">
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
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Nama
                                    Lengkap</label>
                                <input type="text" x-model="namaTamu" required
                                    class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Nama Anda">
                            </div>
                            <div class="grid gap-3"
                                :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Kehadiran</label>
                                    <select x-ref="selectKehadiran" x-model="statusKehadiran"
                                        @change="statusKehadiran = $event.target.value"
                                        class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-3.5 py-2.5 text-sm">
                                        <option value="hadir">Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Tidak Hadir</option>
                                    </select>
                                </div>
                                <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Jumlah</label>
                                    <input type="number" x-model.number="jumlahTamu" min="1"
                                        max="20" :required="statusKehadiran === 'hadir'"
                                        :disabled="statusKehadiran !== 'hadir'"
                                        class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-3.5 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Ucapan
                                    &amp; Doa</label>
                                <textarea x-model="ucapanDoa" rows="3" required
                                    class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-4 py-2.5 text-sm"
                                    placeholder="Tulis ucapan &amp; doa terbaik..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full rounded-xl bg-[#8F3B19] px-6 py-3 text-sm font-semibold text-[#F5D984] hover:bg-[#6E2C12] transition cursor-pointer">
                                Kirim Konfirmasi &amp; Doa
                            </button>
                            <p x-show="pesanGalat" x-cloak x-text="pesanGalat"
                                class="text-xs text-rose-700 font-semibold text-center"></p>
                            <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                                class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-[11px] text-emerald-800 font-semibold text-center">
                            </p>
                        </form>

                        <div class="pt-5 border-t border-[#8F3B19]/15 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-serif text-lg font-bold text-[#762D12]">
                                    Doa &amp; Ucapan (<span
                                        x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)
                                </h3>
                                <span class="text-[10px] uppercase tracking-wider text-[#C94558]">Gulir untuk
                                    lainnya</span>
                            </div>
                            <div x-ref="daftarUcapanScroll" data-lenis-prevent
                                class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                                <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                                    <div class="rounded-2xl p-4 border bg-white/90 space-y-1.5 transition"
                                        :class="ucapan.baru ? 'border-[#8F3B19]/60 ring-1 ring-[#DAA638]/60' :
                                            'border-[#DAA638]/45'">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="font-semibold text-sm text-[#4E1C0A]"
                                                x-text="ucapan.nama_tamu"></p>
                                            <span
                                                class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                                :class="kelasStatus(ucapan.status_kehadiran, false,
                                                    'bg-[#2C7A4F]/12 text-[#2C7A4F]')"
                                                x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#5E2813]/88 leading-relaxed"
                                            x-text="ucapan.ucapan_doa"></p>
                                        <p class="text-[10px] text-[#C94558]/80" x-text="ucapan.waktu"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }"
                        @if (!empty($rsvpHanyaPratinjau)) data-pratinjau-rsvp="1" inert aria-disabled="true" title="Mode pratinjau — formulir RSVP hanya untuk tampilan" @else action="{{ route('undangan.ucapan', $undangan->slug) }}" method="POST" @endif
                        class="space-y-4">
                        @csrf
                        <div>
                            <label
                                class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Nama
                                Lengkap</label>
                            <input type="text" name="nama_tamu"
                                value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}"
                                required placeholder="Nama Anda"
                                class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-4 py-2.5 text-sm">
                        </div>

                        <div class="grid gap-3"
                            :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                            <div>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Kehadiran</label>
                                <select name="status_kehadiran" data-select2-variant="inherit"
                                    x-model="statusKehadiran"
                                    @change="statusKehadiran = $event.target.value"
                                    class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-3.5 py-2.5 text-sm">
                                    <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir
                                    </option>
                                    <option value="ragu" @selected(old('status_kehadiran') === 'ragu')>Masih Ragu</option>
                                    <option value="tidak_hadir" @selected(old('status_kehadiran') === 'tidak_hadir')>Tidak Dapat
                                        Hadir
                                    </option>
                                </select>
                            </div>
                            <div x-show="statusKehadiran === 'hadir'" x-cloak>
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Jumlah</label>
                                <input type="number" name="jumlah_tamu"
                                    value="{{ old('jumlah_tamu', 1) }}" min="1" max="20"
                                    :required="statusKehadiran === 'hadir'"
                                    :disabled="statusKehadiran !== 'hadir'"
                                    class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-3.5 py-2.5 text-sm">
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-semibold uppercase tracking-wider text-[#762D12]/85">Ucapan &amp; Doa</label>
                            <textarea name="ucapan_doa" rows="3" required placeholder="Tulis ucapan &amp; doa terbaik..."
                                class="mt-1 w-full rounded-xl border border-[#8F3B19]/25 bg-white px-4 py-2.5 text-sm">{{ old('ucapan_doa') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full rounded-xl bg-[#8F3B19] px-6 py-3 text-sm font-semibold text-[#F5D984] hover:bg-[#6E2C12] transition cursor-pointer">
                            Kirim Konfirmasi &amp; Doa
                        </button>
                    </form>

                    @php
                        $totalUcapanTampil = (int) ($totalBukuTamu ?? $undangan->buku_tamu_count ?? $undangan->bukuTamu->count());
                        $urlEndpointUcapan = $undangan->slug ? route('undangan.ucapan.index', $undangan->slug) : '';
                    @endphp
                    <div x-data="bukuTamuPublik(@js($urlEndpointUcapan), @js(!empty($adaLebihBanyakUcapan)), {{ $totalUcapanTampil }})"
                        class="mt-7 pt-5 border-t border-[#8F3B19]/15 space-y-3">
                        <h3 class="font-serif text-lg font-bold text-[#762D12]">
                            Doa &amp; Ucapan (<span x-text="totalUcapan">{{ $totalUcapanTampil }}</span>)
                        </h3>
                        <div data-lenis-prevent
                            class="buku-tamu-scroll max-h-80 overflow-y-auto pr-1.5 space-y-2.5">
                            @forelse ($undangan->bukuTamu as $ucapan)
                                <div
                                    class="rounded-2xl p-4 border border-[#DAA638]/45 bg-white/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4E1C0A]">
                                            {{ $ucapan->nama_tamu }}
                                        </p>
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold bg-[#2C7A4F]/12 text-[#2C7A4F]">
                                            {{ str_replace('_', ' ', ucfirst($ucapan->status_kehadiran)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5E2813]/88 leading-relaxed">
                                        {{ $ucapan->ucapan_doa }}</p>
                                </div>
                            @empty
                                <p class="text-xs text-[#762D12]/65">Jadilah yang pertama memberikan doa restu.
                                </p>
                            @endforelse
                            <template x-for="ucapan in daftarTambahan" :key="ucapan.id">
                                <div class="rounded-2xl p-4 border border-[#DAA638]/45 bg-white/85 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-semibold text-sm text-[#4E1C0A]" x-text="ucapan.nama_tamu"></p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold"
                                            :class="kelasStatus(ucapan.status_kehadiran, false, 'bg-[#2C7A4F]/12 text-[#2C7A4F]')"
                                            x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5E2813]/88 leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                    <p class="text-[10px] text-[#C94558]/80" x-text="ucapan.waktu"></p>
                                </div>
                            </template>
                        </div>
                        <div x-show="adaLebihBanyak" x-cloak class="pt-1 text-center">
                            <button type="button" @click="muatLebihBanyak()" :disabled="sedangMemuat"
                                class="inline-flex items-center justify-center rounded-full border border-[#8F3B19]/30 bg-white px-4 py-1.5 text-[11px] font-semibold text-[#762D12] hover:bg-[#8F3B19] hover:text-[#F5D984] transition cursor-pointer disabled:opacity-50">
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
    <section class="relative py-12 px-5 space-y-6">
        @if ($undangan->fiturAktif('doa_pengantin'))
            <div data-section-doa-pengantin="betawi"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#DAA638] bg-[#FFFDF8]/96 px-6 py-10 text-center text-[#4E1C0A] shadow-xl space-y-4 kartu-3d">
                <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-60">
                <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-60">
                <h2 data-gsap="naik"
                    class="relative z-10 font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#762D12]">
                    {{ $doaPengantin['judul'] }}
                </h2>
                <img src="{{ $asetBetawi['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="relative z-10 w-36 mx-auto opacity-85">
                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" data-gsap-delay="0.06"
                        class="text-xl sm:text-2xl leading-loose text-[#762D12]" style="font-family: 'Amiri', serif;"
                        dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif
                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs italic text-[#C94558]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif
                <p data-gsap="teks" data-gsap-delay="0.10"
                    class="text-xs sm:text-sm text-[#5E2813]/88 leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="betawi"
                class="relative overflow-hidden rounded-[22px] border-[4px] border-[#DAA638] bg-[#FFFDF8]/96 px-6 py-10 text-center text-[#4E1C0A] shadow-xl space-y-6 kartu-3d">
                <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-14 opacity-60">
                <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-14 -scale-x-100 opacity-60">
                <div class="relative z-10 space-y-2">
                    <h2 data-gsap="naik"
                        class="font-serif text-2xl sm:text-3xl font-bold uppercase tracking-[0.14em] text-[#762D12]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                    <img src="{{ $asetBetawi['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-36 mx-auto opacity-85">
                </div>

                @if (!empty($turutWanita))
                    <div class="space-y-1.5">
                        <p data-gsap="kiri" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#C94558]">
                            Pihak Wanita</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#5E2813]/90">
                            @foreach ($turutWanita as $baris)
                                <li data-gsap="teks"
                                    data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($turutPria))
                    <div class="space-y-1.5 {{ !empty($turutWanita) ? 'pt-4 border-t border-[#DAA638]/45' : '' }}">
                        <p data-gsap="kanan" class="text-[11px] font-bold uppercase tracking-[0.26em] text-[#2C7A4F]">
                            Pihak Pria</p>
                        <ul class="space-y-1 text-xs sm:text-sm text-[#5E2813]/90">
                            @foreach ($turutPria as $baris)
                                <li data-gsap="teks"
                                    data-gsap-delay="{{ number_format(min($loop->index, 5) * 0.04, 2, '.', '') }}">
                                    {{ $baris }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </section>
@endif

{{-- Penutup: Serambi Pamit Rumah Kebaya (Latar Terakota Pekat + Jendela Lengkung Krepyak Hijau 3D + Kembang Kelapa) --}}
<section data-layout-penutup="betawi"
    class="relative bg-gradient-to-b from-[#6E2C12] via-[#59210B] to-[#4A1B09] border-t border-[#DAA638]/55 px-4 pt-14 pb-16 overflow-hidden text-[#FCF8EE]">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.10]"
        style="background-image: url('{{ $asetBetawi['batikPucuk'] }}'); background-size: 300px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 46% at 50% 32%, rgba(245,217,132,0.18) 0%, transparent 72%);">
    </div>

    <div aria-hidden="true" class="pointer-events-none absolute top-3 left-3 w-20 z-10">
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full opacity-45">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute top-3 right-3 w-20 z-10">
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full opacity-45 -scale-x-100">
    </div>
    <div aria-hidden="true" data-gsap="bunga-kiri" class="pointer-events-none absolute bottom-3 left-3 w-24 z-10">
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full opacity-50 -scale-y-100">
    </div>
    <div aria-hidden="true" data-gsap="bunga-kanan" class="pointer-events-none absolute bottom-3 right-3 w-24 z-10">
        <img src="{{ $asetBetawi['ornamenSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full opacity-50 -scale-x-100 -scale-y-100">
    </div>

    <div class="relative z-20 max-w-sm mx-auto text-center">
        {{-- Mahkota Kembang Kelapa Betawi di atas Jendela Rumah Kebaya --}}
        <div data-gsap="turun" class="mb-2 flex justify-center">
            <img src="{{ $asetBetawi['kembangKelapa'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-28 opacity-95 drop-shadow-[0_6px_14px_rgba(48,16,5,0.55)]">
        </div>

        {{-- Bingkai Jendela Lengkung Rumah Kebaya (Serasi dengan Mempelai, Diperbesar untuk Foto Berdua) --}}
        <div class="relative flex flex-col items-center">
            {{-- Lisplang Atas Gigi Balang Rumah Kebaya --}}
            <div data-gsap="turun" class="relative z-10 w-[332px] sm:w-[354px] max-w-full mb-[-6px] pointer-events-none"
                aria-hidden="true">
                <div class="h-1.5 w-full rounded-t-full bg-gradient-to-r from-[#9E441A] via-[#F5D984] to-[#9E441A]">
                </div>
                <img src="{{ $asetBetawi['gigiBalang'] }}" alt="" loading="lazy" decoding="async"
                    class="w-full h-5 object-cover object-top drop-shadow-[0_4px_6px_rgba(32,10,3,0.45)]">
            </div>

            {{-- Jendela Lengkung Rumah Kebaya dengan Daun Krepyak Hijau 3D Terbuka --}}
            <div class="relative z-10 flex items-end justify-center pt-1 pb-3" style="perspective: 760px;">
                {{-- Daun Jendela Kiri --}}
                <div aria-hidden="true" data-gsap="jendela-kiri" data-gsap-delay="0.10"
                    class="w-[40px] sm:w-[46px] h-[250px] sm:h-[268px] mb-2 -mr-1 rounded-tl-md rounded-bl-sm border-2 border-[#F5D984]/85 bg-[#1F5E3B] p-1 shadow-[-6px_12px_22px_-4px_rgba(24,8,2,0.55)]"
                    style="transform: rotateY(36deg); transform-origin: right center;">
                    <div class="w-full h-full rounded-sm border border-[#F5D984]/45"
                        style="background-image: repeating-linear-gradient(180deg, #2C7A4F 0px, #2C7A4F 6px, #17462C 6px, #17462C 9px);">
                    </div>
                </div>

                {{-- Kusen Lengkung Utama Potret Penutup --}}
                <div data-gsap="potret" class="relative z-20 flex flex-col items-center">
                    <div
                        class="relative w-[254px] sm:w-[270px] aspect-[4/4.65] rounded-t-full rounded-b-xl p-[4px] bg-gradient-to-b from-[#F5D984] via-[#DAA638] to-[#9E441A] shadow-[0_24px_46px_-10px_rgba(24,8,2,0.78)]">
                        <div class="relative w-full h-full rounded-t-full rounded-b-lg p-[3px] bg-[#5C230D]">
                            <div
                                class="relative w-full h-full rounded-t-full rounded-b-[6px] overflow-hidden bg-[#4E1C0A]">
                                @if (!$tanpaFoto && !empty($urlFotoPenutup))
                                    <div data-gsap-scrub="foto" class="w-full h-full">
                                        <img src="{{ $urlFotoPenutup }}"
                                            alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                            loading="lazy" decoding="async"
                                            class="w-full h-full object-cover object-[50%_18%]">
                                    </div>
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#9E441A] via-[#762D12] to-[#4A1B09] text-[#F5D984]">
                                        <span class="text-[8.5px] font-semibold uppercase tracking-[0.32em] text-[#F5D984]">Adat Betawi</span>
                                        <span class="font-serif text-5xl font-bold tracking-wider">
                                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                                        </span>
                                    </div>
                                @endif
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-t-full rounded-b-[6px] ring-1 ring-inset ring-[#F5D984]/45">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pita Monogram Menggantung di Bawah Kusen --}}
                    <span data-gsap="mekar"
                        class="relative z-30 -mt-3 inline-flex items-center gap-2 rounded-full bg-[#C94558] border border-[#F5D984]/90 px-4 py-1 text-[10px] font-serif font-bold tracking-[0.22em] text-[#FCF8EE] shadow-md">
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F5D984]"></span>
                        <span>{{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}</span>
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F5D984]"></span>
                    </span>
                </div>

                {{-- Daun Jendela Kanan --}}
                <div aria-hidden="true" data-gsap="jendela-kanan" data-gsap-delay="0.10"
                    class="w-[40px] sm:w-[46px] h-[250px] sm:h-[268px] mb-2 -ml-1 rounded-tr-md rounded-br-sm border-2 border-[#F5D984]/85 bg-[#1F5E3B] p-1 shadow-[6px_12px_22px_-4px_rgba(24,8,2,0.55)]"
                    style="transform: rotateY(-36deg); transform-origin: left center;">
                    <div class="w-full h-full rounded-sm border border-[#F5D984]/45"
                        style="background-image: repeating-linear-gradient(180deg, #2C7A4F 0px, #2C7A4F 6px, #17462C 6px, #17462C 9px);">
                    </div>
                </div>
            </div>

            {{-- Ambang Kayu Jendela Terakota-Emas --}}
            <div aria-hidden="true"
                class="relative z-10 -mt-2 w-[316px] sm:w-[336px] max-w-full h-2.5 rounded-full bg-gradient-to-r from-[#5C230D] via-[#F5D984] to-[#5C230D] border border-[#F5D984]/70 shadow-[0_6px_14px_rgba(24,8,2,0.45)]">
            </div>
        </div>

        {{-- Blok Ucapan Terima Kasih Lega di Bawah Bingkai --}}
        <div class="mt-7 space-y-4 px-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F5D984]/80"></span>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C94558]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#F5D984]">
                    {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
                </p>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C94558]"></span>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F5D984]/80"></span>
            </div>

            <p data-gsap="teks"
                class="text-xs sm:text-[13px] text-[#FCF8EE]/90 leading-[1.78] max-w-[300px] mx-auto">
                {{ $undangan->teksKustom('ucapan_penutup', 'Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i, kami menghaturkan banyak terima kasih. Semoga kebahagiaan dan keberkahan senantiasa menyertai kita semua.') }}
            </p>

            {{-- Ornamen Vektor Gigi Balang Halus Emas --}}
            <div data-gsap="garis" aria-hidden="true" class="pt-1 flex justify-center">
                <svg viewBox="0 0 180 16" fill="none" class="w-40 h-4 text-[#DAA638]">
                    <path d="M4 3 H176" stroke="currentColor" stroke-width="1" opacity="0.75" />
                    <path d="M54 3 L62 13 L70 3 L78 13 L86 3 L94 13 L102 3 L110 13 L118 3 L126 13 L134 3"
                        stroke="#F5D984" stroke-width="1.15" stroke-linejoin="round" />
                </svg>
            </div>

            <div class="pt-0.5 space-y-1.5">
                <p data-gsap="naik" class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#F5D984]/88">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <p data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[2.65rem] sm:text-5xl text-[#FCF8EE] leading-[1.12] drop-shadow-[0_3px_14px_rgba(38,12,4,0.75)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </p>
                <p data-gsap="naik" data-gsap-delay="0.10"
                    class="inline-block rounded-full border border-[#F5D984]/70 bg-[#C94558]/90 px-4 py-1 text-[10px] font-semibold uppercase tracking-[0.24em] text-[#FCF8EE] shadow-sm">
                    {{ $hashtagPasangan }}
                </p>
            </div>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => true,
    'warnaOrnamen' => '#DAA638',
    'kelasLatar' =>
        'relative z-30 bg-gradient-to-b from-[#4A1B09] via-[#5C230D] to-[#3B1406] shadow-[0_0_0_2px_#4A1B09] border-t border-[#DAA638]/32',
    'kelasPadding' => 'pt-5 pb-6 px-4',
    'kelasTeks' => 'text-[#FCF8EE]/88',
    'kelasAksen' => 'text-[#F5D984]',
    'kelasTombol' =>
        'bg-[#FCF8EE]/10 text-[#F5D984] border border-[#DAA638]/50 hover:-translate-y-0.5 hover:bg-[#DAA638] hover:text-[#4E1C0A]',
])
