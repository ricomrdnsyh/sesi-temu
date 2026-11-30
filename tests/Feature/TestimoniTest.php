<?php

namespace Tests\Feature;

use App\Models\LogAktivitasAdmin;
use App\Models\Pengguna;
use App\Models\Tema;
use App\Models\Testimoni;
use App\Models\Transaksi;
use App\Models\Undangan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TestimoniTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(string $peran = 'client', string $email = 'client@example.com', string $nama = 'Dodi & Windy'): Pengguna
    {
        return Pengguna::create([
            'nama' => $nama,
            'email' => $email,
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => $peran,
        ]);
    }

    private function buatTema(string $nama = 'Adat Jawa Keraton', string $slug = 'adat-jawa'): Tema
    {
        return Tema::create([
            'nama_tema' => $nama,
            'slug' => $slug,
            'kategori' => 'adat',
            'tier' => 'premium',
            'harga' => 89000,
            'lokasi_view' => 'tema.adat-jawa.index',
            'aktif' => true,
        ]);
    }

    private function buatUndangan(Pengguna $pengguna, Tema $tema, bool $aktif = true, string $slug = 'dodi-windy'): Undangan
    {
        return Undangan::create([
            'pengguna_id' => $pengguna->id,
            'tema_id' => $tema->id,
            'slug' => $slug,
            'nama_panggilan_pria' => 'Dodi',
            'nama_lengkap_pria' => 'Dodi Saputra',
            'nama_panggilan_wanita' => 'Windy',
            'nama_lengkap_wanita' => 'Windy Lestari',
            'status_publikasi' => $aktif,
            'berlaku_sampai' => $aktif ? now()->addMonths(12) : null,
        ]);
    }

    public function test_landing_menyembunyikan_seksi_testimoni_saat_belum_ada_testimoni_tayang(): void
    {
        $this->buatTema();
        Testimoni::bersihkanCache();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('id="testimoni"', false)
            ->assertDontSee('Kata Pasangan SesiTemu');
    }

    public function test_client_hanya_draft_tidak_bisa_kirim_testimoni_dan_modal_tidak_otomatis_muncul(): void
    {
        $tema = $this->buatTema();
        $client = $this->buatPengguna();
        $undangan = $this->buatUndangan($client, $tema, false, 'draft-client');

        $this->actingAs($client)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertDontSee('data-modal-testimoni-client', false);

        $this->actingAs($client)
            ->get(route('dashboard.katalog'))
            ->assertOk()
            ->assertDontSee('data-modal-testimoni-client', false);

        $this->actingAs($client)
            ->get(route('dashboard.undangan.kelola', $undangan))
            ->assertOk()
            ->assertDontSee('data-modal-testimoni-client', false);

        $this->actingAs($client)
            ->get(route('dashboard.profil.tampil'))
            ->assertOk()
            ->assertSee('id="testimoni-saya"', false)
            ->assertDontSee('data-modal-testimoni-client', false)
            ->assertSee('Testimoni Terbuka Setelah Undangan Aktif');

        $this->actingAs($client)
            ->from(route('dashboard.index'))
            ->post(route('dashboard.testimoni.simpan'), [
                'nama_tampilan' => 'Dodi & Windy',
                'rating' => 5,
                'isi' => 'Undangan sangat bagus dan mudah dibagikan ke tamu undangan kami.',
            ])
            ->assertRedirect(route('dashboard.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('testimoni', 0);
    }

    public function test_client_aktif_kirim_dan_edit_testimoni_via_modal_lalu_kembali_ke_moderasi(): void
    {
        $tema = $this->buatTema();
        $client = $this->buatPengguna();
        $undangan = $this->buatUndangan($client, $tema, true, 'dodi-windy');

        foreach ([
            route('dashboard.index'),
            route('dashboard.katalog'),
            route('dashboard.undangan.kelola', $undangan),
            route('dashboard.undangan.tamu', $undangan),
            route('dashboard.undangan.rsvp', $undangan),
        ] as $urlHalaman) {
            $this->actingAs($client)
                ->get($urlHalaman)
                ->assertOk()
                ->assertSee('data-modal-testimoni-client', false)
                ->assertSee('"autoBuka":true', false)
                ->assertSee('data-tunda-testimoni', false)
                ->assertSee('Isi Nanti')
                ->assertDontSee('sesitemu_tunda_testimoni')
                ->assertDontSee('setelah disetujui Admin');
        }

        $this->actingAs($client)
            ->get(route('dashboard.profil.tampil'))
            ->assertOk()
            ->assertSee('id="testimoni-saya"', false)
            ->assertDontSee('data-modal-testimoni-client', false)
            ->assertDontSee('setelah disetujui Admin')
            ->assertDontSee('Menunggu Moderasi')
            ->assertDontSee('antrean peninjauan Admin');

        $this->actingAs($client)
            ->from(route('dashboard.undangan.kelola', $undangan))
            ->post(route('dashboard.testimoni.simpan'), [
                'undangan_id' => $undangan->id,
                'nama_tampilan' => 'Dodi & Windy',
                'rating' => 5,
                'isi' => 'Desain adat jawanya elegan banget, tamu kami sangat terpukau dan RSVP rapi.',
            ])
            ->assertRedirect(route('dashboard.undangan.kelola', $undangan))
            ->assertSessionHas('sukses');

        $testimoni = Testimoni::firstOrFail();
        $this->assertSame($client->id, $testimoni->pengguna_id);
        $this->assertSame($undangan->id, $testimoni->undangan_id);
        $this->assertSame($tema->id, $testimoni->tema_id);
        $this->assertSame('menunggu', $testimoni->status);
        $this->assertSame('client', $testimoni->sumber);
        $this->assertSame('DW', $testimoni->inisialNama());

        foreach ([
            route('dashboard.index'),
            route('dashboard.katalog'),
            route('dashboard.undangan.kelola', $undangan),
            route('dashboard.undangan.tamu', $undangan),
            route('dashboard.undangan.rsvp', $undangan),
        ] as $urlHalaman) {
            $this->actingAs($client)
                ->get($urlHalaman)
                ->assertOk()
                ->assertDontSee('data-modal-testimoni-client', false);
        }

        $this->actingAs($client)
            ->get(route('dashboard.profil.tampil'))
            ->assertOk()
            ->assertSee('Dodi &amp; Windy', false)
            ->assertDontSee('Menunggu Moderasi')
            ->assertDontSee('antrean peninjauan Admin');

        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('id="testimoni"', false);

        $testimoni->update([
            'status' => 'disetujui',
            'disetujui_pada' => now(),
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('id="testimoni"', false)
            ->assertSee('Dodi &amp; Windy', false)
            ->assertSee('Adat Jawa Keraton')
            ->assertSee('Desain adat jawanya elegan banget');

        $this->actingAs($client)
            ->from(route('dashboard.profil.tampil'))
            ->post(route('dashboard.testimoni.simpan'), [
                'undangan_id' => $undangan->id,
                'nama_tampilan' => 'Dodi & Windy (Edit)',
                'rating' => 4,
                'isi' => 'Saya perbarui ulasan: semua fitur lengkap dan admin sangat responsif membantu.',
            ])
            ->assertRedirect(route('dashboard.profil.tampil'))
            ->assertSessionHas('sukses');

        $testimoni->refresh();
        $this->assertSame('menunggu', $testimoni->status);
        $this->assertNull($testimoni->disetujui_pada);
        $this->assertSame(4, $testimoni->rating);
        $this->assertDatabaseCount('testimoni', 1);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('id="testimoni"', false);
    }

    public function test_client_tidak_bisa_menyisipkan_undangan_milik_orang_lain_dan_transaksi_lunas_tetap_layak(): void
    {
        $tema = $this->buatTema();
        $clientA = $this->buatPengguna('client', 'a@example.com', 'Client A');
        $clientB = $this->buatPengguna('client', 'b@example.com', 'Client B');

        $undanganLunasKedaluwarsa = Undangan::create([
            'pengguna_id' => $clientA->id,
            'tema_id' => $tema->id,
            'slug' => 'acara-selesai',
            'nama_panggilan_pria' => 'Budi',
            'nama_lengkap_pria' => 'Budi Santoso',
            'nama_panggilan_wanita' => 'Siti',
            'nama_lengkap_wanita' => 'Siti Aminah',
            'status_publikasi' => false,
            'berlaku_sampai' => now()->subDays(5),
        ]);

        Transaksi::create([
            'kode_invoice' => 'INV-20261130-TEST',
            'undangan_id' => $undanganLunasKedaluwarsa->id,
            'pengguna_id' => $clientA->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 89000,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 89000,
            'status' => 'lunas',
            'diverifikasi_pada' => now()->subMonths(13),
        ]);

        $undanganOrangLain = $this->buatUndangan($clientB, $tema, true, 'milik-b');

        $this->actingAs($clientA)
            ->post(route('dashboard.testimoni.simpan'), [
                'undangan_id' => $undanganOrangLain->id,
                'nama_tampilan' => 'Budi & Siti',
                'rating' => 5,
                'isi' => 'Mencoba memilih undangan milik akun lain harus ditolak validasi.',
            ])
            ->assertSessionHasErrors('undangan_id');

        $this->actingAs($clientA)
            ->post(route('dashboard.testimoni.simpan'), [
                'undangan_id' => $undanganLunasKedaluwarsa->id,
                'nama_tampilan' => 'Budi & Siti',
                'rating' => 5,
                'isi' => 'Walaupun acara sudah selesai, pengalaman memakai SesiTemu sangat memuaskan.',
            ])
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('testimoni', [
            'pengguna_id' => $clientA->id,
            'undangan_id' => $undanganLunasKedaluwarsa->id,
            'status' => 'menunggu',
        ]);
    }

    public function test_admin_crud_moderasi_unggulan_dan_cache_landing_berjalan_serta_client_ditolak(): void
    {
        $tema1 = $this->buatTema('Adat Jawa Keraton', 'adat-jawa');
        $tema2 = $this->buatTema('Rustic Floral', 'rustic-floral');
        $admin = $this->buatPengguna('admin', 'admin@example.com', 'Admin Utama');
        $client = $this->buatPengguna('client', 'client@example.com', 'Raka');
        $undangan = $this->buatUndangan($client, $tema1, true, 'raka-sari');

        $this->actingAs($client)
            ->get(route('admin.testimoni.index'))
            ->assertForbidden();

        $testimoniClient = Testimoni::create([
            'pengguna_id' => $client->id,
            'undangan_id' => $undangan->id,
            'tema_id' => $tema1->id,
            'nama_tampilan' => 'Raka & Sari',
            'rating' => 5,
            'isi' => 'Tampilan undangan sangat halus di HP dan fitur kirim WhatsApp praktis sekali.',
            'status' => 'menunggu',
            'sumber' => 'client',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.testimoni.index'))
            ->assertOk()
            ->assertSee('Manajemen Testimoni')
            ->assertSee('Raka &amp; Sari', false);

        $this->actingAs($admin)
            ->post(route('admin.testimoni.store'), [
                'nama_tampilan' => 'Dimas & Jihan',
                'keterangan' => 'Surabaya',
                'tema_id' => $tema2->id,
                'rating' => 5,
                'isi' => 'Admin sangat membantu dari awal pilih tema sampai undangan siap disebar ke keluarga.',
                'status' => 'disetujui',
                'unggulan' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->actingAs($admin)
            ->post(route('admin.testimoni.store'), [
                'nama_tampilan' => 'Bagas & Nadia',
                'keterangan' => 'Bandung',
                'tema_id' => $tema1->id,
                'rating' => 4,
                'isi' => 'Proses cepat, tema terlihat eksklusif dan banyak tamu memuji desainnya.',
                'status' => 'disetujui',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertDatabaseCount('testimoni', 3);

        $this->actingAs($admin)
            ->patch(route('admin.testimoni.status', $testimoniClient), [
                'status' => 'disetujui',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertTrue(Cache::missing(Testimoni::CACHE_LANDING_KEY));

        $responsLanding = $this->get(route('beranda'))->assertOk();
        $responsLanding
            ->assertSee('id="testimoni"', false)
            ->assertSee('data-testimoni-carousel', false)
            ->assertSeeInOrder(['id="keunggulan"', 'id="testimoni"', 'id="katalog-tema"'], false)
            ->assertSeeInOrder(['Dimas &amp; Jihan', 'Raka &amp; Sari'], false)
            ->assertSee('3 ulasan terverifikasi');

        $testimoniManual = Testimoni::where('nama_tampilan', 'Dimas & Jihan')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.testimoni.update', $testimoniManual), [
                'nama_tampilan' => 'Dimas & Jihan Official',
                'keterangan' => 'Surabaya · Terima Beres',
                'tema_id' => $tema2->id,
                'rating' => 5,
                'isi' => 'Pelayanan sangat ramah, hasil undangan memuaskan dan cepat selesai.',
                'status' => 'disetujui',
                'unggulan' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->actingAs($admin)
            ->patch(route('admin.testimoni.unggulan', $testimoniManual))
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertFalse($testimoniManual->fresh()->unggulan);

        $this->actingAs($admin)
            ->patch(route('admin.testimoni.status', $testimoniClient), [
                'status' => 'disembunyikan',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->flushSession();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Dimas &amp; Jihan Official', false)
            ->assertDontSee('Raka &amp; Sari', false)
            ->assertDontSee('Tampilan undangan sangat halus di HP')
            ->assertSee('2 ulasan terverifikasi');

        $this->actingAs($admin)
            ->delete(route('admin.testimoni.destroy', $testimoniManual))
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('testimoni', ['id' => $testimoniManual->id]);

        $this->assertTrue(
            LogAktivitasAdmin::where('entitas', 'testimoni')->count() >= 6
        );
    }

    public function test_halaman_semua_testimoni_publik_paginasi_filter_rating_dan_slug_tercadang(): void
    {
        $this->assertTrue(Undangan::adalahSlugTercadang('testimoni'));

        $tema = $this->buatTema();

        for ($i = 1; $i <= 14; $i++) {
            Testimoni::create([
                'tema_id' => $tema->id,
                'nama_tampilan' => "Pasangan Ke {$i}",
                'rating' => $i <= 13 ? 5 : 4,
                'isi' => "Pengalaman sangat memuaskan sekali saat membuat undangan digital pasangan ke {$i}.",
                'status' => 'disetujui',
                'unggulan' => $i === 1,
                'sumber' => 'admin',
                'disetujui_pada' => now()->subMinutes(15 - $i),
            ]);
        }

        Testimoni::create([
            'tema_id' => $tema->id,
            'nama_tampilan' => 'Pasangan Belum Disetujui',
            'rating' => 5,
            'isi' => 'Testimoni ini masih menunggu moderasi dan tidak boleh tampil publik.',
            'status' => 'menunggu',
            'sumber' => 'admin',
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Lihat semua testimoni')
            ->assertSee(route('halaman.testimoni'), false);

        $this->get(route('halaman.testimoni'))
            ->assertOk()
            ->assertSee('Pasangan Ke 1')
            ->assertSee('14 ulasan terverifikasi')
            ->assertDontSee('Pasangan Belum Disetujui')
            ->assertSee('?page=2', false);

        $this->get(route('halaman.testimoni', ['page' => 2]))
            ->assertOk()
            ->assertSee('Pasangan Ke 2');

        $this->get(route('halaman.testimoni', ['rating' => 4]))
            ->assertOk()
            ->assertSee('Pasangan Ke 14')
            ->assertDontSee('Pasangan Ke 2');
    }
}
