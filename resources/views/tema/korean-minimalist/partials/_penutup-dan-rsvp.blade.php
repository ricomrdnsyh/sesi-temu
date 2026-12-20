{{-- 6. AMPLOP DIGITAL: AKORDEON KOREAN MINIMALIST + KARTU BANK REALISTIS SAAT DIKLIK (+) --}}
@if ($undangan->fiturAktif('amplop_digital') && ($undangan->daftarAmplop->isNotEmpty() || $alamatKado !== ''))
    <section id="kr-amplop" data-layout-amplop x-data="{ bukaIdx: null }"
        class="relative bg-[#FDFBF7] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="space-y-2 text-left border-b border-[#E5DCD2] pb-4">
                <p class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">06 &middot; Tanda Kasih</p>
                <h2 class="kr-serif text-[2.15rem] font-light leading-tight text-[#262220]">
                    {{ $undangan->teksKustom('judul_amplop', 'Amplop Digital') }}
                </h2>
                <p class="text-xs text-[#72655F] leading-relaxed">
                    {{ $undangan->teksKustom('pengantar_amplop', 'Doa restu dan kehadiran Bapak/Ibu/Saudara/i adalah kado terindah bagi kami. Apabila berkenan memberikan tanda kasih, dapat melalui:') }}
                </p>
            </div>

            <div class="border-t border-[#E5DCD2] divide-y divide-[#E5DCD2]">
                @foreach ($undangan->daftarAmplop as $idxAmp => $amplop)
                    <div>
                        <button type="button"
                            @click="bukaIdx = bukaIdx === {{ $idxAmp }} ? null : {{ $idxAmp }}; window.SesiTemuSinema?.refresh(260)"
                            :aria-expanded="(bukaIdx === {{ $idxAmp }}).toString()"
                            class="w-full py-4 flex items-center justify-between gap-3 text-left cursor-pointer">
                            <div>
                                <p class="text-[9px] font-semibold uppercase tracking-[0.26em] text-[#B98B8B]">
                                    Rekening 0{{ $loop->iteration }}
                                </p>
                                <p class="kr-serif text-xl font-normal text-[#262220] mt-0.5">
                                    {{ $amplop->nama_bank }} &mdash; {{ $amplop->atas_nama }}
                                </p>
                            </div>
                            <span class="text-lg font-light text-[#8B7D76] transition-transform duration-200"
                                :class="bukaIdx === {{ $idxAmp }} ? 'rotate-45 text-[#262220]' : ''">+</span>
                        </button>

                        <div x-show="bukaIdx === {{ $idxAmp }}" x-cloak
                            x-transition:enter="transition ease-out duration-250"
                            x-transition:enter-start="opacity-0 -translate-y-1.5 scale-[0.98]"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]"
                            class="pb-5 text-left panggung-3d">
                            @include('komponen-undangan.kartu-bank-amplop', ['amplop' => $amplop])
                        </div>
                    </div>
                @endforeach

                @if ($alamatKado !== '')
                    <div>
                        <button type="button"
                            @click="bukaIdx = bukaIdx === 'kado' ? null : 'kado'; window.SesiTemuSinema?.refresh(260)"
                            :aria-expanded="(bukaIdx === 'kado').toString()"
                            class="w-full py-4 flex items-center justify-between gap-3 text-left cursor-pointer">
                            <div>
                                <p class="text-[9px] font-semibold uppercase tracking-[0.26em] text-[#B98B8B]">Kirim Kado</p>
                                <p class="kr-serif text-xl font-normal text-[#262220] mt-0.5">Alamat Pengiriman Kado</p>
                            </div>
                            <span class="text-lg font-light text-[#8B7D76] transition-transform duration-200"
                                :class="bukaIdx === 'kado' ? 'rotate-45 text-[#262220]' : ''">+</span>
                        </button>

                        <div x-show="bukaIdx === 'kado'" x-cloak
                            x-transition:enter="transition ease-out duration-250"
                            x-transition:enter-start="opacity-0 -translate-y-1.5 scale-[0.98]"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[0.98]"
                            class="pb-5 text-left panggung-3d">
                            @include('komponen-undangan.kartu-alamat-kado', ['varian' => 'royal-ivory'])
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

{{-- 7. FLAT MINIMALIST STATIONERY RSVP & GUESTBOOK --}}
<section id="buku-tamu"
    class="relative bg-[#FAF6F0] px-6 py-16 border-t border-[#EAE2D8] text-[#262220]">
    <div class="max-w-md mx-auto space-y-6">
        <div class="space-y-2 text-left border-b border-[#E5DCD2] pb-4">
            <p class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">07 &middot; Buku Tamu</p>
            <h2 class="kr-serif text-[2.15rem] font-light leading-tight text-[#262220]">
                {{ $undangan->teksKustom('judul_buku_tamu', 'Ucapan & Doa') }}
            </h2>
            <p class="text-xs text-[#72655F] leading-relaxed">
                Kami mempersilakan Bapak/Ibu/Saudara/i untuk menyampaikan ucapan selamat, doa restu, serta konfirmasi kehadiran.
            </p>
        </div>

        @if (session('sukses_ucapan'))
            <div data-swal-success="{{ session('sukses_ucapan') }}" hidden aria-hidden="true"></div>
        @endif
        @if ($errors->any())
            <div data-swal-errors="{{ json_encode($errors->all(), JSON_UNESCAPED_UNICODE) }}" hidden aria-hidden="true"></div>
        @endif

        @if (!empty($modeDemo))
            <div x-data="bukuTamuDemo(@js($daftarUcapanAwal), @js($namaTamu))" class="space-y-7">
                <form @submit.prevent="kirimUcapanDemo()" class="space-y-4 text-left bg-white border border-[#E5DCD2] p-5">
                    <div>
                        <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Nama Tamu</label>
                        <input type="text" x-model="namaTamu" required placeholder="Masukkan nama Anda"
                            class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">
                    </div>
                    <div class="grid gap-4" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                        <div>
                            <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Kehadiran</label>
                            <select x-ref="selectKehadiran" x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">
                                <option value="hadir">Hadir</option>
                                <option value="ragu">Masih Ragu</option>
                                <option value="tidak_hadir">Berhalangan</option>
                            </select>
                        </div>
                        <div x-show="statusKehadiran === 'hadir'" x-cloak>
                            <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Jumlah</label>
                            <input type="number" x-model.number="jumlahTamu" min="1" max="20"
                                :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Ucapan &amp; Doa</label>
                        <textarea x-model="ucapanDoa" rows="3" required placeholder="Tuliskan pesan hangat Anda..."
                            class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none"></textarea>
                    </div>
                    <button type="submit"
                        class="w-full bg-[#262220] text-[#FDFBF7] py-3 text-[10px] font-semibold uppercase tracking-[0.26em] hover:bg-[#3A3431] transition cursor-pointer">
                        Kirim Konfirmasi &amp; Doa &rarr;
                    </button>
                    <p x-show="pesanGalat" x-cloak x-text="pesanGalat" class="text-xs font-semibold text-rose-700 text-center"></p>
                    <p x-show="pesanSukses" x-cloak x-text="pesanSukses"
                        class="border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] font-medium text-emerald-800 text-center"></p>
                </form>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-[9.5px] font-semibold uppercase tracking-[0.24em] text-[#8B7D76]">
                        <span>Doa &amp; Ucapan (<span x-text="daftarUcapan.length">{{ count($daftarUcapanAwal) }}</span>)</span>
                        <span>Gulir</span>
                    </div>
                    <div x-ref="daftarUcapanScroll" data-lenis-prevent
                        class="buku-tamu-scroll max-h-80 overflow-y-auto divide-y divide-[#E5DCD2] border-y border-[#E5DCD2]">
                        <template x-for="ucapan in daftarUcapan" :key="ucapan.id">
                            <div class="py-4 text-left space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-[#262220]" x-text="ucapan.nama_tamu"></p>
                                    <span class="text-[9.5px] uppercase tracking-[0.16em] text-[#B98B8B]"
                                        x-text="labelStatus(ucapan.status_kehadiran)"></span>
                                </div>
                                <p class="text-xs text-[#544A45] leading-relaxed" x-text="ucapan.ucapan_doa"></p>
                                <p class="text-[10px] text-[#9B8D86]" x-text="ucapan.waktu"></p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        @else
            @if (!empty($modePratinjau) || !$undangan->sudahAktifPublik())
                <div class="border border-[#E5DCD2] bg-white px-4 py-3 text-center text-xs font-medium text-[#262220]">
                    Mode Pratinjau — Buku Tamu &amp; RSVP Dikunci
                </div>
            @else
                <form x-data="{ statusKehadiran: @js(old('status_kehadiran', 'hadir')) }" method="POST"
                    action="{{ route('undangan.ucapan', $undangan->slug) }}" class="space-y-4 text-left bg-white border border-[#E5DCD2] p-5">
                    @csrf
                    <div>
                        <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Nama Tamu</label>
                        <input type="text" name="nama_tamu"
                            value="{{ old('nama_tamu', $namaTamu !== 'Tamu Undangan' ? $namaTamu : '') }}" required
                            class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">
                    </div>
                    <div class="grid gap-4" :class="statusKehadiran === 'hadir' ? 'grid-cols-2' : 'grid-cols-1'">
                        <div>
                            <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Kehadiran</label>
                            <select name="status_kehadiran" x-model="statusKehadiran" @change="statusKehadiran = $event.target.value"
                                class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">
                                <option value="hadir" @selected(old('status_kehadiran', 'hadir') === 'hadir')>Hadir</option>
                                <option value="ragu" @selected(old('status_kehadiran', 'hadir') === 'ragu')>Masih Ragu</option>
                                <option value="tidak_hadir" @selected(old('status_kehadiran', 'hadir') === 'tidak_hadir')>Berhalangan</option>
                            </select>
                        </div>
                        <div x-show="statusKehadiran === 'hadir'" x-cloak>
                            <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Jumlah</label>
                            <input type="number" name="jumlah_tamu" value="{{ old('jumlah_tamu', 1) }}" min="1" max="20"
                                :required="statusKehadiran === 'hadir'" :disabled="statusKehadiran !== 'hadir'"
                                class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#8B7D76]">Ucapan &amp; Doa</label>
                        <textarea name="ucapan_doa" rows="3" required placeholder="Tuliskan pesan hangat Anda..."
                            class="mt-1.5 w-full border-b border-[#D8CBBF] bg-transparent py-2 text-sm text-[#262220] focus:border-[#262220] focus:outline-none">{{ old('ucapan_doa') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full bg-[#262220] text-[#FDFBF7] py-3 text-[10px] font-semibold uppercase tracking-[0.26em] hover:bg-[#3A3431] transition cursor-pointer">
                        Kirim Konfirmasi &amp; Doa &rarr;
                    </button>
                </form>
            @endif

            <div class="space-y-3">
                <p class="text-[9.5px] font-semibold uppercase tracking-[0.24em] text-[#8B7D76]">
                    Doa &amp; Ucapan ({{ $undangan->bukuTamu->count() }})
                </p>
                <div data-lenis-prevent class="buku-tamu-scroll max-h-80 overflow-y-auto divide-y divide-[#E5DCD2] border-y border-[#E5DCD2]">
                    @forelse ($undangan->bukuTamu as $ucapan)
                        <div class="py-4 text-left space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold text-[#262220]">{{ $ucapan->nama_tamu }}</p>
                                <span class="text-[9.5px] uppercase tracking-[0.16em] text-[#B98B8B]">
                                    {{ $ucapan->status_kehadiran === 'hadir' ? 'Hadir' : ($ucapan->status_kehadiran === 'ragu' ? 'Masih Ragu' : 'Berhalangan') }}
                                </span>
                            </div>
                            <p class="text-xs text-[#544A45] leading-relaxed">{{ $ucapan->ucapan_doa }}</p>
                            <p class="text-[10px] text-[#9B8D86]">{{ $ucapan->created_at?->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-center text-xs text-[#8B7D76] py-5">Belum ada ucapan. Jadilah yang pertama mengirim doa restu.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</section>

{{-- 8. DOA PENGANTIN & TURUT MENGUNDANG (SEBELUM PENUTUP, SERAGAM DENGAN TEMA LAINNYA) --}}
@if ($undangan->fiturAktif('doa_pengantin') || $adaTurutMengundang)
    <section class="relative bg-[#FDFBF7] px-6 py-16 border-t border-[#EAE2D8] text-[#262220] space-y-10">
        @if ($undangan->fiturAktif('doa_pengantin'))
            @php
                $doaPengantin = $undangan->doaPengantin([
                    'arab' => '',
                    'latin' =>
                        'Semoga Tuhan Yang Maha Esa senantiasa melimpahkan kasih, ketenteraman, dan keberkahan dalam setiap langkah rumah tangga yang dibangun bersama.',
                    'isi' =>
                        'Kiranya ikatan suci ini menjadi awal perjalanan hidup yang rukun, saling menguatkan dalam suka maupun duka, serta membawa kebahagiaan abadi.',
                ]);
            @endphp
            <div data-section-doa-pengantin="korean"
                class="max-w-md mx-auto bg-white border border-[#E5DCD2] px-6 py-8 text-center space-y-4">
                <div data-gsap="turun"
                    class="flex items-center justify-between text-[9px] font-semibold uppercase tracking-[0.3em] text-[#9B8D86] border-b border-[#EFE8E0] pb-3">
                    <span>08 &middot; Doa Restu</span>
                    <span>{{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}</span>
                </div>

                <h2 data-gsap="naik" class="kr-serif text-[2rem] font-light tracking-[0.02em] text-[#262220]">
                    {{ $doaPengantin['judul'] }}
                </h2>

                @if ($doaPengantin['arab'] !== '')
                    <p data-gsap="mekar" class="text-xl leading-loose text-[#262220]"
                        style="font-family: 'Amiri', serif;" dir="rtl">
                        {{ $doaPengantin['arab'] }}
                    </p>
                @endif

                @if ($doaPengantin['latin'] !== '')
                    <p data-gsap="teks" class="kr-serif italic text-[1.08rem] leading-relaxed text-[#3A3431]">
                        &ldquo;{{ $doaPengantin['latin'] }}&rdquo;
                    </p>
                @endif

                <div class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                    <span class="h-px flex-1 bg-[#E5DCD2]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C48F8F]"></span>
                    <span class="h-px flex-1 bg-[#E5DCD2]"></span>
                </div>

                <p data-gsap="teks" class="text-xs text-[#6B5F59] leading-relaxed">
                    {{ $doaPengantin['isi'] }}
                </p>

                <p class="pt-1 text-[9px] font-semibold uppercase tracking-[0.28em] text-[#9B8D86]">
                    {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }} &middot; {{ $tanggalTitik }}
                </p>
            </div>
        @endif

        @if ($adaTurutMengundang)
            <div data-section-turut-mengundang="korean" class="max-w-md mx-auto space-y-5 text-left">
                <div class="border-b border-[#E5DCD2] pb-3.5 space-y-1">
                    <p data-gsap="turun" class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">
                        09 &middot; Keluarga Besar
                    </p>
                    <h2 data-gsap="naik" class="kr-serif text-[2rem] font-light tracking-[0.02em] text-[#262220]">
                        {{ $undangan->teksKustom('judul_turut_mengundang', 'Turut Mengundang') }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    @if (!empty($turutPria))
                        <div data-gsap="kiri" class="bg-white border border-[#E5DCD2] p-4 space-y-1.5">
                            <p class="text-[9px] font-semibold uppercase tracking-[0.24em] text-[#B98B8B] border-b border-[#EFE8E0] pb-2">
                                Pihak {{ $undangan->nama_panggilan_pria }}
                            </p>
                            @foreach ($turutPria as $baris)
                                <p class="text-[#4A413D] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($turutWanita))
                        <div data-gsap="kanan" class="bg-white border border-[#E5DCD2] p-4 space-y-1.5">
                            <p class="text-[9px] font-semibold uppercase tracking-[0.24em] text-[#B98B8B] border-b border-[#EFE8E0] pb-2">
                                Pihak {{ $undangan->nama_panggilan_wanita }}
                            </p>
                            @foreach ($turutWanita as $baris)
                                <p class="text-[#4A413D] leading-relaxed">{{ $baris }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endif

{{-- 9. CLEAN SEOUL EDITORIAL CLOSING --}}
<section data-layout-penutup="korean"
    class="relative bg-[#FAF6F0] px-6 pt-16 pb-14 border-t border-[#EAE2D8] text-center text-[#262220]">
    <div class="max-w-sm mx-auto space-y-7">
        @if (!$tanpaFoto && $urlFotoPenutup)
            <div data-gsap="potret" class="mx-auto w-full max-w-[260px] overflow-hidden bg-[#EFE8DF]">
                <img src="{{ $urlFotoPenutup }}"
                    alt="Penutup {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                    loading="lazy" decoding="async"
                    class="w-full aspect-[4/5] object-cover object-top">
            </div>
        @endif

        <div class="space-y-3">
            <p class="text-[9px] font-semibold uppercase tracking-[0.36em] text-[#9B8D86]">
                {{ $undangan->teksKustom('judul_penutup', 'Terima Kasih') }}
            </p>
            <p class="text-xs text-[#6B5F59] leading-relaxed">
                {{ $undangan->teksKustom('ucapan_penutup', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu pada hari bahagia kami.') }}
            </p>
            <div class="pt-3 border-t border-[#E5DCD2] space-y-1.5">
                <p class="text-[9px] uppercase tracking-[0.28em] text-[#9B8D86]">
                    {{ $undangan->teksKustom('label_penutup', 'Kami Yang Berbahagia') }}
                </p>
                <h2 class="kr-serif text-[2.6rem] font-light tracking-[0.03em] text-[#262220] leading-tight">
                    {{ $undangan->nama_panggilan_pria }}
                    <span class="italic text-[#C48F8F] mx-1">&amp;</span>
                    {{ $undangan->nama_panggilan_wanita }}
                </h2>
                <p class="text-[9.5px] uppercase tracking-[0.24em] text-[#8B7D76]">{{ $hashtagPasangan }}</p>
            </div>
        </div>
    </div>
</section>

@include('komponen-undangan.footer-tema', [
    'gelap' => false,
    'sudutTajam' => true,
    'warnaOrnamen' => '#C48F8F',
    'kelasLatar' => 'bg-gradient-to-b from-[#FDFBF7] to-[#F2EAE0] border-t border-[#E5DCD2]',
    'kelasTeks' => 'text-[#5C4F4A]',
    'kelasAksen' => 'text-[#262220]',
    'kelasTombol' => 'bg-white text-[#262220] border border-[#DFD3C6] hover:-translate-y-0.5 hover:bg-[#262220] hover:text-[#FDFBF7] hover:border-[#262220]',
])
