@extends('admin.kerangka')

@section('judul', 'Promo & Voucher — Admin SesiTemu')

@section('isi_admin')
@php
    $adaGalatModalPromo = $errors->hasAny([
        'kode',
        'nama_promo',
        'tipe_diskon',
        'nilai_diskon',
        'maksimal_diskon',
        'kuota',
        'berlaku_sampai',
    ]);
    $modeAwalEditPromo = $adaGalatModalPromo && old('_modal_mode') === 'edit';
    $promoInit = [
        'modalPromoTerbuka' => $adaGalatModalPromo,
        'modeEdit' => $modeAwalEditPromo,
        'editId' => $adaGalatModalPromo ? old('_edit_id') : null,
        'form' => [
            'kode' => (string) ($adaGalatModalPromo ? old('kode', '') : ''),
            'nama_promo' => (string) ($adaGalatModalPromo ? old('nama_promo', '') : ''),
            'tipe_diskon' => (string) ($adaGalatModalPromo ? old('tipe_diskon', 'nominal') : 'nominal'),
            'nilai_diskon' => (string) ($adaGalatModalPromo ? old('nilai_diskon', '') : ''),
            'maksimal_diskon' => (string) ($adaGalatModalPromo ? old('maksimal_diskon', '') : ''),
            'kuota' => (string) ($adaGalatModalPromo ? old('kuota', '') : ''),
            'berlaku_sampai' => (string) ($adaGalatModalPromo ? old('berlaku_sampai', '') : ''),
        ],
        'storeUrl' => route('admin.promo.store'),
        'updateBaseUrl' => url('/admin/promo'),
    ];
@endphp

<div
    x-data="{
        modalPromoTerbuka: false,
        modeEdit: false,
        editId: null,
        form: {
            kode: '',
            nama_promo: '',
            tipe_diskon: 'nominal',
            nilai_diskon: '',
            maksimal_diskon: '',
            kuota: '',
            berlaku_sampai: '',
        },
        storeUrl: '',
        updateBaseUrl: '',
        pickerTanggalTerbuka: false,
        pickerTanggalDiAtas: false,
        modePilihBulan: false,
        kalenderTahun: new Date().getFullYear(),
        kalenderBulan: new Date().getMonth(),
        namaBulanKalender: [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ],
        namaHariKalender: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
        init() {
            const el = document.getElementById('promo-modal-init');
            if (el) {
                const data = JSON.parse(el.textContent || '{}');
                this.modalPromoTerbuka = Boolean(data.modalPromoTerbuka);
                this.modeEdit = Boolean(data.modeEdit);
                this.editId = data.editId ?? null;
                this.form = { ...this.form, ...(data.form ?? {}) };
                this.storeUrl = data.storeUrl ?? '';
                this.updateBaseUrl = data.updateBaseUrl ?? '';
            }

            this.$el.addEventListener('click', (event) => {
                const tombolEdit = event.target.closest('[data-buka-modal-edit-promo]');
                if (!tombolEdit) {
                    return;
                }
                const payload = JSON.parse(tombolEdit.dataset.promo || '{}');
                this.bukaModalEditPromo(payload);
            });
        },
        bukaModalTambahPromo() {
            this.modeEdit = false;
            this.editId = null;
            this.tutupPickerTanggal();
            this.form = {
                kode: '',
                nama_promo: '',
                tipe_diskon: 'nominal',
                nilai_diskon: '',
                maksimal_diskon: '',
                kuota: '',
                berlaku_sampai: '',
            };
            this.modalPromoTerbuka = true;
        },
        bukaModalEditPromo(promo) {
            this.modeEdit = true;
            this.editId = promo.id;
            this.tutupPickerTanggal();
            this.form = {
                kode: promo.kode || '',
                nama_promo: promo.nama_promo || '',
                tipe_diskon: promo.tipe_diskon || 'nominal',
                nilai_diskon: promo.nilai_diskon ?? '',
                maksimal_diskon: promo.maksimal_diskon ?? '',
                kuota: promo.kuota ?? '',
                berlaku_sampai: promo.berlaku_sampai || '',
            };
            this.modalPromoTerbuka = true;
        },
        tutupModalPromo() {
            this.tutupPickerTanggal();
            this.modalPromoTerbuka = false;
        },
        togglePickerTanggal() {
            if (this.pickerTanggalTerbuka) {
                this.tutupPickerTanggal();
                return;
            }
            const cocok = (this.form.berlaku_sampai || '').match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (cocok) {
                this.kalenderTahun = Number(cocok[1]);
                this.kalenderBulan = Number(cocok[2]) - 1;
            } else {
                const kini = new Date();
                this.kalenderTahun = kini.getFullYear();
                this.kalenderBulan = kini.getMonth();
            }
            const rect = this.$refs.promoTanggalTrigger?.getBoundingClientRect();
            this.pickerTanggalDiAtas = Boolean(rect && (window.innerHeight - rect.bottom) < 330 && rect.top > 330);
            this.modePilihBulan = false;
            this.pickerTanggalTerbuka = true;
        },
        tutupPickerTanggal() {
            this.pickerTanggalTerbuka = false;
            this.modePilihBulan = false;
        },
        geserBulanKalender(arah) {
            let bulan = this.kalenderBulan + arah;
            let tahun = this.kalenderTahun;
            if (bulan < 0) {
                bulan = 11;
                tahun--;
            } else if (bulan > 11) {
                bulan = 0;
                tahun++;
            }
            this.kalenderBulan = bulan;
            this.kalenderTahun = tahun;
        },
        labelTanggalBerlaku() {
            const cocok = (this.form.berlaku_sampai || '').match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (!cocok) return 'Pilih tanggal batas berlaku (opsional)...';
            const tgl = new Date(Number(cocok[1]), Number(cocok[2]) - 1, Number(cocok[3]));
            if (Number.isNaN(tgl.getTime())) return this.form.berlaku_sampai;
            return `${this.namaHariKalender[tgl.getDay()]}, ${Number(cocok[3])} ${this.namaBulanKalender[tgl.getMonth()]} ${cocok[1]}`;
        },
        daftarSelKalender() {
            const tahun = this.kalenderTahun;
            const bulan = this.kalenderBulan;
            const hariPertama = new Date(tahun, bulan, 1).getDay();
            const jumlahHari = new Date(tahun, bulan + 1, 0).getDate();
            const jumlahHariLalu = new Date(tahun, bulan, 0).getDate();
            const kini = new Date();
            const isoHariIni = `${kini.getFullYear()}-${String(kini.getMonth() + 1).padStart(2, '0')}-${String(kini.getDate()).padStart(2, '0')}`;
            const isoTerpilih = this.form.berlaku_sampai || '';

            const formatIso = (y, m, d) => {
                const dt = new Date(y, m, d);
                return `${dt.getFullYear()}-${String(dt.getMonth() + 1).padStart(2, '0')}-${String(dt.getDate()).padStart(2, '0')}`;
            };

            const sel = [];
            for (let i = hariPertama - 1; i >= 0; i--) {
                const angka = jumlahHariLalu - i;
                const iso = formatIso(tahun, bulan - 1, angka);
                sel.push({ kunci: `p-${iso}`, angka, iso, bulanAktif: false, hariIni: iso === isoHariIni, terpilih: iso === isoTerpilih });
            }
            for (let d = 1; d <= jumlahHari; d++) {
                const iso = formatIso(tahun, bulan, d);
                sel.push({ kunci: `c-${iso}`, angka: d, iso, bulanAktif: true, hariIni: iso === isoHariIni, terpilih: iso === isoTerpilih });
            }
            const sisa = (7 - (sel.length % 7)) % 7;
            for (let n = 1; n <= sisa; n++) {
                const iso = formatIso(tahun, bulan + 1, n);
                sel.push({ kunci: `n-${iso}`, angka: n, iso, bulanAktif: false, hariIni: iso === isoHariIni, terpilih: iso === isoTerpilih });
            }
            return sel;
        },
        pilihTanggalKalender(iso) {
            this.form.berlaku_sampai = iso;
            this.tutupPickerTanggal();
        },
        pilihHariIniPromo() {
            const kini = new Date();
            const iso = `${kini.getFullYear()}-${String(kini.getMonth() + 1).padStart(2, '0')}-${String(kini.getDate()).padStart(2, '0')}`;
            this.pilihTanggalKalender(iso);
        },
        actionForm() {
            return this.modeEdit && this.editId
                ? `${this.updateBaseUrl}/${this.editId}`
                : this.storeUrl;
        },
    }"
    @keydown.escape.window="if (!window.Swal?.isVisible()) { if (pickerTanggalTerbuka) { tutupPickerTanggal(); } else { tutupModalPromo(); } }"
    class="min-w-0 max-w-full space-y-6"
>
    <script type="application/json" id="promo-modal-init">{!! json_encode($promoInit, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne/20">
            <div>
                <h1 class="text-base sm:text-lg font-bold text-charcoal">Manajemen Promo &amp; Voucher</h1>
                <p class="text-xs text-charcoal/60 mt-0.5">Kelola voucher potongan harga untuk pembayaran client dan order manual admin.</p>
            </div>

            <button
                type="button"
                @click="bukaModalTambahPromo()"
                data-buka-modal-buat-promo
                class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition shrink-0"
            >
                <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" x2="12" y1="5" y2="19"/>
                    <line x1="5" x2="19" y1="12" y2="12"/>
                </svg>
                <span>Buat Kode Promo</span>
            </button>
        </div>

        <div class="w-full overflow-x-auto">
            <table data-datatable data-page-length="10" data-empty-message="Belum ada kode promo atau voucher terdaftar." class="w-full text-sm">
                <thead>
                    <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                        <th data-no-sort class="py-3 dt-center text-center">Aksi</th>
                        <th class="py-3 pr-4">Kode &amp; Nama Promo</th>
                        <th class="py-3 pr-4">Nilai Diskon</th>
                        <th class="py-3 pr-4 dt-left">Pemakaian / Kuota</th>
                        <th class="py-3 pr-4">Masa Berlaku</th>
                        <th class="py-3 pr-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-champagne/15">
                    @foreach ($daftarPromo as $promo)
                        @php
                            $payloadPromo = json_encode([
                                'id' => $promo->id,
                                'kode' => $promo->kode,
                                'nama_promo' => $promo->nama_promo,
                                'tipe_diskon' => $promo->tipe_diskon,
                                'nilai_diskon' => (int) $promo->nilai_diskon,
                                'maksimal_diskon' => $promo->maksimal_diskon ? (int) $promo->maksimal_diskon : '',
                                'kuota' => $promo->kuota ? (int) $promo->kuota : '',
                                'berlaku_sampai' => $promo->berlaku_sampai?->format('Y-m-d') ?? '',
                            ], JSON_UNESCAPED_UNICODE);
                        @endphp
                        <tr>
                            <td class="py-3.5 dt-center text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <button
                                        type="button"
                                        data-buka-modal-edit-promo
                                        data-promo="{{ $payloadPromo }}"
                                        title="Edit Kode Promo"
                                        class="inline-flex items-center gap-1 rounded-lg border border-champagne/50 bg-champagne/10 px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-charcoal hover:bg-champagne/25 cursor-pointer transition"
                                    >
                                        <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    <form
                                        action="{{ route('admin.promo.toggle', $promo) }}"
                                        method="POST"
                                        data-swal-title="{{ $promo->aktif ? 'Nonaktifkan Promo?' : 'Aktifkan Promo?' }}"
                                        data-swal-confirm="Ubah status keaktifan voucher {{ $promo->kode }}?"
                                        data-swal-icon="question"
                                        data-swal-confirm-button="Ya, Ubah"
                                        data-swal-confirm-color="#4B6358"
                                        data-swal-loading-title="Memperbarui Status Promo..."
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold cursor-pointer transition {{ $promo->aktif ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-sage bg-sage text-white hover:bg-sage/90' }}">
                                            <span>{{ $promo->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.promo.destroy', $promo) }}"
                                        method="POST"
                                        data-swal-title="Hapus Voucher?"
                                        data-swal-confirm="Yakin ingin menghapus kode promo {{ $promo->kode }}?"
                                        data-swal-icon="warning"
                                        data-swal-confirm-button="Ya, Hapus"
                                        data-swal-confirm-color="#DC2626"
                                        data-swal-loading-title="Menghapus Promo..."
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer transition">
                                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h18"/>
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="py-3.5 pr-4">
                                <p class="font-mono font-bold text-charcoal">{{ $promo->kode }}</p>
                                <p class="text-xs text-charcoal/65">{{ $promo->nama_promo }}</p>
                            </td>
                            <td class="py-3.5 pr-4 font-semibold text-sage">{{ $promo->labelDiskon() }}</td>
                            <td class="py-3.5 pr-4 font-semibold dt-left">
                                {{ $promo->jumlah_terpakai }} / {{ $promo->kuota ?? '∞' }}
                            </td>
                            <td class="py-3.5 pr-4 text-xs text-charcoal/70">
                                @if ($promo->berlaku_sampai)
                                    s.d. {{ $promo->berlaku_sampai->translatedFormat('d M Y') }}
                                @else
                                    Tanpa batas waktu
                                @endif
                            </td>
                            <td class="py-3.5 pr-4">
                                @if ($promo->layakDigunakan())
                                    <span class="rounded-full bg-sage/15 px-2.5 py-0.5 text-xs font-semibold text-sage">Aktif</span>
                                @else
                                    <span class="rounded-full bg-charcoal/10 px-2.5 py-0.5 text-xs font-semibold text-charcoal/70">Nonaktif / Habis</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah & Edit Kode Promo --}}
    <div
        x-show="modalPromoTerbuka"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="tutupModalPromo()"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judul-modal-buat-promo"
        class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
    >
        <div class="relative w-full max-w-xl rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 my-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
                <div>
                    <h2 id="judul-modal-buat-promo" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight" x-text="modeEdit ? 'Edit Kode Promo' : 'Buat Kode Promo Baru'"></h2>
                    <p class="text-xs text-charcoal/60 mt-0.5" x-text="modeEdit ? 'Perbarui potongan harga, kuota, atau masa berlaku kode voucher ini.' : 'Tambahkan kode voucher potongan harga untuk aktivasi undangan atau order manual.'"></p>
                </div>

                <button
                    type="button"
                    @click="tutupModalPromo()"
                    aria-label="Tutup modal promo"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-ivory text-charcoal/60 hover:bg-champagne/15 hover:text-charcoal cursor-pointer transition shrink-0"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <form
                :action="actionForm()"
                method="POST"
                class="mt-4 space-y-4"
                data-swal-loading
                :data-swal-loading-title="modeEdit ? 'Memperbarui Kode Promo...' : 'Menyimpan Kode Promo...'"
                data-swal-loading-text="Sedang menyimpan konfigurasi voucher promo..."
            >
                @csrf
                <template x-if="modeEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="_modal_mode" :value="modeEdit ? 'edit' : 'create'">
                <input type="hidden" name="_edit_id" :value="editId ?? ''">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="promo_kode" class="block text-xs font-semibold text-charcoal/80 mb-1">Kode Voucher <span class="text-rose-500">*</span></label>
                        <input
                            id="promo_kode"
                            type="text"
                            name="kode"
                            x-model="form.kode"
                            required
                            placeholder="Contoh: NIKAHBERKAH"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 uppercase font-mono focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('kode')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="promo_nama" class="block text-xs font-semibold text-charcoal/80 mb-1">Nama Promo <span class="text-rose-500">*</span></label>
                        <input
                            id="promo_nama"
                            type="text"
                            name="nama_promo"
                            x-model="form.nama_promo"
                            required
                            placeholder="Contoh: Promo Akhir Tahun"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('nama_promo')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="promo_tipe_diskon" class="block text-xs font-semibold text-charcoal/80 mb-1">Tipe Diskon</label>
                        <select
                            id="promo_tipe_diskon"
                            name="tipe_diskon"
                            x-model="form.tipe_diskon"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                            <option value="nominal">Nominal (Rp)</option>
                            <option value="persen">Persentase (%)</option>
                        </select>
                        @error('tipe_diskon')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="promo_nilai_diskon" class="block text-xs font-semibold text-charcoal/80 mb-1">
                            <span x-text="form.tipe_diskon === 'persen' ? 'Nilai Diskon (%)' : 'Nilai Diskon (Rp)'">Nilai Diskon</span>
                            <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="promo_nilai_diskon"
                            type="number"
                            name="nilai_diskon"
                            x-model="form.nilai_diskon"
                            min="1"
                            :max="form.tipe_diskon === 'persen' ? 100 : null"
                            required
                            :placeholder="form.tipe_diskon === 'persen' ? 'Contoh: 20' : 'Contoh: 15000'"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('nilai_diskon')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="promo_maksimal_diskon" class="block text-xs font-semibold text-charcoal/80 mb-1">Maksimal Potongan Rp <span class="font-normal text-charcoal/50">(Khusus %)</span></label>
                        <input
                            id="promo_maksimal_diskon"
                            type="number"
                            name="maksimal_diskon"
                            x-model="form.maksimal_diskon"
                            min="1000"
                            :disabled="form.tipe_diskon !== 'persen'"
                            placeholder="Opsional"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                        @error('maksimal_diskon')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="promo_kuota" class="block text-xs font-semibold text-charcoal/80 mb-1">Kuota Pemakaian</label>
                        <input
                            id="promo_kuota"
                            type="number"
                            name="kuota"
                            x-model="form.kuota"
                            min="1"
                            placeholder="Kosong = Tanpa batas"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('kuota')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Berlaku Sampai: 1 Kotak + Kalender Kustom Tema Select2 SesiTemu --}}
                <div
                    class="relative"
                    @click.outside="tutupPickerTanggal()"
                >
                    <label for="promo_berlaku_sampai" class="block text-xs font-semibold text-charcoal/80 mb-1">Berlaku Sampai (Opsional)</label>
                    <input type="hidden" name="berlaku_sampai" :value="form.berlaku_sampai">
                    <button
                        id="promo_berlaku_sampai"
                        type="button"
                        x-ref="promoTanggalTrigger"
                        @click="togglePickerTanggal()"
                        :class="pickerTanggalTerbuka ? 'border-champagne bg-white ring-[3px] ring-champagne/15' : 'border-charcoal/15 bg-ivory/60 hover:border-champagne/60'"
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border flex items-center justify-between gap-2 text-left transition cursor-pointer focus:outline-none"
                    >
                        <span class="flex items-center gap-2 min-w-0">
                            <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 text-sage/80 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                <line x1="16" x2="16" y1="2" y2="6"/>
                                <line x1="8" x2="8" y1="2" y2="6"/>
                                <line x1="3" x2="21" y1="10" y2="10"/>
                            </svg>
                            <span
                                class="truncate"
                                :class="form.berlaku_sampai ? 'font-medium text-charcoal' : 'text-charcoal/45'"
                                x-text="labelTanggalBerlaku()"
                            >Pilih tanggal batas berlaku (opsional)...</span>
                        </span>
                        <svg
                            :class="pickerTanggalTerbuka ? 'rotate-180 text-champagne' : 'text-charcoal/50'"
                            class="h-3.5 w-3.5 shrink-0 transition-transform duration-150"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                        >
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    {{-- Popover Kalender SesiTemu --}}
                    <div
                        x-show="pickerTanggalTerbuka"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        :class="pickerTanggalDiAtas ? 'bottom-full mb-1.5' : 'top-full mt-1.5'"
                        class="absolute left-0 z-40 w-full sm:w-80 rounded-xl border border-champagne/35 bg-white shadow-[0_14px_32px_-8px_rgba(31,41,55,0.18),0_4px_10px_-4px_rgba(31,41,55,0.08)] overflow-hidden"
                    >
                        <div class="flex items-center justify-between gap-2 bg-ivory px-3 py-2 border-b border-champagne/20">
                            <button
                                type="button"
                                @click="modePilihBulan ? (kalenderTahun--) : geserBulanKalender(-1)"
                                class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-charcoal/70 hover:bg-champagne/15 hover:text-charcoal transition cursor-pointer"
                                title="Sebelumnya"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                            </button>

                            <button
                                type="button"
                                @click="modePilihBulan = !modePilihBulan"
                                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-bold text-charcoal hover:bg-champagne/15 transition cursor-pointer"
                            >
                                <span x-text="modePilihBulan ? kalenderTahun : (namaBulanKalender[kalenderBulan] + ' ' + kalenderTahun)"></span>
                                <svg :class="modePilihBulan ? 'rotate-180 text-champagne' : 'text-charcoal/45'" class="h-3 w-3 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <button
                                type="button"
                                @click="modePilihBulan ? (kalenderTahun++) : geserBulanKalender(1)"
                                class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-charcoal/70 hover:bg-champagne/15 hover:text-charcoal transition cursor-pointer"
                                title="Berikutnya"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>

                        {{-- Mode Pilih Cepat Bulan --}}
                        <div x-show="modePilihBulan" x-cloak class="p-2.5 grid grid-cols-3 gap-1.5">
                            <template x-for="(namaBln, idxBln) in namaBulanKalender" :key="idxBln">
                                <button
                                    type="button"
                                    @click="kalenderBulan = idxBln; modePilihBulan = false"
                                    :class="kalenderBulan === idxBln ? 'bg-sage text-white font-semibold' : 'text-charcoal/80 hover:bg-champagne/15'"
                                    class="rounded-lg py-2 text-xs transition cursor-pointer"
                                    x-text="namaBln.slice(0, 3)"
                                ></button>
                            </template>
                        </div>

                        {{-- Grid Hari Kalender --}}
                        <div x-show="!modePilihBulan" class="p-2.5">
                            <div class="grid grid-cols-7 gap-1 mb-1 text-center">
                                @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $hariSingkat)
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-charcoal/45 py-1">{{ $hariSingkat }}</span>
                                @endforeach
                            </div>
                            <div class="grid grid-cols-7 gap-1">
                                <template x-for="sel in daftarSelKalender()" :key="sel.kunci">
                                    <button
                                        type="button"
                                        @click="pilihTanggalKalender(sel.iso)"
                                        :class="sel.terpilih
                                            ? 'bg-sage text-white font-semibold shadow-xs'
                                            : (sel.hariIni
                                                ? 'bg-ivory text-sage font-semibold ring-1 ring-champagne/70 hover:bg-champagne/15'
                                                : (sel.bulanAktif
                                                    ? 'text-charcoal hover:bg-champagne/15'
                                                    : 'text-charcoal/30 hover:bg-ivory'))"
                                        class="h-8 w-full rounded-lg text-xs tabular-nums transition cursor-pointer"
                                        x-text="sel.angka"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        <div class="flex items-center justify-between bg-ivory/70 px-3 py-2 border-t border-champagne/15 text-[11px]">
                            <button
                                type="button"
                                @click="pilihHariIniPromo()"
                                class="font-semibold text-sage hover:underline cursor-pointer"
                            >Hari Ini</button>
                            <button
                                type="button"
                                x-show="form.berlaku_sampai"
                                @click="form.berlaku_sampai = ''; tutupPickerTanggal()"
                                class="font-medium text-charcoal/55 hover:text-rose-600 transition cursor-pointer"
                            >Hapus</button>
                        </div>
                    </div>
                    @error('berlaku_sampai')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-champagne/20 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="tutupModalPromo()"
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
                        <span x-text="modeEdit ? 'Simpan Perubahan' : 'Simpan Kode Promo'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
