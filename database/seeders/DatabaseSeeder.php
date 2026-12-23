<?php

namespace Database\Seeders;

use App\Models\AcaraUndangan;
use App\Models\AmplopDigital;
use App\Models\BukuTamu;
use App\Models\GaleriUndangan;
use App\Models\MusikLatar;
use App\Models\Pengguna;
use App\Models\Tema;
use App\Models\Undangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $daftarTema = [
                [
                    'nama_tema' => 'Classic Floral',
                    'slug' => 'classic-floral',
                    'kategori' => 'floral',
                    'harga' => 59000,
                    'lokasi_view' => 'tema.classic-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-classic-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Editorial Monokrom',
                    'slug' => 'editorial-monokrom',
                    'kategori' => 'minimalist',
                    'harga' => 79000,
                    'lokasi_view' => 'tema.editorial-monokrom.index',
                    'gambar_pratinjau' => 'aset-demo/tema-editorial-monokrom.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Korean Minimalist',
                    'slug' => 'korean-minimalist',
                    'kategori' => 'minimalist',
                    'harga' => 99000,
                    'lokasi_view' => 'tema.korean-minimalist.index',
                    'gambar_pratinjau' => 'aset-demo/tema-korean-minimalist.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Noir Elegance',
                    'slug' => 'noir-elegance',
                    'kategori' => 'elegan',
                    'harga' => 119000,
                    'lokasi_view' => 'tema.luxury-noir.index',
                    'gambar_pratinjau' => 'aset-demo/tema-luxury-noir.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Ivory Elegance',
                    'slug' => 'ivory-elegance',
                    'kategori' => 'elegan',
                    'harga' => 99000,
                    'lokasi_view' => 'tema.royal-ivory.index',
                    'gambar_pratinjau' => 'aset-demo/tema-royal-ivory.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Burgundy Elegance',
                    'slug' => 'burgundy-elegance',
                    'kategori' => 'elegan',
                    'harga' => 109000,
                    'lokasi_view' => 'tema.burgundy-elegance.index',
                    'gambar_pratinjau' => 'aset-demo/tema-burgundy-elegance.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Midnight Elegance',
                    'slug' => 'midnight-elegance',
                    'kategori' => 'elegan',
                    'harga' => 109000,
                    'lokasi_view' => 'tema.midnight-elegance.index',
                    'gambar_pratinjau' => 'aset-demo/tema-midnight-elegance.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Emerald Elegance',
                    'slug' => 'emerald-elegance',
                    'kategori' => 'elegan',
                    'harga' => 109000,
                    'lokasi_view' => 'tema.emerald-elegance.index',
                    'gambar_pratinjau' => 'aset-demo/tema-emerald-elegance.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Pearl Elegance',
                    'slug' => 'pearl-elegance',
                    'kategori' => 'elegan',
                    'harga' => 109000,
                    'lokasi_view' => 'tema.pearl-elegance.index',
                    'gambar_pratinjau' => 'aset-demo/tema-pearl-elegance.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Enchanted Floral',
                    'slug' => 'enchanted-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.enchanted-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-enchanted-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Rose Floral',
                    'slug' => 'rose-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.rose-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-rose-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Azure Floral',
                    'slug' => 'azure-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.azure-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-azure-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Sapphire Floral',
                    'slug' => 'sapphire-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.sapphire-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-sapphire-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Vintage Floral',
                    'slug' => 'vintage-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.vintage-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-vintage-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Golden Floral',
                    'slug' => 'golden-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.golden-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-golden-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Ruby Floral',
                    'slug' => 'ruby-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.ruby-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-ruby-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Blossom Floral',
                    'slug' => 'blossom-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.blossom-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-blossom-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Lavender Floral',
                    'slug' => 'lavender-floral',
                    'kategori' => 'floral',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.lavender-floral.index',
                    'gambar_pratinjau' => 'aset-demo/tema-lavender-floral.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Jawa Kedaton',
                    'slug' => 'jawa-kedaton',
                    'kategori' => 'adat',
                    'harga' => 89000,
                    'lokasi_view' => 'tema.adat-jawa.index',
                    'gambar_pratinjau' => 'aset-demo/tema-adat-jawa.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Jawa Pandawa',
                    'slug' => 'jawa-emerald',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.jawa-emerald.index',
                    'gambar_pratinjau' => 'aset-demo/tema-jawa-emerald.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Jawa Kusuma',
                    'slug' => 'jawa-maroon',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.jawa-maroon.index',
                    'gambar_pratinjau' => 'aset-demo/tema-jawa-maroon.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Jawa Pusaka',
                    'slug' => 'jawa-pusaka',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.jawa-pusaka.index',
                    'gambar_pratinjau' => 'aset-demo/tema-jawa-pusaka.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Jawa Nila',
                    'slug' => 'jawa-nila',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.jawa-nila.index',
                    'gambar_pratinjau' => 'aset-demo/tema-jawa-nila.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Jawa Tentrem',
                    'slug' => 'jawa-tentrem',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.jawa-tentrem.index',
                    'gambar_pratinjau' => 'aset-demo/tema-jawa-tentrem.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Betawi Kembang',
                    'slug' => 'adat-betawi',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.adat-betawi.index',
                    'gambar_pratinjau' => 'aset-demo/tema-adat-betawi.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Sunda Kancana',
                    'slug' => 'sunda-kancana',
                    'kategori' => 'adat',
                    'harga' => 89000,
                    'lokasi_view' => 'tema.sunda-heritage.index',
                    'gambar_pratinjau' => 'aset-demo/tema-sunda-heritage.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Bali Dewata',
                    'slug' => 'bali-dewata',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.bali-dewata.index',
                    'gambar_pratinjau' => 'aset-demo/tema-bali-dewata.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Palembang Ampera',
                    'slug' => 'palembang-ampera',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.palembang-ampera.index',
                    'gambar_pratinjau' => 'aset-demo/tema-palembang-ampera.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Dayak Borneo',
                    'slug' => 'dayak-borneo',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.dayak-borneo.index',
                    'gambar_pratinjau' => 'aset-demo/tema-dayak-borneo.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Melayu Serumpun',
                    'slug' => 'melayu-serumpun',
                    'kategori' => 'adat',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.melayu-serumpun.index',
                    'gambar_pratinjau' => 'aset-demo/tema-melayu-serumpun.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Emerald Islamic',
                    'slug' => 'islami-syari',
                    'kategori' => 'islami',
                    'harga' => 59000,
                    'lokasi_view' => 'tema.islami-syari.index',
                    'gambar_pratinjau' => 'aset-demo/tema-islami-syari.webp',
                    'aktif' => true,
                ],
                [
                    'nama_tema' => 'Sapphire Islamic',
                    'slug' => 'islamic-heavenly',
                    'kategori' => 'islami',
                    'harga' => 129000,
                    'lokasi_view' => 'tema.islamic-heavenly.index',
                    'gambar_pratinjau' => 'aset-demo/tema-islamic-heavenly.webp',
                    'aktif' => true,
                ],
            ];

            $temaUtama = null;

            foreach (['adat-jawa' => 'jawa-kedaton', 'sunda-heritage' => 'sunda-kancana'] as $slugLama => $slugBaru) {
                $lama = Tema::where('slug', $slugLama)->first();
                if ($lama && ! Tema::where('slug', $slugBaru)->exists()) {
                    $lama->update(['slug' => $slugBaru]);
                }
            }

            foreach ($daftarTema as $dataTema) {
                $tema = Tema::updateOrCreate(
                    ['slug' => $dataTema['slug']],
                    $dataTema
                );

                if ($tema->slug === 'classic-floral') {
                    $temaUtama = $tema;
                }
            }

            foreach (Tema::katalogMusikBawaan() as $musikItem) {
                MusikLatar::updateOrCreate(
                    ['path_file' => $musikItem['path_file']],
                    [
                        'judul' => $musikItem['judul'],
                        'artis' => $musikItem['artis'],
                        'kategori' => $musikItem['kategori'],
                        'aktif' => true,
                        'urutan' => $musikItem['urutan'],
                    ]
                );
            }

            // Akun demo dan data contoh tidak di-overwrite di lingkungan production
            if (app()->isProduction()) {
                return;
            }

            Pengguna::firstOrCreate(
                ['email' => 'admin@sesitemu.id'],
                [
                    'nama' => 'Admin SesiTemu',
                    'nomor_wa' => '6281234567890',
                    'kata_sandi' => 'password',
                    'peran' => 'admin',
                ]
            );

            $client = Pengguna::firstOrCreate(
                ['email' => 'client@sesitemu.id'],
                [
                    'nama' => 'Dimas & Rani',
                    'nomor_wa' => '6281298765432',
                    'kata_sandi' => 'password',
                    'peran' => 'client',
                ]
            );

            if ($temaUtama === null) {
                return;
            }

            $pengaturanDemo = array_replace_recursive(Undangan::pengaturanBawaan(), [
                'cerita_cinta' => [
                    [
                        'judul' => 'Pertama Bertemu',
                        'tanggal' => '2023',
                        'cerita' => 'Kami dipertemukan dalam sebuah proyek kolaborasi di Jakarta Selatan dan mulai berbagi cerita tentang masa depan.',
                    ],
                    [
                        'judul' => 'Lamaran',
                        'tanggal' => '2026',
                        'cerita' => 'Dengan restu kedua orang tua, kami mengikat janji untuk melangkah menuju pernikahan yang penuh berkah.',
                    ],
                ],
                'live_streaming' => [
                    'aktif' => true,
                    'platform' => 'YouTube Live',
                    'link' => 'https://youtube.com',
                ],
                'alamat_kado_fisik' => 'Jl. Kemang Raya No. 45, Jakarta Selatan 12730 (Penerima: Dimas / Rani)',
                'fitur_aktif' => [
                    'live_streaming' => true,
                ],
            ]);

            $undanganContoh = Undangan::firstOrCreate(
                ['slug' => 'dimas-rani'],
                [
                    'pengguna_id' => $client->id,
                    'tema_id' => $temaUtama->id,
                    'nama_panggilan_pria' => 'Dimas',
                    'nama_lengkap_pria' => 'Dimas Pratama Putra, S.Kom.',
                    'nama_ayah_pria' => 'Bpk. Hendra Wijaya',
                    'nama_ibu_pria' => 'Ibu Ratna Sari',
                    'foto_pria' => 'aset-demo/mempelai-pria.webp',
                    'nama_panggilan_wanita' => 'Rani',
                    'nama_lengkap_wanita' => 'Rani Kusuma Wardhani, S.E.',
                    'nama_ayah_wanita' => 'Bpk. Bambang Sutrisno',
                    'nama_ibu_wanita' => 'Ibu Sri Wahyuni',
                    'foto_wanita' => 'aset-demo/mempelai-wanita.webp',
                    'kutipan_ayat' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang. (QS. Ar-Rum: 21)',
                    'musik_latar' => 'musik/penjaga-hati.mp3',
                    'pengaturan' => $pengaturanDemo,
                    'status_publikasi' => true,
                    'berlaku_sampai' => now()->addMonths(3),
                ]
            );

            if ($undanganContoh->daftarAcara()->doesntExist()) {
                AcaraUndangan::create([
                    'undangan_id' => $undanganContoh->id,
                    'nama_acara' => 'Akad Nikah',
                    'tanggal_acara' => now()->addDays(30)->toDateString(),
                    'waktu_mulai' => '08:00:00',
                    'waktu_selesai' => '10:00:00',
                    'zona_waktu' => 'WIB',
                    'nama_tempat' => 'Masjid Agung Al-Azhar',
                    'alamat_lengkap' => 'Jl. Sisingamangaraja, Kebayoran Baru, Jakarta Selatan',
                    'link_maps' => 'https://maps.google.com/?q=Masjid+Agung+Al-Azhar+Jakarta',
                ]);

                AcaraUndangan::create([
                    'undangan_id' => $undanganContoh->id,
                    'nama_acara' => 'Resepsi Pernikahan',
                    'tanggal_acara' => now()->addDays(30)->toDateString(),
                    'waktu_mulai' => '11:00:00',
                    'waktu_selesai' => '14:00:00',
                    'zona_waktu' => 'WIB',
                    'nama_tempat' => 'Aula Buya Hamka Al-Azhar',
                    'alamat_lengkap' => 'Jl. Sisingamangaraja, Kebayoran Baru, Jakarta Selatan',
                    'link_maps' => 'https://maps.google.com/?q=Aula+Buya+Hamka+Al-Azhar+Jakarta',
                ]);
            }

            if ($undanganContoh->daftarGaleri()->doesntExist()) {
                $galeriContoh = [
                    ['lokasi_foto' => 'aset-demo/galeri-1.webp', 'keterangan' => 'Sesi Prewedding Outdoor', 'urutan' => 1],
                    ['lokasi_foto' => 'aset-demo/galeri-2.webp', 'keterangan' => 'Momen Pertunangan', 'urutan' => 2],
                    ['lokasi_foto' => 'aset-demo/galeri-3.webp', 'keterangan' => 'Menuju Hari Pertemuan', 'urutan' => 3],
                ];

                foreach ($galeriContoh as $itemGaleri) {
                    GaleriUndangan::create([
                        'undangan_id' => $undanganContoh->id,
                        ...$itemGaleri,
                    ]);
                }
            }

            if ($undanganContoh->daftarAmplop()->doesntExist()) {
                AmplopDigital::create([
                    'undangan_id' => $undanganContoh->id,
                    'nama_bank' => 'BCA',
                    'nomor_rekening' => '1234567890',
                    'atas_nama' => 'Dimas Pratama Putra',
                ]);

                AmplopDigital::create([
                    'undangan_id' => $undanganContoh->id,
                    'nama_bank' => 'Mandiri',
                    'nomor_rekening' => '9876543210123',
                    'atas_nama' => 'Rani Kusuma Wardhani',
                ]);
            }

            if ($undanganContoh->bukuTamu()->doesntExist()) {
                BukuTamu::create([
                    'undangan_id' => $undanganContoh->id,
                    'nama_tamu' => 'Budi Santoso',
                    'status_kehadiran' => 'hadir',
                    'jumlah_tamu' => 2,
                    'ucapan_doa' => 'Selamat menempuh hidup baru Dimas & Rani! Semoga menjadi keluarga sakinah, mawaddah, warahmah.',
                ]);

                BukuTamu::create([
                    'undangan_id' => $undanganContoh->id,
                    'nama_tamu' => 'Siti Aminah',
                    'status_kehadiran' => 'hadir',
                    'jumlah_tamu' => 1,
                    'ucapan_doa' => 'Barakallahu lakuma wa baraka alaikuma. InsyaAllah hadir tepat waktu!',
                ]);
            }
        });
    }
}
