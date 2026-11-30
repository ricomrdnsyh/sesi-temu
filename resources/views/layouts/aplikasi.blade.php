<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'SesiTemu — Platform Undangan Digital')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Great+Vibes&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('kepala')
</head>
<body class="bg-ivory text-charcoal antialiased min-h-screen flex flex-col">
    @if (session('sukses'))
        <div data-swal-success="{{ session('sukses') }}" hidden aria-hidden="true"></div>
    @endif
    @if (session('saran_link'))
        <div data-swal-warning="{{ session('saran_link') }}" data-swal-warning-title="Link Sudah Digunakan" hidden aria-hidden="true"></div>
    @endif
    @if (session('peringatan'))
        <div
            data-swal-warning="{{ session('peringatan') }}"
            @if (session('peringatan_judul')) data-swal-warning-title="{{ session('peringatan_judul') }}" @endif
            @if (session('peringatan_detail')) data-swal-warning-items="{{ json_encode(session('peringatan_detail'), JSON_UNESCAPED_UNICODE) }}" @endif
            hidden
            aria-hidden="true"
        ></div>
    @endif
    @if (session('error'))
        <div data-swal-errors="{{ json_encode([session('error')], JSON_UNESCAPED_UNICODE) }}" hidden aria-hidden="true"></div>
    @endif
    @if ($errors->any())
        <div data-swal-errors="{{ json_encode($errors->all(), JSON_UNESCAPED_UNICODE) }}" hidden aria-hidden="true"></div>
    @endif
    @if (auth()->check() && session()->has('admin_impersonator_id') && ! auth()->user()?->adalahAdmin())
        <div class="sticky top-0 z-[70] bg-[#203029] text-white border-b border-champagne/40 px-3 sm:px-6 py-2 shadow-md">
            <div class="mx-auto max-w-7xl flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="inline-flex items-center gap-1 rounded-full bg-champagne/20 border border-champagne/40 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-champagne shrink-0">
                        Mode Admin
                    </span>
                    <span class="truncate text-ivory/90">
                        Sedang melihat dashboard sebagai <strong class="text-white">{{ auth()->user()->nama }}</strong>
                    </span>
                </div>
                <form action="{{ route('impersonate.kembali') }}" method="POST" class="shrink-0">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-champagne px-3 py-1 text-xs font-bold text-[#203029] hover:brightness-105 transition cursor-pointer"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                        <span>Kembali ke Admin</span>
                    </button>
                </form>
            </div>
        </div>
    @endif
    @yield('konten')
    @if (auth()->check() && !auth()->user()->adalahAdmin() && request()->routeIs('dashboard.*') && !request()->routeIs('dashboard.profil.*', 'dashboard.undangan.pratinjau-*'))
        @include('dashboard._modal-testimoni')
    @endif
    @stack('skrip')
</body>
</html>
