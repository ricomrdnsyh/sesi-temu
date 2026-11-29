@extends('admin.kerangka')

@section('judul', 'Musik Latar — Admin SesiTemu')

@section('isi_admin')
@php
    $adaGalatModalMusik = $errors->hasAny(['judul', 'artis', 'kategori', 'file_audio']);
    $modeAwalEditMusik = $adaGalatModalMusik && old('_modal_mode') === 'edit';
    $musikInit = [
        'modalMusikTerbuka' => $adaGalatModalMusik,
        'modeEdit' => $modeAwalEditMusik,
        'editId' => $adaGalatModalMusik ? old('_edit_id') : null,
        'form' => [
            'judul' => (string) ($adaGalatModalMusik ? old('judul', '') : ''),
            'artis' => (string) ($adaGalatModalMusik ? old('artis', '') : ''),
            'kategori' => (string) ($adaGalatModalMusik ? old('kategori', '') : ''),
            'audio_url' => '',
        ],
        'storeUrl' => route('admin.musik.store'),
        'updateBaseUrl' => url('/admin/musik'),
    ];
@endphp

<div
    x-data="{
        modalMusikTerbuka: false,
        modeEdit: false,
        editId: null,
        sedangSeretAudio: false,
        namaFileAudio: '',
        ukuranFileAudio: '',
        previewAudioUrl: null,
        form: {
            judul: '',
            artis: '',
            kategori: '',
            audio_url: '',
        },
        storeUrl: '',
        updateBaseUrl: '',
        init() {
            const el = document.getElementById('musik-modal-init');
            if (el) {
                const data = JSON.parse(el.textContent || '{}');
                this.modalMusikTerbuka = Boolean(data.modalMusikTerbuka);
                this.modeEdit = Boolean(data.modeEdit);
                this.editId = data.editId ?? null;
                this.form = { ...this.form, ...(data.form ?? {}) };
                this.storeUrl = data.storeUrl ?? '';
                this.updateBaseUrl = data.updateBaseUrl ?? '';
            }

            this.$el.addEventListener('click', (event) => {
                const tombolEdit = event.target.closest('[data-buka-modal-edit-musik]');
                if (!tombolEdit) {
                    return;
                }
                const payload = JSON.parse(tombolEdit.dataset.musik || '{}');
                this.bukaModalEditMusik(payload);
            });
        },
        bukaModalMusik() {
            this.modeEdit = false;
            this.editId = null;
            this.resetFileAudio();
            this.form = { judul: '', artis: '', kategori: '', audio_url: '' };
            this.modalMusikTerbuka = true;
        },
        bukaModalEditMusik(musik) {
            this.modeEdit = true;
            this.editId = musik.id;
            this.resetFileAudio();
            this.form = {
                judul: musik.judul || '',
                artis: musik.artis || '',
                kategori: musik.kategori || '',
                audio_url: musik.audio_url || '',
            };
            this.modalMusikTerbuka = true;
        },
        tutupModalMusik() {
            this.modalMusikTerbuka = false;
        },
        actionForm() {
            return this.modeEdit && this.editId
                ? `${this.updateBaseUrl}/${this.editId}`
                : this.storeUrl;
        },
        pilihFileAudio(event) {
            const file = event.target.files?.[0];
            if (file) {
                this.setPreviewAudio(file);
            }
        },
        jatuhkanFileAudio(event) {
            this.sedangSeretAudio = false;
            const file = event.dataTransfer?.files?.[0];
            if (!file) {
                return;
            }
            if (this.$refs.inputAudio) {
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.inputAudio.files = dt.files;
            }
            this.setPreviewAudio(file);
        },
        setPreviewAudio(file) {
            if (this.previewAudioUrl) {
                URL.revokeObjectURL(this.previewAudioUrl);
            }
            this.previewAudioUrl = URL.createObjectURL(file);
            this.namaFileAudio = file.name;
            const ukuranMb = file.size / (1024 * 1024);
            this.ukuranFileAudio = ukuranMb >= 1
                ? `${ukuranMb.toFixed(2)} MB`
                : `${Math.max(1, Math.round(file.size / 1024))} KB`;
        },
        resetFileAudio() {
            if (this.previewAudioUrl) {
                URL.revokeObjectURL(this.previewAudioUrl);
                this.previewAudioUrl = null;
            }
            this.namaFileAudio = '';
            this.ukuranFileAudio = '';
            if (this.$refs.inputAudio) {
                this.$refs.inputAudio.value = '';
            }
        },
    }"
    @keydown.escape.window="if (!window.Swal?.isVisible()) tutupModalMusik()"
    class="min-w-0 max-w-full space-y-6"
>
    <script type="application/json" id="musik-modal-init">{!! json_encode($musikInit, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne/20">
            <div>
                <h1 class="text-base sm:text-lg font-bold text-charcoal">Manajemen Musik Latar</h1>
                <p class="text-xs text-charcoal/60 mt-0.5">Kelola koleksi lagu MP3/audio bawaan yang otomatis muncul di pilihan editor undangan Client.</p>
            </div>

            <button
                type="button"
                @click="bukaModalMusik()"
                data-buka-modal-tambah-musik
                class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition shrink-0"
            >
                <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" x2="12" y1="5" y2="19"/>
                    <line x1="5" x2="19" y1="12" y2="12"/>
                </svg>
                <span>Tambah Musik</span>
            </button>
        </div>

        <div class="w-full overflow-x-auto">
            <table data-datatable data-page-length="10" data-empty-message="Belum ada data musik latar terdaftar." class="w-full text-sm">
                <thead>
                    <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                        <th data-no-sort class="py-3 dt-center text-center">Aksi</th>
                        <th class="py-3 pr-4">Judul &amp; Artis</th>
                        <th class="py-3 pr-4">Kategori</th>
                        <th data-no-export class="py-3 pr-4">Pratinjau Audio</th>
                        <th class="py-3 pr-4 dt-left">Dipakai</th>
                        <th class="py-3 pr-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-champagne/15">
                    @foreach ($daftarMusik as $musik)
                        @php
                            $payloadMusik = json_encode([
                                'id' => $musik->id,
                                'judul' => $musik->judul,
                                'artis' => $musik->artis ?? '',
                                'kategori' => $musik->kategori ?? '',
                                'audio_url' => $musik->urlAudio(),
                            ], JSON_UNESCAPED_UNICODE);
                        @endphp
                        <tr>
                            <td class="py-3.5 dt-center text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <button
                                        type="button"
                                        data-buka-modal-edit-musik
                                        data-musik="{{ $payloadMusik }}"
                                        title="Edit Musik Latar"
                                        class="inline-flex items-center gap-1 rounded-lg border border-champagne/50 bg-champagne/10 px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-charcoal hover:bg-champagne/25 cursor-pointer transition"
                                    >
                                        <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    <form
                                        action="{{ route('admin.musik.toggle', $musik) }}"
                                        method="POST"
                                        data-swal-title="{{ $musik->aktif ? 'Nonaktifkan Musik?' : 'Aktifkan Musik?' }}"
                                        data-swal-confirm="Ubah status tampil musik {{ $musik->judul }} di pilihan editor Client?"
                                        data-swal-icon="question"
                                        data-swal-confirm-button="Ya, Ubah"
                                        data-swal-confirm-color="#4B6358"
                                        data-swal-loading-title="Memperbarui Status Musik..."
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold cursor-pointer transition {{ $musik->aktif ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-sage bg-sage text-white hover:bg-sage/90' }}">
                                            <span>{{ $musik->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.musik.destroy', $musik) }}"
                                        method="POST"
                                        data-swal-title="Hapus Musik?"
                                        data-swal-confirm="Hapus {{ $musik->judul }} dari katalog musik latar?"
                                        data-swal-icon="warning"
                                        data-swal-confirm-button="Ya, Hapus"
                                        data-swal-confirm-color="#DC2626"
                                        data-swal-loading-title="Menghapus Musik..."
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
                                <p class="font-semibold text-charcoal">{{ $musik->judul }}</p>
                                <p class="text-xs text-charcoal/60">{{ $musik->artis ?: '-' }}</p>
                            </td>
                            <td class="py-3.5 pr-4 text-charcoal/80">{{ $musik->kategori ?: 'Umum' }}</td>
                            <td class="py-3.5 pr-4">
                                <audio controls preload="none" class="h-8 w-48 max-w-full" src="{{ $musik->urlAudio() }}"></audio>
                            </td>
                            <td class="py-3.5 pr-4 font-semibold dt-left">{{ (int) ($pemakaianMusik[$musik->path_file] ?? 0) }} undangan</td>
                            <td class="py-3.5 pr-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $musik->aktif ? 'bg-sage/15 text-sage' : 'bg-charcoal/10 text-charcoal/70' }}">
                                    {{ $musik->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Unggah & Edit Musik Latar --}}
    <div
        x-show="modalMusikTerbuka"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="tutupModalMusik()"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judul-modal-unggah-musik"
        class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
    >
        <div class="relative w-full max-w-lg rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 my-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
                <div>
                    <h2 id="judul-modal-unggah-musik" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight" x-text="modeEdit ? 'Edit Musik Latar' : 'Unggah Musik Latar Baru'"></h2>
                    <p class="text-xs text-charcoal/60 mt-0.5" x-text="modeEdit ? 'Perbarui judul, artis, kategori, atau ganti file audio jika diperlukan.' : 'Tambahkan lagu bawaan baru agar otomatis tersedia di pilihan musik editor Client.'"></p>
                </div>

                <button
                    type="button"
                    @click="tutupModalMusik()"
                    aria-label="Tutup modal musik"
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
                enctype="multipart/form-data"
                class="mt-4 space-y-4"
                data-swal-loading
                :data-swal-loading-title="modeEdit ? 'Memperbarui Musik...' : 'Mengunggah Musik...'"
                data-swal-loading-text="Sedang menyimpan data audio ke katalog musik platform..."
            >
                @csrf
                <template x-if="modeEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="_modal_mode" :value="modeEdit ? 'edit' : 'create'">
                <input type="hidden" name="_edit_id" :value="editId ?? ''">

                <div>
                    <label for="musik_judul" class="block text-xs font-semibold text-charcoal/80 mb-1">Judul Lagu <span class="text-rose-500">*</span></label>
                    <input
                        id="musik_judul"
                        type="text"
                        name="judul"
                        x-model="form.judul"
                        required
                        placeholder="Contoh: Piano Senja"
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                    @error('judul')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="musik_artis" class="block text-xs font-semibold text-charcoal/80 mb-1">Artis / Label</label>
                        <input
                            id="musik_artis"
                            type="text"
                            name="artis"
                            x-model="form.artis"
                            placeholder="Contoh: SesiTemu Acoustic"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('artis')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="musik_kategori" class="block text-xs font-semibold text-charcoal/80 mb-1">Kategori</label>
                        <input
                            id="musik_kategori"
                            type="text"
                            name="kategori"
                            x-model="form.kategori"
                            placeholder="Contoh: Romantis / Adat"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('kategori')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <template x-if="modeEdit && form.audio_url && !namaFileAudio">
                    <div class="rounded-lg bg-ivory/80 p-3 ring-1 ring-champagne/25 space-y-1.5">
                        <p class="text-[11px] font-semibold text-charcoal/70">Audio Saat Ini (biarkan kosong jika tidak diganti):</p>
                        <audio controls :src="form.audio_url" class="h-9 w-full"></audio>
                    </div>
                </template>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <label for="musik_file_audio" class="block text-xs font-semibold text-charcoal/80">
                            <span x-text="modeEdit ? 'Ganti File Audio (Opsional)' : 'File Audio (MP3 / WAV / OGG / M4A)'"></span>
                            <span x-show="!modeEdit" class="text-rose-500">*</span>
                        </label>
                        <template x-if="namaFileAudio">
                            <button
                                type="button"
                                @click="resetFileAudio()"
                                class="text-[11px] font-semibold text-rose-600 hover:underline cursor-pointer"
                            >
                                Ganti File
                            </button>
                        </template>
                    </div>

                    <div
                        @dragover.prevent="sedangSeretAudio = true"
                        @dragleave.prevent="sedangSeretAudio = false"
                        @drop.prevent="jatuhkanFileAudio($event)"
                        :class="sedangSeretAudio ? 'border-sage bg-sage/10 ring-2 ring-sage/20' : 'border-champagne/45 bg-ivory/70 hover:border-sage/50 hover:bg-ivory'"
                        class="relative rounded-lg border-2 border-dashed px-4 py-4 text-center transition"
                    >
                        <input
                            id="musik_file_audio"
                            x-ref="inputAudio"
                            type="file"
                            name="file_audio"
                            accept=".mp3,.wav,.ogg,.m4a,audio/*"
                            :required="!modeEdit"
                            @change="pilihFileAudio($event)"
                            :class="namaFileAudio ? 'pointer-events-none' : 'cursor-pointer'"
                            class="absolute inset-0 h-full w-full opacity-0"
                        >

                        <div x-show="!namaFileAudio" class="pointer-events-none flex flex-col items-center justify-center">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sage/12 text-sage mb-1.5">
                                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 18V5l12-2v13"/>
                                    <circle cx="6" cy="18" r="3"/>
                                    <circle cx="18" cy="16" r="3"/>
                                </svg>
                            </span>
                            <p class="text-xs font-semibold text-charcoal" x-text="modeEdit ? 'Pilih atau seret file baru jika ingin mengganti audio' : 'Pilih atau seret file audio ke sini'"></p>
                            <p class="mt-0.5 text-[11px] text-charcoal/55">Format MP3, WAV, OGG, atau M4A (maks. 15 MB)</p>
                        </div>

                        <div x-show="namaFileAudio" x-cloak class="relative z-10 space-y-2.5 text-left">
                            <div class="flex items-center justify-between gap-2 rounded-md bg-white px-3 py-2 ring-1 ring-champagne/30">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-sage/12 text-sage shrink-0">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9 18V5l12-2v13"/>
                                            <circle cx="6" cy="18" r="3"/>
                                            <circle cx="18" cy="16" r="3"/>
                                        </svg>
                                    </span>
                                    <span class="text-xs font-semibold text-charcoal truncate" x-text="namaFileAudio"></span>
                                </div>
                                <span class="text-[11px] font-mono text-charcoal/60 shrink-0" x-text="ukuranFileAudio"></span>
                            </div>
                            <template x-if="previewAudioUrl">
                                <audio controls :src="previewAudioUrl" class="h-9 w-full"></audio>
                            </template>
                        </div>
                    </div>
                    @error('file_audio')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-champagne/20 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="tutupModalMusik()"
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
                        <span x-text="modeEdit ? 'Simpan Perubahan' : 'Tambah Musik'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
