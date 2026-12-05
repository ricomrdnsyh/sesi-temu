# Spesifikasi Desain: Tema Adat Jawa Baru `jawa-emerald` (Jawa Emerald Wayang)

**Tanggal:** 2026-12-05  
**Status:** Disetujui Pengguna  
**Slug Tema:** `jawa-emerald`  
**Nama Katalog:** Jawa Emerald Wayang  
**Kategori:** `adat` (Adat)  
**Tier & Harga:** `eksklusif` — Rp 129.000 (`129000`)  
**Lokasi View:** `tema.jawa-emerald.index`  
**Gambar Pratinjau:** `aset-demo/tema-jawa-emerald.webp`

---

## 1. Tujuan & Diferensiasi Katalog

Tema `adat-jawa` (Adat Jawa Keraton) yang sudah ada mengusung nuansa coklat sogan gelap (`#472A1C`) dan pendopo hutan sepia. Tema baru **Jawa Emerald Wayang (`jawa-emerald`)** hadir sebagai pilihan adat Jawa kelas **Eksklusif** dengan karakter kontras dan lebih segar:
- **Palet Utama:** Deep Emerald Keraton (`#0C2B22`), Misty Sage Emerald (`#2E5246` / `#4D7064`), Ivory Pusaka (`#FAF6EC` / `#F1E9D6`), dan Antique Prada Gold (`#D4B46A` / `#F2E2B2`), dipadukan bunga anggrek putih & mawar champagne.
- **Tipografi:** Preset `java_heritage` (`Pinyon Script` + `Cormorant Infant` + `Playfair Display` + `Poppins`).
- **Musik Bawaan:** `musik/gamelan-lembut.mp3` (*Gending Temanten Kebo Giro*).
- **Skenario Demo Baru:** Pasangan **R.M. Bagas Mahendra & R.Aj. Sekar Larasati** (Surakarta / Solo) dengan koleksi foto & galeri tersendiri di `public/aset-demo/galeri/jawa-emerald/` agar berbeda total dari demo Yogyakarta milik `adat-jawa`.

---

## 2. Kompresi Video Hero & Optimasi Trafik Tinggi

Sumber video: `EmeraldWayangInvitation.mp4` (~14 detik, 9:16 portrait).  
Alur visual video:
- `00:00`: Gerbang ukiran zamrud gelap & emas.
- `00:01–00:02`: Lanskap pegunungan berkabut, pendopo Joglo kembar, kolam teratai.
- `00:03–00:07`: Wayang emas Arjuna & Srikandi muncul dengan rangkaian anggrek putih & mawar krem.
- `00:08–00:10`: Gunungan emas naik di tengah panggung.
- `00:11–00:14`: Bingkai oval zamrud-gading terbuka di tengah, Gunungan turun ke dasar oval meninggalkan ruang bersih berbintang untuk tipografi nama mempelai.

### Strategi Kompresi & Pengiriman (`public/aset-tema/jawa-emerald/`)
1. **`jawa-emerald-motion-hero.webm`** — VP9 (`libvpx-vp9`), `720×1280`, `30fps`, `-an` (tanpa trek audio), target **≤ 1,3 MB** (dipilih otomatis oleh Chrome/Android/Edge/Firefox).
2. **`jawa-emerald-motion-hero.mp4`** — H.264 Main (`libx264`, `yuv420p`, `-profile:v main`, `-level 4.0`), `720×1280`, `30fps`, `-an`, `-movflags +faststart`, target **≤ 1,8 MB** (dipilih otomatis oleh iOS Safari & fallback universal).
3. **Ekstrak Frame Kunci WebP (~30–65 KB/file):**
   - `hero-poster.webp` (frame akhir ~13.8s, bingkai oval zamrud-gading — dipakai sebagai `poster` video dan fallback statis).
   - `latar-gerbang.webp` (frame awal ~0.0s, gerbang ukiran zamrud-emas — dipakai untuk sampul Mode Tanpa Foto & latar panggung desktop).
   - `latar-lembah.webp` (frame lanskap ~1.8s, pendopo Joglo & teratai berkabut — dipakai sebagai latar konten lembut & fallback).
4. **Sinkronisasi Playback & Smart Data-Saver:**
   - `<video>` menggunakan `<source src="...webm" type="video/webm">` dan `<source src="...mp4" type="video/mp4">`, `poster="...hero-poster.webp"`, `data-start-at="0"`, `data-motion-lead="1320"`, `data-reveal-at="12.2"`, `data-settled-at="13.8"`.
   - Pada `resources/views/komponen-undangan/skrip-tema.blade.php`, tambahkan pengecekan koneksi hemat data (`navigator.connection?.saveData` atau `effectiveType` `slow-2g`/`2g`): bila aktif, lewati unduhan/pemutaran video (`videoHeroGagal = true; teksHeroTampil = true`) sehingga tamu langsung melihat `hero-poster.webp` + teks mempelai secara instan.
5. **Caching Aset Statis (`public/.htaccess`):**
   - Tambahkan blok aman `<IfModule mod_expires.c>` dan `<IfModule mod_headers.c>` untuk `.mp4`, `.webm`, dan `.webp` (`max-age=2592000`, `public`) agar kunjungan berulang dan akses massal dilayani dari cache browser/CDN.

---

## 3. Arsitektur Template Modular `resources/views/tema/jawa-emerald/`

Mengikuti pola template mandiri yang telah teruji di `adat-jawa`:
- `index.blade.php` — Entry point layout triptych desktop (`lg:flex`) + kolom portrait (`lg:w-[460px] xl:w-[490px]`), CSS transisi sampul gulir ke atas, animasi kilau emas, dan dukungan `@media (prefers-reduced-motion: reduce)`.
- `partials/_panggung-desktop.blade.php` — Panggung kiri desktop berlatar `latar-gerbang.webp` zamrud gelap, bingkai emas, ornamen gunungan, nama pasangan, dan tanggal.
- `partials/_panggung-desktop-kanan.blade.php` — Panggung kanan desktop berlatar zamrud gelap dengan medali monogram inisial mempelai dan hashtag.
- `partials/_sampul.blade.php` — Sampul `100dvh` full-bleed dengan foto sampul kustom + gradasi ke `#081E17`, serta **Mode Tanpa Foto (`?tf=1`)** berlatar `latar-gerbang.webp` zamrud-emas.
- `partials/_hero-diorama.blade.php` — Panggung video hero dual-source WebM + MP4, fallback statis berbasis `hero-poster.webp` / `latar-lembah.webp` (otomatis untuk latar custom, error, atau Data Saver), teks pasangan presisi di dalam oval (`top-[20%] bottom-[35%]`), dan tombol putar ulang.
- `partials/_konten-utama.blade.php` — 8 seksi ritme kontras Ivory ↔ Deep Emerald:
  1. Kutipan / Ayat Suci berbingkai Batik Kawung Zamrud-Emas (`kawung-emerald.webp`)
  2. Profil Mempelai (potret bingkai lengkung oval berhias ornamen `bingkai-wayang.webp` & `anggrek-mawar.webp` + tombol Instagram opsional)
  3. Slideshow Pembuka / Transisi Foto
  4. Save The Date & Hitung Mundur
  5. Rangkaian Acara (kartu double-frame zamrud-emas + tombol Petunjuk Arah Google Maps)
  6. Dress Code (swatch warna + catatan) & Live Streaming
  7. Our Love Story (timeline elegan kubah zamrud)
  8. Our Gallery (grid sepia-emerald lembut + modal zoom)
- `partials/_penutup-dan-rsvp.blade.php` — 5 seksi penutup:
  9. Amplop Digital (kartu ATM zamrud-emas interaktif + salin nomor rekening + alamat kado fisik)
  10. RSVP & Wishes (seksi zamrud gelap + form konfirmasi + tombol *Muat Lebih Banyak* terpaginasi)
  11. Doa Untuk Pengantin
  12. Turut Mengundang (2 kolom Pihak Wanita & Pihak Pria)
  13. Penutup berhias anggrek putih & gunungan emas + Footer SesiTemu.

Core komponen bersama yang tetap dipakai: `meta-opengraph`, `bar-pratinjau-demo`, `kontrol-sinema`, `pemutar-musik`, `modal-galeri`, `skrip-tema`, `lapisan-motion`.

---

## 4. Aset Visual Pendukung & Integrasi Backend

### Aset Ornamen (`public/aset-tema/jawa-emerald/`)
- Hasil ekstrak video: `hero-poster.webp`, `latar-gerbang.webp`, `latar-lembah.webp`.
- Hasil generate & olah WebP transparan (PHP GD): `gunungan-emas.webp`, `anggrek-mawar.webp`, `kawung-emerald.webp`, `bingkai-wayang.webp`.

### Aset Demo (`public/aset-demo/`)
- `tema-jawa-emerald.webp` (kartu katalog)
- `sampul-jawa-emerald.webp` (foto sampul demo pasangan adat Jawa zamrud)
- `galeri/jawa-emerald/` (`pria.webp`, `wanita.webp`, `galeri-01.webp` s.d. `galeri-08.webp`)

### Integrasi Model, Seeder & Demo
- `database/seeders/DatabaseSeeder.php`: Tambah record tema `jawa-emerald` dan jalankan `php artisan db:seed`.
- `app/Models/Tema.php`: Tambah metadata `jawa-emerald` pada `infoDesain()`, `musikBawaanUntukSlug()`, dan `infoPoster()`.
- `app/Models/Undangan.php`: Tambah `jawa-emerald` pada `FONT_BAWAAN_TEMA`, `teksBawaanTema()`, dan `rasioFotoTema()`.
- `app/Support/KatalogKontenDemo.php`: Tambah skenario demo `jawa-emerald` lengkap (mempelai Bagas & Sekar Surakarta, 2 acara, 3 love story, 8 galeri, dress code zamrud-emas-gading, amplop digital, 8 ucapan).

---

## 5. Rencana Verifikasi

1. Verifikasi ukuran dan spesifikasi `jawa-emerald-motion-hero.webm` & `jawa-emerald-motion-hero.mp4` dengan `ffprobe` (720×1280, tanpa audio, `faststart`, target ≤ 1,3 MB WebM / ≤ 1,8 MB MP4).
2. Update feature tests:
   - `tests/Feature/TemaMotion3DTest.php` — verifikasi aset WebM, MP4, WebP, ukuran ringan, 13 seksi, dan Mode Tanpa Foto `?tf=1` untuk `jawa-emerald`.
   - `tests/Feature/Tahap3LandingDemoTest.php` & `tests/Feature/Tahap5UndanganPublikTemaTest.php` — verifikasi katalog & render publik `jawa-emerald`.
3. Jalankan PHPUnit suite lengkap dan Laravel Pint.
4. Uji visual langsung `/demo/jawa-emerald` dan `/demo/jawa-emerald?tf=1` pada viewport mobile & desktop.
