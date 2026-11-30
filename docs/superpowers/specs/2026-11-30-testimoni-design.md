# Desain Fitur Testimoni SesiTemu

Tanggal: 2026-11-30
Status: Disetujui (mulai kosongan tanpa seeder contoh)

## 1. Tujuan
Menambahkan sistem testimoni terintegrasi di SesiTemu:
1. Client yang login dan memiliki undangan aktif/lunas dapat mengirim dan memperbarui testimoni dari akunnya.
2. Admin dapat memantau, memoderasi (setujui/sembunyikan/unggulan), mengedit, menghapus, dan menambahkan testimoni manual melalui Panel Admin.
3. Testimoni berstatus disetujui ditampilkan pada halaman landing (`beranda.blade.php`) dan otomatis disembunyikan apabila belum ada testimoni tayang.

## 2. Skema Database (`testimoni`)
- `id` (PK)
- `pengguna_id` (nullable FK -> `pengguna.id`, `nullOnDelete`, `unique`) — maks. 1 testimoni per akun client, memperbolehkan banyak testimoni manual Admin (`null`).
- `undangan_id` (nullable FK -> `undangan.id`, `nullOnDelete`)
- `tema_id` (nullable FK -> `tema.id`, `nullOnDelete`)
- `nama_tampilan` (`string(100)`)
- `keterangan` (`string(100)`, nullable)
- `rating` (`unsignedTinyInteger`, 1–5)
- `isi` (`text`, validasi 15–500 karakter)
- `status` (`string(20)`, default `menunggu`: `menunggu` | `disetujui` | `disembunyikan`)
- `unggulan` (`boolean`, default `false`)
- `sumber` (`string(20)`, default `client`: `client` | `admin`)
- `disetujui_pada` (`timestamp`, nullable)
- `timestamps`
- Indeks: `idx_testimoni_landing (status, unggulan, disetujui_pada)` dan `idx_testimoni_status_waktu (status, created_at)`.

## 3. Caching & Performa (Laravel 13 Safe)
- `Testimoni::daftarLandingTercache()` menyimpan array primitif (`items`, `total_tayang`, `rata_rating`) tanpa serialisasi objek Eloquent.
- `Testimoni::CACHE_MENUNGGU_KEY` menyimpan jumlah antrean moderasi untuk badge sidebar Admin via `AppServiceProvider`.
- Kedua cache otomatis dihapus pada event `saved` dan `deleted` model `Testimoni`.

## 4. Alur Client
- **Syarat**: Memiliki minimal 1 undangan `status_publikasi = true` atau transaksi `status = 'lunas'`.
- **Dashboard (`dashboard/undangan.blade.php`)**: Banner ajakan halus menuju `/dashboard/profil#testimoni-saya` hanya jika client layak dan belum mengirim testimoni.
- **Profil (`dashboard/profil.blade.php`)**: Card `Testimoni Saya` berisi form kirim/edit (pilihan undangan aktif, rating bintang 1–5, nama tampilan, isi 15–500 karakter) dan badge status moderasi. Perubahan oleh client mengembalikan status ke `menunggu`.
- **Route**: `POST /dashboard/testimoni` (`dashboard.testimoni.simpan`, `throttle:10,1`).

## 5. Alur Admin
- **Sidebar**: Menu `Testimoni` pada grup `LAYANAN` di bawah `Buku Tamu & RSVP` dengan badge jumlah status `menunggu`.
- **Routes**: `GET /admin/testimoni`, `POST /admin/testimoni`, `PUT /admin/testimoni/{testimoni}`, `PATCH /admin/testimoni/{testimoni}/status`, `PATCH /admin/testimoni/{testimoni}/unggulan`, `DELETE /admin/testimoni/{testimoni}`.
- **UI (`admin/testimoni/index.blade.php`)**: Filter status + DataTables adaptif + modal Tambah/Edit + aksi cepat Setujui/Sembunyikan/Unggulan/Hapus (SweetAlert2) + pencatatan `LogAktivitasAdmin`.

## 6. Landing Page (`resources/views/beranda.blade.php`)
- Seksi `#testimoni` ditempatkan setelah `#paket-harga` dan sebelum `#faq` (mobile: tab `beranda`).
- Menampilkan ringkasan rata-rata rating, total ulasan, dan kartu testimoni berisi avatar inisial, nama tampilan, badge tema, rating bintang, dan kutipan ulasan.
- Otomatis tidak dirender bila belum ada testimoni berstatus `disetujui`.
