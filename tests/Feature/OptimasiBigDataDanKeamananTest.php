<?php

namespace Tests\Feature;

use App\Models\AcaraUndangan;
use App\Models\BukuTamu;
use App\Models\GaleriUndangan;
use App\Models\KategoriTamu;
use App\Models\LogAktivitasAdmin;
use App\Models\MusikLatar;
use App\Models\Pengguna;
use App\Models\Promo;
use App\Models\TamuUndangan;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Support\PembuatPdfInvoice;
use App\Support\PengaturanSesiTemu;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class OptimasiBigDataDanKeamananTest extends TestCase
{
    use RefreshDatabase;

    private function buatTema(string $slug = 'classic-floral', string $lokasiView = 'tema.classic-floral.index'): Tema
    {
        return Tema::firstOrCreate(
            ['slug' => $slug],
            [
                'nama_tema' => ucwords(str_replace('-', ' ', $slug)),
                'kategori' => 'modern',
                'tier' => 'basic',
                'harga' => 60000,
                'lokasi_view' => $lokasiView,
                'aktif' => true,
            ]
        );
    }

    private function buatUndanganAktif(Pengguna $pemilik, Tema $tema, string $slug): Undangan
    {
        return Undangan::create([
            'pengguna_id' => $pemilik->id,
            'tema_id' => $tema->id,
            'slug' => $slug,
            'nama_panggilan_pria' => 'Dimas',
            'nama_lengkap_pria' => 'Dimas Pratama',
            'nama_panggilan_wanita' => 'Rani',
            'nama_lengkap_wanita' => 'Rani Kusuma',
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(3),
        ]);
    }

    public function test_undangan_publik_membatasi_buku_tamu_dan_paginasi_ajax_berjalan_lancar(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = $this->buatUndanganAktif($client, $tema, 'paginasi-ucapan-uji');

        $sekarang = now();
        $barisUcapan = [];
        for ($i = 1; $i <= 40; $i++) {
            $barisUcapan[] = [
                'undangan_id' => $undangan->id,
                'nama_tamu' => sprintf('Tamu Ke-%02d', $i),
                'status_kehadiran' => $i % 3 === 0 ? 'ragu' : 'hadir',
                'jumlah_tamu' => 2,
                'ucapan_doa' => "Doa terbaik nomor {$i} untuk kedua mempelai.",
                'created_at' => $sekarang->copy()->subMinutes(41 - $i),
                'updated_at' => $sekarang->copy()->subMinutes(41 - $i),
            ];
        }
        BukuTamu::insert($barisUcapan);

        $halamanPublik = $this->get('/paginasi-ucapan-uji');
        $halamanPublik->assertOk()
            ->assertSee('Tamu Ke-40')
            ->assertDontSee('Tamu Ke-01')
            ->assertSee('Muat Lebih Banyak')
            ->assertSee('/paginasi-ucapan-uji/buku-tamu', false);

        $hal1 = $this->getJson('/paginasi-ucapan-uji/buku-tamu?page=1');
        $hal1->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('page', 1)
            ->assertJsonPath('has_more', true)
            ->assertJsonPath('total', 40)
            ->assertJsonCount(25, 'items');

        $hal2 = $this->getJson('/paginasi-ucapan-uji/buku-tamu?page=2');
        $hal2->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('page', 2)
            ->assertJsonPath('has_more', false)
            ->assertJsonPath('total', 40)
            ->assertJsonCount(15, 'items');
    }

    public function test_dashboard_client_bebas_n_plus_1_untuk_banyak_undangan_dan_tamu(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();

        for ($i = 1; $i <= 12; $i++) {
            $undangan = $this->buatUndanganAktif($client, $tema, "undangan-skala-{$i}");

            TamuUndangan::insert([
                [
                    'undangan_id' => $undangan->id,
                    'kode_tamu' => sprintf('T%07d', $i * 2 - 1),
                    'nama_tamu' => "Tamu A {$i}",
                    'dibuka_pada' => now(),
                    'jumlah_dibuka' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'undangan_id' => $undangan->id,
                    'kode_tamu' => sprintf('T%07d', $i * 2),
                    'nama_tamu' => "Tamu B {$i}",
                    'dibuka_pada' => null,
                    'jumlah_dibuka' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);

            BukuTamu::create([
                'undangan_id' => $undangan->id,
                'nama_tamu' => "Ucapan {$i}",
                'status_kehadiran' => 'hadir',
                'jumlah_tamu' => 2,
                'ucapan_doa' => 'Selamat menempuh hidup baru!',
            ]);
        }

        // Hangatkan cache pengaturan sebelum menghitung query dashboard
        PengaturanSesiTemu::semua();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($client)->get('/dashboard')->assertOk();

        $jumlahQuery = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Dengan withCount() dan paginasi, 12 undangan tidak memicu N+1 (2N+1 sebelumnya > 30 query)
        $this->assertLessThan(
            18,
            $jumlahQuery,
            "Dashboard undangan mengeksekusi {$jumlahQuery} query (terindikasi N+1)."
        );
    }

    public function test_halaman_tamu_aktif_mode_server_paginasi_dan_endpoint_json_filter_sort_pencarian(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = $this->buatUndanganAktif($client, $tema, 'tamu-skala-besar');

        $kategoriVip = KategoriTamu::create([
            'undangan_id' => $undangan->id,
            'nama' => 'VIP',
            'warna' => 'amber',
        ]);
        $kategoriKantor = KategoriTamu::create([
            'undangan_id' => $undangan->id,
            'nama' => 'Kantor',
            'warna' => 'sky',
        ]);

        $sekarang = now();
        $barisTamu = [];
        for ($i = 1; $i <= 270; $i++) {
            $barisTamu[] = [
                'undangan_id' => $undangan->id,
                'kode_tamu' => sprintf('BIG%05d', $i),
                'nama_tamu' => sprintf('Tamu Besar %03d', $i),
                'nomor_wa' => $i <= 200 ? sprintf('628120000%04d', $i) : null,
                'kategori_tamu_id' => $i <= 100 ? $kategoriVip->id : ($i <= 200 ? $kategoriKantor->id : null),
                'dikirim_pada' => $i <= 120 ? $sekarang : null,
                'dibuka_pada' => $i <= 80 ? $sekarang : null,
                'terakhir_dibuka_pada' => $i <= 80 ? $sekarang : null,
                'jumlah_dibuka' => $i <= 80 ? ($i % 5) + 1 : 0,
                'created_at' => $sekarang->copy()->subSeconds(300 - $i),
                'updated_at' => $sekarang->copy()->subSeconds(300 - $i),
            ];
        }
        foreach (array_chunk($barisTamu, 100) as $chunk) {
            TamuUndangan::insert($chunk);
        }

        // Halaman utama tamu masuk modeServerPaginasi: true (>250 tamu) dan hanya merender 50 data awal
        $halaman = $this->actingAs($client)->get("/dashboard/undangan/{$undangan->id}/tamu");
        $halaman->assertOk()
            ->assertSee('"modeServerPaginasi":true', false)
            ->assertSee('Tamu Besar 270')
            ->assertDontSee('Tamu Besar 001');

        // Endpoint JSON mendukung paginasi, filter, kategori, pencarian, dan sorting (termasuk alias frontend nama_az)
        $json = $this->actingAs($client)->getJson(
            "/dashboard/undangan/{$undangan->id}/tamu/data?page=2&per_page=25&kategori={$kategoriVip->id}&filter=sudah_dibuka&urutan=nama_az"
        );

        $json->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('meta.page', 2)
            ->assertJsonPath('meta.per_page', 25)
            ->assertJsonPath('meta.total', 80)
            ->assertJsonCount(25, 'items')
            ->assertJsonPath('items.0.nama_tamu', 'Tamu Besar 026')
            ->assertJsonPath('items.0.kode_tamu', 'BIG00026')
            ->assertJsonPath('items.0.sudah_dikirim', true)
            ->assertJsonPath('items.0.sudah_dibuka', true)
            ->assertJsonPath('stat.total', 270)
            ->assertJsonPath('stat.sudahDikirim', 120)
            ->assertJsonPath('stat.sudahDibuka', 80)
            ->assertJsonPath("hitungPerKategori.{$kategoriVip->id}", 100)
            ->assertJsonPath("hitungPerKategori.{$kategoriKantor->id}", 100)
            ->assertJsonPath('hitungPerKategori.tanpa', 70);

        // Pencarian via ?q= mendukung nama, nomor WA format 08..., dan nama kategori
        $this->actingAs($client)
            ->getJson("/dashboard/undangan/{$undangan->id}/tamu/data?q=Besar+155")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('items.0.nama_tamu', 'Tamu Besar 155');

        $this->actingAs($client)
            ->getJson("/dashboard/undangan/{$undangan->id}/tamu/data?q=081200000155")
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('items.0.nama_tamu', 'Tamu Besar 155');

        $this->actingAs($client)
            ->getJson("/dashboard/undangan/{$undangan->id}/tamu/data?q=Kantor")
            ->assertOk()
            ->assertJsonPath('meta.total', 100);

        // Memanggil endpoint /tamu/data pada undangan draft TANPA header Accept: application/json wajib 403 JSON (bukan 500 TypeError)
        $draft = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'draft-tamu-data-non-json',
            'nama_panggilan_pria' => 'Budi',
            'nama_lengkap_pria' => 'Budi Santoso',
            'nama_panggilan_wanita' => 'Siti',
            'nama_lengkap_wanita' => 'Siti Aminah',
            'status_publikasi' => false,
        ]);
        $this->actingAs($client)
            ->get("/dashboard/undangan/{$draft->id}/tamu/data")
            ->assertStatus(403)
            ->assertJsonPath('ok', false);
    }

    public function test_impor_csv_massal_terbatas_query_dan_ekspor_streaming_menetralkan_formula_csv(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = $this->buatUndanganAktif($client, $tema, 'impor-ekspor-skala');

        $barisCsv = ['Nama Tamu,Nomor WhatsApp,Kategori'];
        $barisCsv[] = '"=CMD(\'calc\')",081200010001,Keluarga';
        $barisCsv[] = '" =1+1",081200010002,VIP';
        $barisCsv[] = "\"\t+2+2\",081200010003,VIP";
        for ($i = 4; $i <= 150; $i++) {
            $barisCsv[] = sprintf('Tamu Impor %03d,08120001%04d,Kantor', $i, $i);
        }

        $fileCsv = UploadedFile::fake()->createWithContent('tamu-150.csv', implode("\r\n", $barisCsv));

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/tamu", [
                'mode' => 'csv',
                'file_csv' => $fileCsv,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $jumlahQueryImpor = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame(150, TamuUndangan::where('undangan_id', $undangan->id)->count());
        $this->assertLessThan(
            25,
            $jumlahQueryImpor,
            "Impor 150 baris CSV memakan {$jumlahQueryImpor} query (seharusnya batch bulk insert)."
        );

        // Re-impor nomor WA yang sama memperbarui nama tanpa menduplikasi tamu / kode_tamu
        $tamuPertama = TamuUndangan::where('undangan_id', $undangan->id)
            ->where('nomor_wa', '6281200010004')
            ->firstOrFail();
        $kodeAsli = $tamuPertama->kode_tamu;

        $fileUpdate = UploadedFile::fake()->createWithContent(
            'tamu-update.csv',
            "Nama Tamu,Nomor WhatsApp,Kategori\r\nTamu Impor 004 Revisi,081200010004,VIP"
        );
        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/tamu", [
                'mode' => 'csv',
                'file_csv' => $fileUpdate,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertSame(150, TamuUndangan::where('undangan_id', $undangan->id)->count());
        $tamuPertama->refresh();
        $this->assertSame('Tamu Impor 004 Revisi', $tamuPertama->nama_tamu);
        $this->assertSame($kodeAsli, $tamuPertama->kode_tamu);

        // Ekspor CSV streaming menetralkan formula berbahaya termasuk yang diawali spasi/tab
        $resCsv = $this->actingAs($client)
            ->get(route('dashboard.tamu.ekspor', [$undangan, 'format' => 'csv']))
            ->assertOk();
        $kontenCsv = $resCsv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $kontenCsv);
        $this->assertStringContainsString("'=CMD('calc')", $kontenCsv);
        $this->assertStringContainsString("'=1+1", $kontenCsv);
        $this->assertStringContainsString("'+2+2", $kontenCsv);
        $this->assertStringContainsString('Tamu Impor 150', $kontenCsv);

        // Ekspor XLSX streaming menghasilkan arsip OOXML valid berisi seluruh tamu
        $resXlsx = $this->actingAs($client)
            ->get(route('dashboard.tamu.ekspor', [$undangan, 'format' => 'xlsx']))
            ->assertOk();
        $tmpXlsx = tempnam(sys_get_temp_dir(), 'st_big_xlsx_');
        file_put_contents($tmpXlsx, $resXlsx->streamedContent());
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($tmpXlsx) === true);
        $sheetXml = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        @unlink($tmpXlsx);

        $this->assertStringContainsString('Tamu Impor 150', $sheetXml);
        $this->assertStringContainsString('Tamu Impor 004 Revisi', $sheetXml);
    }

    public function test_semua_halaman_indeks_admin_terpaginasi_dan_pencarian_server_berjalan(): void
    {
        $admin = Pengguna::factory()->admin()->create(['nama' => 'Super Admin Utama']);
        $tema = $this->buatTema();

        $daftarClient = Pengguna::factory()->count(55)->create(['peran' => 'client']);
        $clientKhusus = Pengguna::factory()->create([
            'peran' => 'client',
            'nama' => 'Klien Unik Pencarian',
            'email' => 'unik-cari@contoh.test',
        ]);

        $undanganKhusus = $this->buatUndanganAktif($clientKhusus, $tema, 'slug-khusus-pencarian');

        for ($i = 1; $i <= 55; $i++) {
            $u = $this->buatUndanganAktif($daftarClient[$i - 1], $tema, "undangan-admin-{$i}");

            Transaksi::create([
                'kode_invoice' => sprintf('INV-SCALE-%04d', $i),
                'undangan_id' => $u->id,
                'pengguna_id' => $daftarClient[$i - 1]->id,
                'tema_id' => $tema->id,
                'paket' => 'mandiri',
                'harga_tema' => 60000,
                'biaya_jasa' => 0,
                'potongan_promo' => 0,
                'total_bayar' => 60000,
                'status' => 'lunas',
                'dibayar_pada' => now()->subDays($i % 30),
            ]);

            BukuTamu::create([
                'undangan_id' => $u->id,
                'nama_tamu' => sprintf('Pengirim Ucapan %03d', $i),
                'status_kehadiran' => 'hadir',
                'jumlah_tamu' => 1,
                'ucapan_doa' => "Ucapan admin test nomor {$i}.",
            ]);

            Promo::create([
                'kode' => sprintf('PROMO%03d', $i),
                'nama_promo' => "Promo Skala {$i}",
                'tipe_diskon' => 'nominal',
                'nilai_diskon' => 5000,
                'aktif' => true,
            ]);

            LogAktivitasAdmin::create([
                'admin_id' => $admin->id,
                'aksi' => 'ubah',
                'entitas' => 'undangan',
                'entitas_id' => $u->id,
                'ringkasan' => sprintf('Aktivitas skala %03d', $i),
            ]);
        }

        // Dashboard admin menggunakan agregat SQL 6 bulan dan merender OK
        $this->actingAs($admin)->get('/admin')->assertOk();

        // Semua 6 halaman indeks admin terpaginasi nyata (halaman 1 & 2) dan pencarian ?q= mengembalikan hasil nyata
        $this->actingAs($admin)
            ->get('/admin/undangan?q=slug-khusus-pencarian')
            ->assertOk()
            ->assertSee('data-server-paginated="false"', false)
            ->assertViewHas('daftarUndangan', static fn ($p): bool => $p->total() === 1)
            ->assertSee('slug-khusus-pencarian')
            ->assertDontSee('undangan-admin-1');
        $this->actingAs($admin)
            ->get('/admin/undangan?page=2')
            ->assertOk()
            ->assertSee('data-server-paginated="true"', false)
            ->assertViewHas('daftarUndangan', static fn ($p): bool => $p->currentPage() === 2 && $p->count() === 6);

        $this->actingAs($admin)
            ->get('/admin/transaksi?q=INV-SCALE-0055')
            ->assertOk()
            ->assertSee('data-server-paginated="false"', false)
            ->assertViewHas('daftarTransaksi', static fn ($p): bool => $p->total() === 1)
            ->assertSee('INV-SCALE-0055')
            ->assertDontSee('INV-SCALE-0001');
        $this->actingAs($admin)
            ->get('/admin/transaksi?page=2')
            ->assertOk()
            ->assertSee('data-server-paginated="true"', false)
            ->assertViewHas('daftarTransaksi', static fn ($p): bool => $p->currentPage() === 2 && $p->count() === 5);

        $this->actingAs($admin)
            ->get('/admin/buku-tamu?q=Pengirim+Ucapan+055')
            ->assertOk()
            ->assertSee('data-server-paginated="false"', false)
            ->assertViewHas('daftarUcapan', static fn ($p): bool => $p->total() === 1)
            ->assertSee('Pengirim Ucapan 055')
            ->assertDontSee('Pengirim Ucapan 001');
        $this->actingAs($admin)
            ->get('/admin/buku-tamu?page=2')
            ->assertOk()
            ->assertSee('data-server-paginated="true"', false)
            ->assertViewHas('daftarUcapan', static fn ($p): bool => $p->currentPage() === 2 && $p->count() === 5);

        $this->actingAs($admin)
            ->get('/admin/pengguna?q=unik-cari%40contoh.test')
            ->assertOk()
            ->assertSee('data-server-paginated="false"', false)
            ->assertViewHas('daftarPengguna', static fn ($p): bool => $p->total() === 1)
            ->assertSee('Klien Unik Pencarian');
        $this->actingAs($admin)
            ->get('/admin/pengguna?page=2')
            ->assertOk()
            ->assertSee('data-server-paginated="true"', false)
            ->assertViewHas('daftarPengguna', static fn ($p): bool => $p->currentPage() === 2 && $p->count() >= 5);

        $this->actingAs($admin)
            ->get('/admin/aktivitas?q=Aktivitas+skala+055')
            ->assertOk()
            ->assertSee('data-server-paginated="false"', false)
            ->assertViewHas('daftarLog', static fn ($p): bool => $p->total() === 1)
            ->assertSee('Aktivitas skala 055')
            ->assertDontSee('Aktivitas skala 001');
        $this->actingAs($admin)
            ->get('/admin/aktivitas?page=2')
            ->assertOk()
            ->assertSee('data-server-paginated="true"', false)
            ->assertViewHas('daftarLog', static fn ($p): bool => $p->currentPage() === 2 && $p->count() === 5);

        $this->actingAs($admin)
            ->get('/admin/promo?q=PROMO055')
            ->assertOk()
            ->assertSee('data-server-paginated="false"', false)
            ->assertViewHas('daftarPromo', static fn ($p): bool => $p->total() === 1)
            ->assertSee('PROMO055')
            ->assertDontSee('PROMO001');
        $this->actingAs($admin)
            ->get('/admin/promo?page=2')
            ->assertOk()
            ->assertSee('data-server-paginated="true"', false)
            ->assertViewHas('daftarPromo', static fn ($p): bool => $p->currentPage() === 2 && $p->count() === 5);
    }

    public function test_command_bersihkan_kedaluwarsa_membersihkan_semua_media_json_dan_musik_kustom_idempoten(): void
    {
        Storage::fake('public');

        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'kedaluwarsa-lengkap',
            'nama_panggilan_pria' => 'Arif',
            'nama_lengkap_pria' => 'Arif Budiman',
            'nama_panggilan_wanita' => 'Nia',
            'nama_lengkap_wanita' => 'Nia Ramadhani',
            'status_publikasi' => true,
            'berlaku_sampai' => now()->subDays(5),
        ]);

        $id = $undangan->id;
        Storage::disk('public')->put("undangan/{$id}/pria.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/wanita.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/sampul.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/pembuka.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/penutup.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/countdown.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/cerita.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/galeri.webp", 'img');
        Storage::disk('public')->put("undangan/{$id}/musik/lagu-kustom.mp3", 'ID3');

        $undangan->update([
            'foto_pria' => "undangan/{$id}/pria.webp",
            'foto_wanita' => "undangan/{$id}/wanita.webp",
            'musik_latar' => "storage/undangan/{$id}/musik/lagu-kustom.mp3",
            'pengaturan' => [
                'foto_sampul' => "undangan/{$id}/sampul.webp",
                'foto_pembuka' => "undangan/{$id}/pembuka.webp",
                'foto_penutup' => "undangan/{$id}/penutup.webp",
                'foto_hitung_mundur' => ["undangan/{$id}/countdown.webp"],
                'cerita_cinta' => [
                    ['tahun' => '2024', 'judul' => 'Bertemu', 'kisah' => 'Kisah', 'foto' => "undangan/{$id}/cerita.webp"],
                ],
                'musik_kustom' => [
                    'path' => "storage/undangan/{$id}/musik/lagu-kustom.mp3",
                    'nama' => 'Lagu Kustom',
                ],
            ],
        ]);

        GaleriUndangan::create([
            'undangan_id' => $id,
            'lokasi_foto' => "undangan/{$id}/galeri.webp",
            'keterangan' => 'Foto 1',
            'urutan' => 1,
        ]);

        $this->assertSame(0, Artisan::call('undangan:bersihkan-kedaluwarsa'));
        $this->assertStringContainsString('1 undangan', Artisan::output());

        $undangan->refresh();
        $this->assertFalse($undangan->status_publikasi);
        $this->assertNull($undangan->foto_pria);
        $this->assertNull($undangan->foto_wanita);
        $this->assertNull($undangan->musik_latar);
        $this->assertNull(data_get($undangan->pengaturan, 'foto_sampul'));
        $this->assertNull(data_get($undangan->pengaturan, 'foto_pembuka'));
        $this->assertNull(data_get($undangan->pengaturan, 'foto_penutup'));
        $this->assertSame([], data_get($undangan->pengaturan, 'foto_hitung_mundur'));
        $this->assertNull(data_get($undangan->pengaturan, 'cerita_cinta.0.foto'));
        $this->assertNull(data_get($undangan->pengaturan, 'musik_kustom'));
        $this->assertSame(0, GaleriUndangan::where('undangan_id', $id)->count());
        Storage::disk('public')->assertMissing("undangan/{$id}/musik/lagu-kustom.mp3");

        // Pemanggilan kedua bersifat idempoten (0 undangan diproses ulang)
        $this->assertSame(0, Artisan::call('undangan:bersihkan-kedaluwarsa'));
        $this->assertStringContainsString('0 undangan', Artisan::output());
    }

    public function test_perlindungan_xss_url_link_maps_dan_live_streaming(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = $this->buatUndanganAktif($client, $tema, 'uji-xss-tautan');

        // Model AcaraUndangan memblokir skema berbahaya pada mutator & accessor
        $acaraBerbahaya = AcaraUndangan::create([
            'undangan_id' => $undangan->id,
            'nama_acara' => 'Akad Nikah',
            'tanggal_acara' => now()->addMonth()->toDateString(),
            'waktu_mulai' => '09:00',
            'nama_tempat' => 'Masjid Agung',
            'alamat_lengkap' => 'Jl. Merdeka No. 1',
            'link_maps' => 'javascript:alert(document.cookie)',
        ]);
        $this->assertNull($acaraBerbahaya->fresh()->link_maps);

        // Bahkan jika data lama/raw di DB mengandung javascript:, accessor tetap menolaknya
        DB::table('acara_undangan')
            ->where('id', $acaraBerbahaya->id)
            ->update(['link_maps' => 'JAVASCRIPT:alert(1)']);
        $this->assertNull($acaraBerbahaya->fresh()->link_maps);

        // URL https valid (termasuk koordinat UTF-8) tetap dipertahankan
        $acaraAman = AcaraUndangan::create([
            'undangan_id' => $undangan->id,
            'nama_acara' => 'Resepsi',
            'tanggal_acara' => now()->addMonth()->toDateString(),
            'waktu_mulai' => '11:00',
            'nama_tempat' => 'Gedung Serbaguna',
            'alamat_lengkap' => 'Jl. Sudirman No. 2',
            'link_maps' => 'https://www.google.com/maps/place/6°12m00S+106°49m00E',
        ]);
        $this->assertSame('https://www.google.com/maps/place/6°12m00S+106°49m00E', $acaraAman->fresh()->link_maps);

        // Simpan bagian=live_streaming valid benar-benar tersimpan tanpa menimpa pengaturan lain
        $pengaturanDenganTemplate = array_merge($undangan->pengaturan ?? [], [
            'template_pesan_tamu' => 'Template khusus yang wajib bertahan',
        ]);
        $undangan->update(['pengaturan' => $pengaturanDenganTemplate]);

        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'live_streaming',
                'live_aktif' => '1',
                'live_platform' => 'YouTube Live',
                'live_link' => 'https://youtube.com/live/pernikahan-uji',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $undanganSegar = $undangan->fresh();
        $this->assertSame('https://youtube.com/live/pernikahan-uji', data_get($undanganSegar->pengaturan, 'live_streaming.link'));
        $this->assertSame('Template khusus yang wajib bertahan', data_get($undanganSegar->pengaturan, 'template_pesan_tamu'));

        // Live streaming menolak skema javascript: dengan galat validasi
        $this->actingAs($client)
            ->put("/dashboard/undangan/{$undangan->id}", [
                'bagian' => 'live_streaming',
                'live_aktif' => '1',
                'live_platform' => 'YouTube',
                'live_link' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('live_link');

        $this->assertSame('https://youtube.com/live/pernikahan-uji', data_get($undangan->fresh()->pengaturan, 'live_streaming.link'));
    }

    public function test_slug_cadangan_ditolak_di_client_dan_admin(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();

        foreach (['admin', 'dashboard', 'demo', 'masuk', 'daftar', 'kuitansi'] as $slugTerlarang) {
            $this->actingAs($client)
                ->post('/dashboard/undangan', [
                    'tema_id' => $tema->id,
                    'slug' => $slugTerlarang,
                    'nama_panggilan_pria' => 'Aji',
                    'nama_lengkap_pria' => 'Aji Pratama',
                    'nama_panggilan_wanita' => 'Sari',
                    'nama_lengkap_wanita' => 'Sari Dewi',
                ])
                ->assertSessionHasErrors('slug');

            $this->actingAs($admin)
                ->post('/admin/undangan', [
                    'pengguna_id' => $client->id,
                    'tema_id' => $tema->id,
                    'slug' => $slugTerlarang,
                    'nama_panggilan_pria' => 'Aji',
                    'nama_lengkap_pria' => 'Aji Pratama',
                    'nama_panggilan_wanita' => 'Sari',
                    'nama_lengkap_wanita' => 'Sari Dewi',
                ])
                ->assertSessionHasErrors('slug');
        }
    }

    public function test_proteksi_integritas_keuangan_transaksi_lunas_pengguna_undangan_dan_tema(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema('tema-proteksi-keuangan');
        $undangan = $this->buatUndanganAktif($client, $tema, 'undangan-proteksi-lunas');

        $transaksiLunas = Transaksi::create([
            'kode_invoice' => 'INV-PROTECT-001',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 60000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 60000,
            'status' => 'lunas',
            'dibayar_pada' => now(),
        ]);

        // Menolak transaksi lunas harus gagal
        $this->actingAs($admin)
            ->patch("/admin/transaksi/{$transaksiLunas->id}/tolak", ['catatan_admin' => 'Coba tolak'])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('lunas', $transaksiLunas->fresh()->status);

        // Menghapus transaksi lunas harus gagal
        $this->actingAs($admin)
            ->delete("/admin/transaksi/{$transaksiLunas->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('transaksi', ['id' => $transaksiLunas->id]);

        // Menghapus undangan yang punya transaksi lunas harus gagal
        $this->actingAs($admin)
            ->delete("/admin/undangan/{$undangan->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('undangan', ['id' => $undangan->id]);

        // Menghapus pengguna yang punya transaksi lunas harus gagal
        $this->actingAs($admin)
            ->delete("/admin/pengguna/{$client->id}")
            ->assertRedirect()
            ->assertSessionHasErrors();
        $this->assertDatabaseHas('pengguna', ['id' => $client->id]);

        // Menghapus tema yang masih direferensikan undangan/transaksi harus gagal
        $this->actingAs($admin)
            ->delete("/admin/tema/{$tema->id}")
            ->assertRedirect()
            ->assertSessionHasErrors();
        $this->assertDatabaseHas('tema', ['id' => $tema->id]);
    }

    public function test_keamanan_misc_password_tidak_diflash_promo_non_mutating_tamu_atomik_musik_sync_dan_view_tema(): void
    {
        Storage::fake('public');

        // 1. Tema::daftarLokasiViewTersedia() mengecualikan partials/* dan file berawalan _
        $daftarView = Tema::daftarLokasiViewTersedia();
        $this->assertNotEmpty($daftarView);
        foreach ($daftarView as $view) {
            $this->assertStringNotContainsString('partials', $view);
            $this->assertStringNotContainsString('._', $view);
        }

        // 2. Promo::layakDigunakan() tidak memutasi properti berlaku_sampai
        $batasAwal = now()->addDays(2)->setTime(10, 15, 30);
        $promo = Promo::create([
            'kode' => 'NONMUTATE',
            'nama_promo' => 'Uji Non Mutasi',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 10000,
            'berlaku_sampai' => $batasAwal,
            'aktif' => true,
        ]);
        $waktuSebelum = $promo->berlaku_sampai->toDateTimeString();
        $this->assertTrue($promo->layakDigunakan());
        $this->assertSame($waktuSebelum, $promo->berlaku_sampai->toDateTimeString());

        // 3. TamuUndangan::catatkanDibuka() melakukan increment atomik
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = $this->buatUndanganAktif($client, $tema, 'uji-atomik-tamu');
        $tamu = TamuUndangan::create([
            'undangan_id' => $undangan->id,
            'kode_tamu' => 'ATM00001',
            'nama_tamu' => 'Tamu Atomik',
        ]);
        $tamu->catatkanDibuka();
        $tamu->catatkanDibuka();
        $tamu->catatkanDibuka();
        $this->assertSame(3, (int) $tamu->fresh()->jumlah_dibuka);
        $this->assertNotNull($tamu->fresh()->dibuka_pada);

        // 4. PengaturanSesiTemu::simpanBulk() langsung membatalkan cache & memo
        $this->assertSame(50000, PengaturanSesiTemu::biayaTerimaBeres());
        PengaturanSesiTemu::simpanBulk(['biaya_terima_beres' => 65000]);
        $this->assertSame(65000, PengaturanSesiTemu::biayaTerimaBeres());

        // 5. Field password & kata_sandi tidak pernah di-flash ke _old_input saat validasi gagal
        $this->from('/daftar')
            ->post('/daftar', [
                'nama' => '',
                'email' => 'uji-sandi@contoh.test',
                'kata_sandi' => 'RahasiaSuper123!',
                'kata_sandi_confirmation' => 'RahasiaSuper123!',
            ])
            ->assertSessionHasErrors('nama');
        $oldInputDaftar = session()->get('_old_input', []);
        $this->assertArrayNotHasKey('kata_sandi', $oldInputDaftar);
        $this->assertArrayNotHasKey('kata_sandi_confirmation', $oldInputDaftar);

        // 6. AdminMusikController::update menyinkronkan undangan.musik_latar & menghapus audio lama
        $admin = Pengguna::factory()->admin()->create();
        Storage::disk('public')->put('musik/lama-sync.mp3', "ID3\x03\x00\x00\x00\x00\x00\x10".str_repeat("\x00", 64));
        $musik = MusikLatar::create([
            'judul' => 'Lagu Sync',
            'artis' => 'Artis Uji',
            'kategori' => 'Romantis',
            'path_file' => 'storage/musik/lama-sync.mp3',
            'aktif' => true,
            'urutan' => 1,
        ]);
        $undangan->update(['musik_latar' => 'storage/musik/lama-sync.mp3']);

        $audioBaru = UploadedFile::fake()->createWithContent(
            'baru-sync.mp3',
            "ID3\x03\x00\x00\x00\x00\x00\x10".str_repeat("\x00", 128)
        );
        $this->actingAs($admin)
            ->put("/admin/musik/{$musik->id}", [
                'judul' => 'Lagu Sync Baru',
                'artis' => 'Artis Uji',
                'kategori' => 'Romantis',
                'file_audio' => $audioBaru,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $musik->refresh();
        $this->assertNotSame('storage/musik/lama-sync.mp3', $musik->path_file);
        $this->assertSame($musik->path_file, $undangan->fresh()->musik_latar);
        Storage::disk('public')->assertMissing('musik/lama-sync.mp3');

        // 7. Admin yang mengajukan transaksi di editor undangan client tetap menagihkan ke pemilik undangan (bukan Admin)
        $draftClient = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'draft-checkout-oleh-admin',
            'nama_panggilan_pria' => 'Adi',
            'nama_lengkap_pria' => 'Adi Saputra',
            'nama_panggilan_wanita' => 'Lina',
            'nama_lengkap_wanita' => 'Lina Marlina',
            'status_publikasi' => false,
        ]);
        $buktiAdmin = UploadedFile::fake()->image('bukti-admin.png', 400, 600);
        $this->actingAs($admin)
            ->post("/dashboard/undangan/{$draftClient->id}/transaksi", [
                'paket' => 'mandiri',
                'bukti_pembayaran' => $buktiAdmin,
            ])
            ->assertRedirect();
        $trxAdminBantu = Transaksi::where('undangan_id', $draftClient->id)->firstOrFail();
        $this->assertSame($client->id, $trxAdminBantu->pengguna_id);

        // 8. Tabel xref PDF wajib tepat 20 byte per entri (ISO 32000-1)
        $pdfBytes = PembuatPdfInvoice::buat($trxAdminBantu->load(['undangan', 'pengguna', 'tema', 'promo']));
        $this->assertStringContainsString("0000000000 65535 f\r\n", $pdfBytes);
        $this->assertStringNotContainsString("0000000000 65535 f \r\n", $pdfBytes);
        $this->assertSame(1, preg_match('/\n\d{10} 00000 n\r\n/', $pdfBytes));
        $this->assertSame(0, preg_match('/\n\d{10} 00000 n \r\n/', $pdfBytes));

        // 9. Cache Tema & MusikLatar wajib menyimpan array primitif agar aman di Laravel 13 (allowed_classes=false)
        \Illuminate\Support\Facades\Cache::forget(Tema::CACHE_AKTIF_KEY);
        \Illuminate\Support\Facades\Cache::forget(MusikLatar::CACHE_AKTIF_KEY);

        $temaCache1 = Tema::daftarAktifTercache();
        $musikCache1 = MusikLatar::daftarAktifTercache();
        $this->assertNotEmpty($temaCache1);
        $this->assertNotEmpty($musikCache1);

        $rawTema = \Illuminate\Support\Facades\Cache::get(Tema::CACHE_AKTIF_KEY);
        $rawMusik = \Illuminate\Support\Facades\Cache::get(MusikLatar::CACHE_AKTIF_KEY);
        $this->assertIsArray($rawTema);
        $this->assertIsArray($rawMusik);
        $this->assertStringNotContainsString('O:', serialize($rawTema));
        $this->assertStringNotContainsString('O:', serialize($rawMusik));

        // Simulasikan deserialisasi ketat allowed_classes => false
        $temaDeserial = unserialize(serialize($rawTema), ['allowed_classes' => false]);
        $musikDeserial = unserialize(serialize($rawMusik), ['allowed_classes' => false]);
        \Illuminate\Support\Facades\Cache::put(Tema::CACHE_AKTIF_KEY, $temaDeserial, 60);
        \Illuminate\Support\Facades\Cache::put(MusikLatar::CACHE_AKTIF_KEY, $musikDeserial, 60);

        $this->assertInstanceOf(Tema::class, Tema::daftarAktifTercache()->first());
        $this->assertInstanceOf(MusikLatar::class, MusikLatar::daftarAktifTercache()->first());
    }

    public function test_semua_sembilan_tema_merender_flash_rsvp_dan_error_validasi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $client = Pengguna::factory()->create(['peran' => 'client']);
        $semuaTema = Tema::where('aktif', true)->orderBy('id')->get();
        $this->assertCount(12, $semuaTema);

        foreach ($semuaTema as $idx => $tema) {
            $slug = 'rsvp-uji-'.$tema->slug;
            $this->buatUndanganAktif($client, $tema, $slug);

            // Flash sukses RSVP harus tampil di semua 9 tema & mengaktifkan auto-buka sampul
            $this->withSession(['sukses_ucapan' => 'Ucapan uji berhasil tercatat!'])
                ->get("/{$slug}")
                ->assertOk()
                ->assertSee('Ucapan uji berhasil tercatat!')
                ->assertSee('__SESITEMU_BUKA_LANGSUNG_RSVP__ = true', false);

            // Galat validasi RSVP saat ucapan_doa kosong (dikonversi null oleh ConvertEmptyStringsToNull)
            // wajib tetap menampilkan pesan galat DAN mengaktifkan auto-buka sampul di seluruh 9 tema
            $ipUji = '10.10.0.'.($idx + 1);
            $this->withServerVariables(['REMOTE_ADDR' => $ipUji])
                ->from("/{$slug}")
                ->followingRedirects()
                ->post("/{$slug}/buku-tamu", [
                    'nama_tamu' => 'Tamu Uji Validasi',
                    'status_kehadiran' => 'hadir',
                    'jumlah_tamu' => 2,
                    'ucapan_doa' => '',
                ])
                ->assertOk()
                ->assertSee('Ucapan &amp; doa restu wajib diisi.', false)
                ->assertSee('__SESITEMU_BUKA_LANGSUNG_RSVP__ = true', false);
        }
    }

    public function test_cache_undangan_publik_per_slug_mengurangi_query_dan_otomatis_invalidasi(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTema();
        $undangan = $this->buatUndanganAktif($client, $tema, 'cache-publik-uji');

        AcaraUndangan::create([
            'undangan_id' => $undangan->id,
            'nama_acara' => 'Akad Nikah Awal',
            'tanggal_acara' => now()->addWeeks(2)->toDateString(),
            'waktu_mulai' => '08:00:00',
            'zona_waktu' => 'WIB',
            'nama_tempat' => 'Masjid Agung',
            'alamat_lengkap' => 'Jl. Merdeka No. 1',
        ]);

        // Kunjungan pertama mengisi cache per slug
        $this->get('/cache-publik-uji?to=Pak+Budi')
            ->assertOk()
            ->assertSee('Dimas')
            ->assertSee('Akad Nikah Awal')
            ->assertSee('Pak Budi');

        $this->assertTrue(\Illuminate\Support\Facades\Cache::has(Undangan::kunciCachePublik('cache-publik-uji')));

        // Kunjungan kedua (tanpa tamu terdaftar) wajib dilayani dari cache tanpa query isi undangan ke DB
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get('/cache-publik-uji')
            ->assertOk()
            ->assertSee('Dimas')
            ->assertSee('Akad Nikah Awal');

        $queryKedua = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertCount(0, $queryKedua, 'Kunjungan undangan publik yang sudah ter-cache tidak boleh menjalankan query DB.');

        // Nama tamu personal tetap dinamis walau isi undangan dari cache
        $this->get('/cache-publik-uji?to=Ibu+Sari')
            ->assertOk()
            ->assertSee('Ibu Sari');

        // Edit data undangan otomatis menghapus cache
        $undangan->update(['nama_panggilan_pria' => 'Bagas']);
        $this->assertFalse(\Illuminate\Support\Facades\Cache::has(Undangan::kunciCachePublik('cache-publik-uji')));

        $this->get('/cache-publik-uji')
            ->assertOk()
            ->assertSee('Bagas');

        // Tambah ucapan buku tamu otomatis menghapus cache agar langsung tampil
        BukuTamu::create([
            'undangan_id' => $undangan->id,
            'nama_tamu' => 'Tamu Baru Cache',
            'status_kehadiran' => 'hadir',
            'jumlah_tamu' => 2,
            'ucapan_doa' => 'Selamat menempuh hidup baru!',
        ]);
        $this->assertFalse(\Illuminate\Support\Facades\Cache::has(Undangan::kunciCachePublik('cache-publik-uji')));

        $this->get('/cache-publik-uji')
            ->assertOk()
            ->assertSee('Tamu Baru Cache');

        // Undangan draft tidak boleh disimpan di cache publik
        $draft = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'draft-tidak-dicache',
            'nama_panggilan_pria' => 'DrafPria',
            'nama_lengkap_pria' => 'Draf Pria',
            'nama_panggilan_wanita' => 'DrafWanita',
            'nama_lengkap_wanita' => 'Draf Wanita',
            'status_publikasi' => false,
        ]);

        $this->actingAs($client)->get("/{$draft->slug}")->assertOk();
        $this->assertFalse(\Illuminate\Support\Facades\Cache::has(Undangan::kunciCachePublik($draft->slug)));
    }
}
