@php
    $ekspresiTerbuka = $ekspresiTerbuka ?? 'detailTransaksi !== null';
    $aksiTutup = $aksiTutup ?? 'tutupDetailTransaksi()';
    $idJudul = $idJudul ?? 'judul-modal-detail-pembayaran';
    $adalahModalAktivasi = (bool) ($adalahModalAktivasi ?? false);
    $idPrefix = $idPrefix ?? '';
    $detailAwal = $detailAwal ?? null;
    $daftarInvoicePilih = $daftarInvoicePilih ?? [];
@endphp
<div
    @if ($detailAwal !== null)
        x-data="{
            detailTransaksi: @js($detailAwal),
            daftarInvoice: @js($daftarInvoicePilih),
        }"
    @endif
    @if ($adalahModalAktivasi)
        data-modal-aktivasi
        data-aktivasi-undangan-id="{{ $undangan->id }}"
        @keydown.escape.window="if (({{ $ekspresiTerbuka }}) && !galeriLightbox && !window.Swal?.isVisible()) { {{ $aksiTutup }}; }"
    @else
        data-modal-detail-pembayaran
    @endif
    x-show="{{ $ekspresiTerbuka }}"
    x-cloak
    x-transition.opacity.duration.150ms
    @click.self="{{ $aksiTutup }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $idJudul }}"
    class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4"
>
    <div
        @if ($adalahModalAktivasi)
            id="{{ $idPrefix }}form-aktivasi-pembayaran"
        @endif
        x-show="{{ $ekspresiTerbuka }}"
        x-transition.scale.95.duration.150ms
        @click.stop
        class="relative w-full max-w-lg max-h-[90dvh] rounded-2xl bg-white shadow-2xl ring-1 ring-champagne/30 overflow-hidden flex flex-col"
    >
        <div class="px-4 py-3.5 sm:px-5 sm:py-4 border-b border-champagne/20 flex items-start justify-between gap-2.5 sm:gap-3 bg-ivory/40 shrink-0">
            <div class="flex items-start gap-2.5 sm:gap-3 min-w-0">
                <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-sage text-white shrink-0 shadow-xs">
                    <svg class="h-4.5 w-4.5 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                        <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                        <path d="M12 17.5v-11" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                        <h2 id="{{ $idJudul }}" class="font-sans text-sm sm:text-base font-bold text-charcoal tracking-tight">
                            Detail Pembayaran
                        </h2>
                        <span
                            :class="detailTransaksi?.status === 'lunas'
                                ? 'bg-sage/15 text-sage'
                                : (detailTransaksi?.status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800')"
                            class="rounded-full px-2 py-0.5 text-[10.5px] sm:text-[11px] font-semibold whitespace-nowrap"
                            x-text="detailTransaksi?.label_status"
                        ></span>
                    </div>
                    <p
                        x-show="detailTransaksi?.kode_invoice || detailTransaksi?.waktu_pengajuan"
                        class="mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[11px] sm:text-xs text-charcoal/60"
                    >
                        <span x-show="detailTransaksi?.kode_invoice" class="font-mono font-semibold text-charcoal/80" x-text="detailTransaksi?.kode_invoice"></span>
                        <span x-show="detailTransaksi?.kode_invoice && detailTransaksi?.waktu_pengajuan" aria-hidden="true">&bull;</span>
                        <span x-show="detailTransaksi?.waktu_pengajuan" x-text="detailTransaksi?.waktu_pengajuan"></span>
                    </p>
                </div>
            </div>

            <button
                type="button"
                @click="{{ $aksiTutup }}"
                aria-label="Tutup detail pembayaran"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white text-charcoal/60 ring-1 ring-champagne/25 hover:bg-ivory hover:text-charcoal cursor-pointer transition shrink-0"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>

        <div class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-5 space-y-3.5 sm:space-y-4">
            <template x-if="typeof daftarInvoice !== 'undefined' && daftarInvoice.length > 1">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                    <template x-for="itemInv in daftarInvoice" :key="itemInv.id">
                        <button
                            type="button"
                            @click="detailTransaksi = itemInv"
                            :class="detailTransaksi?.id === itemInv.id
                                ? 'bg-sage text-white border-sage shadow-xs'
                                : 'bg-ivory text-charcoal/70 border-champagne/40 hover:border-sage/40 hover:text-sage'"
                            class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[11px] font-mono font-semibold whitespace-nowrap cursor-pointer transition shrink-0"
                        >
                            <span x-text="itemInv.kode_invoice"></span>
                        </button>
                    </template>
                </div>
            </template>

            <template x-if="detailTransaksi?.status === 'ditolak'">
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 sm:py-3 text-xs text-rose-800 space-y-1">
                    <p class="font-bold">Pembayaran Belum Dapat Diverifikasi</p>
                    <p x-text="detailTransaksi?.catatan_admin || 'Mohon periksa kembali bukti transfer Anda atau hubungi Admin SesiTemu.'"></p>
                </div>
            </template>
            <template x-if="detailTransaksi?.status === 'lunas'">
                <div class="rounded-xl bg-sage/10 border border-sage/25 px-3.5 py-2.5 sm:py-3 text-xs text-sage space-y-0.5">
                    <p class="font-bold" x-text="detailTransaksi?.tanpa_transaksi ? 'Undangan Sudah Aktif' : 'Pembayaran Terverifikasi Lunas'"></p>
                    <p x-show="detailTransaksi?.diverifikasi_pada" class="text-charcoal/70">
                        Diverifikasi pada <span class="font-semibold text-charcoal" x-text="detailTransaksi?.diverifikasi_pada"></span>
                    </p>
                    <p x-show="detailTransaksi?.berlaku_sampai" class="text-charcoal/70">
                        Undangan Sudah Aktif hingga <span class="font-semibold text-sage" x-text="detailTransaksi?.berlaku_sampai"></span>
                    </p>
                    <p x-show="!detailTransaksi?.berlaku_sampai" class="text-charcoal/70">
                        Undangan Sudah Aktif dan siap disebar ke seluruh tamu.
                    </p>
                </div>
            </template>
            <template x-if="detailTransaksi?.status === 'menunggu_verifikasi'">
                <div class="rounded-xl bg-amber-50/90 border border-amber-200 px-3.5 py-2.5 sm:py-3 text-xs text-amber-900 space-y-0.5">
                    <p class="font-bold">Menunggu Verifikasi Admin</p>
                    <p class="text-amber-900/75">Bukti transfer Anda sudah diterima dan sedang dicek oleh tim SesiTemu.</p>
                </div>
            </template>

            <div class="rounded-xl bg-ivory/75 p-3.5 sm:p-4 ring-1 ring-champagne/25 space-y-2.5 text-xs">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-charcoal/60 shrink-0">Undangan</span>
                    <div class="text-right min-w-0">
                        <p class="font-semibold text-charcoal break-words" x-text="detailTransaksi?.pasangan"></p>
                        <p x-show="detailTransaksi?.slug" class="font-mono text-[11px] text-sage break-all" x-text="'sesitemu.id/' + detailTransaksi?.slug"></p>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-charcoal/60 shrink-0">Tema Dipilih</span>
                    <span class="font-semibold text-charcoal text-right min-w-0 break-words" x-text="detailTransaksi?.tema"></span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-charcoal/60 shrink-0">Paket Layanan</span>
                    <span class="font-semibold text-charcoal text-right min-w-0 break-words" x-text="detailTransaksi?.paket"></span>
                </div>

                <div x-show="!detailTransaksi?.tanpa_transaksi" class="pt-2.5 border-t border-champagne/20 space-y-1.5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-charcoal/60 shrink-0">Harga Tema</span>
                        <span class="font-sans tabular-nums font-medium text-charcoal" x-text="detailTransaksi?.harga_tema"></span>
                    </div>
                    <div x-show="(detailTransaksi?.biaya_jasa_angka ?? 0) > 0" class="flex items-center justify-between gap-3">
                        <span class="text-charcoal/60 shrink-0">Biaya Jasa Terima Beres</span>
                        <span class="font-sans tabular-nums font-medium text-charcoal" x-text="detailTransaksi?.biaya_jasa"></span>
                    </div>
                    <div x-show="(detailTransaksi?.potongan_promo_angka ?? 0) > 0" class="flex items-center justify-between gap-3 text-emerald-700">
                        <span class="min-w-0 break-words">
                            Potongan Promo
                            <span x-show="detailTransaksi?.kode_promo" class="font-mono font-bold" x-text="'(' + detailTransaksi?.kode_promo + ')'"></span>
                        </span>
                        <span class="font-sans tabular-nums font-semibold shrink-0" x-text="'-' + detailTransaksi?.potongan_promo"></span>
                    </div>
                    <div class="pt-2 border-t border-champagne/25 flex items-center justify-between gap-3 text-sm">
                        <span class="font-bold text-charcoal">Total Pembayaran</span>
                        <span class="font-sans tabular-nums font-bold text-sage" x-text="detailTransaksi?.total_bayar"></span>
                    </div>
                </div>
            </div>

            <template x-if="detailTransaksi?.url_bukti">
                <div class="rounded-xl border border-champagne/25 bg-white p-3 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold text-charcoal/80">Bukti Pembayaran Terkirim</p>
                        <a
                            :href="detailTransaksi?.url_bukti"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center gap-1 text-[11px] font-semibold text-sage hover:underline shrink-0 whitespace-nowrap"
                        >
                            <span>Buka Ukuran Penuh</span>
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                <polyline points="15 3 21 3 21 9"/>
                                <line x1="10" x2="21" y1="14" y2="3"/>
                            </svg>
                        </a>
                    </div>
                    <a :href="detailTransaksi?.url_bukti" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg bg-ivory/70 ring-1 ring-champagne/20">
                        <img
                            :src="detailTransaksi?.url_bukti"
                            alt="Bukti Pembayaran"
                            class="mx-auto max-h-44 sm:max-h-52 w-full object-contain"
                        >
                    </a>
                </div>
            </template>
            <template x-if="!detailTransaksi?.url_bukti && !detailTransaksi?.tanpa_transaksi && (detailTransaksi?.total_bayar_angka ?? 0) === 0">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-semibold text-emerald-700 text-center">
                    Aktivasi Gratis via Kode Voucher Promo
                </div>
            </template>
        </div>

        <div class="px-4 py-3 sm:px-5 sm:py-3.5 border-t border-champagne/20 bg-ivory/35 shrink-0 grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center sm:justify-end gap-2">
            <a
                x-show="detailTransaksi?.url_kuitansi"
                :href="detailTransaksi?.url_kuitansi || '#'"
                target="_blank"
                rel="noopener"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 h-9 sm:h-auto rounded-xl border border-rose-200 bg-rose-50 px-3 sm:px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition whitespace-nowrap"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" x2="8" y1="13" y2="13"/>
                    <line x1="16" x2="8" y1="17" y2="17"/>
                </svg>
                <span>Kuitansi PDF</span>
            </a>
            <a
                x-show="detailTransaksi?.url_wa_admin"
                :href="detailTransaksi?.url_wa_admin || '#'"
                target="_blank"
                rel="noopener"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 h-9 sm:h-auto rounded-xl bg-champagne px-3 sm:px-3.5 py-2 text-xs font-semibold text-[#203029] hover:bg-champagne/90 transition whitespace-nowrap"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                </svg>
                <span class="sm:hidden">WA Admin</span>
                <span class="hidden sm:inline">Konfirmasi ke WA Admin</span>
            </a>
            <button
                type="button"
                @click="{{ $aksiTutup }}"
                :class="Boolean(detailTransaksi?.url_kuitansi) === Boolean(detailTransaksi?.url_wa_admin) ? 'col-span-2 sm:col-span-1' : ''"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 h-9 sm:h-auto rounded-xl border border-charcoal/20 bg-white px-3 sm:px-3.5 py-2 text-xs font-semibold text-charcoal hover:bg-ivory cursor-pointer transition whitespace-nowrap"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
                <span>Tutup</span>
            </button>
        </div>
    </div>
</div>
