<?php

namespace Tests\Feature;

use App\Models\BukuTamu;
use App\Models\MusikLatar;
use App\Models\Pengguna;
use App\Models\Promo;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Support\PengaturanSesiTemu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PanelAdminEkspansiTest extends TestCase
{
    use RefreshDatabase;

    private function buatTemaContoh(): Tema
    {
        return Tema::create([
            'nama_tema' => 'Enchanted Floral',
            'slug' => 'enchanted-floral-uji',
            'kategori' => 'elegan',
            'tier' => 'eksklusif',
            'harga' => 129000,
            'lokasi_view' => 'tema.enchanted-floral.index',
            'aktif' => true,
        ]);
    }

    public function test_pengguna_client_dilarang_mengakses_enam_modul_admin_baru(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);

        foreach (
            [
                '/admin/transaksi',
                '/admin/buku-tamu',
                '/admin/musik',
                '/admin/promo',
                '/admin/laporan',
                '/admin/laporan/ekspor',
                '/admin/pengaturan',
            ] as $rute
        ) {
            $this->actingAs($client)->get($rute)->assertForbidden();
        }
    }

    public function test_pengaturan_platform_memengaruhi_beranda_dashboard_dan_durasi_aktivasi(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'pengaturan-uji',
            'nama_panggilan_pria' => 'Raka',
            'nama_lengkap_pria' => 'Raka Pratama',
            'nama_panggilan_wanita' => 'Sinta',
            'nama_lengkap_wanita' => 'Sinta Dewi',
            'status_publikasi' => false,
        ]);

        $this->actingAs($admin)
            ->put('/admin/pengaturan', [
                'nomor_wa_admin' => '081122334455',
                'masa_aktif_bulan' => 6,
                'biaya_terima_beres' => 75000,
                'nama_bank_pembayaran' => 'Mandiri',
                'nomor_rekening_pembayaran' => '1440099887766',
                'atas_nama_rekening' => 'SesiTemu Indonesia',
                'catatan_pembayaran' => 'Transfer sesuai nominal invoice.',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertSame('6281122334455', PengaturanSesiTemu::nomorWaAdmin());
        $this->assertSame(6, PengaturanSesiTemu::masaAktifBulan());
        $this->assertSame(75000, PengaturanSesiTemu::biayaTerimaBeres());

        $this->get('/')
            ->assertOk()
            ->assertSee('6281122334455')
            ->assertSee('masa aktif 6 bulan penuh')
            ->assertSee('/ 6 bln')
            ->assertSee('/ 6 bulan aktif')
            ->assertSee('Rp 75.000');

        $this->actingAs($admin)
            ->get('/admin/undangan')
            ->assertOk()
            ->assertSee('Aktifkan Undangan (6 Bulan)');

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertSee('6281122334455');

        $this->actingAs($client)
            ->get('/dashboard/profil')
            ->assertOk()
            ->assertSee('6281122334455');

        $this->actingAs($admin)
            ->patch("/admin/undangan/{$undangan->id}/aktifkan")
            ->assertRedirect();

        $undanganSegar = $undangan->fresh();
        $this->assertTrue($undanganSegar->status_publikasi);
        $this->assertNotNull($undanganSegar->berlaku_sampai);
        $this->assertGreaterThan(now()->addMonths(5)->timestamp, $undanganSegar->berlaku_sampai->timestamp);
    }

    public function test_admin_mengelola_musik_latar_dan_tersedia_di_editor_client(): void
    {
        Storage::fake('public');

        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'musik-client-uji',
            'nama_panggilan_pria' => 'Bima',
            'nama_lengkap_pria' => 'Bima Putra',
            'nama_panggilan_wanita' => 'Tari',
            'nama_lengkap_wanita' => 'Tari Lestari',
            'status_publikasi' => false,
        ]);

        $audioFake = UploadedFile::fake()->createWithContent(
            'melodi-cinta.mp3',
            "ID3\x03\x00\x00\x00\x00\x00\x10".str_repeat("\x00", 256)
        );

        $this->actingAs($admin)
            ->post('/admin/musik', [
                'judul' => 'Melodi Cinta Baru',
                'artis' => 'Orchestra SesiTemu',
                'kategori' => 'Romantis',
                'file_audio' => $audioFake,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $musikBaru = MusikLatar::where('judul', 'Melodi Cinta Baru')->firstOrFail();
        Storage::disk('public')->assertExists(substr($musikBaru->path_file, 8));

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertSee('Melodi Cinta Baru')
            ->assertSee($musikBaru->path_file);

        $this->actingAs($admin)
            ->patch("/admin/musik/{$musikBaru->id}/toggle")
            ->assertRedirect();
        $this->assertFalse($musikBaru->fresh()->aktif);

        session()->forget('sukses');

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertDontSee('Melodi Cinta Baru')
            ->assertDontSee($musikBaru->path_file);

        $this->actingAs($admin)
            ->delete("/admin/musik/{$musikBaru->id}")
            ->assertRedirect();
        $this->assertDatabaseMissing('musik_latar', ['id' => $musikBaru->id]);
    }

    public function test_promo_transaksi_client_dan_verifikasi_admin_terintegrasi(): void
    {
        Storage::fake('public');

        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'checkout-client-uji',
            'nama_panggilan_pria' => 'Dani',
            'nama_lengkap_pria' => 'Dani Permana',
            'nama_panggilan_wanita' => 'Nadia',
            'nama_lengkap_wanita' => 'Nadia Ayu',
            'status_publikasi' => false,
        ]);

        $this->actingAs($admin)
            ->post('/admin/promo', [
                'kode' => 'HEMAT20',
                'nama_promo' => 'Diskon Uji 20%',
                'tipe_diskon' => 'persen',
                'nilai_diskon' => 20,
                'maksimal_diskon' => 30000,
                'kuota' => 5,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $promo = Promo::where('kode', 'HEMAT20')->firstOrFail();
        $bukti = UploadedFile::fake()->image('bukti.png', 400, 600);

        // Total: harga tema 129.000 + Terima Beres 50.000 = 179.000; 20% = 35.800 dibatasi maks 30.000 => 149.000
        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'terima_beres',
                'kode_promo' => 'hemat20',
                'bukti_pembayaran' => $bukti,
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHas('sukses');

        $transaksi = Transaksi::where('undangan_id', $undangan->id)->firstOrFail();
        $this->assertSame('menunggu_verifikasi', $transaksi->status);
        $this->assertSame(129000, $transaksi->harga_tema);
        $this->assertSame(50000, $transaksi->biaya_jasa);
        $this->assertSame(30000, $transaksi->potongan_promo);
        $this->assertSame(149000, $transaksi->total_bayar);
        Storage::disk('public')->assertExists($transaksi->bukti_pembayaran);

        // Admin memverifikasi lunas => promo terpakai +1 dan undangan langsung aktif
        $this->actingAs($admin)
            ->patch("/admin/transaksi/{$transaksi->id}/verifikasi")
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertSame('lunas', $transaksi->fresh()->status);
        $this->assertSame(1, $promo->fresh()->jumlah_terpakai);
        $this->assertTrue($undangan->fresh()->status_publikasi);
        $this->assertNotNull($undangan->fresh()->berlaku_sampai);

        // Laporan & ekspor CSV menampilkan transaksi lunas tersebut
        $this->actingAs($admin)
            ->get('/admin/laporan')
            ->assertOk()
            ->assertSee('Rp 149.000')
            ->assertSee('Enchanted Floral');

        $ekspor = $this->actingAs($admin)->get('/admin/laporan/ekspor');
        $ekspor->assertOk();
        $this->assertStringContainsString($transaksi->kode_invoice, $ekspor->streamedContent());
    }

    public function test_admin_moderasi_buku_tamu_lintas_undangan(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'tamu-moderasi-uji',
            'nama_panggilan_pria' => 'Farhan',
            'nama_lengkap_pria' => 'Farhan Ahmad',
            'nama_panggilan_wanita' => 'Mira',
            'nama_lengkap_wanita' => 'Mira Sari',
            'status_publikasi' => true,
        ]);

        $ucapan = BukuTamu::create([
            'undangan_id' => $undangan->id,
            'nama_tamu' => 'Tamu Penguji',
            'status_kehadiran' => 'hadir',
            'jumlah_tamu' => 2,
            'ucapan_doa' => 'Selamat menempuh hidup baru!',
        ]);

        $this->actingAs($admin)
            ->get('/admin/buku-tamu')
            ->assertOk()
            ->assertSee('Tamu Penguji')
            ->assertSee('Selamat menempuh hidup baru!');

        $this->actingAs($admin)
            ->delete("/admin/buku-tamu/{$ucapan->id}")
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('buku_tamu', ['id' => $ucapan->id]);
    }

    public function test_admin_mengelola_pengguna_admin_dan_client_serta_detail_edit_reset_sandi(): void
    {
        $adminUtama = Pengguna::factory()->admin()->create();
        $clientAwal = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $clientAwal->id,
            'tema_id' => $tema->id,
            'slug' => 'detail-pengguna-uji',
            'nama_panggilan_pria' => 'Aldi',
            'nama_lengkap_pria' => 'Aldi Pratama',
            'nama_panggilan_wanita' => 'Sari',
            'nama_lengkap_wanita' => 'Sari Indah',
            'status_publikasi' => true,
        ]);

        // Daftar pengguna menampilkan admin, client, dan modal form tambah/edit sekaligus
        $this->actingAs($adminUtama)
            ->get('/admin/pengguna')
            ->assertOk()
            ->assertSee($adminUtama->email)
            ->assertSee($clientAwal->email)
            ->assertSee('Admin')
            ->assertSee('Client')
            ->assertSee('data-buka-modal-tambah', false)
            ->assertSee('data-buka-modal-edit', false)
            ->assertSee('role="dialog"', false);

        // Query ?edit=ID memuat data awal ke modal edit
        $this->actingAs($adminUtama)
            ->get("/admin/pengguna?edit={$clientAwal->id}")
            ->assertOk()
            ->assertSee('"modalTerbuka":true', false);

        // Filter berdasarkan peran admin
        $this->actingAs($adminUtama)
            ->get('/admin/pengguna?peran=admin')
            ->assertOk()
            ->assertSee($adminUtama->email)
            ->assertDontSee($clientAwal->email);

        // Tambah akun admin baru
        $this->actingAs($adminUtama)
            ->post('/admin/pengguna', [
                'nama' => 'Admin Kedua',
                'email' => 'admin2@sesitemu.id',
                'nomor_wa' => '081234560000',
                'peran' => 'admin',
                'kata_sandi' => 'Rahasia123',
            ])
            ->assertRedirect('/admin/pengguna')
            ->assertSessionHas('sukses');

        $adminKedua = Pengguna::where('email', 'admin2@sesitemu.id')->firstOrFail();
        $this->assertSame('admin', $adminKedua->peran);
        $this->assertSame('6281234560000', $adminKedua->nomor_wa);
        $this->assertTrue(Hash::check('Rahasia123', $adminKedua->kata_sandi));

        // Lihat Detail Pengguna client lengkap dengan undangannya
        $this->actingAs($adminUtama)
            ->get("/admin/pengguna/{$clientAwal->id}")
            ->assertOk()
            ->assertSee($clientAwal->nama)
            ->assertSee($undangan->slug);

        // Edit data pengguna tanpa mengubah kata sandi (field kata_sandi dikosongkan)
        $hashLama = $clientAwal->kata_sandi;
        $this->actingAs($adminUtama)
            ->put("/admin/pengguna/{$clientAwal->id}", [
                'nama' => 'Nama Client Diubah',
                'email' => $clientAwal->email,
                'nomor_wa' => '089988776655',
                'peran' => 'client',
                'kata_sandi' => '',
            ])
            ->assertRedirect('/admin/pengguna')
            ->assertSessionHas('sukses');

        $this->assertSame('Nama Client Diubah', $clientAwal->fresh()->nama);
        $this->assertSame('6289988776655', $clientAwal->fresh()->nomor_wa);
        $this->assertSame($hashLama, $clientAwal->fresh()->kata_sandi);

        // Edit pengguna sekaligus reset kata sandi baru
        $this->actingAs($adminUtama)
            ->put("/admin/pengguna/{$clientAwal->id}", [
                'nama' => 'Nama Client Diubah',
                'email' => $clientAwal->email,
                'nomor_wa' => '6289988776655',
                'peran' => 'client',
                'kata_sandi' => 'SandiBaru999',
            ])
            ->assertRedirect('/admin/pengguna')
            ->assertSessionHas('sukses');

        $this->assertTrue(Hash::check('SandiBaru999', $clientAwal->fresh()->kata_sandi));

        // Guard: tidak bisa menghapus akun sendiri, tetapi bisa hapus admin kedua
        $this->actingAs($adminUtama)
            ->delete("/admin/pengguna/{$adminUtama->id}")
            ->assertSessionHasErrors('pengguna');

        $this->actingAs($adminUtama)
            ->delete("/admin/pengguna/{$adminKedua->id}")
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('pengguna', ['id' => $adminKedua->id]);

        // Katalog tema memakai modal tambah/edit beserta dropzone pratinjau gambar
        $this->actingAs($adminUtama)
            ->get('/admin/tema')
            ->assertOk()
            ->assertSee('data-buka-modal-tambah-tema', false)
            ->assertSee('data-buka-modal-edit-tema', false)
            ->assertSee('id="judul-modal-tema"', false)
            ->assertSee('id="modal_gambar_pratinjau"', false);
    }

    public function test_admin_menerapkan_diskon_per_tema_dan_diskon_massal_ke_katalog(): void
    {
        Storage::fake('public');

        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);

        $temaBasic = Tema::create([
            'nama_tema' => 'Rustic Basic Uji',
            'slug' => 'rustic-basic-uji',
            'kategori' => 'modern',
            'tier' => 'basic',
            'harga' => 60000,
            'lokasi_view' => 'tema.classic-floral.index',
            'aktif' => true,
        ]);

        $temaEksklusif = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $temaEksklusif->id,
            'slug' => 'diskon-katalog-uji',
            'nama_panggilan_pria' => 'Aldo',
            'nama_lengkap_pria' => 'Aldo Pratama',
            'nama_panggilan_wanita' => 'Nisa',
            'nama_lengkap_wanita' => 'Nisa Putri',
            'status_publikasi' => false,
        ]);

        // Validasi: persentase > 100 ditolak
        $this->actingAs($admin)
            ->put("/admin/tema/{$temaBasic->id}", [
                'nama_tema' => $temaBasic->nama_tema,
                'slug' => $temaBasic->slug,
                'kategori' => $temaBasic->kategori,
                'tier' => $temaBasic->tier,
                'harga' => 60000,
                'diskon_tipe' => 'persen',
                'diskon_nilai' => 120,
                'lokasi_view' => $temaBasic->lokasi_view,
                'aktif' => 1,
            ])
            ->assertSessionHasErrors('diskon_nilai');

        // Diskon per tema (nominal Rp 15.000 pada harga Rp 60.000 => Rp 45.000)
        $this->actingAs($admin)
            ->put("/admin/tema/{$temaBasic->id}", [
                'nama_tema' => $temaBasic->nama_tema,
                'slug' => $temaBasic->slug,
                'kategori' => $temaBasic->kategori,
                'tier' => $temaBasic->tier,
                'harga' => 60000,
                'diskon_tipe' => 'nominal',
                'diskon_nilai' => 15000,
                'lokasi_view' => $temaBasic->lokasi_view,
                'aktif' => 1,
            ])
            ->assertRedirect('/admin/tema')
            ->assertSessionHas('sukses');

        $temaBasic->refresh();
        $this->assertTrue($temaBasic->adaDiskon());
        $this->assertSame(60000, $temaBasic->hargaAsliNominal());
        $this->assertSame(45000, $temaBasic->hargaNominal());
        $this->assertSame('Rp 60.000', $temaBasic->hargaAsliFormatted());
        $this->assertSame('Rp 45.000', $temaBasic->hargaFormatted());
        $this->assertSame('Hemat Rp 15.000', $temaBasic->labelBadgeDiskon());

        $this->actingAs($admin)
            ->get('/admin/tema')
            ->assertOk()
            ->assertSee('data-buka-modal-diskon-massal', false)
            ->assertSee('Hemat Rp 15.000')
            ->assertSee('Rp 60.000')
            ->assertSee('Rp 45.000');

        $this->get('/')
            ->assertOk()
            ->assertSee('Hemat Rp 15.000')
            ->assertSee('Rp 60.000')
            ->assertSee('Rp 45.000');

        // Diskon massal 20% khusus kategori elegan => Rp 129.000 - Rp 25.800 = Rp 103.200; kategori modern tidak berubah
        $this->actingAs($admin)
            ->post('/admin/tema-diskon-massal', [
                'target_kategori' => 'elegan',
                'diskon_tipe' => 'persen',
                'diskon_nilai' => 20,
            ])
            ->assertRedirect('/admin/tema')
            ->assertSessionHas('sukses');

        $temaBasic->refresh();
        $temaEksklusif->refresh();

        $this->assertSame(45000, $temaBasic->hargaNominal());
        $this->assertTrue($temaEksklusif->adaDiskon());
        $this->assertSame(129000, $temaEksklusif->hargaAsliNominal());
        $this->assertSame(103200, $temaEksklusif->hargaNominal());
        $this->assertSame('Diskon 20%', $temaEksklusif->labelBadgeDiskon());

        // Editor client Tab 7 & Beranda menampilkan harga coret + harga diskon
        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertSee('Rp 129.000')
            ->assertSee('Rp 103.200');

        // Checkout client otomatis memakai harga tema terdiskon (103.200 + biaya Terima Beres 50.000 = 153.200)
        $bukti = UploadedFile::fake()->image('bukti-diskon.png', 400, 600);
        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'terima_beres',
                'bukti_pembayaran' => $bukti,
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHas('sukses');

        $transaksi = Transaksi::where('undangan_id', $undangan->id)->firstOrFail();
        $this->assertSame(103200, $transaksi->harga_tema);
        $this->assertSame(50000, $transaksi->biaya_jasa);
        $this->assertSame(153200, $transaksi->total_bayar);

        // Diskon massal ke semua tema 10%, lalu reset semua diskon
        $this->actingAs($admin)
            ->post('/admin/tema-diskon-massal', [
                'target_kategori' => 'semua',
                'diskon_tipe' => 'persen',
                'diskon_nilai' => 10,
            ])
            ->assertRedirect('/admin/tema')
            ->assertSessionHas('sukses');

        $this->assertSame(54000, $temaBasic->fresh()->hargaNominal());
        $this->assertSame(116100, $temaEksklusif->fresh()->hargaNominal());

        $this->actingAs($admin)
            ->post('/admin/tema-reset-diskon', [
                'target_kategori' => 'semua',
            ])
            ->assertRedirect('/admin/tema')
            ->assertSessionHas('sukses');

        $this->assertFalse($temaBasic->fresh()->adaDiskon());
        $this->assertFalse($temaEksklusif->fresh()->adaDiskon());
        $this->assertSame(60000, $temaBasic->fresh()->hargaNominal());
        $this->assertSame(129000, $temaEksklusif->fresh()->hargaNominal());
    }

    public function test_admin_hanya_bisa_memilih_template_blade_tema_yang_tersedia(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $daftarView = Tema::daftarLokasiViewTersedia();
        $this->assertArrayHasKey('tema.classic-floral.index', $daftarView);
        $this->assertArrayHasKey('tema.luxury-noir.index', $daftarView);

        $this->actingAs($admin)
            ->get('/admin/tema')
            ->assertOk()
            ->assertSee('<select', false)
            ->assertSee('id="modal_lokasi_view"', false)
            ->assertSee('tema.classic-floral.index');

        $this->actingAs($admin)
            ->get('/admin/tema/create')
            ->assertOk()
            ->assertSee('id="lokasi_view"', false)
            ->assertSee('tema.enchanted-floral.index');

        // View yang file Blade-nya belum dibuat ditolak
        $this->actingAs($admin)
            ->post('/admin/tema', [
                'nama_tema' => 'Tema Fiktif',
                'slug' => 'tema-fiktif',
                'kategori' => 'modern',
                'tier' => 'basic',
                'harga' => 59000,
                'lokasi_view' => 'tema.belum-dibuat.index',
                'aktif' => 1,
            ])
            ->assertSessionHasErrors('lokasi_view');

        // View di luar folder resources/views/tema/ juga ditolak
        $this->actingAs($admin)
            ->post('/admin/tema', [
                'nama_tema' => 'Tema Salah Folder',
                'slug' => 'tema-salah-folder',
                'kategori' => 'modern',
                'tier' => 'basic',
                'harga' => 59000,
                'lokasi_view' => 'beranda',
                'aktif' => 1,
            ])
            ->assertSessionHasErrors('lokasi_view');

        $this->assertDatabaseMissing('tema', ['slug' => 'tema-fiktif']);
        $this->assertDatabaseMissing('tema', ['slug' => 'tema-salah-folder']);
    }

    public function test_tampilan_dashboard_client_memiliki_bottom_navbar_mobile_first(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'mobile-nav-uji',
            'nama_panggilan_pria' => 'Budi',
            'nama_lengkap_pria' => 'Budi Santoso',
            'nama_panggilan_wanita' => 'Sari',
            'nama_lengkap_wanita' => 'Sari Dewi',
            'status_publikasi' => false,
        ]);

        $this->get('/dashboard/undangan')->assertRedirect('/masuk');
        $this->get('/dashboard/tamu')->assertRedirect('/masuk');

        $this->actingAs($client)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('data-client-sidebar', false)
            ->assertSee('data-client-sidebar-menu="dashboard"', false)
            ->assertDontSee('data-client-sidebar-menu="buat"', false)
            ->assertSee('data-client-sidebar-menu="katalog"', false)
            ->assertSee('data-client-sidebar-menu="profil"', false)
            ->assertSee('data-client-bottom-nav', false)
            ->assertSee('md:hidden fixed bottom-0', false)
            ->assertSee('pb-28 md:py-8', false)
            ->assertDontSee('flex-1 max-w-7xl', false)
            ->assertSee('font-logo', false)
            ->assertSee('Undangan Saya')
            ->assertSee('Kelola Undangan Pernikahan Anda')
            ->assertSee('mobile-nav-uji')
            ->assertSee('Salin Link')
            ->assertSee('Bayar &amp; Aktifkan', false)
            ->assertSee('Hapus Draft')
            ->assertDontSee('Pilihan Tema Favorit')
            ->assertSee('Buat Baru')
            ->assertSee('data-client-nav="dashboard"', false)
            ->assertDontSee('data-client-nav="tamu"', false)
            ->assertDontSee('data-client-nav="buat"', false)
            ->assertSee('data-client-nav="katalog"', false)
            ->assertSee('data-client-nav="profil"', false);

        // Rute lama /dashboard/undangan diarahkan ke /dashboard tanpa duplikasi halaman
        $this->actingAs($client)
            ->get('/dashboard/undangan')
            ->assertRedirect('/dashboard');

        // Saat undangan masih draft, menu Tamu & RSVP terkunci dan diarahkan ke pembayaran aktivasi
        $this->actingAs($client)
            ->get('/dashboard/tamu')
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertSessionHas('peringatan');

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('data-workspace-menu="undangan"', false)
            ->assertSee('data-workspace-menu="tamu"', false)
            ->assertSee('data-workspace-menu="rsvp"', false)
            ->assertSee('data-workspace-locked="true"', false);

        // Setelah undangan aktif berbayar, /dashboard/tamu & /dashboard/rsvp terbuka terpisah tanpa terkunci
        $undangan->update([
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(3),
        ]);

        $this->actingAs($client)
            ->get('/dashboard/tamu')
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/tamu");

        $this->actingAs($client)
            ->get('/dashboard/rsvp')
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/rsvp");

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/tamu")
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('data-workspace-menu="undangan"', false)
            ->assertSee('data-workspace-menu="tamu"', false)
            ->assertSee('Daftar Tamu')
            ->assertDontSee('data-workspace-locked="true"', false)
            ->assertDontSee('Ucapan &amp; RSVP', false);

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/rsvp")
            ->assertOk()
            ->assertSee('RSVP &amp; Ucapan', false)
            ->assertDontSee('Import Banyak')
            ->assertDontSee('Tambah Tamu');

        $clientKosong = Pengguna::factory()->create([
            'peran' => 'client',
            'nama' => 'Dimas Pratama Pamungkas Putra',
        ]);
        $this->actingAs($clientKosong)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dimas Pratama Pamungkas Putra')
            ->assertSee('Wujudkan Undangan Digital Impian')
            ->assertSee('Belum Ada Undangan Tersimpan')
            ->assertSee('Buat Draft Undangan Pertama')
            ->assertDontSee('Pilihan Tema Favorit');

        $this->actingAs($client)
            ->get('/dashboard/profil')
            ->assertOk()
            ->assertSee('data-client-bottom-nav', false)
            ->assertSee('data-client-nav="profil"', false)
            ->assertSee($client->nama)
            ->assertSee($client->email)
            ->assertSee($client->inisialNama());

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertSee('data-client-bottom-nav', false)
            ->assertSee('data-mobile-tab="tema"', false)
            ->assertSee('data-mobile-tab="mempelai"', false)
            ->assertSee('data-mobile-tab="acara"', false)
            ->assertSee('data-mobile-tab="galeri"', false)
            ->assertSee('data-mobile-tab="amplop"', false)
            ->assertDontSee('data-mobile-tab="tamu"', false)
            ->assertDontSee('data-mobile-tab="aktivasi"', false)
            ->assertSee('data-modal-aktivasi', false)
            ->assertSee('data-buka-modal-aktivasi', false);
    }

    public function test_client_dapat_melihat_dan_memperbarui_profil_serta_kata_sandi(): void
    {
        $this->get('/dashboard/profil')->assertRedirect('/masuk');

        $client = Pengguna::factory()->create([
            'nama' => 'Raka Wijaya',
            'email' => 'raka-profil@sesitemu.id',
            'nomor_wa' => '628111111111',
            'kata_sandi' => 'SandiLama123',
            'peran' => 'client',
        ]);

        // Perbarui biodata + normalisasi nomor WA 08... -> 628...
        $this->actingAs($client)
            ->put('/dashboard/profil', [
                'bagian' => 'biodata',
                'nama' => 'Raka Wijaya Baru',
                'email' => 'raka-baru@sesitemu.id',
                'nomor_wa' => '081234567890',
            ])
            ->assertRedirect('/dashboard/profil')
            ->assertSessionHas('sukses');

        $client->refresh();
        $this->assertSame('Raka Wijaya Baru', $client->nama);
        $this->assertSame('raka-baru@sesitemu.id', $client->email);
        $this->assertSame('6281234567890', $client->nomor_wa);
        $this->assertSame('RW', $client->inisialNama());

        // Salah kata sandi lama ditolak
        $this->actingAs($client)
            ->put('/dashboard/profil', [
                'bagian' => 'kata_sandi',
                'kata_sandi_lama' => 'SalahSandi99',
                'kata_sandi_baru' => 'SandiBaru123',
                'kata_sandi_baru_confirmation' => 'SandiBaru123',
            ])
            ->assertSessionHasErrors('kata_sandi_lama');

        // Berhasil ubah kata sandi jika kata sandi lama benar
        $this->actingAs($client)
            ->put('/dashboard/profil', [
                'bagian' => 'kata_sandi',
                'kata_sandi_lama' => 'SandiLama123',
                'kata_sandi_baru' => 'SandiBaru123',
                'kata_sandi_baru_confirmation' => 'SandiBaru123',
            ])
            ->assertRedirect('/dashboard/profil')
            ->assertSessionHas('sukses');

        $this->assertTrue(Hash::check('SandiBaru123', $client->fresh()->kata_sandi));
    }

    public function test_client_katalog_tema_tetap_di_area_client_dan_melanjutkan_alur(): void
    {
        $this->get('/dashboard/katalog')->assertRedirect('/masuk');

        $client = Pengguna::factory()->create(['peran' => 'client']);
        $clientLain = Pengguna::factory()->create(['peran' => 'client']);

        $temaAwal = Tema::create([
            'nama_tema' => 'Rustic Awal',
            'slug' => 'rustic-awal-katalog',
            'kategori' => 'modern',
            'tier' => 'basic',
            'harga' => 59000,
            'lokasi_view' => 'tema.classic-floral.index',
            'aktif' => true,
        ]);

        $temaPilihan = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $temaAwal->id,
            'slug' => 'undangan-katalog-client',
            'nama_panggilan_pria' => 'Agus',
            'nama_lengkap_pria' => 'Agus Santoso',
            'nama_panggilan_wanita' => 'Lina',
            'nama_lengkap_wanita' => 'Lina Sari',
            'status_publikasi' => false,
        ]);

        $undanganMilikOrangLain = Undangan::create([
            'pengguna_id' => $clientLain->id,
            'tema_id' => $temaAwal->id,
            'slug' => 'undangan-orang-lain-katalog',
            'nama_panggilan_pria' => 'Dodi',
            'nama_lengkap_pria' => 'Dodi Putra',
            'nama_panggilan_wanita' => 'Tia',
            'nama_lengkap_wanita' => 'Tia Lestari',
            'status_publikasi' => false,
        ]);

        // Katalog tetap berada di area client lengkap dengan bottom nav dan tombol Pakai Tema Ini
        $this->actingAs($client)
            ->get('/dashboard/katalog')
            ->assertOk()
            ->assertSee('data-client-bottom-nav', false)
            ->assertSee('data-client-nav="katalog"', false)
            ->assertSee($temaPilihan->nama_tema)
            ->assertSee('Lihat Sampul')
            ->assertSee('Pratinjau sampul tema')
            ->assertSee('Pakai Tema Ini');

        // Saat client membuka demo dari katalog, tampil pratinjau perangkat (Handphone / Tablet / Desktop) tanpa bar font lama
        $this->actingAs($client)
            ->get("/demo/{$temaPilihan->slug}?dari=katalog")
            ->assertOk()
            ->assertSee('Pratinjau Tema')
            ->assertSee('Handphone')
            ->assertSee('Tablet')
            ->assertSee('Desktop')
            ->assertDontSee('<div data-bar-pratinjau', false)
            ->assertDontSee('Pilih Desain Font Demo');

        // Policy guard: tidak bisa menerapkan tema ke undangan milik orang lain
        $this->actingAs($client)
            ->post('/dashboard/katalog/terapkan-tema', [
                'undangan_id' => $undanganMilikOrangLain->id,
                'tema_id' => $temaPilihan->id,
            ])
            ->assertForbidden();

        // Terapkan tema pilihan ke undangan sendiri -> lanjut langsung ke halaman kelola undangan
        $this->actingAs($client)
            ->post('/dashboard/katalog/terapkan-tema', [
                'undangan_id' => $undangan->id,
                'tema_id' => $temaPilihan->id,
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola?tab=tema")
            ->assertSessionHas('sukses');

        $this->assertSame($temaPilihan->id, $undangan->fresh()->tema_id);
    }

    public function test_bukti_pembayaran_wajib_kecuali_total_nol_dan_endpoint_cek_promo_live(): void
    {
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $clientLain = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh(); // Harga 129.000

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'uji-bukti-wajib-promo',
            'nama_panggilan_pria' => 'Bima',
            'nama_lengkap_pria' => 'Bima Pratama',
            'nama_panggilan_wanita' => 'Nadia',
            'nama_lengkap_wanita' => 'Nadia Putri',
            'status_publikasi' => false,
        ]);

        $promoDiskon = Promo::create([
            'kode' => 'POTONG29',
            'nama_promo' => 'Potongan Langsung 29 Ribu',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 29000,
            'kuota' => 10,
            'aktif' => true,
        ]);

        $promoGratis = Promo::create([
            'kode' => 'GRATIS100',
            'nama_promo' => 'Voucher Aktivasi Gratis',
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 100,
            'kuota' => 5,
            'aktif' => true,
        ]);

        // Halaman kelola Tab 7 menampilkan Cek Promo & Ringkasan Pembayaran Live serta penanda Wajib bukti
        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertOk()
            ->assertSee('Cek Promo')
            ->assertSee('Total yang Harus Ditransfer')
            ->assertSee('Unggah Bukti Transfer')
            ->assertSee('Pilih atau Seret Foto Bukti Transfer')
            ->assertSee('Wajib')
            ->assertSee('Transfer ke Rekening Resmi')
            ->assertSee('Terverifikasi SesiTemu')
            ->assertSee('Berita Acara (Slug)')
            ->assertSee('order-1 lg:order-2', false)
            ->assertSee('order-2 lg:order-1', false)
            ->assertSee('#form-aktivasi-pembayaran', false);

        // Pengajuan tanpa bukti pembayaran saat total > 0 ditolak
        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'mandiri',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('bukti_pembayaran')
            ->assertSessionHas('tab_aktif', 'aktivasi');

        $this->assertSame(0, Transaksi::where('undangan_id', $undangan->id)->count());

        // Cek Promo: client lain diblokir policy
        $this->actingAs($clientLain)
            ->postJson("/dashboard/undangan/{$undangan->id}/promo/cek", [
                'paket' => 'mandiri',
                'kode_promo' => $promoDiskon->kode,
            ])
            ->assertForbidden();

        // Cek Promo: kode salah mengembalikan 422
        $this->actingAs($client)
            ->postJson("/dashboard/undangan/{$undangan->id}/promo/cek", [
                'paket' => 'mandiri',
                'kode_promo' => 'TIDAKADA',
            ])
            ->assertStatus(422)
            ->assertJson([
                'valid' => false,
            ]);

        // Cek Promo: voucher potongan nominal menghitung total bersih & perlu_bukti = true
        $this->actingAs($client)
            ->postJson("/dashboard/undangan/{$undangan->id}/promo/cek", [
                'paket' => 'mandiri',
                'kode_promo' => 'potong29',
            ])
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'kode' => 'POTONG29',
                'harga_tema' => 129000,
                'potongan_promo' => 29000,
                'total_bayar' => 100000,
                'perlu_bukti' => true,
            ]);

        // Cek Promo: voucher 100% mengembalikan total_bayar = 0 & perlu_bukti = false
        $this->actingAs($client)
            ->postJson("/dashboard/undangan/{$undangan->id}/promo/cek", [
                'paket' => 'mandiri',
                'kode_promo' => $promoGratis->kode,
            ])
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'kode' => 'GRATIS100',
                'total_bayar' => 0,
                'perlu_bukti' => false,
            ]);

        // Pengajuan dengan voucher 100% (total Rp 0) diizinkan tanpa unggah bukti transfer & berstatus menunggu_verifikasi
        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'mandiri',
                'kode_promo' => 'GRATIS100',
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertSessionHas('sukses')
            ->assertSessionHas('tab_aktif', 'aktivasi');

        $transaksiGratis = Transaksi::where('undangan_id', $undangan->id)->firstOrFail();
        $this->assertSame(0, $transaksiGratis->total_bayar);
        $this->assertSame('menunggu_verifikasi', $transaksiGratis->status);
        $this->assertNull($transaksiGratis->bukti_pembayaran);

        // Saat sudah ada pengajuan menunggu verifikasi, form unggah dikunci dan pengajuan ganda ditolak
        Storage::fake('public');
        $bukti = UploadedFile::fake()->image('bukti-bayar.png', 400, 600);
        $this->actingAs($client)
            ->from("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'mandiri',
                'bukti_pembayaran' => $bukti,
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertSessionHasErrors('pembayaran');

        $this->assertSame(1, Transaksi::where('undangan_id', $undangan->id)->count());

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertOk()
            ->assertSee('Bukti Pembayaran Sudah Dikirim')
            ->assertDontSee('Pilih atau Seret Foto Bukti Transfer');

        // Setelah pengajuan pertama ditolak Admin, form terbuka kembali agar client dapat unggah bukti baru
        $admin = Pengguna::factory()->admin()->create();
        $this->actingAs($admin)
            ->patch("/admin/transaksi/{$transaksiGratis->id}/tolak", [
                'catatan_admin' => 'Voucher khusus acara tertentu.',
            ])
            ->assertRedirect();

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertOk()
            ->assertSee('Pilih atau Seret Foto Bukti Transfer')
            ->assertSee('Voucher khusus acara tertentu.');

        // Ajukan transaksi berbayar beserta bukti transfer -> langsung terkunci lagi menunggu verifikasi
        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'mandiri',
                'bukti_pembayaran' => $bukti,
            ])
            ->assertRedirect("/dashboard/undangan/{$undangan->id}/kelola");

        $transaksiBerbayar = Transaksi::where('undangan_id', $undangan->id)
            ->where('total_bayar', '>', 0)
            ->firstOrFail();

        // Unggah ulang ke invoice yang sudah memiliki bukti juga ditolak
        $this->actingAs($client)
            ->post("/dashboard/transaksi/{$transaksiBerbayar->id}/unggah-bukti", [
                'bukti_pembayaran' => UploadedFile::fake()->create('bukti-ulang.png', 100, 'image/png'),
            ])
            ->assertSessionHasErrors('bukti_pembayaran');

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertOk()
            ->assertSee('Bukti Pembayaran Sudah Dikirim')
            ->assertSee('Lihat Bukti Terkirim')
            ->assertSee('Gratis via Voucher')
            ->assertSee('Lihat Bukti')
            ->assertSee((string) $transaksiBerbayar->urlBukti(), false)
            ->assertDontSee('Pilih atau Seret Foto Bukti Transfer')
            ->assertDontSee('Pilih Foto Bukti')
            ->assertDontSee('/unggah-bukti');

        // Setelah diverifikasi lunas oleh Admin, undangan aktif & pengajuan pembayaran baru tetap terkunci
        $this->actingAs($admin)
            ->patch("/admin/transaksi/{$transaksiBerbayar->id}/verifikasi")
            ->assertRedirect();

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola?tab=aktivasi")
            ->assertOk()
            ->assertSee('Undangan Sudah Aktif')
            ->assertDontSee('Pilih atau Seret Foto Bukti Transfer');

        $this->actingAs($client)
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'paket' => 'mandiri',
                'bukti_pembayaran' => UploadedFile::fake()->create('bukti-lagi.png', 100, 'image/png'),
            ])
            ->assertSessionHasErrors('pembayaran');
    }

    public function test_tombol_bayar_dan_aktifkan_di_dashboard_membuka_modal_langsung_di_halaman_yang_sama(): void
    {
        Storage::fake('public');

        $client = Pengguna::factory()->create();
        $tema = Tema::create([
            'nama_tema' => 'Tema Modal Dashboard',
            'slug' => 'tema-modal-dashboard-'.uniqid(),
            'kategori' => 'adat',
            'lokasi_view' => 'tema.adat-jawa.index',
            'harga' => 75000,
            'aktif' => true,
        ]);

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'modal-dashboard-'.uniqid(),
            'nama_panggilan_pria' => 'Dodi',
            'nama_lengkap_pria' => 'Dodi Dwi',
            'nama_panggilan_wanita' => 'Windy',
            'nama_lengkap_wanita' => 'Windy Putri',
            'status_publikasi' => false,
        ]);

        $this->actingAs($client)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Bayar &amp; Aktifkan', false)
            ->assertSee("data-buka-modal-aktivasi=\"{$undangan->id}\"", false)
            ->assertSee("data-aktivasi-undangan-id=\"{$undangan->id}\"", false)
            ->assertSee('name="asal_halaman" value="dashboard"', false)
            ->assertDontSee(route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi']), false);

        // Pengajuan pembayaran dari modal dashboard tetap kembali ke /dashboard (tidak melempar ke halaman kelola)
        $this->actingAs($client)
            ->from('/dashboard')
            ->post("/dashboard/undangan/{$undangan->id}/transaksi", [
                'asal_halaman' => 'dashboard',
                'paket' => 'mandiri',
                'bukti_pembayaran' => UploadedFile::fake()->image('bukti-dash.png', 400, 600),
            ])
            ->assertRedirect(route('dashboard.index'))
            ->assertSessionHas('buka_aktivasi_undangan_id', $undangan->id)
            ->assertSessionHas('sukses');

        // Setelah bukti terkirim, tombol pada kartu berubah menjadi Status Bayar dan modal menampilkan ringkasan verifikasi
        $this->actingAs($client)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Status Bayar')
            ->assertSee('Bukti Pembayaran Sudah Dikirim')
            ->assertSee('Lihat Bukti Terkirim');
    }

    public function test_admin_dapat_membuatkan_undangan_untuk_client_yang_sudah_ada(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client', 'nama' => 'Dodi Client']);
        $tema = $this->buatTemaContoh();

        $this->actingAs($admin)
            ->get('/admin/undangan')
            ->assertOk()
            ->assertSee('data-buka-modal-buat-undangan', false)
            ->assertSee($client->nama)
            ->assertSee($client->email);

        // Client tidak boleh membuat undangan lewat endpoint admin
        $this->actingAs($client)
            ->post('/admin/undangan', [
                'pengguna_id' => $client->id,
                'tema_id' => $tema->id,
                'slug' => 'dilarang-client',
                'nama_panggilan_pria' => 'Dodi',
                'nama_lengkap_pria' => 'Dodi Putra',
                'nama_panggilan_wanita' => 'Windy',
                'nama_lengkap_wanita' => 'Windy Sari',
            ])
            ->assertForbidden();

        // Tidak boleh memilih akun admin sebagai pemilik undangan client
        $this->actingAs($admin)
            ->from('/admin/undangan')
            ->post('/admin/undangan', [
                'pengguna_id' => $admin->id,
                'tema_id' => $tema->id,
                'slug' => 'pemilik-admin',
                'nama_panggilan_pria' => 'Dodi',
                'nama_lengkap_pria' => 'Dodi Putra',
                'nama_panggilan_wanita' => 'Windy',
                'nama_lengkap_wanita' => 'Windy Sari',
            ])
            ->assertSessionHasErrors('pengguna_id');

        // Slug tercadang ditolak
        $this->actingAs($admin)
            ->from('/admin/undangan')
            ->post('/admin/undangan', [
                'pengguna_id' => $client->id,
                'tema_id' => $tema->id,
                'slug' => 'admin',
                'nama_panggilan_pria' => 'Dodi',
                'nama_lengkap_pria' => 'Dodi Putra',
                'nama_panggilan_wanita' => 'Windy',
                'nama_lengkap_wanita' => 'Windy Sari',
            ])
            ->assertSessionHasErrors('slug');

        // Admin berhasil membuatkan undangan draft atas nama client dan diarahkan ke editor isian
        $respon = $this->actingAs($admin)
            ->post('/admin/undangan', [
                'pengguna_id' => $client->id,
                'tema_id' => $tema->id,
                'slug' => 'Dodi & Windy',
                'nama_panggilan_pria' => 'Dodi',
                'nama_lengkap_pria' => 'Dodi Putra',
                'nama_panggilan_wanita' => 'Windy',
                'nama_lengkap_wanita' => 'Windy Sari',
            ]);

        $undangan = Undangan::where('slug', 'dodi-windy')->firstOrFail();
        $this->assertSame($client->id, $undangan->pengguna_id);
        $this->assertSame($tema->id, $undangan->tema_id);
        $this->assertFalse((bool) $undangan->status_publikasi);

        $respon->assertRedirect(route('dashboard.undangan.kelola', $undangan))
            ->assertSessionHas('sukses');

        // Slug duplikat ditolak
        $this->actingAs($admin)
            ->from('/admin/undangan')
            ->post('/admin/undangan', [
                'pengguna_id' => $client->id,
                'tema_id' => $tema->id,
                'slug' => 'dodi-windy',
                'nama_panggilan_pria' => 'Dodi',
                'nama_lengkap_pria' => 'Dodi Putra',
                'nama_panggilan_wanita' => 'Windy',
                'nama_lengkap_wanita' => 'Windy Sari',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_admin_bisa_memfilter_laporan_dan_ekspor_csv_berdasarkan_bulan(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $client = Pengguna::factory()->create(['peran' => 'client']);
        $tema = $this->buatTemaContoh();

        $bulanLalu = now()->startOfMonth()->subMonths(2);
        $bulanSekarang = now()->startOfMonth();

        $undanganLalu = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'pasangan-bulan-lalu',
            'nama_panggilan_pria' => 'Bagas',
            'nama_lengkap_pria' => 'Bagas Pratama',
            'nama_panggilan_wanita' => 'Sinta',
            'nama_lengkap_wanita' => 'Sinta Dewi',
            'status_publikasi' => true,
        ]);
        $undanganLalu->forceFill(['created_at' => $bulanLalu->copy()->addDays(5)])->save();

        $undanganKini = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'pasangan-bulan-kini',
            'nama_panggilan_pria' => 'Rafi',
            'nama_lengkap_pria' => 'Rafi Akbar',
            'nama_panggilan_wanita' => 'Nadia',
            'nama_lengkap_wanita' => 'Nadia Putri',
            'status_publikasi' => true,
        ]);
        $undanganKini->forceFill(['created_at' => $bulanSekarang->copy()->addDays(2)])->save();

        $trxLalu = Transaksi::create([
            'kode_invoice' => 'INV-BULAN-LALU-001',
            'undangan_id' => $undanganLalu->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 89000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 89000,
            'status' => 'lunas',
        ]);
        $trxLalu->forceFill(['created_at' => $bulanLalu->copy()->addDays(5)])->save();

        $trxKini = Transaksi::create([
            'kode_invoice' => 'INV-BULAN-KINI-002',
            'undangan_id' => $undanganKini->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'terima_beres',
            'harga_tema' => 129000,
            'biaya_jasa' => 50000,
            'potongan_promo' => 0,
            'total_bayar' => 179000,
            'status' => 'lunas',
        ]);
        $trxKini->forceFill(['created_at' => $bulanSekarang->copy()->addDays(2)])->save();

        $kodeBulanLalu = $bulanLalu->format('Y-m');

        // Filter laporan ke 2 bulan lalu menampilkan omzet khusus bulan tersebut (tidak tercampur bulan lain) & tautan ekspor CSV/PDF terfilter
        $this->actingAs($admin)
            ->get("/admin/laporan?bulan={$kodeBulanLalu}")
            ->assertOk()
            ->assertSee('Rp 89.000')
            ->assertDontSee('Rp 179.000')
            ->assertDontSee('Rp 268.000')
            ->assertSee($bulanLalu->translatedFormat('F Y'))
            ->assertSee("admin/laporan/ekspor?bulan={$kodeBulanLalu}", false)
            ->assertSee("admin/laporan/ekspor-pdf?bulan={$kodeBulanLalu}", false);

        // Ekspor CSV dengan ?bulan= hanya memuat transaksi bulan tersebut
        $eksporBulanLalu = $this->actingAs($admin)->get("/admin/laporan/ekspor?bulan={$kodeBulanLalu}");
        $eksporBulanLalu->assertOk();
        $isiCsvLalu = $eksporBulanLalu->streamedContent();
        $this->assertStringContainsString('INV-BULAN-LALU-001', $isiCsvLalu);
        $this->assertStringNotContainsString('INV-BULAN-KINI-002', $isiCsvLalu);

        // Ekspor PDF dengan ?bulan= mengembalikan dokumen PDF valid yang hanya memuat transaksi bulan tersebut
        $eksporPdfLalu = $this->actingAs($admin)->get("/admin/laporan/ekspor-pdf?bulan={$kodeBulanLalu}");
        $eksporPdfLalu->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $isiPdfLalu = (string) $eksporPdfLalu->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $isiPdfLalu);
        $this->assertStringContainsString('INV-BULAN-LALU-001', $isiPdfLalu);
        $this->assertStringNotContainsString('INV-BULAN-KINI-002', $isiPdfLalu);
        $this->assertStringContainsString('%%EOF', $isiPdfLalu);

        // Ekspor CSV & PDF tanpa ?bulan= memuat seluruh transaksi
        $eksporSemua = $this->actingAs($admin)->get('/admin/laporan/ekspor');
        $eksporSemua->assertOk();
        $isiCsvSemua = $eksporSemua->streamedContent();
        $this->assertStringContainsString('INV-BULAN-LALU-001', $isiCsvSemua);
        $this->assertStringContainsString('INV-BULAN-KINI-002', $isiCsvSemua);

        $eksporPdfSemua = $this->actingAs($admin)->get('/admin/laporan/ekspor-pdf');
        $eksporPdfSemua->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $isiPdfSemua = (string) $eksporPdfSemua->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $isiPdfSemua);
        $this->assertStringContainsString('INV-BULAN-LALU-001', $isiPdfSemua);
        $this->assertStringContainsString('INV-BULAN-KINI-002', $isiPdfSemua);
    }

    public function test_paket_lengkap_operasional_admin_edit_perpanjang_kuitansi_profil_dan_audit_log(): void
    {
        Storage::fake('public');

        $admin = Pengguna::factory()->admin()->create([
            'kata_sandi' => \Illuminate\Support\Facades\Hash::make('sandilama123'),
        ]);
        $client = Pengguna::factory()->create([
            'peran' => 'client',
            'nomor_wa' => '081234567890',
        ]);
        $tema = $this->buatTemaContoh();

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'uji-operasional-admin',
            'nama_panggilan_pria' => 'Dika',
            'nama_lengkap_pria' => 'Dika Saputra',
            'nama_panggilan_wanita' => 'Laras',
            'nama_lengkap_wanita' => 'Larasati Dewi',
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(2),
        ]);

        $undanganHapus = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'uji-hapus-admin',
            'nama_panggilan_pria' => 'Budi',
            'nama_lengkap_pria' => 'Budi Santoso',
            'nama_panggilan_wanita' => 'Sari',
            'nama_lengkap_wanita' => 'Sari Wulan',
            'status_publikasi' => false,
        ]);

        // 1. Perpanjang masa aktif undangan menambah dari sisa masa berlaku aktif
        $batasAwal = $undangan->berlaku_sampai->copy();
        $this->actingAs($admin)
            ->patch("/admin/undangan/{$undangan->id}/perpanjang", ['tambahan_bulan' => 6])
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertTrue($undangan->fresh()->berlaku_sampai->greaterThan($batasAwal->addMonths(5)));

        // 2. Hapus undangan dari panel admin
        $this->actingAs($admin)
            ->delete("/admin/undangan/{$undanganHapus->id}")
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertDatabaseMissing('undangan', ['id' => $undanganHapus->id]);

        // 3. Transaksi: tolak dengan alasan kustom & unduh Kuitansi PDF per invoice
        $transaksi = Transaksi::create([
            'kode_invoice' => 'INV-OPS-ADMIN-777',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 129000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 129000,
            'status' => 'menunggu_verifikasi',
        ]);

        // Dashboard menampilkan antrean verifikasi transaksi tersebut
        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Antrean Verifikasi Pembayaran')
            ->assertSee('INV-OPS-ADMIN-777')
            ->assertSee('Omzet Bulan Ini');

        $this->actingAs($admin)
            ->patch("/admin/transaksi/{$transaksi->id}/tolak", [
                'catatan_admin' => 'Nominal transfer kurang Rp 10.000 dari tagihan.',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertSame('ditolak', $transaksi->fresh()->status);
        $this->assertSame('Nominal transfer kurang Rp 10.000 dari tagihan.', $transaksi->fresh()->catatan_admin);

        $pdfInvoice = $this->actingAs($admin)->get("/admin/transaksi/{$transaksi->id}/invoice-pdf");
        $pdfInvoice->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', (string) $pdfInvoice->getContent());
        $this->assertStringContainsString('INV-OPS-ADMIN-777', (string) $pdfInvoice->getContent());

        // 4. Edit Promo & Edit Musik Latar tanpa wajib unggah ulang file audio
        $promo = Promo::create([
            'kode' => 'AWAL10',
            'nama_promo' => 'Promo Awal',
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 10,
            'kuota' => 5,
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->put("/admin/promo/{$promo->id}", [
                'kode' => 'UPDATE25',
                'nama_promo' => 'Promo Diperbarui',
                'tipe_diskon' => 'persen',
                'nilai_diskon' => 25,
                'maksimal_diskon' => 50000,
                'kuota' => 20,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertSame('UPDATE25', $promo->fresh()->kode);
        $this->assertSame(25, (int) $promo->fresh()->nilai_diskon);

        $musik = MusikLatar::create([
            'judul' => 'Lagu Awal',
            'artis' => 'Artis A',
            'kategori' => 'Romantis',
            'path_file' => 'musik/demo.mp3',
            'aktif' => true,
            'urutan' => 1,
        ]);

        $this->actingAs($admin)
            ->put("/admin/musik/{$musik->id}", [
                'judul' => 'Lagu Diperbarui',
                'artis' => 'Artis B',
                'kategori' => 'Adat Jawa',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertSame('Lagu Diperbarui', $musik->fresh()->judul);
        $this->assertSame('Adat Jawa', $musik->fresh()->kategori);

        // 5. Profil & Ganti Kata Sandi Admin Sendiri
        $this->actingAs($admin)
            ->put('/admin/profil', [
                'nama' => 'Admin Utama Baru',
                'email' => $admin->email,
                'nomor_wa' => '081999888777',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertSame('Admin Utama Baru', $admin->fresh()->nama);

        // Sandi lama salah ditolak
        $this->actingAs($admin)
            ->put('/admin/profil/sandi', [
                'sandi_saat_ini' => 'salahbanget',
                'sandi_baru' => 'sandibaru999',
                'sandi_baru_confirmation' => 'sandibaru999',
            ])
            ->assertSessionHasErrors('sandi_saat_ini', null, 'sandiAdmin');

        // Sandi lama benar berhasil diubah
        $this->actingAs($admin)
            ->put('/admin/profil/sandi', [
                'sandi_saat_ini' => 'sandilama123',
                'sandi_baru' => 'sandibaru999',
                'sandi_baru_confirmation' => 'sandibaru999',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('sandibaru999', $admin->fresh()->kata_sandi));

        // 6. Log Aktivitas Admin mencatat seluruh aksi dan dapat difilter
        $this->actingAs($admin)
            ->get('/admin/aktivitas')
            ->assertOk()
            ->assertSee('Log Aktivitas Admin')
            ->assertSee('INV-OPS-ADMIN-777')
            ->assertSee('UPDATE25')
            ->assertSee('Lagu Diperbarui');

        $this->actingAs($admin)
            ->get('/admin/aktivitas?entitas=promo')
            ->assertOk()
            ->assertSee('UPDATE25')
            ->assertDontSee('INV-OPS-ADMIN-777');
    }

    public function test_hapus_transaksi_qris_pengaturan_dan_impersonate_client(): void
    {
        Storage::fake('public');

        $admin = Pengguna::create([
            'nama' => 'Admin Impersonator',
            'email' => 'admin.imp@sesitemu.id',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'admin',
        ]);
        $adminLain = Pengguna::create([
            'nama' => 'Admin Kedua',
            'email' => 'admin2.imp@sesitemu.id',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'admin',
        ]);
        $client = Pengguna::create([
            'nama' => 'Client Uji Fitur',
            'email' => 'client.uji@sesitemu.id',
            'nomor_wa' => '081234567890',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'client',
        ]);

        $tema = $this->buatTemaContoh();
        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'uji-fitur-baru',
            'nama_panggilan_pria' => 'Bima',
            'nama_lengkap_pria' => 'Bima Putra',
            'nama_panggilan_wanita' => 'Laras',
            'nama_lengkap_wanita' => 'Laras Putri',
            'status_publikasi' => false,
        ]);

        // 1. Hapus transaksi belum lunas/ditolak menghapus baris & berkas bukti, transaksi lunas ditolak dihapus
        Storage::disk('public')->put('bukti-bayar/uji-hapus.png', 'dummy');
        $trxDitolak = Transaksi::create([
            'kode_invoice' => 'INV-HAPUS-001',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 129000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 129000,
            'status' => 'ditolak',
            'bukti_pembayaran' => 'bukti-bayar/uji-hapus.png',
        ]);
        $trxLunas = Transaksi::create([
            'kode_invoice' => 'INV-LUNAS-999',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 129000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 129000,
            'status' => 'lunas',
        ]);

        $this->actingAs($admin)
            ->delete("/admin/transaksi/{$trxDitolak->id}")
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertDatabaseMissing('transaksi', ['id' => $trxDitolak->id]);
        Storage::disk('public')->assertMissing('bukti-bayar/uji-hapus.png');

        $this->actingAs($admin)
            ->delete("/admin/transaksi/{$trxLunas->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('transaksi', ['id' => $trxLunas->id]);

        // 2. Unggah QRIS di Pengaturan tampil di halaman bayar client & bisa dihapus
        $fileQris = UploadedFile::fake()->image('qris-resmi.png', 300, 300);
        $this->actingAs($admin)
            ->put('/admin/pengaturan', [
                'nomor_wa_admin' => '6281234567890',
                'masa_aktif_bulan' => 6,
                'biaya_terima_beres' => 50000,
                'nama_bank_pembayaran' => 'BCA',
                'nomor_rekening_pembayaran' => '1234567890',
                'atas_nama_rekening' => 'SesiTemu',
                'catatan_pembayaran' => 'Transfer sesuai nominal.',
                'qris_pembayaran' => $fileQris,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $pathQris = PengaturanSesiTemu::ambil('qris_pembayaran');
        $this->assertNotSame('', $pathQris);
        Storage::disk('public')->assertExists($pathQris);
        $this->assertNotNull(PengaturanSesiTemu::infoRekening()['qris_url']);

        $this->actingAs($client)
            ->get("/dashboard/undangan/{$undangan->id}/kelola")
            ->assertOk()
            ->assertSee('Atau Scan QRIS Resmi')
            ->assertSee($pathQris);

        $this->actingAs($admin)
            ->put('/admin/pengaturan', [
                'nomor_wa_admin' => '6281234567890',
                'masa_aktif_bulan' => 6,
                'biaya_terima_beres' => 50000,
                'nama_bank_pembayaran' => 'BCA',
                'nomor_rekening_pembayaran' => '1234567890',
                'atas_nama_rekening' => 'SesiTemu',
                'catatan_pembayaran' => 'Transfer sesuai nominal.',
                'hapus_qris' => 1,
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertSame('', PengaturanSesiTemu::ambil('qris_pembayaran'));
        Storage::disk('public')->assertMissing($pathQris);

        // 3. Impersonate client: tolak sesama admin, izinkan client + banner kembali, lalu kembali ke admin
        $this->actingAs($admin)
            ->post("/admin/pengguna/{$adminLain->id}/impersonate")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame($admin->id, auth()->id());

        $this->actingAs($admin)
            ->post("/admin/pengguna/{$client->id}/impersonate")
            ->assertRedirect('/dashboard')
            ->assertSessionHas('admin_impersonator_id', $admin->id);
        $this->assertSame($client->id, auth()->id());

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Mode Admin')
            ->assertSee('Kembali ke Admin')
            ->assertSee($client->nama);

        $this->post('/kembali-ke-admin')
            ->assertRedirect('/admin/pengguna')
            ->assertSessionHas('sukses')
            ->assertSessionMissing('admin_impersonator_id');
        $this->assertSame($admin->id, auth()->id());
    }

    public function test_proteksi_hapus_musik_dan_promo_terpakai_serta_log_reset_sandi(): void
    {
        Storage::fake('public');

        $admin = Pengguna::create([
            'nama' => 'Admin Proteksi',
            'email' => 'admin.proteksi@sesitemu.id',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'admin',
        ]);
        $client = Pengguna::create([
            'nama' => 'Client Proteksi',
            'email' => 'client.proteksi@sesitemu.id',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'client',
        ]);

        $tema = $this->buatTemaContoh();

        // 1. Musik yang sedang dipakai undangan tidak boleh dihapus
        Storage::disk('public')->put('musik/dipakai.mp3', 'audio');
        $musikDipakai = MusikLatar::create([
            'judul' => 'Lagu Terpakai',
            'artis' => 'SesiTemu',
            'kategori' => 'Romantis',
            'path_file' => 'storage/musik/dipakai.mp3',
            'aktif' => true,
            'urutan' => 1,
        ]);

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'uji-proteksi-musik',
            'nama_panggilan_pria' => 'Aji',
            'nama_lengkap_pria' => 'Aji Santoso',
            'nama_panggilan_wanita' => 'Nadia',
            'nama_lengkap_wanita' => 'Nadia Putri',
            'musik_latar' => 'storage/musik/dipakai.mp3',
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(3),
        ]);

        $this->actingAs($admin)
            ->delete("/admin/musik/{$musikDipakai->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('musik_latar', ['id' => $musikDipakai->id]);
        Storage::disk('public')->assertExists('musik/dipakai.mp3');

        // Setelah tidak lagi dipakai undangan, musik bisa dihapus
        $undangan->update(['musik_latar' => null]);
        $this->actingAs($admin)
            ->delete("/admin/musik/{$musikDipakai->id}")
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertDatabaseMissing('musik_latar', ['id' => $musikDipakai->id]);
        Storage::disk('public')->assertMissing('musik/dipakai.mp3');

        // 2. Promo yang sudah tercatat di transaksi tidak boleh dihapus
        $promoDipakai = Promo::create([
            'kode' => 'TERPAKAI20',
            'nama_promo' => 'Promo Terpakai',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 20000,
            'aktif' => true,
        ]);
        $promoBebas = Promo::create([
            'kode' => 'BEBAS10',
            'nama_promo' => 'Promo Belum Dipakai',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 10000,
            'aktif' => true,
        ]);

        Transaksi::create([
            'kode_invoice' => 'INV-PROMO-GUARD-1',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'promo_id' => $promoDipakai->id,
            'paket' => 'mandiri',
            'harga_tema' => 129000,
            'biaya_jasa' => 0,
            'potongan_promo' => 20000,
            'total_bayar' => 109000,
            'status' => 'lunas',
        ]);

        $this->actingAs($admin)
            ->delete("/admin/promo/{$promoDipakai->id}")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('promo', ['id' => $promoDipakai->id]);

        $this->actingAs($admin)
            ->delete("/admin/promo/{$promoBebas->id}")
            ->assertRedirect()
            ->assertSessionHas('sukses');
        $this->assertDatabaseMissing('promo', ['id' => $promoBebas->id]);

        // 3. Reset sandi pengguna tercatat ke log aktivitas admin
        $this->actingAs($admin)
            ->patch("/admin/pengguna/{$client->id}/reset-sandi", [
                'kata_sandi_baru' => 'sandibaru1234',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('log_aktivitas_admin', [
            'admin_id' => $admin->id,
            'aksi' => 'ganti_sandi',
            'entitas' => 'pengguna',
            'entitas_id' => $client->id,
        ]);

        // 4. Halaman undangan menampilkan modal perpanjang durasi custom
        $this->actingAs($admin)
            ->get('/admin/undangan')
            ->assertOk()
            ->assertSee('Perpanjang Masa Aktif')
            ->assertSee('tambahan_bulan');
    }

    public function test_signed_url_kuitansi_pdf_tampil_di_pesan_wa_lunas_dan_aman_diakses_publik(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Kuitansi',
            'email' => 'admin.kuitansi@sesitemu.id',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'admin',
        ]);
        $client = Pengguna::create([
            'nama' => 'Client Kuitansi',
            'email' => 'client.kuitansi@sesitemu.id',
            'nomor_wa' => '081234567890',
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => 'client',
        ]);

        $tema = $this->buatTemaContoh();
        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => 'uji-kuitansi-wa',
            'nama_panggilan_pria' => 'Fajar',
            'nama_lengkap_pria' => 'Fajar Nugroho',
            'nama_panggilan_wanita' => 'Siti',
            'nama_lengkap_wanita' => 'Siti Rahma',
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(6),
        ]);

        $trxLunas = Transaksi::create([
            'kode_invoice' => 'INV-SIGNED-LUNAS-1',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 129000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 129000,
            'status' => 'lunas',
            'diverifikasi_oleh' => $admin->id,
            'diverifikasi_pada' => now(),
        ]);

        $trxPending = Transaksi::create([
            'kode_invoice' => 'INV-SIGNED-PENDING-2',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 129000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 129000,
            'status' => 'menunggu_verifikasi',
        ]);

        $urlKuitansi = $trxLunas->urlKuitansiPublik();
        $this->assertNotNull($urlKuitansi);
        $this->assertNull($trxPending->urlKuitansiPublik());

        // Tanpa signature ditolak (403)
        $this->get("/kuitansi/{$trxLunas->id}")->assertForbidden();

        // Signed URL untuk transaksi belum lunas tidak tersedia (404)
        $urlPendingSigned = \Illuminate\Support\Facades\URL::signedRoute('transaksi.kuitansi-publik', ['transaksi' => $trxPending->id]);
        $this->get($urlPendingSigned)->assertNotFound();

        // Signed URL transaksi lunas bisa dibuka tamu tanpa login & mengembalikan PDF valid
        $resPdf = $this->get($urlKuitansi);
        $resPdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', (string) $resPdf->getContent());
        $this->assertStringContainsString('INV-SIGNED-LUNAS-1', (string) $resPdf->getContent());

        // Halaman admin transaksi menyertakan link Kuitansi PDF pada pesan WA transaksi lunas
        $this->actingAs($admin)
            ->get('/admin/transaksi')
            ->assertOk()
            ->assertSee('Kuitansi PDF:')
            ->assertSee(rawurlencode($urlKuitansi), false);
    }
}
