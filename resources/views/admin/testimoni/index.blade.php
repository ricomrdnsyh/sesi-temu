@extends('admin.kerangka')

@section('judul', 'Testimoni — Admin SesiTemu')

@section('isi_admin')
@php
    $adaGalatModalTestimoni = $errors->hasAny([
        'nama_tampilan',
        'keterangan',
        'tema_id',
        'rating',
        'isi',
        'status',
        'unggulan',
    ]);
    $modeAwalEditTestimoni = $adaGalatModalTestimoni && old('_modal_mode') === 'edit';
    $testimoniInit = [
        'modalTerbuka' => $adaGalatModalTestimoni,
        'modeEdit' => $modeAwalEditTestimoni,
        'editId' => $adaGalatModalTestimoni ? old('_edit_id') : null,
        'form' => [
            'nama_tampilan' => (string) ($adaGalatModalTestimoni ? old('nama_tampilan', '') : ''),
            'keterangan' => (string) ($adaGalatModalTestimoni ? old('keterangan', '') : ''),
            'tema_id' => (string) ($adaGalatModalTestimoni ? old('tema_id', '') : ''),
            'rating' => (int) ($adaGalatModalTestimoni ? old('rating', 5) : 5),
            'isi' => (string) ($adaGalatModalTestimoni ? old('isi', '') : ''),
            'status' => (string) ($adaGalatModalTestimoni ? old('status', 'disetujui') : 'disetujui'),
            'unggulan' => (bool) ($adaGalatModalTestimoni ? old('unggulan', false) : false),
        ],
        'storeUrl' => route('admin.testimoni.store'),
        'updateBaseUrl' => url('/admin/testimoni'),
    ];
@endphp

<div
    x-data="{
        modalTerbuka: false,
        modeEdit: false,
        editId: null,
        hoverRating: 0,
        menuTerbuka: false,
        menuAksi: null,
        menuGaya: '',
        form: {
            nama_tampilan: '',
            keterangan: '',
            tema_id: '',
            rating: 5,
            isi: '',
            status: 'disetujui',
            unggulan: false,
        },
        storeUrl: '',
        updateBaseUrl: '',
        init() {
            const el = document.getElementById('testimoni-modal-init');
            if (el) {
                const data = JSON.parse(el.textContent || '{}');
                this.modalTerbuka = Boolean(data.modalTerbuka);
                this.modeEdit = Boolean(data.modeEdit);
                this.editId = data.editId ?? null;
                this.form = { ...this.form, ...(data.form ?? {}) };
                this.form.rating = Math.max(1, Math.min(5, Number(this.form.rating) || 5));
                this.form.unggulan = Boolean(this.form.unggulan);
                this.storeUrl = data.storeUrl ?? '';
                this.updateBaseUrl = data.updateBaseUrl ?? '';
            }

            if (this.modalTerbuka) {
                this.sinkronSelectModal();
            }

            this.$el.addEventListener('click', (event) => {
                const tombolEdit = event.target.closest('[data-buka-modal-edit-testimoni]');
                if (tombolEdit) {
                    event.preventDefault();
                    event.stopPropagation();
                    const payload = JSON.parse(tombolEdit.dataset.testimoni || '{}');
                    this.bukaModalEdit(payload);
                    return;
                }

                const tombolMenu = event.target.closest('[data-buka-menu-testimoni]');
                if (!tombolMenu) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();

                const payload = JSON.parse(tombolMenu.dataset.aksi || '{}');
                if (this.menuTerbuka && this.menuAksi && this.menuAksi.id === payload.id) {
                    this.menuTerbuka = false;
                    return;
                }

                const rect = tombolMenu.getBoundingClientRect();
                const lebarMenu = 208;
                const ruangBawah = window.innerHeight - rect.bottom;
                const kiri = Math.max(12, Math.min(rect.left, window.innerWidth - lebarMenu - 12));

                if (ruangBawah < 220 && rect.top > 220) {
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
        sinkronSelectModal() {
            this.$nextTick(() => {
                const selTema = this.$refs.selectTema;
                if (selTema) {
                    selTema.value = String(this.form.tema_id ?? '');
                    window.SesiTemuSelect2?.refresh(selTema);
                }
                const selStatus = this.$refs.selectStatus;
                if (selStatus) {
                    selStatus.value = String(this.form.status || 'disetujui');
                    window.SesiTemuSelect2?.refresh(selStatus);
                }
            });
        },
        bukaModalTambah() {
            this.tutupMenuAksi();
            this.modeEdit = false;
            this.editId = null;
            this.hoverRating = 0;
            this.form = {
                nama_tampilan: '',
                keterangan: '',
                tema_id: '',
                rating: 5,
                isi: '',
                status: 'disetujui',
                unggulan: false,
            };
            this.modalTerbuka = true;
            this.sinkronSelectModal();
        },
        bukaModalEdit(item) {
            this.tutupMenuAksi();
            this.modeEdit = true;
            this.editId = item.id;
            this.hoverRating = 0;
            this.form = {
                nama_tampilan: item.nama_tampilan || '',
                keterangan: item.keterangan || '',
                tema_id: item.tema_id ? String(item.tema_id) : '',
                rating: Math.max(1, Math.min(5, Number(item.rating) || 5)),
                isi: item.isi || '',
                status: item.status || 'menunggu',
                unggulan: Boolean(item.unggulan),
            };
            this.modalTerbuka = true;
            this.sinkronSelectModal();
        },
        tutupModal() {
            window.SesiTemuSelect2?.close();
            this.modalTerbuka = false;
        },
        actionForm() {
            return this.modeEdit && this.editId
                ? `${this.updateBaseUrl}/${this.editId}`
                : this.storeUrl;
        },
    }"
    @keydown.escape.window="if (!window.Swal?.isVisible()) { tutupModal(); tutupMenuAksi(); }"
    @scroll.window.passive="tutupMenuAksi()"
    @resize.window="tutupMenuAksi()"
    @click.window="if (menuTerbuka && !$event.target.closest('[data-menu-aksi-testimoni]') && !$event.target.closest('[data-buka-menu-testimoni]')) tutupMenuAksi()"
    class="min-w-0 max-w-full space-y-6"
>
    <script type="application/json" id="testimoni-modal-init">{!! json_encode($testimoniInit, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne/20">
            <div>
                <h1 class="text-base sm:text-lg font-bold text-charcoal">Manajemen Testimoni</h1>
                <p class="text-xs text-charcoal/60 mt-0.5">Pantau ulasan kiriman client, setujui agar tampil di halaman landing, atau tambahkan testimoni manual.</p>
            </div>

            <button
                type="button"
                @click="bukaModalTambah()"
                data-buka-modal-tambah-testimoni
                class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-sage/90 cursor-pointer transition shrink-0"
            >
                <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" x2="12" y1="5" y2="19" />
                    <line x1="5" x2="19" y1="12" y2="12" />
                </svg>
                <span>Tambah Testimoni</span>
            </button>
        </div>

        <form action="{{ route('admin.testimoni.index') }}" method="GET" class="rounded-xl border border-dashed border-sage/50 bg-ivory/50 p-4 mb-5">
            <div class="flex items-center gap-1.5 text-xs font-bold text-sage mb-3">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 .78 1.625L15 11.85V19a1 1 0 0 1-1.447.894l-4-2A1 1 0 0 1 9 17v-5.15L3.22 4.625A1 1 0 0 1 3 4Z" />
                </svg>
                <span>Filter Data</span>
            </div>

            <div>
                <label for="filter_status_testimoni" class="block text-xs font-medium text-charcoal/75 mb-1.5">Status:</label>
                <select
                    id="filter_status_testimoni"
                    name="status"
                    data-auto-submit
                    class="w-full rounded-xl px-3.5 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-white"
                >
                    <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                    <option value="menunggu" @selected($statusFilter === 'menunggu')>Menunggu Moderasi</option>
                    <option value="disetujui" @selected($statusFilter === 'disetujui')>Tayang</option>
                    <option value="disembunyikan" @selected($statusFilter === 'disembunyikan')>Disembunyikan</option>
                </select>
            </div>
        </form>

        <div class="w-full overflow-x-auto">
            <table data-datatable data-server-paginated="{{ $daftarTestimoni->hasPages() ? 'true' : 'false' }}" data-page-length="10" data-empty-message="Belum ada testimoni yang cocok dengan filter." class="w-full text-sm">
                <thead>
                    <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                        <th data-no-sort class="py-3 dt-center text-center">Aksi</th>
                        <th class="py-3 pr-4">Client / Nama</th>
                        <th class="py-3 pr-4">Rating &amp; Tema</th>
                        <th class="py-3 pr-4">Isi Testimoni</th>
                        <th class="py-3 pr-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-champagne/15">
                    @foreach ($daftarTestimoni as $testimoni)
                        @php
                            $payloadTestimoni = json_encode([
                                'id' => $testimoni->id,
                                'nama_tampilan' => $testimoni->nama_tampilan,
                                'keterangan' => $testimoni->keterangan ?? '',
                                'tema_id' => $testimoni->tema_id ?? '',
                                'rating' => (int) $testimoni->rating,
                                'isi' => $testimoni->isi,
                                'status' => $testimoni->status,
                                'unggulan' => (bool) $testimoni->unggulan,
                                'url_status' => route('admin.testimoni.status', $testimoni),
                                'url_unggulan' => route('admin.testimoni.unggulan', $testimoni),
                                'url_hapus' => route('admin.testimoni.destroy', $testimoni),
                            ], JSON_UNESCAPED_UNICODE);
                        @endphp
                        <tr>
                            <td class="py-3.5 dt-center text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    @if ($testimoni->status !== 'disetujui')
                                        <form
                                            action="{{ route('admin.testimoni.status', $testimoni) }}"
                                            method="POST"
                                            data-swal-title="Tayangkan Testimoni?"
                                            data-swal-confirm="Setujui testimoni dari {{ $testimoni->nama_tampilan }} agar tampil di halaman utama?"
                                            data-swal-icon="question"
                                            data-swal-confirm-button="Ya, Tayangkan"
                                            data-swal-confirm-color="#4B6358"
                                            data-swal-loading-title="Menayangkan Testimoni..."
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-sage px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-white hover:bg-[#3b5047] cursor-pointer shadow-xs transition">
                                                <svg class="h-3.5 w-3.5 text-white shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M21.801 10A10 10 0 1 1 17 3.335" />
                                                    <path d="m9 11 3 3L22 4" />
                                                </svg>
                                                <span>Tayangkan</span>
                                            </button>
                                        </form>
                                    @else
                                        <button
                                            type="button"
                                            data-buka-modal-edit-testimoni
                                            data-testimoni="{{ $payloadTestimoni }}"
                                            title="Edit Testimoni"
                                            class="inline-flex items-center gap-1 rounded-lg border border-champagne/55 bg-champagne/12 px-2.5 py-1.5 sm:px-2.5 sm:py-1 text-xs font-semibold text-charcoal hover:bg-champagne/25 cursor-pointer transition"
                                        >
                                            <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
                                            </svg>
                                            <span>Edit</span>
                                        </button>
                                    @endif

                                    <button
                                        type="button"
                                        data-buka-menu-testimoni
                                        data-aksi="{{ $payloadTestimoni }}"
                                        aria-label="Menu aksi lainnya untuk {{ $testimoni->nama_tampilan }}"
                                        title="Aksi Lainnya"
                                        class="inline-flex h-8 w-8 sm:h-7 sm:w-7 items-center justify-center rounded-lg border border-charcoal/15 bg-white text-charcoal/70 hover:bg-ivory hover:text-charcoal cursor-pointer transition"
                                    >
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <circle cx="12" cy="5" r="1.75" />
                                            <circle cx="12" cy="12" r="1.75" />
                                            <circle cx="12" cy="19" r="1.75" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                            <td class="py-3.5 pr-4">
                                <div class="flex items-start gap-2.5">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#273B32] to-[#3E584C] text-xs font-bold text-[#F5E3B8] shrink-0 select-none">
                                        {{ $testimoni->inisialNama() }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <p class="font-bold text-charcoal leading-tight">{{ $testimoni->nama_tampilan }}</p>
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $testimoni->sumber === 'admin' ? 'bg-sky-100 text-sky-800' : 'bg-ivory text-charcoal/70 ring-1 ring-champagne/30' }}">
                                                {{ $testimoni->labelSumber() }}
                                            </span>
                                        </div>
                                        @if ($testimoni->pengguna)
                                            <p class="mt-0.5 text-[11px] text-charcoal/60 truncate">
                                                {{ $testimoni->pengguna->nama }} &bull; {{ $testimoni->pengguna->email }}
                                            </p>
                                        @elseif ($testimoni->keterangan)
                                            <p class="mt-0.5 text-[11px] text-charcoal/60 truncate">{{ $testimoni->keterangan }}</p>
                                        @endif
                                        @if ($testimoni->undangan)
                                            <p class="mt-0.5 text-[11px] text-sage/85 font-medium">
                                                sesitemu.id/{{ $testimoni->undangan->slug }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    @for ($b = 1; $b <= 5; $b++)
                                        <svg class="h-3.5 w-3.5 {{ $b <= $testimoni->rating ? 'text-amber-400' : 'text-charcoal/15' }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                        </svg>
                                    @endfor
                                    <span class="ml-1 text-xs font-bold tabular-nums text-charcoal">{{ $testimoni->rating }}/5</span>
                                </div>
                                @if ($testimoni->tema?->nama_tema)
                                    <span class="mt-1.5 inline-flex items-center rounded-full bg-sage/10 px-2.5 py-0.5 text-[11px] font-semibold text-sage">
                                        {{ $testimoni->tema->nama_tema }}
                                    </span>
                                @else
                                    <span class="mt-1 inline-block text-[11px] text-charcoal/45">Tanpa badge tema</span>
                                @endif
                            </td>
                            <td class="py-3.5 pr-4 max-w-md">
                                <p class="text-xs text-charcoal/85 leading-relaxed line-clamp-3">{{ $testimoni->isi }}</p>
                                <p class="mt-1 text-[11px] text-charcoal/45">
                                    {{ $testimoni->created_at?->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                            </td>
                            <td class="py-3.5 pr-4 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $testimoni->status === 'disetujui' ? 'bg-sage/15 text-sage' : ($testimoni->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : 'bg-charcoal/10 text-charcoal/70') }}">
                                        {{ $testimoni->labelStatus() }}
                                    </span>
                                    @if ($testimoni->unggulan)
                                        <span class="rounded-full bg-champagne/25 px-2 py-0.5 text-[10px] font-bold text-[#7A5C1F]">
                                            Disematkan
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if (method_exists($daftarTestimoni, 'hasPages') && $daftarTestimoni->hasPages())
            <div class="mt-4 pt-4 border-t border-champagne/20">
                {{ $daftarTestimoni->links() }}
            </div>
        @endif
    </div>

    <div
        data-menu-aksi-testimoni
        x-show="menuTerbuka && menuAksi !== null"
        x-cloak
        x-transition.opacity.duration.120ms
        :style="menuGaya"
        class="fixed z-50 !m-0 w-52 rounded-xl bg-white p-1.5 text-left shadow-xl ring-1 ring-charcoal/12 space-y-0.5"
    >
        <button
            type="button"
            x-show="menuAksi && menuAksi.status !== 'disetujui'"
            @click="if (menuAksi) bukaModalEdit(menuAksi)"
            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory cursor-pointer transition"
        >
            <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
            </svg>
            <span>Edit Testimoni</span>
        </button>

        <form
            x-show="menuAksi && menuAksi.status === 'disetujui'"
            :action="menuAksi?.url_status || '#'"
            method="POST"
            data-swal-title="Sembunyikan Testimoni?"
            :data-swal-confirm="`Sembunyikan testimoni dari ${menuAksi?.nama_tampilan || ''} dari halaman utama?`"
            data-swal-icon="question"
            data-swal-confirm-button="Ya, Sembunyikan"
            data-swal-confirm-color="#D97706"
            data-swal-loading-title="Menyembunyikan Testimoni..."
        >
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="disembunyikan">
            <button type="submit" @click="tutupMenuAksi()" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-amber-800 hover:bg-amber-50 cursor-pointer transition">
                <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                    <path d="m2 2 20 20" />
                </svg>
                <span>Sembunyikan</span>
            </button>
        </form>

        <form
            :action="menuAksi?.url_unggulan || '#'"
            method="POST"
            data-swal-loading
            data-swal-loading-title="Memperbarui Sematan Unggulan..."
        >
            @csrf
            @method('PATCH')
            <button type="submit" @click="tutupMenuAksi()" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory cursor-pointer transition">
                <svg class="h-3.5 w-3.5 text-[#8A6D33] shrink-0" viewBox="0 0 24 24" :fill="menuAksi?.unggulan ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                </svg>
                <span x-text="menuAksi?.unggulan ? 'Lepas Unggulan' : 'Sematkan Unggulan'"></span>
            </button>
        </form>

        <div class="my-1 border-t border-champagne/20"></div>

        <form
            :action="menuAksi?.url_hapus || '#'"
            method="POST"
            data-swal-title="Hapus Testimoni?"
            :data-swal-confirm="`Yakin ingin menghapus testimoni dari ${menuAksi?.nama_tampilan || ''} secara permanen?`"
            data-swal-icon="warning"
            data-swal-confirm-button="Ya, Hapus"
            data-swal-confirm-color="#DC2626"
            data-swal-loading-title="Menghapus Testimoni..."
        >
            @csrf
            @method('DELETE')
            <button type="submit" @click="tutupMenuAksi()" class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 cursor-pointer transition">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18" />
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                </svg>
                <span>Hapus</span>
            </button>
        </form>
    </div>

    <div
        x-show="modalTerbuka"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="tutupModal()"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judul-modal-testimoni"
        class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
    >
        <div class="relative w-full max-w-xl rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 my-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
                <div>
                    <h2 id="judul-modal-testimoni" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight" x-text="modeEdit ? 'Edit Testimoni' : 'Tambah Testimoni Baru'"></h2>
                    <p class="text-xs text-charcoal/60 mt-0.5" x-text="modeEdit ? 'Perbarui teks ulasan, rating, tema, atau status tayang testimoni ini.' : 'Input testimoni manual dari client (misalnya dari WhatsApp atau media sosial).'"></p>
                </div>

                <button
                    type="button"
                    @click="tutupModal()"
                    aria-label="Tutup modal testimoni"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-ivory text-charcoal/60 hover:bg-champagne/15 hover:text-charcoal cursor-pointer transition shrink-0"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <form
                :action="actionForm()"
                method="POST"
                class="mt-4 space-y-4"
                data-swal-loading
                :data-swal-loading-title="modeEdit ? 'Memperbarui Testimoni...' : 'Menyimpan Testimoni...'"
                data-swal-loading-text="Sedang menyimpan data testimoni..."
            >
                @csrf
                <template x-if="modeEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="_modal_mode" :value="modeEdit ? 'edit' : 'create'">
                <input type="hidden" name="_edit_id" :value="editId ?? ''">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="admin_testimoni_nama" class="block text-xs font-semibold text-charcoal/80 mb-1">Nama Pasangan / Client <span class="text-rose-500">*</span></label>
                        <input
                            id="admin_testimoni_nama"
                            type="text"
                            name="nama_tampilan"
                            x-model="form.nama_tampilan"
                            required
                            maxlength="100"
                            placeholder="Contoh: Dimas & Jihan"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('nama_tampilan')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="admin_testimoni_keterangan" class="block text-xs font-semibold text-charcoal/80 mb-1">Keterangan Opsional</label>
                        <input
                            id="admin_testimoni_keterangan"
                            type="text"
                            name="keterangan"
                            x-model="form.keterangan"
                            maxlength="100"
                            placeholder="Contoh: Jakarta · Paket Terima Beres"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                        @error('keterangan')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="admin_testimoni_tema" class="block text-xs font-semibold text-charcoal/80 mb-1">Badge Tema (Opsional)</label>
                        <select
                            id="admin_testimoni_tema"
                            name="tema_id"
                            x-ref="selectTema"
                            x-model="form.tema_id"
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                            <option value="">Tanpa badge tema</option>
                            @foreach ($daftarTema as $tema)
                                <option value="{{ $tema->id }}">{{ $tema->nama_tema }}{{ $tema->aktif ? '' : ' (Nonaktif)' }}</option>
                            @endforeach
                        </select>
                        @error('tema_id')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="admin_testimoni_status" class="block text-xs font-semibold text-charcoal/80 mb-1">Status Tayang <span class="text-rose-500">*</span></label>
                        <select
                            id="admin_testimoni_status"
                            name="status"
                            x-ref="selectStatus"
                            x-model="form.status"
                            required
                            class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                        >
                            <option value="disetujui">Tayang di Halaman Utama</option>
                            <option value="menunggu">Menunggu Moderasi</option>
                            <option value="disembunyikan">Disembunyikan</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-center">
                    <div>
                        <span class="block text-xs font-semibold text-charcoal/80 mb-1">Rating Bintang <span class="text-rose-500">*</span></span>
                        <input type="hidden" name="rating" :value="form.rating">
                        <div class="flex items-center gap-1 rounded-xl sm:rounded-lg border border-charcoal/15 bg-ivory/60 px-3 py-1.5" @mouseleave="hoverRating = 0">
                            @for ($b = 1; $b <= 5; $b++)
                                <button
                                    type="button"
                                    @click="form.rating = {{ $b }}"
                                    @mouseenter="hoverRating = {{ $b }}"
                                    aria-label="Rating {{ $b }} bintang"
                                    class="p-0.5 transition-transform hover:scale-110 cursor-pointer focus:outline-none"
                                >
                                    <svg class="h-5 w-5 transition-colors" :class="(hoverRating || form.rating) >= {{ $b }} ? 'text-amber-400' : 'text-charcoal/20'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                    </svg>
                                </button>
                            @endfor
                            <span class="ml-auto text-xs font-bold tabular-nums text-charcoal/75" x-text="`${hoverRating || form.rating}/5`"></span>
                        </div>
                        @error('rating')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="mt-1 sm:mt-4 inline-flex items-center gap-2.5 rounded-xl sm:rounded-lg border border-champagne/35 bg-ivory/60 px-3 py-2 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="unggulan"
                            value="1"
                            x-model="form.unggulan"
                            class="h-4 w-4 rounded border-charcoal/25 text-sage focus:ring-sage"
                        >
                        <span class="text-xs font-semibold text-charcoal/85">Sematkan sebagai Unggulan</span>
                    </label>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <label for="admin_testimoni_isi" class="block text-xs font-semibold text-charcoal/80">Isi Testimoni <span class="text-rose-500">*</span></label>
                        <span class="text-[11px] tabular-nums text-charcoal/50" x-text="`${(form.isi || '').length}/500`"></span>
                    </div>
                    <textarea
                        id="admin_testimoni_isi"
                        name="isi"
                        rows="4"
                        required
                        minlength="15"
                        maxlength="500"
                        x-model="form.isi"
                        placeholder="Tuliskan ulasan pengalaman pasangan menggunakan SesiTemu..."
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-2 sm:text-xs border border-charcoal/15 bg-ivory/60 leading-relaxed focus:border-sage focus:bg-white focus:outline-none resize-y"
                    ></textarea>
                    @error('isi')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-champagne/20 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="tutupModal()"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/20 bg-charcoal/[0.06] font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] hover:border-charcoal/30 active:scale-[0.98] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-[#3b5047] active:scale-[0.98] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                            <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                            <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                        </svg>
                        <span x-text="modeEdit ? 'Simpan Perubahan' : 'Simpan Testimoni'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
