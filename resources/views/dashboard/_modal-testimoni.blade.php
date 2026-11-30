@if (!empty($tampilkanModalTestimoni))
    @php
        $penggunaModal = $pengguna ?? auth()->user();
        $daftarUndanganModal = ($undanganLayakTestimoni ?? collect())
            ->map(static function ($u): array {
                $pasangan = trim(($u->nama_panggilan_pria ?? '').' & '.($u->nama_panggilan_wanita ?? ''));
                if ($pasangan === '&' || $pasangan === '') {
                    $pasangan = (string) $u->slug;
                }

                return [
                    'id' => (int) $u->id,
                    'label' => $pasangan,
                    'slug' => (string) $u->slug,
                    'nama_tema' => (string) ($u->tema?->nama_tema ?? ''),
                ];
            })
            ->values();

        $undanganDefaultModal = $daftarUndanganModal->first();
        $adaGalatModal = $errors->hasAny(['undangan_id', 'nama_tampilan', 'rating', 'isi']);
        $autoBukaModal = (bool) ($autoBuka ?? true);

        $payloadModalTestimoni = [
            'autoBuka' => $autoBukaModal,
            'adaGalat' => $adaGalatModal,
            'daftarUndangan' => $daftarUndanganModal->all(),
            'undanganId' => (string) old('undangan_id', $undanganDefaultModal['id'] ?? ''),
            'namaTampilan' => (string) old('nama_tampilan', $undanganDefaultModal['label'] ?? ($penggunaModal?->nama ?? '')),
            'rating' => max(1, min(5, (int) old('rating', 5))),
            'isiTestimoni' => (string) old('isi', ''),
        ];
    @endphp

    <div
        x-data="{
            terbuka: false,
            autoBuka: true,
            adaGalat: false,
            daftarUndangan: [],
            undanganId: '',
            namaTampilan: '',
            rating: 5,
            hoverRating: 0,
            isiTestimoni: '',
            labelRating: {
                1: 'Kurang Puas',
                2: 'Cukup',
                3: 'Baik',
                4: 'Puas',
                5: 'Sangat Memuaskan',
            },
            init() {
                const el = document.getElementById('modal-testimoni-client-init');
                if (el) {
                    const data = JSON.parse(el.textContent || '{}');
                    this.autoBuka = Boolean(data.autoBuka);
                    this.adaGalat = Boolean(data.adaGalat);
                    this.daftarUndangan = Array.isArray(data.daftarUndangan) ? data.daftarUndangan : [];
                    this.undanganId = String(data.undanganId || '');
                    this.namaTampilan = String(data.namaTampilan || '');
                    this.rating = Math.max(1, Math.min(5, Number(data.rating) || 5));
                    this.isiTestimoni = String(data.isiTestimoni || '');
                }

                if (this.adaGalat || this.autoBuka) {
                    this.terbuka = true;
                }
            },
            tutupModal() {
                this.terbuka = false;
            },
            pilihUndanganBaru(idBaru) {
                const cocok = this.daftarUndangan.find((item) => String(item.id) === String(idBaru));
                const namaBawaan = this.daftarUndangan.map((item) => item.label);
                if (cocok && (!this.namaTampilan.trim() || namaBawaan.includes(this.namaTampilan.trim()))) {
                    this.namaTampilan = cocok.label;
                }
            },
            get temaTerpilihLabel() {
                const cocok = this.daftarUndangan.find((item) => String(item.id) === String(this.undanganId));
                return cocok ? cocok.nama_tema : '';
            },
        }"
        @keydown.escape.window="if (terbuka && !window.Swal?.isVisible()) tutupModal()"
    >
        <script type="application/json" id="modal-testimoni-client-init">{!! json_encode($payloadModalTestimoni, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

        <div
            x-show="terbuka"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="tutupModal()"
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-modal-testimoni-client"
            data-modal-testimoni-client
            class="fixed inset-0 z-[65] flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
        >
            <div
                class="relative w-full max-w-lg rounded-[1.5rem] bg-white shadow-2xl ring-1 ring-champagne/30 overflow-hidden my-auto max-h-[92vh] flex flex-col">
                <div
                    class="relative bg-gradient-to-br from-[#23362E] via-[#2F463C] to-[#3E584C] px-5 py-4 sm:px-6 sm:py-5 text-ivory shrink-0">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-champagne/20 text-[#F5E3B8] ring-1 ring-[#F5E3B8]/30 shrink-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h2 id="judul-modal-testimoni-client"
                                    class="font-sans text-base sm:text-lg font-bold text-white tracking-tight leading-snug">
                                    Bagikan Pengalaman Anda
                                </h2>
                                <p class="mt-0.5 text-xs text-ivory/75 leading-relaxed">
                                    Ceritakan kesan dan pengalaman Anda menggunakan SesiTemu.
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="tutupModal()"
                            aria-label="Tutup modal testimoni"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-ivory/80 hover:bg-white/20 hover:text-white cursor-pointer transition shrink-0"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-5 sm:p-6 overflow-y-auto">
                    <form
                        action="{{ route('dashboard.testimoni.simpan') }}"
                        method="POST"
                        class="space-y-4"
                        data-swal-loading
                        data-swal-loading-title="Mengirim Testimoni..."
                        data-swal-loading-text="Sedang menyimpan testimoni Anda..."
                    >
                        @csrf

                        <div>
                            <span class="block text-xs font-semibold text-charcoal/85">
                                Rating Kepuasan <span class="text-rose-500">*</span>
                            </span>
                            <input type="hidden" name="rating" :value="rating">
                            <div
                                class="mt-1.5 flex items-center gap-2 rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5">
                                <div class="flex items-center gap-1" @mouseleave="hoverRating = 0">
                                    @for ($bintang = 1; $bintang <= 5; $bintang++)
                                        <button type="button" @click="rating = {{ $bintang }}"
                                            @mouseenter="hoverRating = {{ $bintang }}"
                                            aria-label="Beri {{ $bintang }} bintang"
                                            class="p-0.5 transition-transform hover:scale-110 cursor-pointer focus:outline-none">
                                            <svg class="h-6 w-6 transition-colors"
                                                :class="(hoverRating || rating) >= {{ $bintang }} ? 'text-amber-400' : 'text-charcoal/20'"
                                                viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path
                                                    d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                            </svg>
                                        </button>
                                    @endfor
                                </div>
                                <span class="ml-auto text-xs font-semibold text-charcoal/70"
                                    x-text="labelRating[hoverRating || rating] || 'Sangat Memuaskan'"></span>
                            </div>
                            @error('rating')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($daftarUndanganModal->count() > 1)
                            <div>
                                <label for="modal_testimoni_undangan_id"
                                    class="block text-xs font-semibold text-charcoal/85">
                                    Pilih Undangan
                                </label>
                                <select id="modal_testimoni_undangan_id" name="undangan_id" x-model="undanganId"
                                    @change="pilihUndanganBaru($event.target.value)"
                                    class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                    @foreach ($daftarUndanganModal as $itemUnd)
                                        <option value="{{ $itemUnd['id'] }}">
                                            {{ $itemUnd['label'] }}{{ $itemUnd['nama_tema'] !== '' ? ' — '.$itemUnd['nama_tema'] : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('undangan_id')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @elseif ($undanganDefaultModal)
                            <input type="hidden" name="undangan_id" value="{{ $undanganDefaultModal['id'] }}">
                        @endif

                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="modal_testimoni_nama_tampilan"
                                    class="block text-xs font-semibold text-charcoal/85">
                                    Nama Pasangan / Tampilan <span class="text-rose-500">*</span>
                                </label>
                                <span x-show="temaTerpilihLabel"
                                    class="inline-flex items-center rounded-full bg-sage/10 px-2 py-0.5 text-[10.5px] font-semibold text-sage"
                                    x-text="temaTerpilihLabel"></span>
                            </div>
                            <input id="modal_testimoni_nama_tampilan" name="nama_tampilan" type="text"
                                x-model="namaTampilan" required maxlength="100"
                                placeholder="Contoh: Dodi & Windy"
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                            @error('nama_tampilan')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="modal_testimoni_isi"
                                    class="block text-xs font-semibold text-charcoal/85">
                                    Isi Testimoni <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[11px] font-medium tabular-nums"
                                    :class="isiTestimoni.trim().length < 15 ? 'text-charcoal/45' : 'text-sage'"
                                    x-text="`${isiTestimoni.length}/500`"></span>
                            </div>
                            <textarea id="modal_testimoni_isi" name="isi" rows="4" required minlength="15" maxlength="500"
                                x-model="isiTestimoni"
                                placeholder="Ceritakan pengalaman Anda membuat undangan digital di SesiTemu, tampilan tema, kemudahan sebar tamu, atau respon tamu..."
                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5 text-sm text-charcoal leading-relaxed focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition resize-y"></textarea>
                            @error('isi')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-[11px] text-charcoal/55">
                                Minimal 15 karakter.
                            </p>
                        </div>

                        <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2 border-t border-champagne/15">
                            <button type="button" @click="tutupModal()" data-tunda-testimoni
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-charcoal/15 bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-charcoal/75 hover:bg-ivory transition cursor-pointer">
                                Isi Nanti
                            </button>
                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-[#3b5047] active:scale-95 transition cursor-pointer">
                                <svg class="h-4 w-4 text-[#F5E3B8] shrink-0" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                </svg>
                                <span>Kirim Testimoni</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
