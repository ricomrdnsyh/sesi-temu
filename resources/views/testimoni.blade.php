@extends('layouts.aplikasi')

@section('judul', 'Testimoni Pasangan — SesiTemu')

@section('konten')
    @php
        $jumlahDiHalaman = $daftarTestimoni->count();
        $kelasGridTestimoni = $jumlahDiHalaman === 1
            ? 'grid-cols-1 max-w-lg mx-auto'
            : ($jumlahDiHalaman === 2
                ? 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto'
                : 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3');
    @endphp

    <div class="min-h-screen flex flex-col bg-ivory text-charcoal">
        @include('partials._navbar-publik', [
            'dalamBeranda' => false,
            'halamanAktif' => 'testimoni',
            'tampilkanLinkTestimoni' => true,
        ])

        <main class="flex-1 relative overflow-hidden bg-gradient-to-br from-[#2B3D35] via-[#364B41] to-[#24342D] text-ivory py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
            <div aria-hidden="true"
                class="pointer-events-none absolute -top-28 left-1/2 -translate-x-1/2 h-64 w-[36rem] rounded-full bg-[#E5CE9A]/10 blur-3xl">
            </div>
            <div aria-hidden="true"
                class="pointer-events-none absolute -bottom-28 right-10 h-56 w-72 rounded-full bg-[#1C2A24]/50 blur-3xl">
            </div>

            <div class="relative max-w-7xl mx-auto">
                <div class="text-center max-w-xl mx-auto">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#EAD49E]">
                        Kata Pasangan SesiTemu
                    </p>
                    <h1 class="mt-2 font-logo text-3xl sm:text-4xl lg:text-[2.6rem] font-bold text-white tracking-tight">
                        Testimoni Pasangan Bahagia
                    </h1>

                    @if ($totalTestimoniTayang > 0)
                        <div class="mt-3 flex flex-wrap items-center justify-center gap-2 text-xs sm:text-sm text-ivory/80">
                            <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 {{ $s <= (int) round((float) $rataRatingTestimoni) ? 'text-amber-300' : 'text-white/25' }}"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                    </svg>
                                @endfor
                            </span>
                            <span class="font-bold tabular-nums text-white">
                                {{ number_format((float) $rataRatingTestimoni, 1) }}
                            </span>
                            <span class="text-ivory/40">&bull;</span>
                            <span>{{ $totalTestimoniTayang }} ulasan terverifikasi</span>
                        </div>
                    @endif
                </div>

                @if ($totalTestimoniTayang > 0)
                    <div class="mt-7 flex flex-wrap items-center justify-center gap-2">
                        <a href="{{ route('halaman.testimoni') }}"
                            class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $ratingFilter === 0 ? 'bg-white text-sage shadow-sm' : 'bg-white/12 text-ivory/90 ring-1 ring-white/20 hover:bg-white/22 hover:text-white' }}">
                            <span>Semua Rating</span>
                        </a>
                        @foreach ([5, 4, 3] as $bintangOpsi)
                            <a href="{{ route('halaman.testimoni', ['rating' => $bintangOpsi]) }}"
                                class="inline-flex items-center gap-1 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $ratingFilter === $bintangOpsi ? 'bg-white text-sage shadow-sm' : 'bg-white/12 text-ivory/90 ring-1 ring-white/20 hover:bg-white/22 hover:text-white' }}">
                                <svg class="h-3.5 w-3.5 text-amber-400"
                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                </svg>
                                <span>{{ $bintangOpsi }} Bintang</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($daftarTestimoni->isEmpty())
                    <div class="mt-10 max-w-md mx-auto rounded-2xl bg-white p-8 text-center text-charcoal shadow-md space-y-3">
                        <span
                            class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-xl bg-sage/10 text-sage">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                            </svg>
                        </span>
                        <p class="font-sans text-base font-bold text-charcoal">
                            {{ $ratingFilter > 0 ? "Belum Ada Testimoni {$ratingFilter} Bintang" : 'Belum Ada Testimoni Ditampilkan' }}
                        </p>
                        <p class="text-xs sm:text-sm text-charcoal/65 leading-relaxed">
                            {{ $ratingFilter > 0 ? 'Coba lihat semua rating untuk membaca ulasan pasangan lainnya.' : 'Ulasan pasangan yang menggunakan SesiTemu akan segera tampil di halaman ini.' }}
                        </p>
                        <div class="pt-1">
                            <a href="{{ $ratingFilter > 0 ? route('halaman.testimoni') : route('beranda') }}"
                                class="inline-flex items-center justify-center rounded-xl bg-sage px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#3b5047] transition">
                                {{ $ratingFilter > 0 ? 'Tampilkan Semua Testimoni' : 'Kembali ke Beranda' }}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="mt-9 sm:mt-11 grid {{ $kelasGridTestimoni }} gap-5 sm:gap-6">
                        @foreach ($daftarTestimoni as $indeks => $testimoni)
                            @php
                                $waktuTampil = $testimoni->disetujui_pada ?? $testimoni->created_at;
                                $itemTestimoni = [
                                    'nama_tampilan' => $testimoni->nama_tampilan,
                                    'inisial' => $testimoni->inisialNama(),
                                    'keterangan' => $testimoni->keterangan,
                                    'nama_tema' => $testimoni->tema?->nama_tema,
                                    'rating' => (int) $testimoni->rating,
                                    'isi' => $testimoni->isi,
                                    'tanggal_label' => $waktuTampil?->locale('id')->translatedFormat('M Y'),
                                ];
                            @endphp
                            @include('partials._kartu-testimoni', [
                                'item' => $itemTestimoni,
                                'warnaIdx' => $indeks,
                                'kloning' => false,
                                'potongIsi' => false,
                            ])
                        @endforeach
                    </div>

                    @if ($daftarTestimoni->hasPages())
                        <div class="mt-8 rounded-2xl bg-white px-4 py-3 text-charcoal shadow-sm">
                            {{ $daftarTestimoni->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </main>

        @include('partials._footer-publik', ['halamanAktif' => 'testimoni'])

        <x-bottom-nav-publik halaman="testimoni" :dalam-beranda="false" />

        <a href="{{ \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo SesiTemu, saya ingin konsultasi mengenai undangan pernikahan digital.') }}"
            target="_blank" rel="noopener"
            aria-label="Konsultasi WhatsApp SesiTemu"
            class="group fixed bottom-20 right-3.5 md:bottom-5 md:right-5 z-40 inline-flex items-center rounded-full bg-sage p-3 md:p-3.5 text-white shadow-lg shadow-sage/30 ring-2 ring-white/85 hover:bg-[#3b5047] hover:pr-4 md:hover:pr-5 transition-all duration-300">
            <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path
                    d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
            </svg>
            <span
                class="max-w-0 overflow-hidden whitespace-nowrap opacity-0 group-hover:max-w-[140px] group-hover:opacity-100 group-hover:ml-2 text-xs sm:text-sm font-semibold transition-all duration-300">
                Konsultasi WA
            </span>
        </a>
    </div>
@endsection
