<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Undangan;
use Illuminate\Support\Carbon;

class DataTemaUndangan
{
    /**
     * Menyiapkan seluruh data terstruktur yang dipakai bersama oleh tema-tema mandiri,
     * termasuk kustomisasi foto penuh, hashtag, jadwal kalender, dan fitur pelengkap.
     *
     * @return array<string, mixed>
     */
    public static function siapkan(
        Undangan $undangan,
        bool $modeDemo = false,
        bool $modePratinjau = false,
        string $tierBawaan = 'premium',
        string $latarDefaultUrl = ''
    ): array {
        $acaraPertama = $undangan->acaraTerdekat();
        $tanggalTitik = $acaraPertama?->tanggal_acara?->format('d . m . y') ?? now()->format('d . m . y');
        $tanggalLengkap = $acaraPertama?->tanggal_acara
            ? $acaraPertama->tanggal_acara->locale('id')->translatedFormat('l, d F Y')
            : now()->locale('id')->translatedFormat('l, d F Y');

        $tanpaFoto = $undangan->modeTanpaFoto();
        $urlFotoSampul = $tanpaFoto ? null : $undangan->urlFotoSampul();
        $pakaiFotoSampul = ! $tanpaFoto && ! empty($urlFotoSampul);
        $urlFotoPembuka = $tanpaFoto ? null : $undangan->urlFotoPembuka();
        $daftarUrlFotoHitungMundur = $tanpaFoto ? [] : $undangan->daftarUrlFotoHitungMundur();
        $urlFotoHitungMundur = $daftarUrlFotoHitungMundur[0] ?? null;
        $urlFotoPenutup = $tanpaFoto ? null : $undangan->urlFotoPenutup();
        $urlFotoLatarCustom = $tanpaFoto ? null : $undangan->urlFotoLatarCustom();
        $urlFotoLatar = $urlFotoLatarCustom ?? $latarDefaultUrl;

        $urutanTier = ['basic' => 1, 'premium' => 2, 'eksklusif' => 3];
        $tierDb = $undangan->tema?->tier ? $undangan->tema->tierKode() : $tierBawaan;
        $tierAktif = ($urutanTier[$tierDb] ?? 1) >= ($urutanTier[$tierBawaan] ?? 1) ? $tierDb : $tierBawaan;

        $pengaturan = $undangan->pengaturan ?? [];
        $ceritaList = $pengaturan['cerita_cinta'] ?? [];
        $live = is_array($pengaturan['live_streaming'] ?? null) ? $pengaturan['live_streaming'] : [];
        $live['aktif'] = $undangan->fiturAktif('live_streaming');
        $live['link'] = Undangan::urlAman(is_string($live['link'] ?? null) ? $live['link'] : null) ?? '';
        $alamatKado = trim((string) ($pengaturan['alamat_kado_fisik'] ?? ''));

        $instagramPria = $undangan->instagramPria();
        $instagramWanita = $undangan->instagramWanita();
        $dressCodeCatatan = $undangan->dressCodeCatatan();
        $dressCodeWarna = $undangan->dressCodeWarna();
        $adaDressCode = $undangan->fiturAktif('dress_code') && ($dressCodeCatatan !== '' || ! empty($dressCodeWarna));
        $turutWanita = $undangan->turutMengundangWanita();
        $turutPria = $undangan->turutMengundangPria();
        $adaTurutMengundang = $undangan->fiturAktif('turut_mengundang') && (! empty($turutWanita) || ! empty($turutPria));

        $fotoGaleriSlideshow = collect();
        if (! $tanpaFoto && $undangan->fiturAktif('hitung_mundur')) {
            if (! empty($daftarUrlFotoHitungMundur)) {
                $fotoGaleriSlideshow = collect($daftarUrlFotoHitungMundur)->values();
            } elseif ($modeDemo) {
                $fotoGaleriSlideshow = $undangan->daftarGaleri
                    ->take(4)
                    ->map(static fn ($item) => $item->urlFoto())
                    ->filter()
                    ->values();

                if ($fotoGaleriSlideshow->isEmpty()) {
                    foreach ([$urlFotoPembuka, $urlFotoPenutup] as $fotoAlternatif) {
                        if (! empty($fotoAlternatif)) {
                            $fotoGaleriSlideshow->push($fotoAlternatif);
                        }
                    }
                }
            }
        }

        $isoTarget = null;
        $googleCalUrl = null;
        if ($acaraPertama !== null && $acaraPertama->tanggal_acara !== null) {
            $offset = match ($acaraPertama->zona_waktu) {
                'WITA' => '+08:00',
                'WIT' => '+09:00',
                default => '+07:00',
            };
            $tanggalStr = $acaraPertama->tanggal_acara->format('Y-m-d');
            $waktuMulai = substr((string) ($acaraPertama->waktu_mulai ?: '08:00:00'), 0, 8);
            if (strlen($waktuMulai) === 5) {
                $waktuMulai .= ':00';
            }
            $isoTarget = "{$tanggalStr}T{$waktuMulai}{$offset}";

            $tz = match ($acaraPertama->zona_waktu) {
                'WITA' => 'Asia/Makassar',
                'WIT' => 'Asia/Jayapura',
                default => 'Asia/Jakarta',
            };
            $mulaiUtc = Carbon::parse("{$tanggalStr} {$waktuMulai}", $tz)->utc();
            if ($acaraPertama->waktu_selesai) {
                $selesaiUtc = Carbon::parse("{$tanggalStr} ".$acaraPertama->waktu_selesai, $tz)->utc();
                if ($selesaiUtc->lessThanOrEqualTo($mulaiUtc)) {
                    $selesaiUtc = $selesaiUtc->addDay();
                }
            } else {
                $selesaiUtc = $mulaiUtc->copy()->addHours(2);
            }

            $googleCalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                .'&text='.urlencode("Pernikahan {$undangan->nama_panggilan_pria} & {$undangan->nama_panggilan_wanita} ({$acaraPertama->nama_acara})")
                .'&dates='.$mulaiUtc->format('Ymd\THis\Z').'/'.$selesaiUtc->format('Ymd\THis\Z')
                .'&details='.urlencode("Undangan Pernikahan {$undangan->nama_lengkap_pria} & {$undangan->nama_lengkap_wanita} via SesiTemu.id")
                .'&location='.urlencode($acaraPertama->nama_tempat.', '.$acaraPertama->alamat_lengkap);
        }

        $daftarUcapanAwal = $modeDemo
            ? $undangan->bukuTamu
                ->values()
                ->map(static fn ($ucapan, int $idx) => [
                    'id' => 'awal-'.($ucapan->id ?? ($idx + 1)),
                    'nama_tamu' => (string) $ucapan->nama_tamu,
                    'status_kehadiran' => (string) $ucapan->status_kehadiran,
                    'jumlah_tamu' => (int) ($ucapan->jumlah_tamu ?? 1),
                    'ucapan_doa' => (string) $ucapan->ucapan_doa,
                    'waktu' => $ucapan->created_at
                        ? $ucapan->created_at->locale('id')->diffForHumans()
                        : 'Baru saja',
                ])
                ->all()
            : [];

        return [
            'acaraPertama' => $acaraPertama,
            'tanggalTitik' => $tanggalTitik,
            'tanggalLengkap' => $tanggalLengkap,
            'hashtagPasangan' => $undangan->hashtagPasangan(),
            'tanpaFoto' => $tanpaFoto,
            'urlFotoSampul' => $urlFotoSampul,
            'pakaiFotoSampul' => $pakaiFotoSampul,
            'urlFotoPembuka' => $urlFotoPembuka,
            'urlFotoHitungMundur' => $urlFotoHitungMundur,
            'urlFotoPenutup' => $urlFotoPenutup,
            'urlFotoLatarCustom' => $urlFotoLatarCustom,
            'urlFotoLatar' => $urlFotoLatar,
            'tierAktif' => $tierAktif,
            'ceritaList' => $ceritaList,
            'live' => $live,
            'alamatKado' => $alamatKado,
            'instagramPria' => $instagramPria,
            'instagramWanita' => $instagramWanita,
            'dressCodeCatatan' => $dressCodeCatatan,
            'dressCodeWarna' => $dressCodeWarna,
            'adaDressCode' => $adaDressCode,
            'turutWanita' => $turutWanita,
            'turutPria' => $turutPria,
            'adaTurutMengundang' => $adaTurutMengundang,
            'fotoGaleriSlideshow' => $fotoGaleriSlideshow,
            'daftarUcapanAwal' => $daftarUcapanAwal,
            'isoTarget' => $isoTarget,
            'googleCalUrl' => $googleCalUrl,
            'tampilBarDemo' => false,
            'modeDemo' => $modeDemo,
            'modePratinjau' => $modePratinjau,
            'rsvpHanyaPratinjau' => ! $modeDemo && (
                $modePratinjau
                || ! $undangan->sudahAktifPublik()
                || request()->boolean('embed')
                || request()->has('_preview')
                || request()->routeIs('dashboard.undangan.pratinjau-langsung', 'dashboard.undangan.pratinjau-tema')
            ),
        ];
    }

    /**
     * Menghasilkan kelas grid & rasio aspek bervariasi (editorial bento/mozaik) untuk galeri foto
     * agar tidak seragam kotak semua dan tetap menutup baris rapi untuk jumlah foto 1–10.
     */
    public static function kelasGridGaleri(int $index, int $total, string $gaya = 'bento'): string
    {
        $isLast = ($index === $total - 1);
        $slot = $index % 10;

        $petaGaya = [
            'artdeco' => [
                0 => ['col-span-2 aspect-[16/10] rounded-2xl', null],
                1 => ['aspect-[3/4] rounded-xl', 'col-span-2 aspect-[16/10] rounded-2xl'],
                2 => ['aspect-[3/4] rounded-xl', null],
                3 => ['col-span-2 aspect-[4/3] rounded-2xl', null],
                4 => ['aspect-[4/5] rounded-xl', 'col-span-2 aspect-[16/10] rounded-2xl'],
                5 => ['aspect-[4/5] rounded-xl', null],
                6 => ['col-span-2 aspect-[16/9] rounded-2xl', null],
                7 => ['aspect-square rounded-xl', 'col-span-2 aspect-[16/10] rounded-2xl'],
                8 => ['aspect-square rounded-xl', null],
                9 => ['col-span-2 aspect-[16/10] rounded-2xl', null],
            ],
            'mihrab' => [
                0 => ['col-span-12 aspect-[16/10] rounded-3xl', null],
                1 => ['col-span-7 aspect-[4/5] rounded-t-[4rem] rounded-b-2xl', 'col-span-12 aspect-[16/10] rounded-3xl'],
                2 => ['col-span-5 h-full min-h-[190px] rounded-t-[3.25rem] rounded-b-2xl', null],
                3 => ['col-span-12 aspect-[4/3] rounded-2xl', null],
                4 => ['col-span-5 h-full min-h-[190px] rounded-2xl', 'col-span-12 aspect-[16/10] rounded-3xl'],
                5 => ['col-span-7 aspect-[4/5] rounded-t-[4rem] rounded-b-2xl', null],
                6 => ['col-span-12 aspect-[16/9] rounded-3xl', null],
                7 => ['col-span-6 aspect-square rounded-2xl', 'col-span-12 aspect-[16/10] rounded-3xl'],
                8 => ['col-span-6 aspect-square rounded-t-[3.5rem] rounded-b-2xl', null],
                9 => ['col-span-12 aspect-[16/10] rounded-t-[3.5rem] rounded-b-2xl', null],
            ],
            'keraton' => [
                0 => ['col-span-12 aspect-[16/9] rounded-2xl', null],
                1 => ['col-span-5 h-full min-h-[195px] rounded-2xl', 'col-span-12 aspect-[16/10] rounded-2xl'],
                2 => ['col-span-7 aspect-[4/5] rounded-2xl', null],
                3 => ['col-span-6 aspect-square rounded-2xl', 'col-span-12 aspect-[4/3] rounded-2xl'],
                4 => ['col-span-6 aspect-square rounded-2xl', null],
                5 => ['col-span-12 aspect-[4/3] rounded-2xl', null],
                6 => ['col-span-7 aspect-[4/5] rounded-2xl', 'col-span-12 aspect-[16/10] rounded-2xl'],
                7 => ['col-span-5 h-full min-h-[195px] rounded-2xl', null],
                8 => ['col-span-6 aspect-[3/4] rounded-2xl', 'col-span-12 aspect-[16/10] rounded-2xl'],
                9 => ['col-span-6 aspect-[3/4] rounded-2xl', null],
            ],
            'editorial' => [
                0 => ['col-span-12 aspect-[16/9] rounded-none', null],
                1 => ['col-span-7 aspect-[3/4] rounded-none', 'col-span-12 aspect-[16/10] rounded-none'],
                2 => ['col-span-5 h-full min-h-[200px] rounded-none', null],
                3 => ['col-span-12 aspect-[4/3] rounded-none', null],
                4 => ['col-span-6 aspect-square rounded-none', 'col-span-12 aspect-[16/10] rounded-none'],
                5 => ['col-span-6 aspect-square rounded-none', null],
                6 => ['col-span-12 aspect-[16/10] rounded-none', null],
                7 => ['col-span-5 h-full min-h-[200px] rounded-none', 'col-span-12 aspect-[16/10] rounded-none'],
                8 => ['col-span-7 aspect-[4/5] rounded-none', null],
                9 => ['col-span-12 aspect-[16/10] rounded-none', null],
            ],
            'priangan' => [
                0 => ['col-span-12 aspect-[16/10] rounded-t-[3.5rem] rounded-b-2xl', null],
                1 => ['col-span-7 aspect-[4/5] rounded-2xl', 'col-span-12 aspect-[16/10] rounded-2xl'],
                2 => ['col-span-5 h-full min-h-[190px] rounded-t-[3rem] rounded-b-2xl', null],
                3 => ['col-span-12 aspect-[4/3] rounded-2xl', null],
                4 => ['col-span-5 h-full min-h-[190px] rounded-2xl', 'col-span-12 aspect-[16/10] rounded-2xl'],
                5 => ['col-span-7 aspect-[4/5] rounded-t-[3.5rem] rounded-b-2xl', null],
                6 => ['col-span-12 aspect-[16/9] rounded-2xl', null],
                7 => ['col-span-6 aspect-square rounded-2xl', 'col-span-12 aspect-[16/10] rounded-2xl'],
                8 => ['col-span-6 aspect-square rounded-2xl', null],
                9 => ['col-span-12 aspect-[16/10] rounded-t-[3.5rem] rounded-b-2xl', null],
            ],
            'bento' => [
                0 => ['col-span-12 aspect-[16/10]', null],
                1 => ['col-span-7 aspect-[4/5]', 'col-span-12 aspect-[16/10]'],
                2 => ['col-span-5 h-full min-h-[190px]', null],
                3 => ['col-span-12 aspect-[4/3]', null],
                4 => ['col-span-5 h-full min-h-[190px]', 'col-span-12 aspect-[16/10]'],
                5 => ['col-span-7 aspect-[4/5]', null],
                6 => ['col-span-12 aspect-[16/9]', null],
                7 => ['col-span-6 aspect-square', 'col-span-12 aspect-[16/10]'],
                8 => ['col-span-6 aspect-square', null],
                9 => ['col-span-12 aspect-[16/10]', null],
            ],
        ];

        $pola = $petaGaya[$gaya] ?? $petaGaya['bento'];
        [$normal, $jikaTerakhir] = $pola[$slot];

        return ($isLast && $jikaTerakhir !== null) ? $jikaTerakhir : $normal;
    }
}
