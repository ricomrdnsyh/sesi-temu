@extends('layouts.aplikasi')

@section('judul', 'Kelola Undangan — ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita)

@push('kepala')
    <style>
        @media (min-width: 1024px) {

            html,
            body {
                height: 100%;
                overflow: hidden;
            }
        }
    </style>
@endpush

@section('konten')
    @php
        $pengaturan = array_replace_recursive(\App\Models\Undangan::pengaturanBawaan(), $undangan->pengaturan ?? []);
        $ceritaAwal = collect($pengaturan['cerita_cinta'] ?? [])
            ->map(static function (array $item): array {
                $jalurFoto = is_string($item['foto'] ?? null) ? trim($item['foto']) : '';

                return [
                    'judul' => (string) ($item['judul'] ?? ''),
                    'tanggal' => (string) ($item['tanggal'] ?? ''),
                    'cerita' => (string) ($item['cerita'] ?? ''),
                    'foto' => $jalurFoto,
                    'foto_url' => $jalurFoto !== '' ? \App\Support\MediaPublik::url($jalurFoto) ?? '' : '',
                    'hapus_foto' => false,
                ];
            })
            ->values()
            ->all();
        if (empty($ceritaAwal)) {
            $ceritaAwal = [
                ['judul' => '', 'tanggal' => '', 'cerita' => '', 'foto' => '', 'foto_url' => '', 'hapus_foto' => false],
            ];
        }
        $urlPublik = Route::has('undangan.tampil')
            ? route('undangan.tampil', $undangan->slug)
            : url('/' . $undangan->slug);
        $urlPublikRelatif = Route::has('undangan.tampil')
            ? route('undangan.tampil', $undangan->slug, false)
            : '/' . $undangan->slug;
        $pesanWaAktivasi = "Halo Admin SesiTemu, saya ingin mengaktifkan undangan sesitemu.id/{$undangan->slug}.";

        $kelengkapanEditor = $undangan->ringkasanKelengkapan();
        $statusKodeEditor = $undangan->statusKode();
        $sedangVerifikasiEditor = $undangan->transaksi->contains('status', 'menunggu_verifikasi');
        $temaAktifEditor = $undangan->tema;
        $hargaTemaEditor = (int) ($temaAktifEditor?->hargaNominal() ?? 0);
        $hargaAsliEditor = (int) ($temaAktifEditor?->hargaAsliNominal() ?? 0);
        $persenDiskonEditor = $temaAktifEditor?->persenDiskon() ?? 0;
        $bolehGantiTema = $undangan->bolehGantiTemaOleh(auth()->user());
        $temaTerkunciClient = !$bolehGantiTema;
        $alasanTemaTerkunci = $undangan->alasanTemaTerkunci();
        $pesanWaGantiTema = "Halo Admin SesiTemu, saya ingin mengganti atau upgrade tema untuk undangan sesitemu.id/{$undangan->slug}.";
        $urlWaGantiTema = \App\Support\PengaturanSesiTemu::urlWaAdmin($pesanWaGantiTema);

        $temaAwalStudioPayload = $temaAktifEditor
            ? [
                'id' => $temaAktifEditor->id,
                'slug' => $temaAktifEditor->slug,
                'nama_tema' => $temaAktifEditor->nama_tema,
                'kategori' => $temaAktifEditor->kategoriLabel(),
                'kategori_kode' => $temaAktifEditor->kategoriKode(),
                'ringkasan_kategori' => $temaAktifEditor->infoKategori()['ringkasan'],
                'deskripsi' => $temaAktifEditor->infoDesain()['deskripsi'],
                'harga_nominal' => $temaAktifEditor->hargaNominal(),
                'harga' => $temaAktifEditor->hargaFormatted(),
                'harga_asli' => $temaAktifEditor->adaDiskon() ? $temaAktifEditor->hargaAsliFormatted() : null,
                'badge_diskon' => $temaAktifEditor->labelBadgeDiskon(),
                'url_pratinjau' => route('dashboard.undangan.pratinjau-tema', [
                    'undangan' => $undangan,
                    'tema' => $temaAktifEditor,
                    'embed' => 1,
                ]),
                'url_demo_embed' => route('tema.demo', ['slugTema' => $temaAktifEditor->slug, 'embed' => 1]),
                'url_demo' => route('tema.demo', ['slugTema' => $temaAktifEditor->slug]),
            ]
            : null;

        $tabSelesai = [
            'tema' => true,
            'ayat' =>
                trim((string) $undangan->kutipan_ayat) !== '' ||
                filled($undangan->urlFotoPembukaKhususDashboard()),
            'mempelai' =>
                trim((string) $undangan->nama_lengkap_pria) !== '' &&
                trim((string) $undangan->nama_lengkap_wanita) !== '',
            'hitung_mundur' => $undangan->fiturAktif('hitung_mundur'),
            'acara' => $undangan->daftarAcara->isNotEmpty(),
            'dress_code' =>
                trim((string) $undangan->dressCodeCatatan()) !== '' ||
                !empty($undangan->dressCodeWarna()),
            'live_streaming' => (bool) ($pengaturan['live_streaming']['aktif'] ?? false),
            'cerita' => !empty($pengaturan['cerita_cinta']),
            'galeri' => $undangan->modeTanpaFoto() || $undangan->daftarGaleri->isNotEmpty(),
            'amplop' =>
                $undangan->daftarAmplop->isNotEmpty() || trim((string) ($pengaturan['alamat_kado_fisik'] ?? '')) !== '',
            'buku_tamu' => true,
            'doa_pengantin' => $undangan->fiturAktif('doa_pengantin'),
            'turut_mengundang' =>
                trim((string) data_get($pengaturan, 'turut_mengundang.pihak_wanita', '')) !== '' ||
                trim((string) data_get($pengaturan, 'turut_mengundang.pihak_pria', '')) !== '',
            'penutup' =>
                filled($undangan->urlFotoPenutupKhususDashboard()) ||
                trim((string) data_get($pengaturan, 'hashtag', '')) !== '',
            'aktivasi' => $undangan->sudahAktifPublik(),
        ];

        $daftarUrlMusik = collect($daftarMusik)
            ->mapWithKeys(fn(array $m): array => [$m['path'] => asset($m['path'])])
            ->all();

        $sakelarFiturAwal = [
            'ayat_pembuka' => $undangan->fiturAktif('ayat_pembuka'),
            'hitung_mundur' => $undangan->fiturAktif('hitung_mundur'),
            'acara' => $undangan->fiturAktif('acara'),
            'dress_code' => $undangan->fiturAktif('dress_code'),
            'live_streaming' => $undangan->fiturAktif('live_streaming'),
            'cerita_cinta' => $undangan->fiturAktif('cerita_cinta'),
            'galeri' => $undangan->fiturAktif('galeri'),
            'amplop_digital' => $undangan->fiturAktif('amplop_digital'),
            'doa_pengantin' => $undangan->fiturAktif('doa_pengantin'),
            'turut_mengundang' => $undangan->fiturAktif('turut_mengundang'),
        ];
        $teksKustom = (array) data_get($pengaturan, 'teks', []);
        $teksBawaanTema = $undangan->teksBawaanTema();
        $nilaiTeksEditor = static fn (string $kunci): string => (string) old(
            "teks.{$kunci}",
            $undangan->teksKustom($kunci, $teksBawaanTema[$kunci] ?? '')
        );
        $doaPengantinAwal = $undangan->doaPengantin();
        $musikKustomAktif = $undangan->musikKustom();
        $pakaiMusikKustom = $undangan->pakaiMusikKustom();
        $rasioFotoTema = $undangan->rasioFotoTema();

        $galeriAwal = $undangan->daftarGaleri
            ->map(static fn (\App\Models\GaleriUndangan $item): array => [
                'id' => (int) $item->id,
                'path' => (string) $item->lokasi_foto,
                'url' => $item->urlFoto(),
                'keterangan' => (string) ($item->keterangan ?? ''),
                'urutan' => (int) $item->urutan,
            ])
            ->values()
            ->all();

        $configEditor = [
            'tab' => $tabAktif,
            'urlPublikPreview' => $urlPublikRelatif,
            'urlPublikSalin' => $urlPublik,
            'urlSimpanFitur' => route('dashboard.undangan.perbarui', $undangan, false),
            'urlSimpanAcara' => route('dashboard.acara.simpan', $undangan, false),
            'urlSimpanAmplop' => route('dashboard.amplop.simpan', $undangan, false),
            'urlPratinjauLangsung' => route('dashboard.undangan.pratinjau-langsung', $undangan, false),
            'csrfToken' => csrf_token(),
            'rasioFotoTema' => $rasioFotoTema,
            'namaPriaLive' => old('nama_panggilan_pria', $undangan->nama_panggilan_pria),
            'namaWanitaLive' => old('nama_panggilan_wanita', $undangan->nama_panggilan_wanita),
            'tanpaFotoAktif' => $undangan->modeTanpaFoto(),
            'sakelarFitur' => $sakelarFiturAwal,
            'musikDipilih' => $pakaiMusikKustom ? '' : (string) ($undangan->musik_latar ?? ''),
            'modeMusik' => old('sumber_musik', $pakaiMusikKustom ? 'kustom' : 'katalog'),
            'musikKustomUrlAwal' => $undangan->urlMusikKustom() ?? '',
            'musikKustomNamaAwal' => (string) ($musikKustomAktif['nama'] ?? ''),
            'daftarUrlMusik' => $daftarUrlMusik,
            'daftarAcara' => $daftarAcaraEditor ?? [],
            'daftarAmplop' => $daftarAmplopEditor ?? [],
            'daftarFotoHitungMundur' => $undangan->daftarFotoHitungMundurKhususDashboard(),
            'daftarGaleri' => $galeriAwal,
            'daftarCerita' => $ceritaAwal,
            'liveAktifLive' => (bool) ($pengaturan['live_streaming']['aktif'] ?? false),
            'temaAktifEditorId' => (int) $undangan->tema_id,
            'hargaTemaAktifEditor' => $hargaTemaEditor,
            'temaAwalStudio' => $temaAwalStudioPayload,
        ];
    @endphp

    <script id="editor-kelola-config" type="application/json">{!! json_encode($configEditor, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    <div x-data="editorKelolaUndangan()" x-on:buka-cropper-foto="bukaCropperFoto($event.detail)" class="relative min-h-screen lg:h-screen lg:overflow-hidden flex bg-[#F2F1EC]">
        @include('dashboard._workspace-sidebar', ['undangan' => $undangan, 'menuAktif' => 'undangan'])

        <div
            class="relative w-full lg:w-[44%] xl:w-[42%] lg:min-w-[440px] lg:max-w-[960px] shrink-0 bg-white lg:my-3 lg:ml-3 lg:rounded-3xl lg:border lg:border-champagne/25 lg:shadow-[0_14px_34px_-16px_rgba(20,32,26,0.14)] lg:overflow-hidden flex flex-col lg:h-[calc(100vh-1.5rem)] min-h-0">
            @php
                $penggunaAktifKelola = auth()->user();
            @endphp

            <header class="lg:hidden bg-white/95 backdrop-blur-md border-b border-champagne/20 px-4 h-14 flex items-center justify-between gap-3 shrink-0 sticky top-0 z-30">
                <a href="{{ route('beranda') }}" class="flex items-center text-charcoal shrink-0 group">
                    <img
                        src="{{ asset('logo/logo-horizontal.webp') }}"
                        alt="Logo SesiTemu"
                        class="h-8 sm:h-9 w-auto object-contain transition-transform duration-200 group-hover:scale-[1.03]"
                    >
                    <span class="sr-only">SesiTemu</span>
                </a>

                <div class="flex items-center gap-2 shrink-0">
                    <a :href="urlPublikSalin || @js($urlPublik)" href="{{ $urlPublik }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-ivory px-3 py-1.5 text-xs font-semibold text-charcoal ring-1 ring-champagne/35 hover:bg-champagne/15 active:scale-95 transition shrink-0">
                        <svg class="h-3.5 w-3.5 text-sage shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <span>Pratinjau</span>
                    </a>

                    <a
                        href="{{ route('dashboard.profil.tampil') }}"
                        title="Profil — {{ $penggunaAktifKelola->nama }}"
                        aria-label="Buka profil {{ $penggunaAktifKelola->nama }}"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-sage text-white font-sans text-xs font-bold tracking-wide ring-2 ring-champagne/40 hover:bg-sage/90 hover:ring-champagne hover:scale-105 transition shrink-0 shadow-2xs"
                    >
                        <span>{{ $penggunaAktifKelola->inisialNama() }}</span>
                        <span class="sr-only">{{ $penggunaAktifKelola->nama }}</span>
                    </a>
                </div>
            </header>

            <div
                class="hidden lg:flex px-4 sm:px-5 py-3.5 border-b border-champagne/20 bg-white items-center justify-between gap-3 shrink-0">
                <div class="min-w-0">
                    <h1 class="font-sans text-lg sm:text-xl font-bold text-charcoal tracking-tight leading-snug">
                        Edit Undangan
                    </h1>
                    <div class="mt-0.5 flex items-center gap-1.5 text-[11px] text-charcoal/55">
                        <a href="{{ $penggunaAktifKelola->adalahAdmin() ? route('admin.undangan.index') : route('dashboard.index') }}"
                            class="hover:text-sage transition">Dashboard</a>
                        <span aria-hidden="true">&rsaquo;</span>
                        <span class="font-medium text-charcoal/80 truncate" x-text="(namaPriaLive || @js($undangan->nama_panggilan_pria)) + ' & ' + (namaWanitaLive || @js($undangan->nama_panggilan_wanita))">{{ $undangan->nama_panggilan_pria }} &amp;
                            {{ $undangan->nama_panggilan_wanita }}</span>
                    </div>
                </div>
            </div>

            <div x-ref="panelKiri" x-on:input="saatInputLive($event)"
                x-on:change="saatInputLive($event)" x-on:foto-live-berubah="perbaruiFotoLive($event.detail)"
                class="relative flex-1 min-h-0 lg:overflow-y-auto px-4 sm:px-5 py-4 pb-44 lg:pb-6 space-y-3.5">
                @if ($statusKodeEditor === 'aktif')
                    <div
                        class="rounded-2xl bg-emerald-50/80 px-4 py-3 ring-1 ring-emerald-200/80 flex items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
                                <p class="text-xs font-bold text-emerald-800">Undangan Aktif</p>
                            </div>
                            <p class="mt-0.5 text-[11px] text-emerald-800/75 truncate">
                                @if ($undangan->berlaku_sampai)
                                    Berlaku s.d. {{ $undangan->berlaku_sampai->locale('id')->translatedFormat('d M Y') }}
                                @else
                                    Siap disebar ke seluruh tamu
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button
                                type="button"
                                @click="bukaModalAktivasi()"
                                data-buka-modal-aktivasi
                                class="inline-flex items-center gap-1 rounded-xl bg-white px-2.5 py-1.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200 hover:bg-emerald-100/70 transition cursor-pointer"
                                title="Lihat status aktivasi &amp; riwayat invoice"
                            >
                                <span>Invoice</span>
                            </button>
                            <a href="{{ route('dashboard.undangan.tamu', $undangan) }}"
                                class="inline-flex items-center gap-1 rounded-xl bg-sage px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#3b5047] transition">
                                <span>Sebar Tamu</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl bg-ivory/75 p-4 ring-1 ring-champagne/30 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-charcoal/60">
                                        {{ $statusKodeEditor === 'kedaluwarsa' ? 'Masa Aktif Berakhir' : 'Aktifkan Undangan' }}
                                    </span>
                                    @if ($persenDiskonEditor > 0)
                                        <span class="rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white">
                                            Diskon {{ $persenDiskonEditor }}%
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span class="font-sans tabular-nums text-lg font-bold text-charcoal">
                                        {{ \App\Models\Tema::formatRupiah($hargaTemaEditor) }}
                                    </span>
                                    @if ($hargaAsliEditor > $hargaTemaEditor)
                                        <span class="font-sans tabular-nums text-xs text-charcoal/45 line-through">
                                            {{ \App\Models\Tema::formatRupiah($hargaAsliEditor) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <span
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-bold shrink-0 {{ $sedangVerifikasiEditor ? 'bg-sky-100 text-sky-800' : ($statusKodeEditor === 'kedaluwarsa' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ $sedangVerifikasiEditor ? 'Verifikasi' : ($statusKodeEditor === 'kedaluwarsa' ? 'Kedaluwarsa' : 'Draft Gratis') }}
                            </span>
                        </div>

                        @if ($sedangVerifikasiEditor)
                            <button type="button" @click="bukaModalAktivasi()" data-buka-modal-aktivasi
                                class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-sky-700 active:scale-[0.98] transition cursor-pointer">
                                <span>Bukti Terkirim &bull; Lihat Status Verifikasi</span>
                            </button>
                        @else
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="bukaModalAktivasi()" data-buka-modal-aktivasi
                                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-sage px-3.5 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-[#3b5047] active:scale-[0.98] transition cursor-pointer">
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect width="20" height="14" x="2" y="5" rx="2" />
                                        <line x1="2" x2="22" y1="10" y2="10" />
                                    </svg>
                                    <span>{{ $statusKodeEditor === 'kedaluwarsa' ? 'Perpanjang' : 'Bayar & Aktifkan' }}</span>
                                </button>
                                <button type="button" @click="bukaDrawerTema()" data-buka-drawer-tema
                                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white px-3.5 py-2.5 text-xs font-semibold text-charcoal ring-1 ring-champagne/45 hover:bg-champagne/10 active:scale-[0.98] transition cursor-pointer">
                                    <span>Ganti Tema</span>
                                </button>
                            </div>
                        @endif

                        <p class="text-[11px] text-charcoal/55 leading-relaxed">
                            @if ($sedangVerifikasiEditor)
                                Bukti pembayaran sedang diverifikasi Admin. Tema dikunci sementara hingga verifikasi
                                selesai.
                            @else
                                Draft tersimpan aman. Bebas lengkapi data &amp; ganti tema kapan saja sebelum aktivasi.
                            @endif
                        </p>
                    </div>
                @endif

                <div class="rounded-2xl bg-ivory/75 px-3.5 py-2.5 ring-1 ring-champagne/30 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span
                                class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-sage/12 text-sage shrink-0">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                </svg>
                            </span>
                            <div class="flex items-center gap-1 min-w-0">
                                <span class="text-xs sm:text-[13px] truncate">
                                    <span class="font-medium text-charcoal/55">sesitemu.id/</span><span class="font-bold text-sage">{{ $undangan->slug }}</span>
                                </span>
                                @if (!$undangan->status_publikasi)
                                    <button type="button" x-on:click="bukaBagian('tema')" title="Ubah link undangan"
                                        class="inline-flex h-6 w-6 items-center justify-center rounded-lg text-charcoal/50 hover:bg-white hover:text-sage transition cursor-pointer shrink-0">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                        <button type="button"
                            x-on:click="navigator.clipboard?.writeText(@js($urlPublik)); slugTersalin = true; setTimeout(() => slugTersalin = false, 1800)"
                            :class="slugTersalin ? 'bg-sage text-white ring-sage' : 'bg-white text-charcoal ring-champagne/35 hover:ring-sage/50 hover:text-sage'"
                            class="inline-flex items-center gap-1.5 rounded-xl px-2.5 py-1.5 text-[11px] font-semibold ring-1 active:scale-95 transition cursor-pointer shrink-0">
                            <svg x-show="!slugTersalin" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                            </svg>
                            <svg x-show="slugTersalin" x-cloak class="h-3 w-3 shrink-0" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            <span x-text="slugTersalin ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                        </button>
                    </div>
                    <p class="flex items-center gap-1.5 text-[11px] text-charcoal/55 pl-0.5">
                        @if ($undangan->status_publikasi)
                            <svg class="h-3 w-3 text-charcoal/45 shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <span>Link undangan dikunci otomatis saat aktif.</span>
                        @else
                            <span>Link undangan bebas diubah sebelum undangan diaktifkan.</span>
                        @endif
                    </p>
                </div>

                <div class="space-y-2.5">
                    <p class="px-1 pt-0.5 text-[10px] font-bold uppercase tracking-[0.18em] text-charcoal/45">
                        Urutan Isi Undangan (Atas &rarr; Bawah)
                    </p>

                    @include('dashboard._kelola-tema-mempelai')
                    @include('dashboard._kelola-acara-cerita-galeri')
                    @include('dashboard._kelola-amplop-penutup')

                    <div class="pt-2">
                        <form action="{{ route('dashboard.undangan.reset', $undangan) }}" method="POST"
                            data-swal-confirm="Yakin ingin mereset seluruh isi undangan sesitemu.id/{{ $undangan->slug }} ke bawaan tema {{ $undangan->tema?->nama_tema ?? 'awal' }}? Semua foto, teks kustom, cerita, galeri, acara, musik sendiri, dan amplop digital akan dikosongkan. Link undangan, status aktif, daftar tamu, dan ucapan tetap aman."
                            data-swal-title="Reset ke Bawaan Tema?" data-swal-icon="warning"
                            data-swal-confirm-button="Ya, Reset Semua" data-swal-confirm-color="#DC2626"
                            data-swal-loading-title="Mereset Undangan..."
                            data-swal-loading-text="Sedang mengembalikan seluruh isi undangan ke bawaan awal tema...">
                            @csrf
                            <button type="submit"
                                data-reset-bawaan-tema
                                class="w-full rounded-2xl border border-red-200/90 bg-red-50/40 px-4 py-3.5 flex items-center justify-between gap-3 text-left text-red-600 hover:bg-red-50 hover:border-red-300 active:scale-[0.99] transition cursor-pointer">
                                <span class="flex items-center gap-3 min-w-0">
                                    <svg class="h-4 w-4 shrink-0 opacity-70" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                        <path d="M3 3v5h5" />
                                    </svg>
                                    <span class="font-sans text-sm font-semibold truncate">Reset ke Bawaan Tema</span>
                                </span>
                                <span class="text-[11px] font-medium text-red-500/80 shrink-0">Bawaan Awal</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="fixed bottom-16 inset-x-0 z-30 lg:static lg:inset-auto border-t border-champagne/25 bg-white/95 backdrop-blur-md px-4 sm:px-5 py-3 flex items-center justify-between gap-3 shrink-0 shadow-[0_-6px_20px_-12px_rgba(0,0,0,0.12)] lg:shadow-none">
                <div class="min-w-0 flex items-center gap-2">
                    <span
                        :class="sedangMenyimpanSemua
                            ? 'bg-amber-400 animate-pulse'
                            : (adaPerubahanBelumDisimpan ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500')"
                        class="h-2 w-2 rounded-full shrink-0"
                    ></span>
                    <span
                        class="text-xs font-medium truncate"
                        :class="adaPerubahanBelumDisimpan ? 'text-amber-800' : 'text-charcoal/60'"
                        x-text="sedangMenyimpanSemua
                            ? 'Menyimpan semua perubahan...'
                            : (adaPerubahanBelumDisimpan ? 'Ada perubahan belum disimpan' : (statusSimpanTeks || 'Semua perubahan tersimpan'))"
                    ></span>
                </div>

                <button
                    type="button"
                    data-simpan-semua
                    :disabled="sedangMenyimpanSemua"
                    @click="simpanSemuaPerubahan()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-4 sm:px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-[#3b5047] active:scale-[0.98] disabled:opacity-60 transition cursor-pointer shrink-0"
                >
                    <svg x-show="sedangMenyimpanSemua" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" />
                        <path class="opacity-85" d="M12 2a10 10 0 0 1 10 10" />
                    </svg>
                    <svg x-show="!sedangMenyimpanSemua" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7"/>
                        <path d="M7 3v4a1 1 0 0 0 1 1h7"/>
                    </svg>
                    <span x-text="sedangMenyimpanSemua ? 'Menyimpan...' : 'Simpan Semua'"></span>
                </button>
            </div>
        </div>

        @include('dashboard._kelola-panel-kanan')

        @include('dashboard._kelola-aktivasi')

        @include('dashboard._modal-crop-foto')
    </div>
@endsection
