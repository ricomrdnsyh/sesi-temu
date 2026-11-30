# Desain Fitur TTD QR Code Kuitansi & Halaman Verifikasi

Tanggal: 2026-11-30
Status: Disetujui untuk implementasi

## 1. Tujuan
Menambahkan **Tanda Tangan Elektronik berbasis QR Code** pada PDF Kuitansi Pembayaran berstatus `lunas`, beserta **Halaman Verifikasi Publik** yang dibuka ketika QR Code dipindai atau diklik, serta pengaturan **Nama & Jabatan Penanda Tangan** di Panel Admin.

## 2. Keputusan Desain
1. **Ruang lingkup QR TTD**: Hanya tampil pada PDF dengan status `lunas` (Kuitansi Pembayaran). Invoice tagihan (`menunggu_pembayaran`, `menunggu_verifikasi`, `ditolak`) tetap tampil tanpa blok TTD QR.
2. **Penanda tangan tetap via Pengaturan Admin**: Disimpan pada tabel `pengaturan_platform` (tanpa migrasi baru) melalui `PengaturanSesiTemu`:
   - `nama_penanda_tangan_kuitansi` (bawaan: `Tim Keuangan SesiTemu`)
   - `jabatan_penanda_tangan_kuitansi` (bawaan: `Finance & Operations SesiTemu`)
3. **Generator QR Code**: Paket `chillerlan/php-qrcode` menghasilkan matriks ISO/IEC 18004 (ECC Level M) secara offline. Matriks digambar langsung sebagai vektor (`re f`) di `PembuatPdfInvoice` dalam warna hijau tua editorial `#1F3B2E`, lengkap dengan anotasi tautan klik (`/Annots` `/URI`) menuju URL verifikasi bertanda tangan.
4. **Halaman Verifikasi QR (`GET /kuitansi/{transaksi}/verifikasi`)**:
   - Berada di bawah prefix `kuitansi` yang sudah terdaftar di `Undangan::SLUG_TERCADANG`.
   - Menggunakan `URL::signedRoute('transaksi.verifikasi-kuitansi', ['transaksi' => $transaksi->id])` dengan validasi signature eksplisit di controller agar tautan yang tidak valid/dimodifikasi atau transaksi belum lunas menampilkan halaman status **Verifikasi Tidak Valid** yang resmi (HTTP 403/404) alih-alih halaman galat mentah.
   - Menampilkan Sertifikat Keaslian lengkap dengan privasi terjaga: status *Dokumen Asli & Terverifikasi*, nomor invoice, kode verifikasi 12 karakter (`HMAC-SHA256`), tanggal terbit & verifikasi, nama client, email & nomor WhatsApp yang disamarkan sebagian, detail undangan & tema, rincian nominal + Total Bayar, pengesahan resmi (nama & jabatan penanda tangan + nama verifikator), serta tombol buka/unduh PDF Kuitansi Asli.

## 3. Komponen yang Diubah / Ditambahkan
- `composer.json` & `composer.lock`: Tambah `chillerlan/php-qrcode`.
- `app/Support/PengaturanSesiTemu.php`: Tambah nilai bawaan & helper `penandaTanganKuitansi()`.
- `app/Http/Controllers/Admin/AdminPengaturanController.php` & `resources/views/admin/pengaturan/index.blade.php`: Form & validasi nama + jabatan penanda tangan kuitansi.
- `app/Models/Transaksi.php`: Tambah `urlVerifikasiKuitansi()`, `kodeVerifikasiDokumen()`, serta helper masking privasi `emailTersamarkan()` dan `nomorWaTersamarkan()`.
- `app/Support/Pdf/PembuatMatriksQr.php`: Wrapper tipis di atas `chillerlan/php-qrcode` yang mengembalikan matriks boolean 2D teruji.
- `app/Support/PembuatPdfInvoice.php`: Render blok TTD Elektronik (QR vektor + tautan klik `/URI` + nama/jabatan penanda tangan + kode verifikasi) khusus untuk kuitansi `lunas`, dengan tata letak dua kolom yang aman untuk 1 halaman A4 termasuk saat ada Paket Terima Beres, Promo, dan Catatan Admin.
- `routes/web.php` & `app/Http/Controllers/Admin/AdminTransaksiController.php`: Route & aksi `verifikasiKuitansiPublik(Request $request, int $transaksi)`.
- `resources/views/kuitansi-verifikasi.blade.php`: Halaman verifikasi QR publik (kondisi valid & tidak valid) serasi dengan navbar dan footer publik SesiTemu.
- `tests/Feature/KuitansiQrVerifikasiTest.php`: Pengujian menyeluruh (pengaturan penanda tangan, QR pada PDF lunas vs non-lunas, verifikasi valid, masking privasi, penolakan signature tidak valid / non-lunas).
