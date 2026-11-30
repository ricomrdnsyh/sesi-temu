<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Promo;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Support\Pdf\PembuatMatriksQr;
use App\Support\PembuatPdfInvoice;
use App\Support\PengaturanSesiTemu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class KuitansiQrVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    private function buatPengguna(string $peran, string $email, string $nama, ?string $nomorWa = null): Pengguna
    {
        return Pengguna::create([
            'nama' => $nama,
            'email' => $email,
            'nomor_wa' => $nomorWa,
            'kata_sandi' => Hash::make('rahasia123'),
            'peran' => $peran,
        ]);
    }

    private function buatTema(): Tema
    {
        return Tema::create([
            'nama_tema' => 'Adat Jawa Keraton',
            'slug' => 'adat-jawa-keraton',
            'kategori' => 'adat',
            'tier' => 'premium',
            'harga' => 71200,
            'lokasi_view' => 'tema.adat-jawa.index',
            'aktif' => true,
        ]);
    }

    private function buatUndangan(Pengguna $client, Tema $tema, string $slug = 'dodi-windy'): Undangan
    {
        return Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'slug' => $slug,
            'nama_panggilan_pria' => 'Dodi',
            'nama_lengkap_pria' => 'Dodi Dwi Riskianto',
            'nama_panggilan_wanita' => 'Windy',
            'nama_lengkap_wanita' => 'Windy Lestari',
            'status_publikasi' => true,
            'berlaku_sampai' => now()->addMonths(12),
        ]);
    }

    public function test_admin_dapat_mengatur_nama_dan_jabatan_penanda_tangan_kuitansi(): void
    {
        $admin = $this->buatPengguna('admin', 'admin.ttd@sesitemu.id', 'Admin Utama');

        $this->actingAs($admin)
            ->get(route('admin.pengaturan.index'))
            ->assertOk()
            ->assertSee('Tanda Tangan Elektronik Kuitansi (QR Code)')
            ->assertSee('nama_penanda_tangan_kuitansi', false)
            ->assertSee('jabatan_penanda_tangan_kuitansi', false);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), [
                'nomor_wa_admin' => '6285712345678',
                'masa_aktif_bulan' => 12,
                'biaya_terima_beres' => 50000,
                'nama_bank_pembayaran' => 'SEABANK',
                'nomor_rekening_pembayaran' => '901234567890',
                'atas_nama_rekening' => 'SesiTemu Digital',
                'catatan_pembayaran' => 'Kirim bukti transfer via dashboard.',
                'nama_penanda_tangan_kuitansi' => 'Rico Mardiansyah',
                'jabatan_penanda_tangan_kuitansi' => 'Founder & Finance SesiTemu',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $ttd = PengaturanSesiTemu::penandaTanganKuitansi();
        $this->assertSame('Rico Mardiansyah', $ttd['nama']);
        $this->assertSame('Founder & Finance SesiTemu', $ttd['jabatan']);

        // Pembaruan pengaturan lain tanpa menyertakan field TTD tidak menghapus konfigurasi TTD tersimpan
        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), [
                'nomor_wa_admin' => '6285712345678',
                'masa_aktif_bulan' => 6,
                'biaya_terima_beres' => 45000,
                'nama_bank_pembayaran' => 'BCA',
                'nomor_rekening_pembayaran' => '1234567890',
                'atas_nama_rekening' => 'SesiTemu Digital',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $ttdSetelahUpdate = PengaturanSesiTemu::penandaTanganKuitansi();
        $this->assertSame('Rico Mardiansyah', $ttdSetelahUpdate['nama']);
        $this->assertSame('Founder & Finance SesiTemu', $ttdSetelahUpdate['jabatan']);
    }

    public function test_pdf_kuitansi_lunas_memuat_qr_vektor_tautan_verifikasi_dan_penanda_tangan_sedangkan_non_lunas_tidak(): void
    {
        PengaturanSesiTemu::simpanBulk([
            'nama_penanda_tangan_kuitansi' => 'Rico Mardiansyah',
            'jabatan_penanda_tangan_kuitansi' => 'Head of Finance SesiTemu',
        ]);

        $admin = $this->buatPengguna('admin', 'verifikator@sesitemu.id', 'Admin Verifikator');
        $client = $this->buatPengguna('client', 'dodi@gmail.com', 'Dodi Dwi Riskianto', '081234567472');
        $tema = $this->buatTema();
        $undangan = $this->buatUndangan($client, $tema);

        $promo = Promo::create([
            'kode' => 'NOVBERKAH',
            'nama_promo' => 'Promo November Berkah',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 25000,
            'aktif' => true,
        ]);

        $trxLunas = Transaksi::create([
            'kode_invoice' => 'INV-20261130-QR01',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'promo_id' => $promo->id,
            'paket' => 'terima_beres',
            'harga_tema' => 71200,
            'biaya_jasa' => 50000,
            'potongan_promo' => 25000,
            'total_bayar' => 96200,
            'status' => 'lunas',
            'catatan_admin' => 'Pembayaran diterima penuh dan data undangan telah dilengkapi oleh tim SesiTemu.',
            'diverifikasi_oleh' => $admin->id,
            'diverifikasi_pada' => now(),
        ]);

        $urlVerifikasi = $trxLunas->urlVerifikasiKuitansi();
        $this->assertNotNull($urlVerifikasi);

        $matriks = PembuatMatriksQr::buat($urlVerifikasi);
        $this->assertGreaterThanOrEqual(21, count($matriks));
        $this->assertSame(count($matriks), count($matriks[0]));

        $adaGelap = false;
        $adaTerang = false;
        foreach ($matriks as $baris) {
            foreach ($baris as $sel) {
                if ($sel) {
                    $adaGelap = true;
                } else {
                    $adaTerang = true;
                }
            }
        }
        $this->assertTrue($adaGelap && $adaTerang);

        $pdfLunas = PembuatPdfInvoice::buat($trxLunas);
        $this->assertStringStartsWith('%PDF-1.4', $pdfLunas);
        $this->assertStringContainsString('Disahkan secara elektronik,', $pdfLunas);
        $this->assertStringContainsString('VERIFIKASI KEASLIAN DOKUMEN', $pdfLunas);
        $this->assertStringContainsString($trxLunas->kodeVerifikasiDokumen(), $pdfLunas);
        $this->assertStringContainsString('Rico Mardiansyah', $pdfLunas);
        $this->assertStringContainsString('Head of Finance SesiTemu', $pdfLunas);
        $this->assertStringNotContainsString('Admin Verifikator', $pdfLunas);
        $this->assertStringContainsString('/Subtype /Link', $pdfLunas);
        $this->assertStringContainsString('/URI ('.$urlVerifikasi.')', $pdfLunas);
        $this->assertStringContainsString('0.122 0.231 0.180 rg', $pdfLunas);

        $trxBelumLunas = Transaksi::create([
            'kode_invoice' => 'INV-20261130-QR02',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 71200,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 71200,
            'status' => 'menunggu_pembayaran',
        ]);

        $this->assertNull($trxBelumLunas->urlVerifikasiKuitansi());

        $pdfBelumLunas = PembuatPdfInvoice::buat($trxBelumLunas);
        $this->assertStringStartsWith('%PDF-1.4', $pdfBelumLunas);
        $this->assertStringNotContainsString('Disahkan secara elektronik,', $pdfBelumLunas);
        $this->assertStringNotContainsString('VERIFIKASI KEASLIAN DOKUMEN', $pdfBelumLunas);
        $this->assertStringNotContainsString('/Subtype /Link', $pdfBelumLunas);
    }

    public function test_halaman_verifikasi_qr_kuitansi_valid_menjaga_privasi_dan_menolak_tautan_tidak_sah(): void
    {
        PengaturanSesiTemu::simpanBulk([
            'nama_penanda_tangan_kuitansi' => 'Rico Mardiansyah',
            'jabatan_penanda_tangan_kuitansi' => 'Finance Lead SesiTemu',
        ]);

        $admin = $this->buatPengguna('admin', 'admin.verif@sesitemu.id', 'Admin Pemeriksa');
        $client = $this->buatPengguna('client', 'dodi@gmail.com', 'Dodi Dwi Riskianto', '081234567472');
        $tema = $this->buatTema();
        $undangan = $this->buatUndangan($client, $tema);

        $trxLunas = Transaksi::create([
            'kode_invoice' => 'INV-20261130-VERIF',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 71200,
            'biaya_jasa' => 0,
            'potongan_promo' => 25000,
            'total_bayar' => 46200,
            'status' => 'lunas',
            'diverifikasi_oleh' => $admin->id,
            'diverifikasi_pada' => now(),
        ]);

        $trxPending = Transaksi::create([
            'kode_invoice' => 'INV-20261130-PEND',
            'undangan_id' => $undangan->id,
            'pengguna_id' => $client->id,
            'tema_id' => $tema->id,
            'paket' => 'mandiri',
            'harga_tema' => 71200,
            'biaya_jasa' => 0,
            'potongan_promo' => 0,
            'total_bayar' => 71200,
            'status' => 'menunggu_verifikasi',
        ]);

        $urlVerifikasi = $trxLunas->urlVerifikasiKuitansi();
        $this->assertNotNull($urlVerifikasi);

        $responsValid = $this->get($urlVerifikasi);
        $responsValid
            ->assertOk()
            ->assertSee('Dokumen Asli &amp; Terverifikasi', false)
            ->assertSee('Kuitansi Pembayaran Sah')
            ->assertSee('INV-20261130-VERIF')
            ->assertSee($trxLunas->kodeVerifikasiDokumen())
            ->assertSee('Dodi Dwi Riskianto')
            ->assertSee('Dodi &amp; Windy', false)
            ->assertSee('Adat Jawa Keraton')
            ->assertSee('Rp 46.200')
            ->assertSee('Rico Mardiansyah')
            ->assertSee('Finance Lead SesiTemu')
            ->assertDontSee('Admin Pemeriksa')
            ->assertSee('do***@gmail.com')
            ->assertSee('+62812••••472')
            ->assertDontSee('dodi@gmail.com')
            ->assertDontSee('081234567472')
            ->assertSee('Buka / Unduh PDF Kuitansi Asli')
            ->assertSee($trxLunas->urlKuitansiPublik(), false);

        $this->assertStringContainsString('no-store', (string) $responsValid->headers->get('Cache-Control'));

        // Tanpa signature ditolak dengan halaman verifikasi tidak valid (403)
        $this->get("/kuitansi/{$trxLunas->id}/verifikasi")
            ->assertForbidden()
            ->assertSee('Dokumen Kuitansi Tidak Valid')
            ->assertDontSee('INV-20261130-VERIF')
            ->assertDontSee('Dodi Dwi Riskianto');

        // Signature dimodifikasi ditolak (403)
        $this->get("/kuitansi/{$trxLunas->id}/verifikasi?signature=signaturepalsu12345")
            ->assertForbidden()
            ->assertSee('Dokumen Kuitansi Tidak Valid')
            ->assertDontSee('INV-20261130-VERIF');

        // Signed URL valid tapi transaksi belum lunas ditolak (404)
        $urlPendingSigned = URL::signedRoute('transaksi.verifikasi-kuitansi', ['transaksi' => $trxPending->id]);
        $this->get($urlPendingSigned)
            ->assertNotFound()
            ->assertSee('Dokumen Kuitansi Tidak Valid')
            ->assertDontSee('INV-20261130-PEND');

        // Signed URL valid tapi transaksi tidak ditemukan (404)
        $urlTidakAda = URL::signedRoute('transaksi.verifikasi-kuitansi', ['transaksi' => 999999]);
        $this->get($urlTidakAda)
            ->assertNotFound()
            ->assertSee('Dokumen Kuitansi Tidak Valid');
    }
}
