@extends('admin.kerangka')

@section('judul', 'Manajemen Undangan — Admin SesiTemu')

@section('isi_admin')
@php
    $durasiBulanAktif = \App\Support\PengaturanSesiTemu::masaAktifBulan();
    $adaGalatBuatUndangan = $errors->hasAny([
        'pengguna_id',
        'tema_id',
        'slug',
        'nama_panggilan_pria',
        'nama_lengkap_pria',
        'nama_panggilan_wanita',
        'nama_lengkap_wanita',
    ]);
@endphp
<div
    x-data="{
        modalBuatTerbuka: {{ $adaGalatBuatUndangan ? 'true' : 'false' }},
        modalPerpanjangTerbuka: false,
        perpanjangUrl: '',
        perpanjangPasangan: '',
        perpanjangSlug: '',
        perpanjangMasaSaatIni: '',
        perpanjangBulan: {{ $durasiBulanAktif }},
        presetDurasiBulan: [1, 3, 6, 12],
        menuTerbuka: false,
        menuAksi: null,
        menuGaya: '',
        init() {
            this.$el.addEventListener('click', (event) => {
                const tombolPerpanjang = event.target.closest('[data-buka-modal-perpanjang]');
                if (tombolPerpanjang) {
                    event.preventDefault();
                    event.stopPropagation();
                    const payload = JSON.parse(tombolPerpanjang.dataset.aksi || '{}');
                    this.bukaModalPerpanjang(payload);
                    return;
                }

                const tombol = event.target.closest('[data-buka-menu-undangan]');
                if (!tombol) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();

                const payload = JSON.parse(tombol.dataset.aksi || '{}');
                if (this.menuTerbuka && this.menuAksi && this.menuAksi.id === payload.id) {
                    this.menuTerbuka = false;
                    return;
                }

                const rect = tombol.getBoundingClientRect();
                const lebarMenu = 216;
                const ruangBawah = window.innerHeight - rect.bottom;
                const kiri = Math.max(12, Math.min(rect.left, window.innerWidth - lebarMenu - 12));

                if (ruangBawah < 260 && rect.top > 260) {
                    const bawah = window.innerHeight - rect.top + 4;
                    this.menuGaya = `left: ${kiri}px; bottom: ${bawah}px;`;
                } else {
                    const atas = rect.bottom + 4;
                    this.menuGaya = `left: ${kiri}px; top: ${atas}px;`;
                }

                this.menuAksi = payload;
                this.menuTerbuka = true;
            });
        },
        tutupMenuAksi() {
            this.menuTerbuka = false;
        },
        bukaModalPerpanjang(aksi) {
            this.tutupMenuAksi();
            this.perpanjangUrl = aksi.url_perpanjang || '#';
            this.perpanjangPasangan = aksi.pasangan || '';
            this.perpanjangSlug = aksi.slug || '';
            this.perpanjangMasaSaatIni = aksi.masa_aktif_label || '';
            this.perpanjangBulan = {{ $durasiBulanAktif }};
            this.modalPerpanjangTerbuka = true;
        },
        async salinPesanWa() {
            const teks = this.menuAksi?.pesan_wa || '';
            this.tutupMenuAksi();
            if (!teks) return;
            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(teks);
                } else {
                    const area = document.createElement('textarea');
                    area.value = teks;
                    area.style.position = 'fixed';
                    area.style.opacity = '0';
                    document.body.appendChild(area);
                    area.select();
                    document.execCommand('copy');
                    document.body.removeChild(area);
                }
                window.Swal?.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Pesan WA disalin',
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true,
                });
            } catch {}
        },
    }"
    @keydown.escape.window="if (!window.Swal?.isVisible()) { modalBuatTerbuka = false; modalPerpanjangTerbuka = false; tutupMenuAksi(); }"
    @scroll.window.passive="tutupMenuAksi()"
    @resize.window="tutupMenuAksi()"
    @click.window="if (menuTerbuka && !$event.target.closest('[data-menu-aksi-undangan]') && !$event.target.closest('[data-buka-menu-undangan]')) tutupMenuAksi()"
    class="min-w-0 max-w-full space-y-6"
>
<div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne/20">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-charcoal">Manajemen &amp; Aktivasi Undangan</h1>
            <p class="text-xs text-charcoal/60 mt-0.5">Aktifkan undangan client selama {{ $durasiBulanAktif }} bulan atau bantu edit untuk Paket Terima Beres.</p>
        </div>

        <button
            type="button"
            @click="modalBuatTerbuka = true"
            data-buka-modal-buat-undangan
            class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition shrink-0"
        >
            <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" x2="12" y1="5" y2="19"/>
                <line x1="5" x2="19" y1="12" y2="12"/>
            </svg>
            <span>Buat Undangan</span>
        </button>
    </div>

    {{-- Kotak Filter Data --}}
    <form action="{{ route('admin.undangan.index') }}" method="GET" class="rounded-xl border border-dashed border-sage/50 bg-ivory/50 p-4 mb-5">
        <div class="flex items-center gap-1.5 text-xs font-bold text-sage mb-3">
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 .78 1.625L15 11.85V19a1 1 0 0 1-1.447.894l-4-2A1 1 0 0 1 9 17v-5.15L3.22 4.625A1 1 0 0 1 3 4Z" />
            </svg>
            <span>Filter Data</span>
        </div>

        <div>
            <label for="filter_status_undangan" class="block text-xs font-medium text-charcoal/75 mb-1.5">Status:</label>
            <select
                id="filter_status_undangan"
                name="status"
                data-auto-submit
                class="w-full rounded-xl px-3.5 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-white"
            >
                <option value="semua" @selected($status === 'semua')>Semua Status</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="kedaluwarsa" @selected($status === 'kedaluwarsa')>Kedaluwarsa</option>
            </select>
        </div>
    </form>

    <div class="w-full overflow-x-auto">
    <table data-datatable data-page-length="10" data-empty-message="Tidak ada undangan yang cocok dengan filter." class="w-full text-sm">
        <thead>
            <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                <th data-no-sort class="py-3 dt-center text-center">Aksi</th>
                <th class="py-3 pr-4">Undangan &amp; Slug</th>
                <th class="py-3 pr-4">Client</th>
                <th class="py-3 pr-4">Tema</th>
                <th class="py-3 pr-4">Status &amp; Masa Aktif</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-champagne/15">
            @foreach ($daftarUndangan as $undangan)
                @php
                    $urlPublik = Route::has('undangan.tampil') ? route('undangan.tampil', $undangan->slug) : url('/'.$undangan->slug);
                    $waClientUnd = \App\Models\Pengguna::normalisasiNomorWa($undangan->pengguna?->nomor_wa);
                    $namaClientUnd = $undangan->pengguna?->nama ?? 'Kak';
                    $pasanganUnd = trim($undangan->nama_panggilan_pria.' & '.$undangan->nama_panggilan_wanita);
                    $temaUnd = $undangan->tema?->nama_tema ?? '-';
                    $sapaanWaUnd = \App\Support\PengaturanSesiTemu::sapaanWaktu();
                    $tglMasaAktifUnd = $undangan->berlaku_sampai?->translatedFormat('d M Y');
                    $barisMasaAktifUnd = $tglMasaAktifUnd ? "• Masa Aktif: s.d. {$tglMasaAktifUnd}" : '• Status: Aktif';
                    $barisBerakhirUnd = $tglMasaAktifUnd ? "• Berakhir pada: {$tglMasaAktifUnd}" : '• Status: Masa aktif berakhir';
                    $pesanWaUnd = match (true) {
                        $undangan->sudahKedaluwarsa() => implode("\r\n", [
                            "Halo Kak {$namaClientUnd}, selamat {$sapaanWaUnd} :)",
                            '',
                            'Kami dari tim *SesiTemu* ingin menginformasikan bahwa masa aktif undangan digital Kakak saat ini sudah berakhir:',
                            '',
                            "• Pasangan: *{$pasanganUnd}*",
                            "• Tema: {$temaUnd}",
                            "• Link: sesitemu.id/{$undangan->slug}",
                            $barisBerakhirUnd,
                            '',
                            'Data undangan, galeri foto, serta ucapan tamu Kakak tetap tersimpan aman di sistem kami.',
                            '',
                            'Jika Kakak ingin memperpanjang masa aktifnya supaya link undangan bisa dibuka kembali oleh tamu, langsung balas pesan ini ya, Kak. Kami siap bantu prosesnya.',
                            '',
                            'Salam hangat,',
                            'Tim *SesiTemu*',
                        ]),
                        $undangan->status_publikasi => implode("\r\n", [
                            "Halo Kak {$namaClientUnd}, selamat {$sapaanWaUnd} :)",
                            '',
                            'Kabar baik dari tim *SesiTemu*, undangan digital Kakak sudah *aktif* dan siap dibagikan ke tamu undangan:',
                            '',
                            "• Pasangan: *{$pasanganUnd}*",
                            "• Tema: {$temaUnd}",
                            "• Link Undangan: {$urlPublik}",
                            $barisMasaAktifUnd,
                            '',
                            'Kakak sudah bisa menyebarkan link personal ke masing-masing tamu serta memantau RSVP dan ucapan langsung dari dashboard.',
                            '',
                            'Jika ada revisi data, tambahan foto, atau kendala menjelang hari acara, langsung kabari kami lewat chat ini ya, Kak. Semoga seluruh persiapan hingga hari H berjalan lancar!',
                            '',
                            'Salam hangat,',
                            'Tim *SesiTemu*',
                        ]),
                        default => implode("\r\n", [
                            "Halo Kak {$namaClientUnd}, selamat {$sapaanWaUnd} :)",
                            '',
                            'Kami dari tim *SesiTemu* ingin mengabarkan bahwa draft undangan digital Kakak sudah siap dilengkapi:',
                            '',
                            "• Pasangan: *{$pasanganUnd}*",
                            "• Tema: {$temaUnd}",
                            "• Link: sesitemu.id/{$undangan->slug}",
                            '• Status: Draft (belum aktif)',
                            '',
                            'Kakak bisa langsung melengkapi detail acara, galeri foto, dan daftar tamu melalui dashboard, lalu mengaktifkannya kapan saja saat sudah siap.',
                            '',
                            'Kalau ada pertanyaan, kendala pengisian, atau ingin dibantu tim kami lewat Paket Terima Beres, langsung balas chat ini saja ya, Kak.',
                            '',
                            'Salam hangat,',
                            'Tim *SesiTemu*',
                        ]),
                    };
                    $sedangAktif = $undangan->status_publikasi && ! $undangan->sudahKedaluwarsa();
                    $payloadAksi = json_encode([
                        'id' => $undangan->id,
                        'pasangan' => $pasanganUnd,
                        'slug' => $undangan->slug,
                        'masa_aktif_label' => $tglMasaAktifUnd ? 's.d. '.$tglMasaAktifUnd : 'Belum aktif',
                        'sedang_aktif' => $sedangAktif,
                        'url_publik' => $urlPublik,
                        'url_kelola' => route('dashboard.undangan.kelola', $undangan),
                        'url_perpanjang' => route('admin.undangan.perpanjang', $undangan),
                        'url_nonaktifkan' => route('admin.undangan.nonaktifkan', $undangan),
                        'url_hapus' => route('admin.undangan.destroy', $undangan),
                        'url_wa' => $waClientUnd ? \App\Support\PengaturanSesiTemu::urlWa($waClientUnd, $pesanWaUnd) : null,
                        'pesan_wa' => $pesanWaUnd,
                    ], JSON_UNESCAPED_UNICODE);
                @endphp
                <tr>
                    <td class="py-3.5 dt-center text-center whitespace-nowrap">
                        <div class="inline-flex items-center justify-center gap-1.5">
                            @if ($sedangAktif)
                                <a
                                    href="{{ route('dashboard.undangan.kelola', $undangan) }}"
                                    title="Edit Isian Client"
                                    class="inline-flex items-center gap-1 rounded-lg border border-champagne/55 bg-champagne/12 px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-charcoal hover:bg-champagne/25 transition"
                                >
                                    <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                    </svg>
                                    <span>Edit Isian</span>
                                </a>
                            @elseif ($undangan->sudahKedaluwarsa())
                                <button
                                    type="button"
                                    data-buka-modal-perpanjang
                                    data-aksi="{{ $payloadAksi }}"
                                    title="Perpanjang Masa Aktif Undangan"
                                    class="inline-flex items-center gap-1 rounded-lg bg-sage px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-white hover:bg-[#3b5047] cursor-pointer shadow-xs transition"
                                >
                                    <svg class="h-3.5 w-3.5 text-white shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    <span>Perpanjang</span>
                                </button>
                            @else
                                <form
                                    action="{{ route('admin.undangan.aktifkan', $undangan) }}"
                                    method="POST"
                                    data-swal-title="Aktifkan Undangan?"
                                    data-swal-confirm="Undangan {{ $pasanganUnd }} (sesitemu.id/{{ $undangan->slug }}) akan dipublikasikan dan aktif selama {{ $durasiBulanAktif }} bulan."
                                    data-swal-icon="question"
                                    data-swal-confirm-button="Ya, Aktifkan"
                                    data-swal-confirm-color="#4B6358"
                                    data-swal-loading-title="Mengaktifkan Undangan..."
                                    data-swal-loading-text="Sedang memublikasikan undangan &amp; mengatur masa aktif {{ $durasiBulanAktif }} bulan..."
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Aktifkan Undangan ({{ $durasiBulanAktif }} Bulan)" class="inline-flex items-center gap-1 rounded-lg bg-sage px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-white hover:bg-[#3b5047] cursor-pointer shadow-xs transition">
                                        <svg class="h-3.5 w-3.5 text-white shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21.801 10A10 10 0 1 1 17 3.335"/>
                                            <path d="m9 11 3 3L22 4"/>
                                        </svg>
                                        <span>Aktifkan</span>
                                    </button>
                                </form>
                            @endif

                            {{-- Tombol Menu Lainnya (Titik Tiga, Delegated untuk Stabilitas DataTables) --}}
                            <button
                                type="button"
                                data-buka-menu-undangan
                                data-aksi="{{ $payloadAksi }}"
                                aria-label="Menu aksi lainnya untuk {{ $pasanganUnd }}"
                                title="Aksi Lainnya"
                                class="inline-flex h-8 w-8 sm:h-7 sm:w-7 items-center justify-center rounded-lg border border-charcoal/15 bg-white text-charcoal/70 hover:bg-ivory hover:text-charcoal cursor-pointer transition"
                            >
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <circle cx="12" cy="5" r="1.75"/>
                                    <circle cx="12" cy="12" r="1.75"/>
                                    <circle cx="12" cy="19" r="1.75"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                    <td class="py-3.5 pr-4">
                        <p class="font-semibold text-charcoal">{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</p>
                        <a href="{{ $urlPublik }}" target="_blank" class="text-xs font-mono text-sage hover:underline">sesitemu.id/{{ $undangan->slug }}</a>
                    </td>
                    <td class="py-3.5 pr-4">
                        <p class="font-medium text-charcoal">{{ $undangan->pengguna?->nama ?? '-' }}</p>
                        <p class="text-xs text-charcoal/60">{{ $undangan->pengguna?->email }}</p>
                    </td>
                    <td class="py-3.5 pr-4 text-charcoal/80">{{ $undangan->tema?->nama_tema ?? '-' }}</td>
                    <td class="py-3.5 pr-4">
                        @if ($undangan->sudahKedaluwarsa())
                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">Kedaluwarsa</span>
                        @elseif ($undangan->status_publikasi)
                            <span class="rounded-full bg-sage/15 px-2.5 py-0.5 text-xs font-semibold text-sage">Aktif</span>
                        @else
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Draft</span>
                        @endif

                        @if ($undangan->berlaku_sampai)
                            <p class="mt-1 text-xs text-charcoal/60">s.d. {{ $undangan->berlaku_sampai->translatedFormat('d M Y') }}</p>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>

{{-- Dropdown Menu Aksi Undangan (Di Luar DataTables agar Bebas Konflik DOM) --}}
<div
    data-menu-aksi-undangan
    x-show="menuTerbuka && menuAksi !== null"
    x-cloak
    x-transition.opacity.duration.120ms
    :style="menuGaya"
    class="fixed z-50 !m-0 w-52 rounded-xl bg-white p-1.5 text-left shadow-xl ring-1 ring-charcoal/12 space-y-0.5"
>
    <a
        :href="menuAksi?.url_publik || '#'"
        target="_blank"
        rel="noopener"
        title="Preview Undangan"
        @click="tutupMenuAksi()"
        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory hover:text-sage transition"
    >
        <svg class="h-3.5 w-3.5 text-charcoal/60 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
        <span>Preview</span>
    </a>

    <a
        x-show="menuAksi && !menuAksi.sedang_aktif"
        :href="menuAksi?.url_kelola || '#'"
        title="Edit Isian Client"
        @click="tutupMenuAksi()"
        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory transition"
    >
        <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
        </svg>
        <span>Edit Isian</span>
    </a>

    <button
        type="button"
        x-show="menuAksi && menuAksi.sedang_aktif"
        @click="const aksi = menuAksi; if (aksi) bukaModalPerpanjang(aksi);"
        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-sage hover:bg-sage/10 cursor-pointer transition"
    >
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
        </svg>
        <span>Perpanjang Masa Aktif</span>
    </button>

    <a
        x-show="menuAksi && menuAksi.url_wa"
        :href="menuAksi?.url_wa || '#'"
        target="_blank"
        rel="noopener"
        @click="tutupMenuAksi()"
        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-emerald-700 hover:bg-emerald-50 transition"
    >
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
        </svg>
        <span>Hubungi WhatsApp</span>
    </a>

    <button
        type="button"
        x-show="menuAksi && menuAksi.pesan_wa"
        @click="salinPesanWa()"
        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory cursor-pointer transition"
    >
        <svg class="h-3.5 w-3.5 text-charcoal/60 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
        </svg>
        <span>Salin Pesan WA</span>
    </button>

    <form
        x-show="menuAksi && menuAksi.sedang_aktif"
        :action="menuAksi?.url_nonaktifkan || '#'"
        method="POST"
        data-swal-title="Nonaktifkan Undangan?"
        :data-swal-confirm="`Undangan ${menuAksi?.pasangan || ''} (sesitemu.id/${menuAksi?.slug || ''}) akan dikembalikan ke mode Draft.`"
        data-swal-icon="warning"
        data-swal-confirm-button="Ya, Nonaktifkan"
        data-swal-confirm-color="#D97706"
        data-swal-loading-title="Menonaktifkan Undangan..."
        data-swal-loading-text="Sedang mengembalikan status undangan ke mode Draft..."
    >
        @csrf
        @method('PATCH')
        <button type="submit" @click="tutupMenuAksi()" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-amber-800 hover:bg-amber-50 cursor-pointer transition">
            <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="10" x2="10" y1="15" y2="9"/>
                <line x1="14" x2="14" y1="15" y2="9"/>
            </svg>
            <span>Nonaktifkan</span>
        </button>
    </form>

    <div class="my-1 border-t border-champagne/20"></div>

    <form
        :action="menuAksi?.url_hapus || '#'"
        method="POST"
        data-swal-title="Hapus Undangan Permanen?"
        :data-swal-confirm="`Yakin ingin menghapus undangan ${menuAksi?.pasangan || ''} (sesitemu.id/${menuAksi?.slug || ''}) beserta seluruh foto dan data tamunya? Tindakan ini tidak dapat dibatalkan.`"
        data-swal-icon="warning"
        data-swal-confirm-button="Ya, Hapus Permanen"
        data-swal-confirm-color="#DC2626"
        data-swal-loading-title="Menghapus Undangan..."
    >
        @csrf
        @method('DELETE')
        <button type="submit" @click="tutupMenuAksi()" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 cursor-pointer transition">
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 6h18"/>
                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
            </svg>
            <span>Hapus Permanen</span>
        </button>
    </form>
</div>

{{-- Modal Buat Undangan untuk Client --}}
<div
    x-show="modalBuatTerbuka"
    x-cloak
    x-transition.opacity.duration.150ms
    @click.self="modalBuatTerbuka = false"
    role="dialog"
    aria-modal="true"
    aria-labelledby="judul-modal-buat-undangan"
    class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-4 overflow-y-auto"
>
    <div class="w-full max-w-xl rounded-2xl bg-white px-5 pt-5 pb-4 sm:px-6 sm:pt-5 sm:pb-4 shadow-2xl ring-1 ring-champagne/25 my-8">
        <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
            <div>
                <h2 id="judul-modal-buat-undangan" class="font-serif text-xl sm:text-2xl font-bold text-charcoal">Buat Undangan Client</h2>
                <p class="text-xs sm:text-sm text-charcoal/65 mt-1">Pilih akun client, tema, link, dan nama mempelai. Setelah dibuat Anda langsung diarahkan ke editor isian.</p>
            </div>

            <button
                type="button"
                @click="modalBuatTerbuka = false"
                aria-label="Tutup modal buat undangan"
                class="rounded-lg p-1.5 text-charcoal/55 hover:bg-ivory hover:text-charcoal cursor-pointer transition"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @if ($daftarClient->isEmpty())
            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-xs sm:text-sm text-amber-900 space-y-2">
                <p class="font-semibold">Belum ada akun client terdaftar.</p>
                <p class="text-amber-900/80">Tambahkan akun client terlebih dahulu melalui menu Pengguna sebelum membuatkan undangan.</p>
                <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 transition">
                    <span>Buka Manajemen Pengguna →</span>
                </a>
            </div>
        @else
            <form
                action="{{ route('admin.undangan.store') }}"
                method="POST"
                class="mt-5 space-y-4"
                data-swal-loading
                data-swal-loading-title="Membuat Draft Undangan Client..."
                data-swal-loading-text="Sedang menyiapkan link dan halaman editor undangan..."
            >
                @csrf

                <div>
                    <label for="buat_pengguna_id" class="block text-xs font-semibold text-charcoal/80 mb-1">Akun Client</label>
                    <select
                        id="buat_pengguna_id"
                        name="pengguna_id"
                        data-select2-search="true"
                        required
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:bg-white focus:outline-none"
                    >
                        <option value="">-- Pilih Client --</option>
                        @foreach ($daftarClient as $clientItem)
                            <option value="{{ $clientItem->id }}" @selected((string) old('pengguna_id') === (string) $clientItem->id)>
                                {{ $clientItem->nama }} ({{ $clientItem->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="buat_tema_id" class="block text-xs font-semibold text-charcoal/80 mb-1">Pilih Tema</label>
                    <select
                        id="buat_tema_id"
                        name="tema_id"
                        data-select2-search="true"
                        required
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:bg-white focus:outline-none"
                    >
                        @foreach ($daftarTema as $temaItem)
                            <option value="{{ $temaItem->id }}" @selected((string) old('tema_id') === (string) $temaItem->id)>
                                {{ $temaItem->nama_tema }} ({{ $temaItem->kategoriLabel() }} — {{ $temaItem->hargaFormatted() }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="buat_slug" class="block text-xs font-semibold text-charcoal/80 mb-1">Link Undangan</label>
                    <div class="flex items-center rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border @error('slug') border-rose-400 ring-2 ring-rose-500/15 @else border-charcoal/15 @enderror bg-ivory/60 focus-within:border-champagne focus-within:bg-white">
                        <span class="text-charcoal/50 shrink-0">sesitemu.id/</span>
                        <input
                            id="buat_slug"
                            name="slug"
                            type="text"
                            value="{{ old('slug') }}"
                            required
                            placeholder="raka-maya"
                            class="w-full bg-transparent font-semibold text-charcoal focus:outline-none ml-0.5"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="buat_nama_panggilan_pria" class="block text-xs font-semibold text-charcoal/80 mb-1">Panggilan Pria</label>
                        <input
                            id="buat_nama_panggilan_pria"
                            name="nama_panggilan_pria"
                            type="text"
                            value="{{ old('nama_panggilan_pria') }}"
                            required
                            placeholder="Raka"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="buat_nama_lengkap_pria" class="block text-xs font-semibold text-charcoal/80 mb-1">Nama Lengkap Pria</label>
                        <input
                            id="buat_nama_lengkap_pria"
                            name="nama_lengkap_pria"
                            type="text"
                            value="{{ old('nama_lengkap_pria') }}"
                            required
                            placeholder="Raka Wijaya"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="buat_nama_panggilan_wanita" class="block text-xs font-semibold text-charcoal/80 mb-1">Panggilan Wanita</label>
                        <input
                            id="buat_nama_panggilan_wanita"
                            name="nama_panggilan_wanita"
                            type="text"
                            value="{{ old('nama_panggilan_wanita') }}"
                            required
                            placeholder="Maya"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="buat_nama_lengkap_wanita" class="block text-xs font-semibold text-charcoal/80 mb-1">Nama Lengkap Wanita</label>
                        <input
                            id="buat_nama_lengkap_wanita"
                            name="nama_lengkap_wanita"
                            type="text"
                            value="{{ old('nama_lengkap_wanita') }}"
                            required
                            placeholder="Maya Sari"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>

                <div class="pt-3.5 border-t border-champagne/20 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="modalBuatTerbuka = false"
                        class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 font-semibold text-charcoal hover:bg-ivory cursor-pointer transition"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                            <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                            <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                        </svg>
                        <span>Buat &amp; Lanjut Edit</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

{{-- Modal Perpanjang Masa Aktif Undangan (Durasi Custom) --}}
<div
    x-show="modalPerpanjangTerbuka"
    x-cloak
    x-transition.opacity.duration.150ms
    @click.self="modalPerpanjangTerbuka = false"
    role="dialog"
    aria-modal="true"
    aria-labelledby="judul-modal-perpanjang-undangan"
    class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-4 overflow-y-auto"
>
    <div class="w-full max-w-md rounded-2xl bg-white px-5 pt-5 pb-4 sm:px-6 sm:pt-5 sm:pb-4 shadow-2xl ring-1 ring-champagne/25 my-auto">
        <div class="flex items-start justify-between gap-4 pb-3.5 border-b border-champagne/20">
            <div>
                <h2 id="judul-modal-perpanjang-undangan" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">Perpanjang Masa Aktif</h2>
                <p class="text-xs text-charcoal/60 mt-0.5">
                    <span class="font-semibold text-charcoal" x-text="perpanjangPasangan"></span>
                    <span>&bull;</span>
                    <span class="font-mono text-sage" x-text="'sesitemu.id/' + perpanjangSlug"></span>
                </p>
            </div>

            <button
                type="button"
                @click="modalPerpanjangTerbuka = false"
                aria-label="Tutup modal perpanjang"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-ivory text-charcoal/60 hover:bg-champagne/15 hover:text-charcoal cursor-pointer transition shrink-0"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>

        <form
            :action="perpanjangUrl"
            method="POST"
            class="mt-4 space-y-4"
            data-swal-loading
            data-swal-loading-title="Memperpanjang Masa Aktif..."
            data-swal-loading-text="Sedang menambahkan durasi masa aktif undangan..."
        >
            @csrf
            @method('PATCH')

            <div class="rounded-xl bg-ivory/75 border border-champagne/25 px-3.5 py-2.5 flex items-center justify-between text-xs">
                <span class="text-charcoal/65">Masa aktif saat ini</span>
                <span class="font-semibold text-charcoal" x-text="perpanjangMasaSaatIni"></span>
            </div>

            <div>
                <p class="text-[11px] font-semibold text-charcoal/65 mb-2">Pilih cepat tambahan durasi:</p>
                <div class="grid grid-cols-4 gap-2">
                    <template x-for="bln in presetDurasiBulan" :key="bln">
                        <button
                            type="button"
                            @click="perpanjangBulan = bln"
                            :class="Number(perpanjangBulan) === bln ? 'border-sage bg-sage text-white font-bold shadow-xs' : 'border-charcoal/15 bg-ivory/60 text-charcoal/80 hover:bg-ivory font-semibold'"
                            class="rounded-lg border px-2.5 py-1.5 text-xs transition cursor-pointer"
                            x-text="`+${bln} Bln`"
                        ></button>
                    </template>
                </div>
            </div>

            <div>
                <label for="input_tambahan_bulan" class="block text-xs font-semibold text-charcoal/80 mb-1">Tambahan Durasi (Bulan)</label>
                <input
                    id="input_tambahan_bulan"
                    name="tambahan_bulan"
                    type="number"
                    min="1"
                    max="36"
                    required
                    x-model.number="perpanjangBulan"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-charcoal/55">Jika masih aktif, tambahan bulan dihitung dari tanggal berakhir saat ini (maks. 36 bulan).</p>
            </div>

            <div class="pt-3.5 border-t border-champagne/20 flex items-center justify-end gap-2">
                <button
                    type="button"
                    @click="modalPerpanjangTerbuka = false"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/20 bg-charcoal/[0.06] font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] cursor-pointer transition"
                >
                    <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                    <span>Batal</span>
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-[#3b5047] cursor-pointer transition"
                >
                    <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                    </svg>
                    <span>Perpanjang</span>
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
