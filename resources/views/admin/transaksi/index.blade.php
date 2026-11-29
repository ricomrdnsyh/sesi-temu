@extends('admin.kerangka')

@section('judul', 'Transaksi & Pembayaran — Admin SesiTemu')

@section('isi_admin')
<div
    x-data="{
        modalOrderTerbuka: {{ $errors->hasAny(['undangan_id', 'tema_id', 'paket', 'kode_promo']) ? 'true' : 'false' }},
        modalTolakTerbuka: false,
        tolakUrl: '',
        tolakInvoice: '',
        tolakClient: '',
        tolakAlasan: '',
        menuTerbuka: false,
        menuAksi: null,
        menuGaya: '',
        presetAlasanTolak: [
            'Bukti transfer buram atau tidak terbaca dengan jelas.',
            'Nominal transfer belum sesuai dengan total tagihan invoice.',
            'Dana belum masuk ke rekening SesiTemu, mohon periksa kembali.',
            'Rekening tujuan transfer tidak sesuai dengan rekening resmi SesiTemu.',
        ],
        init() {
            this.$el.addEventListener('click', (event) => {
                const tombol = event.target.closest('[data-buka-menu-transaksi]');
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

                if (ruangBawah < 250 && rect.top > 250) {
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
        bukaModalTolak(url, invoice, client) {
            this.tolakUrl = url;
            this.tolakInvoice = invoice;
            this.tolakClient = client;
            this.tolakAlasan = '';
            this.modalTolakTerbuka = true;
        },
        tutupSemuaModal() {
            this.modalOrderTerbuka = false;
            this.modalTolakTerbuka = false;
            this.tutupMenuAksi();
        },
    }"
    @keydown.escape.window="if (!window.Swal?.isVisible()) tutupSemuaModal()"
    @scroll.window.passive="tutupMenuAksi()"
    @resize.window="tutupMenuAksi()"
    @click.window="if (menuTerbuka && !$event.target.closest('[data-menu-aksi-transaksi]') && !$event.target.closest('[data-buka-menu-transaksi]')) tutupMenuAksi()"
    class="min-w-0 max-w-full space-y-5 sm:space-y-6"
>
    {{-- 4 KPI Transaksi --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-champagne/25">
            <p class="text-[11px] sm:text-xs font-semibold text-charcoal/60 truncate">Total Omzet Lunas</p>
            <p class="mt-1.5 font-sans tabular-nums text-base sm:text-2xl font-bold text-charcoal truncate">{{ \App\Models\Tema::formatRupiah($totalOmzetLunas) }}</p>
        </div>
        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-amber-200/80">
            <p class="text-[11px] sm:text-xs font-semibold text-charcoal/60 truncate">Menunggu Verifikasi</p>
            <p class="mt-1.5 font-sans tabular-nums text-base sm:text-2xl font-bold text-amber-700">{{ $jumlahMenungguVerifikasi }}</p>
        </div>
        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-champagne/25">
            <p class="text-[11px] sm:text-xs font-semibold text-charcoal/60 truncate">Menunggu Pembayaran</p>
            <p class="mt-1.5 font-sans tabular-nums text-base sm:text-2xl font-bold text-charcoal">{{ $jumlahMenungguBayar }}</p>
        </div>
        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-sage/25">
            <p class="text-[11px] sm:text-xs font-semibold text-charcoal/60 truncate">Transaksi Lunas</p>
            <p class="mt-1.5 font-sans tabular-nums text-base sm:text-2xl font-bold text-sage">{{ $jumlahLunas }}</p>
        </div>
    </div>

    {{-- DataTables Daftar Transaksi --}}
    <div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne/20">
            <div>
                <h1 class="text-base sm:text-lg font-bold text-charcoal">Daftar Transaksi &amp; Pembayaran</h1>
                <p class="text-xs text-charcoal/60 mt-0.5">Verifikasi bukti transfer client, catat order manual, dan aktifkan undangan otomatis saat lunas.</p>
            </div>

            <button
                type="button"
                @click="modalOrderTerbuka = true"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition shrink-0"
            >
                <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" x2="12" y1="5" y2="19"/>
                    <line x1="5" x2="19" y1="12" y2="12"/>
                </svg>
                <span>Catat Order Manual</span>
            </button>
        </div>

        {{-- Kotak Filter Data --}}
        <form action="{{ route('admin.transaksi.index') }}" method="GET" class="rounded-xl border border-dashed border-sage/50 bg-ivory/50 p-4 mb-5">
            <div class="flex items-center gap-1.5 text-xs font-bold text-sage mb-3">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 .78 1.625L15 11.85V19a1 1 0 0 1-1.447.894l-4-2A1 1 0 0 1 9 17v-5.15L3.22 4.625A1 1 0 0 1 3 4Z" />
                </svg>
                <span>Filter Data</span>
            </div>

            <div>
                <label for="filter_status_transaksi" class="block text-xs font-medium text-charcoal/75 mb-1.5">Status Pembayaran:</label>
                <select
                    id="filter_status_transaksi"
                    name="status"
                    data-auto-submit
                    class="w-full rounded-xl px-3.5 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-white"
                >
                    <option value="semua" @selected($status === 'semua')>Semua Status</option>
                    @foreach (\App\Models\Transaksi::STATUS_TERSEDIA as $kode => $label)
                        <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="w-full overflow-x-auto">
        <table data-datatable data-page-length="10" data-empty-message="Belum ada data transaksi tercatat." class="w-full text-sm">
            <thead>
                <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                    <th data-no-sort class="py-3 dt-center text-center">Aksi</th>
                    <th class="py-3 pr-4">Invoice &amp; Undangan</th>
                    <th class="py-3 pr-4">Client &amp; Tema</th>
                    <th class="py-3 pr-4">Paket &amp; Promo</th>
                    <th class="py-3 pr-4">Total Bayar</th>
                    <th class="py-3 pr-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-champagne/15">
                @foreach ($daftarTransaksi as $transaksi)
                    @php
                        $waClient = \App\Models\Pengguna::normalisasiNomorWa($transaksi->pengguna?->nomor_wa);
                        $namaClientTrx = $transaksi->pengguna?->nama ?? 'Kak';
                        $slugTrx = $transaksi->undangan?->slug ?? '-';
                        $pasanganTrx = $transaksi->undangan
                            ? trim($transaksi->undangan->nama_panggilan_pria.' & '.$transaksi->undangan->nama_panggilan_wanita)
                            : '-';
                        $paketTrx = $transaksi->labelPaket();
                        $sapaanWaTrx = \App\Support\PengaturanSesiTemu::sapaanWaktu();
                        $totalBayarWa = \App\Models\Tema::formatRupiah((int) $transaksi->total_bayar);
                        $alasanTolakWa = $transaksi->catatan_admin ?: 'Bukti transfer belum dapat kami verifikasi';
                        $urlUndanganTrx = $transaksi->undangan
                            ? (Route::has('undangan.tampil') ? route('undangan.tampil', $transaksi->undangan->slug) : url('/'.$transaksi->undangan->slug))
                            : null;
                        $linkAktifTrx = $urlUndanganTrx ?? "sesitemu.id/{$slugTrx}";
                        $urlKuitansiWa = $transaksi->urlKuitansiPublik();
                        $pesanWaTrx = match ($transaksi->status) {
                            'lunas' => implode("\r\n", array_filter([
                                "Halo Kak {$namaClientTrx}, selamat {$sapaanWaTrx} :)",
                                '',
                                'Terima kasih ya, Kak! Pembayaran Kakak sudah kami verifikasi *LUNAS* dan undangan digital Kakak kini sudah aktif:',
                                '',
                                "• Invoice: *{$transaksi->kode_invoice}*",
                                "• Undangan: *{$pasanganTrx}* ({$linkAktifTrx})",
                                "• Paket: {$paketTrx}",
                                "• Total Bayar: *{$totalBayarWa}*",
                                $urlKuitansiWa ? "• Kuitansi PDF: {$urlKuitansiWa}" : null,
                                '',
                                'Kakak sudah bisa langsung menyebarkan link personal ke tamu serta memantau RSVP dan ucapan lewat dashboard.',
                                '',
                                'Kalau ada revisi atau hal lain yang ingin dibantu menjelang acara, langsung kabari kami lewat chat ini ya, Kak. Semoga acaranya lancar!',
                                '',
                                'Salam hangat,',
                                'Tim *SesiTemu*',
                            ], static fn ($baris): bool => $baris !== null)),
                            'ditolak' => implode("\r\n", [
                                "Halo Kak {$namaClientTrx}, selamat {$sapaanWaTrx} :)",
                                '',
                                'Kami dari tim *SesiTemu* ingin menginformasikan bahwa bukti pembayaran untuk transaksi berikut belum bisa kami verifikasi:',
                                '',
                                "• Invoice: *{$transaksi->kode_invoice}*",
                                "• Undangan: *{$pasanganTrx}* (sesitemu.id/{$slugTrx})",
                                "• Total Tagihan: *{$totalBayarWa}*",
                                "• Catatan: {$alasanTolakWa}",
                                '',
                                'Mohon bantuannya untuk mengecek kembali detail transfer dan mengunggah ulang bukti pembayaran yang jelas melalui dashboard Kakak.',
                                '',
                                'Jika ada kendala atau butuh konfirmasi lebih lanjut, langsung balas chat ini ya, Kak. Kami siap bantu.',
                                '',
                                'Salam hangat,',
                                'Tim *SesiTemu*',
                            ]),
                            'menunggu_verifikasi' => implode("\r\n", [
                                "Halo Kak {$namaClientTrx}, selamat {$sapaanWaTrx} :)",
                                '',
                                'Kami dari tim *SesiTemu* ingin mengonfirmasi transaksi berikut yang saat ini sedang dalam proses verifikasi:',
                                '',
                                "• Invoice: *{$transaksi->kode_invoice}*",
                                "• Undangan: *{$pasanganTrx}* (sesitemu.id/{$slugTrx})",
                                "• Paket: {$paketTrx}",
                                "• Total Tagihan: *{$totalBayarWa}*",
                                '',
                                'Kami sedang mengecek bukti transfer yang Kakak unggah. Jika ada detail tambahan atau pertanyaan terkait aktivasi undangan, silakan langsung balas chat ini ya, Kak.',
                                '',
                                'Salam hangat,',
                                'Tim *SesiTemu*',
                            ]),
                            default => implode("\r\n", [
                                "Halo Kak {$namaClientTrx}, selamat {$sapaanWaTrx} :)",
                                '',
                                'Kami dari tim *SesiTemu* ingin mengonfirmasi tagihan aktivasi undangan digital Kakak berikut ini:',
                                '',
                                "• Invoice: *{$transaksi->kode_invoice}*",
                                "• Undangan: *{$pasanganTrx}* (sesitemu.id/{$slugTrx})",
                                "• Paket: {$paketTrx}",
                                "• Total Tagihan: *{$totalBayarWa}*",
                                '',
                                'Jika Kakak sudah melakukan transfer, silakan unggah bukti pembayaran lewat dashboard atau kirimkan langsung ke chat ini agar undangan bisa segera kami aktifkan.',
                                '',
                                'Kalau ada pertanyaan soal pembayaran atau paket layanan, langsung balas pesan ini saja ya, Kak.',
                                '',
                                'Salam hangat,',
                                'Tim *SesiTemu*',
                            ]),
                        };
                        $payloadAksiTrx = json_encode([
                            'id' => $transaksi->id,
                            'kode_invoice' => $transaksi->kode_invoice,
                            'nama_client' => $namaClientTrx,
                            'status' => $transaksi->status,
                            'sudah_lunas' => $transaksi->status === 'lunas',
                            'bisa_tolak' => in_array($transaksi->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true),
                            'url_bukti' => $transaksi->urlBukti(),
                            'url_invoice_pdf' => route('admin.transaksi.invoice-pdf', $transaksi),
                            'url_tolak' => route('admin.transaksi.tolak', $transaksi),
                            'url_hapus' => $transaksi->status !== 'lunas' ? route('admin.transaksi.destroy', $transaksi) : null,
                            'url_undangan' => $urlUndanganTrx,
                            'url_wa' => $waClient ? \App\Support\PengaturanSesiTemu::urlWa($waClient, $pesanWaTrx) : null,
                            'pesan_wa' => $pesanWaTrx,
                        ], JSON_UNESCAPED_UNICODE);
                    @endphp
                    <tr>
                        <td class="py-3.5 dt-center text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                @if ($transaksi->status !== 'lunas')
                                    <form
                                        action="{{ route('admin.transaksi.verifikasi', $transaksi) }}"
                                        method="POST"
                                        data-swal-title="Verifikasi Lunas?"
                                        data-swal-confirm="Tandai invoice {{ $transaksi->kode_invoice }} sebagai Lunas dan aktifkan undangan secara otomatis?"
                                        data-swal-icon="question"
                                        data-swal-confirm-button="Ya, Verifikasi Lunas"
                                        data-swal-confirm-color="#4B6358"
                                        data-swal-loading-title="Memverifikasi Transaksi..."
                                        data-swal-loading-text="Sedang mengaktifkan undangan dan menyimpan status lunas..."
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-sage px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-white hover:bg-[#3b5047] cursor-pointer shadow-xs transition">
                                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21.801 10A10 10 0 1 1 17 3.335"/>
                                                <path d="m9 11 3 3L22 4"/>
                                            </svg>
                                            <span>Verifikasi</span>
                                        </button>
                                    </form>
                                @else
                                    <a
                                        href="{{ route('admin.transaksi.invoice-pdf', $transaksi) }}"
                                        title="Unduh Kuitansi / Invoice PDF"
                                        aria-label="Unduh Kuitansi PDF {{ $transaksi->kode_invoice }}"
                                        class="inline-flex items-center gap-1 rounded-lg border border-rose-200/80 bg-rose-50/75 px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100/80 transition"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                            <polyline points="14 2 14 8 20 8"/>
                                            <line x1="16" x2="8" y1="13" y2="13"/>
                                            <line x1="16" x2="8" y1="17" y2="17"/>
                                        </svg>
                                        <span>Invoice PDF</span>
                                    </a>
                                @endif

                                {{-- Tombol Menu Lainnya (Titik Tiga, Delegated untuk Stabilitas DataTables) --}}
                                <button
                                    type="button"
                                    data-buka-menu-transaksi
                                    data-aksi="{{ $payloadAksiTrx }}"
                                    aria-label="Menu aksi lainnya untuk {{ $transaksi->kode_invoice }}"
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
                            <p class="font-mono font-bold text-charcoal">{{ $transaksi->kode_invoice }}</p>
                            <p class="text-xs text-sage">sesitemu.id/{{ $transaksi->undangan?->slug ?? '-' }}</p>
                        </td>
                        <td class="py-3.5 pr-4">
                            <p class="font-medium text-charcoal">{{ $transaksi->pengguna?->nama ?? '-' }}</p>
                            <p class="text-xs text-charcoal/60">{{ $transaksi->tema?->nama_tema ?? '-' }}</p>
                        </td>
                        <td class="py-3.5 pr-4">
                            <p class="font-medium text-charcoal">{{ $transaksi->labelPaket() }}</p>
                            @if ($transaksi->promo)
                                <p class="text-xs text-sage">Promo {{ $transaksi->promo->kode }} (-{{ \App\Models\Tema::formatRupiah($transaksi->potongan_promo) }})</p>
                            @endif
                        </td>
                        <td class="py-3.5 pr-4 font-bold text-charcoal">
                            {{ \App\Models\Tema::formatRupiah($transaksi->total_bayar) }}
                        </td>
                        <td class="py-3.5 pr-4">
                            @php
                                $badgeStatus = match ($transaksi->status) {
                                    'lunas' => 'bg-sage/15 text-sage',
                                    'menunggu_verifikasi' => 'bg-amber-100 text-amber-800',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                    default => 'bg-charcoal/10 text-charcoal/80',
                                };
                            @endphp
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeStatus }}">
                                {{ $transaksi->labelStatus() }}
                            </span>
                            @if ($transaksi->diverifikasi_pada)
                                <p class="mt-1 text-[11px] text-charcoal/55">{{ $transaksi->diverifikasi_pada->translatedFormat('d M Y H:i') }}</p>
                            @endif
                            @if ($transaksi->status === 'ditolak' && $transaksi->catatan_admin)
                                <p class="mt-1 text-[11px] text-rose-700/85 max-w-[200px] leading-snug">{{ $transaksi->catatan_admin }}</p>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>

    {{-- Dropdown Menu Aksi Transaksi (Di Luar DataTables agar Bebas Konflik DOM) --}}
    <div
        data-menu-aksi-transaksi
        x-show="menuTerbuka && menuAksi !== null"
        x-cloak
        x-transition.opacity.duration.120ms
        :style="menuGaya"
        class="fixed z-50 !m-0 w-52 rounded-xl bg-white p-1.5 text-left shadow-xl ring-1 ring-charcoal/12 space-y-0.5"
    >
        <a
            x-show="menuAksi && menuAksi.url_bukti"
            :href="menuAksi?.url_bukti || '#'"
            target="_blank"
            rel="noopener"
            @click="tutupMenuAksi()"
            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory hover:text-sage transition"
        >
            <svg class="h-3.5 w-3.5 text-charcoal/60 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            <span>Lihat Bukti Transfer</span>
        </a>

        <a
            x-show="menuAksi && !menuAksi.sudah_lunas"
            :href="menuAksi?.url_invoice_pdf || '#'"
            @click="tutupMenuAksi()"
            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 transition"
        >
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" x2="8" y1="13" y2="13"/>
                <line x1="16" x2="8" y1="17" y2="17"/>
            </svg>
            <span>Unduh Invoice PDF</span>
        </a>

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

        <a
            x-show="menuAksi && menuAksi.sudah_lunas && menuAksi.url_undangan"
            :href="menuAksi?.url_undangan || '#'"
            target="_blank"
            rel="noopener"
            @click="tutupMenuAksi()"
            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory hover:text-sage transition"
        >
            <svg class="h-3.5 w-3.5 text-charcoal/60 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                <polyline points="15 3 21 3 21 9"/>
                <line x1="10" x2="21" y1="14" y2="3"/>
            </svg>
            <span>Preview Undangan</span>
        </a>

        <div x-show="menuAksi && (menuAksi.bisa_tolak || menuAksi.url_hapus)" class="my-1 border-t border-champagne/20"></div>

        <button
            type="button"
            x-show="menuAksi && menuAksi.bisa_tolak"
            data-buka-modal-tolak-transaksi
            @click="const aksi = menuAksi; tutupMenuAksi(); if (aksi) bukaModalTolak(aksi.url_tolak, aksi.kode_invoice, aksi.nama_client);"
            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-amber-800 hover:bg-amber-50 cursor-pointer transition"
        >
            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="m15 9-6 6"/>
                <path d="m9 9 6 6"/>
            </svg>
            <span>Tolak Pembayaran</span>
        </button>

        <form
            x-show="menuAksi && menuAksi.url_hapus"
            :action="menuAksi?.url_hapus || '#'"
            method="POST"
            data-swal-title="Hapus Transaksi?"
            :data-swal-confirm="`Yakin ingin menghapus transaksi ${menuAksi?.kode_invoice || ''} (${menuAksi?.nama_client || ''})? Tindakan ini tidak dapat dibatalkan.`"
            data-swal-icon="warning"
            data-swal-confirm-button="Ya, Hapus"
            data-swal-confirm-color="#DC2626"
            data-swal-loading-title="Menghapus Transaksi..."
        >
            @csrf
            @method('DELETE')
            <button type="submit" @click="tutupMenuAksi()" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 cursor-pointer transition">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                </svg>
                <span>Hapus Transaksi</span>
            </button>
        </form>
    </div>

    {{-- Modal Catat Order / Transaksi Manual --}}
    <div
        x-show="modalOrderTerbuka"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="modalOrderTerbuka = false"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judul-modal-catat-order"
        class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
    >
        <div class="relative w-full max-w-xl rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 my-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
                <div>
                    <h2 id="judul-modal-catat-order" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">Catat Order / Transaksi Manual</h2>
                    <p class="text-xs text-charcoal/60 mt-0.5">Buat invoice manual untuk client dan aktifkan undangan secara otomatis bila sudah lunas.</p>
                </div>

                <button
                    type="button"
                    @click="modalOrderTerbuka = false"
                    aria-label="Tutup modal catat order"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-ivory text-charcoal/60 hover:bg-champagne/15 hover:text-charcoal cursor-pointer transition shrink-0"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            @if ($daftarUndangan->isEmpty())
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50/75 p-4 text-xs sm:text-sm text-amber-900 space-y-2">
                    <p class="font-semibold">Belum ada undangan client yang tercatat.</p>
                    <p class="text-amber-900/80">Buat draft undangan client terlebih dahulu melalui menu Undangan sebelum mencatat transaksi manual.</p>
                </div>
            @else
                <form
                    action="{{ route('admin.transaksi.store') }}"
                    method="POST"
                    class="mt-4 space-y-4"
                    data-swal-loading
                    data-swal-loading-title="Menyimpan Order Transaksi..."
                    data-swal-loading-text="Sedang menghitung rincian tagihan &amp; membuat invoice..."
                >
                    @csrf

                    <div>
                        <label for="order_undangan_id" class="block text-xs font-semibold text-charcoal/80 mb-1">Undangan Client</label>
                        <select
                            id="order_undangan_id"
                            name="undangan_id"
                            data-select2-search="true"
                            required
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                            @foreach ($daftarUndangan as $itemUndangan)
                                <option value="{{ $itemUndangan->id }}" @selected((string) old('undangan_id') === (string) $itemUndangan->id)>
                                    {{ $itemUndangan->nama_panggilan_pria }} &amp; {{ $itemUndangan->nama_panggilan_wanita }} (sesitemu.id/{{ $itemUndangan->slug }}) — {{ $itemUndangan->pengguna?->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('undangan_id')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="order_tema_id" class="block text-xs font-semibold text-charcoal/80 mb-1">Tema Dipilih</label>
                            <select
                                id="order_tema_id"
                                name="tema_id"
                                data-select2-search="true"
                                required
                                class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                            >
                                @foreach ($daftarTema as $temaItem)
                                    <option value="{{ $temaItem->id }}" @selected((string) old('tema_id') === (string) $temaItem->id)>
                                        {{ $temaItem->nama_tema }} ({{ $temaItem->kategoriLabel() }} — {{ $temaItem->hargaFormatted() }})
                                    </option>
                                @endforeach
                            </select>
                            @error('tema_id')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="order_paket" class="block text-xs font-semibold text-charcoal/80 mb-1">Paket Layanan</label>
                            <select
                                id="order_paket"
                                name="paket"
                                required
                                class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                            >
                                <option value="mandiri" @selected(old('paket', 'mandiri') === 'mandiri')>Paket Mandiri (Harga Tema)</option>
                                <option value="terima_beres" @selected(old('paket') === 'terima_beres')>Paket Terima Beres (+{{ \App\Models\Tema::formatRupiah(\App\Support\PengaturanSesiTemu::biayaTerimaBeres()) }})</option>
                            </select>
                            @error('paket')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="order_kode_promo" class="block text-xs font-semibold text-charcoal/80 mb-1">Kode Promo (Opsional)</label>
                            <select
                                id="order_kode_promo"
                                name="kode_promo"
                                class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                            >
                                <option value="">-- Tanpa Promo --</option>
                                @foreach ($daftarPromo as $promoItem)
                                    <option value="{{ $promoItem->kode }}" @selected((string) old('kode_promo') === (string) $promoItem->kode)>
                                        {{ $promoItem->kode }} — {{ $promoItem->labelDiskon() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kode_promo')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="order_catatan_admin" class="block text-xs font-semibold text-charcoal/80 mb-1">Catatan Admin (Opsional)</label>
                            <input
                                id="order_catatan_admin"
                                type="text"
                                name="catatan_admin"
                                value="{{ old('catatan_admin') }}"
                                placeholder="Contoh: Transfer BCA terkonfirmasi via WA"
                                class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                            >
                            @error('catatan_admin')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 rounded-lg bg-ivory/80 px-3.5 py-2.5 ring-1 ring-champagne/25 text-xs font-semibold text-charcoal cursor-pointer">
                        <input
                            type="checkbox"
                            name="langsung_lunas"
                            value="1"
                            @checked(old('undangan_id') !== null ? old('langsung_lunas') : true)
                            class="rounded border-charcoal/25 text-sage accent-[#4B6358]"
                        >
                        <span>Langsung tandai <strong>Lunas</strong> &amp; aktifkan undangan otomatis</span>
                    </label>

                    <div class="pt-2 border-t border-champagne/20 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="modalOrderTerbuka = false"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/20 bg-charcoal/[0.06] font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] hover:border-charcoal/30 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                            <span>Batal</span>
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-[#3b5047] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                                <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                                <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                            </svg>
                            <span>Simpan Order</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    {{-- Modal Tolak Pembayaran dengan Alasan --}}
    <div
        x-show="modalTolakTerbuka"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="modalTolakTerbuka = false"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judul-modal-tolak-transaksi"
        class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
    >
        <div class="relative w-full max-w-md rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 my-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
                <div>
                    <h2 id="judul-modal-tolak-transaksi" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">Tolak Pembayaran</h2>
                    <p class="text-xs text-charcoal/60 mt-0.5">
                        Invoice <span class="font-mono font-semibold text-charcoal" x-text="tolakInvoice"></span> — <span x-text="tolakClient"></span>
                    </p>
                </div>

                <button
                    type="button"
                    @click="modalTolakTerbuka = false"
                    aria-label="Tutup modal tolak pembayaran"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-ivory text-charcoal/60 hover:bg-champagne/15 hover:text-charcoal cursor-pointer transition shrink-0"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <form
                :action="tolakUrl"
                method="POST"
                class="mt-4 space-y-4"
                data-swal-loading
                data-swal-loading-title="Memperbarui Status..."
                data-swal-loading-text="Sedang mencatat alasan penolakan transaksi..."
            >
                @csrf
                @method('PATCH')

                <div>
                    <p class="text-[11px] font-semibold text-charcoal/65 mb-2">Pilih alasan cepat (opsional):</p>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="(teksPreset, idxP) in presetAlasanTolak" :key="idxP">
                            <button
                                type="button"
                                @click="tolakAlasan = teksPreset"
                                :class="tolakAlasan === teksPreset ? 'border-rose-300 bg-rose-50 text-rose-700 font-semibold' : 'border-charcoal/15 bg-ivory/70 text-charcoal/75 hover:bg-ivory'"
                                class="rounded-md border px-2.5 py-1 text-[11px] text-left transition cursor-pointer"
                                x-text="teksPreset"
                            ></button>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="alasan_tolak_transaksi" class="block text-xs font-semibold text-charcoal/80 mb-1">Alasan Penolakan (Tampil ke Client)</label>
                    <textarea
                        id="alasan_tolak_transaksi"
                        name="catatan_admin"
                        rows="3"
                        required
                        x-model="tolakAlasan"
                        placeholder="Jelaskan kendala bukti transfer agar client dapat mengunggah ulang dengan benar..."
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-rose-400 focus:bg-white focus:outline-none"
                    ></textarea>
                </div>

                <div class="pt-3 border-t border-champagne/20 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="modalTolakTerbuka = false"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/20 bg-charcoal/[0.06] font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] hover:border-charcoal/30 active:scale-[0.98] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-rose-600 font-semibold text-white hover:bg-rose-700 active:scale-[0.98] transition cursor-pointer"
                    >
                        Tolak Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
