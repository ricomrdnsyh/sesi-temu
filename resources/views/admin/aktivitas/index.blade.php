@extends('admin.kerangka')

@section('judul', 'Log Aktivitas Admin — Admin SesiTemu')

@section('isi_admin')
    <div class="min-w-0 max-w-full space-y-5 sm:space-y-6">
        <div class="rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20 overflow-hidden">
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne/20">
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-charcoal">Log Aktivitas Admin</h1>
                    <p class="text-xs text-charcoal/60 mt-0.5">Rekam jejak audit tindakan admin pada transaksi, undangan,
                        tema, promo, dan pengaturan.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="rounded-full bg-sage/12 px-3 py-1 text-xs font-semibold text-sage">
                        Hari ini: {{ $totalHariIni }}
                    </span>
                    <span
                        class="rounded-full bg-ivory px-3 py-1 text-xs font-semibold text-charcoal/70 ring-1 ring-champagne/25">
                        Total: {{ $totalKeseluruhan }}
                    </span>
                </div>
            </div>

            <form action="{{ route('admin.aktivitas.index') }}" method="GET"
                class="rounded-xl border border-dashed border-sage/50 bg-ivory/50 p-4 mb-5">
                <div class="flex items-center gap-1.5 text-xs font-bold text-sage mb-3">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path
                            d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 .78 1.625L15 11.85V19a1 1 0 0 1-1.447.894l-4-2A1 1 0 0 1 9 17v-5.15L3.22 4.625A1 1 0 0 1 3 4Z" />
                    </svg>
                    <span>Filter Modul</span>
                </div>

                <div>
                    <label for="filter_entitas_log" class="block text-xs font-medium text-charcoal/75 mb-1.5">Modul /
                        Entitas:</label>
                    <select id="filter_entitas_log" name="entitas" data-auto-submit
                        class="w-full rounded-xl px-3.5 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-white">
                        <option value="semua" @selected($entitas === 'semua')>Semua Modul</option>
                        @foreach (\App\Models\LogAktivitasAdmin::ENTITAS_TERSEDIA as $kodeEnt => $labelEnt)
                            <option value="{{ $kodeEnt }}" @selected($entitas === $kodeEnt)>{{ $labelEnt }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

        <div class="w-full overflow-x-auto">
            <table data-datatable data-server-paginated="{{ $daftarLog->hasPages() ? 'true' : 'false' }}" data-page-length="15" data-disable-last-sort="false" data-empty-message="Belum ada aktivitas admin yang tercatat." class="w-full text-sm">
                <thead>
                    <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                        <th class="py-3 pr-4">Waktu</th>
                        <th class="py-3 pr-4">Admin</th>
                        <th class="py-3 pr-4">Modul</th>
                        <th class="py-3 pr-4">Aksi</th>
                        <th class="py-3 pr-4">Ringkasan Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-champagne/15">
                    @foreach ($daftarLog as $log)
                        <tr>
                            <td class="py-3 pr-4 text-xs text-charcoal/70 whitespace-nowrap font-sans tabular-nums">
                                {{ $log->created_at?->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 pr-4 whitespace-nowrap">
                                <p class="text-xs font-semibold text-charcoal">{{ $log->admin?->nama ?? 'Sistem' }}</p>
                                @if ($log->ip_address)
                                    <p class="text-[11px] font-mono text-charcoal/45">{{ $log->ip_address }}</p>
                                @endif
                            </td>
                            <td class="py-3 pr-4 whitespace-nowrap">
                                <span class="rounded-md bg-ivory px-2 py-0.5 text-[11px] font-semibold text-charcoal/80 ring-1 ring-champagne/30">
                                    {{ $log->labelEntitas() }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 whitespace-nowrap">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $log->badgeAksiClass() }}">
                                    {{ $log->labelAksi() }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-xs text-charcoal/85">
                                {{ $log->ringkasan }}
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                </table>
            </div>
            @if (method_exists($daftarLog, 'hasPages') && $daftarLog->hasPages())
                <div class="mt-4 pt-4 border-t border-champagne/20">
                    {{ $daftarLog->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
