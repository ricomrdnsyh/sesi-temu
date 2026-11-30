@extends('admin.kerangka')

@section('judul', 'Pengaturan Platform — Admin SesiTemu')

@section('isi_admin')
<h1 class="sr-only">Pengaturan Platform SesiTemu</h1>

<form
    action="{{ route('admin.pengaturan.update') }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="{
        qrisPreviewUrl: @js($qrisUrl ?? ''),
        qrisBaruDipilih: false,
        hapusQris: false,
        pilihQris(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.qrisPreviewUrl = URL.createObjectURL(file);
            this.qrisBaruDipilih = true;
            this.hapusQris = false;
        },
    }"
    class="w-full space-y-6"
    data-swal-loading
    data-swal-loading-title="Menyimpan Pengaturan..."
    data-swal-loading-text="Sedang menerapkan konfigurasi baru untuk Admin, Beranda, dan Client..."
>
    @csrf
    @method('PUT')

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-champagne/20 space-y-5">
        <h2 class="text-base font-bold text-charcoal border-b border-champagne/20 pb-3">Operasional &amp; Tarif Layanan</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="nomor_wa_admin" class="block text-xs font-semibold text-charcoal/75 mb-1">Nomor WhatsApp Admin (CS)</label>
                <input
                    id="nomor_wa_admin"
                    type="text"
                    name="nomor_wa_admin"
                    required
                    value="{{ old('nomor_wa_admin', $pengaturan['nomor_wa_admin']) }}"
                    placeholder="6281234567890"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 font-mono focus:border-champagne focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-charcoal/55">Format 628... (otomatis terhubung ke Beranda &amp; Dashboard Client).</p>
            </div>

            <div>
                <label for="masa_aktif_bulan" class="block text-xs font-semibold text-charcoal/75 mb-1">Masa Aktif Bawaan (Bulan)</label>
                <input
                    id="masa_aktif_bulan"
                    type="number"
                    name="masa_aktif_bulan"
                    min="1"
                    max="36"
                    required
                    value="{{ old('masa_aktif_bulan', $pengaturan['masa_aktif_bulan']) }}"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-charcoal/55">Dipakai saat aktivasi manual &amp; verifikasi transaksi lunas.</p>
            </div>

            <div>
                <label for="biaya_terima_beres" class="block text-xs font-semibold text-charcoal/75 mb-1">Biaya Jasa Terima Beres (Rp)</label>
                <input
                    id="biaya_terima_beres"
                    type="number"
                    name="biaya_terima_beres"
                    min="0"
                    required
                    value="{{ old('biaya_terima_beres', $pengaturan['biaya_terima_beres']) }}"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-charcoal/55">Ditambahkan ke harga tema jika client memilih Paket Terima Beres.</p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-champagne/20 space-y-5">
        <h2 class="text-base font-bold text-charcoal border-b border-champagne/20 pb-3">Informasi Rekening Pembayaran</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="nama_bank_pembayaran" class="block text-xs font-semibold text-charcoal/75 mb-1">Nama Bank / E-Wallet</label>
                <input
                    id="nama_bank_pembayaran"
                    type="text"
                    name="nama_bank_pembayaran"
                    required
                    value="{{ old('nama_bank_pembayaran', $pengaturan['nama_bank_pembayaran']) }}"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
                >
            </div>

            <div>
                <label for="nomor_rekening_pembayaran" class="block text-xs font-semibold text-charcoal/75 mb-1">Nomor Rekening</label>
                <input
                    id="nomor_rekening_pembayaran"
                    type="text"
                    name="nomor_rekening_pembayaran"
                    required
                    value="{{ old('nomor_rekening_pembayaran', $pengaturan['nomor_rekening_pembayaran']) }}"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 font-mono focus:border-champagne focus:outline-none"
                >
            </div>

            <div>
                <label for="atas_nama_rekening" class="block text-xs font-semibold text-charcoal/75 mb-1">Atas Nama</label>
                <input
                    id="atas_nama_rekening"
                    type="text"
                    name="atas_nama_rekening"
                    required
                    value="{{ old('atas_nama_rekening', $pengaturan['atas_nama_rekening']) }}"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
                >
            </div>
        </div>

        <div>
            <label for="catatan_pembayaran" class="block text-xs font-semibold text-charcoal/75 mb-1">Petunjuk Pembayaran (Tampil di Dashboard Client)</label>
            <textarea
                id="catatan_pembayaran"
                name="catatan_pembayaran"
                rows="3"
                class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
            >{{ old('catatan_pembayaran', $pengaturan['catatan_pembayaran']) }}</textarea>
        </div>

        <div class="rounded-xl border border-dashed border-sage/45 bg-ivory/50 p-4 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <label for="qris_pembayaran" class="block text-xs font-semibold text-charcoal">Gambar QRIS Pembayaran (Opsional)</label>
                    <p class="text-[11px] text-charcoal/55 mt-0.5">Jika diunggah, kode QRIS otomatis tampil bersama rekening bank di halaman aktivasi/pembayaran client (JPG, PNG, WebP maks. 2 MB).</p>
                </div>
                @if (! empty($qrisUrl))
                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-700 cursor-pointer shrink-0">
                        <input
                            type="checkbox"
                            name="hapus_qris"
                            value="1"
                            x-model="hapusQris"
                            class="rounded border-rose-300 text-rose-600 focus:ring-rose-500"
                        >
                        <span>Hapus QRIS</span>
                    </label>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <template x-if="qrisPreviewUrl && !hapusQris">
                    <a
                        :href="qrisPreviewUrl"
                        target="_blank"
                        rel="noopener"
                        title="Lihat QRIS ukuran penuh"
                        class="inline-flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-champagne/35 bg-white p-1.5 shadow-xs hover:ring-2 hover:ring-sage/40 transition"
                    >
                        <img :src="qrisPreviewUrl" alt="Pratinjau QRIS Pembayaran" class="h-full w-full object-contain">
                    </a>
                </template>

                <div class="flex-1 min-w-0">
                    <input
                        id="qris_pembayaran"
                        type="file"
                        name="qris_pembayaran"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        @change="pilihQris($event)"
                        class="block w-full rounded-xl px-3 py-2 text-xs sm:rounded-lg sm:py-1.5 border border-charcoal/15 bg-white text-charcoal/75 file:mr-3 file:rounded-md file:border-0 file:bg-sage/12 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-sage hover:file:bg-sage/20 cursor-pointer"
                    >
                    @error('qris_pembayaran')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-champagne/20 space-y-5">
        <div class="border-b border-champagne/20 pb-3">
            <h2 class="text-base font-bold text-charcoal">Tanda Tangan Elektronik Kuitansi (QR Code)</h2>
            <p class="mt-0.5 text-xs text-charcoal/60">Nama dan jabatan berikut tampil di bawah QR Code pengesahan pada PDF Kuitansi Lunas serta halaman verifikasi QR.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="nama_penanda_tangan_kuitansi" class="block text-xs font-semibold text-charcoal/75 mb-1">Nama Penanda Tangan</label>
                <input
                    id="nama_penanda_tangan_kuitansi"
                    type="text"
                    name="nama_penanda_tangan_kuitansi"
                    maxlength="100"
                    value="{{ old('nama_penanda_tangan_kuitansi', $pengaturan['nama_penanda_tangan_kuitansi']) }}"
                    placeholder="Contoh: Tim Keuangan SesiTemu"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
                >
                @error('nama_penanda_tangan_kuitansi')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jabatan_penanda_tangan_kuitansi" class="block text-xs font-semibold text-charcoal/75 mb-1">Jabatan Penanda Tangan</label>
                <input
                    id="jabatan_penanda_tangan_kuitansi"
                    type="text"
                    name="jabatan_penanda_tangan_kuitansi"
                    maxlength="100"
                    value="{{ old('jabatan_penanda_tangan_kuitansi', $pengaturan['jabatan_penanda_tangan_kuitansi']) }}"
                    placeholder="Contoh: Finance & Operations SesiTemu"
                    class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-champagne focus:outline-none"
                >
                @error('jabatan_penanda_tangan_kuitansi')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition">
                <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                    <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                    <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                </svg>
                <span>Simpan Pengaturan</span>
            </button>
        </div>
    </div>
</form>
@endsection
