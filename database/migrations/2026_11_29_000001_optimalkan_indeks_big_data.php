<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table): void {
            $table->index(['peran', 'created_at'], 'idx_pengguna_peran_created');
            $table->index('created_at', 'idx_pengguna_created');
        });

        Schema::table('tema', function (Blueprint $table): void {
            $table->index(['aktif', 'id'], 'idx_tema_aktif_id');
            $table->index('kategori', 'idx_tema_kategori');
        });

        Schema::table('undangan', function (Blueprint $table): void {
            $table->index(['status_publikasi', 'berlaku_sampai'], 'idx_undangan_status_berlaku');
            $table->index('berlaku_sampai', 'idx_undangan_berlaku');
            $table->index(['pengguna_id', 'created_at'], 'idx_undangan_pengguna_created');
            $table->index(['pengguna_id', 'status_publikasi', 'berlaku_sampai'], 'idx_undangan_pengguna_status');
            $table->index(['tema_id', 'created_at'], 'idx_undangan_tema_created');
            $table->index('created_at', 'idx_undangan_created');
            $table->index('musik_latar', 'idx_undangan_musik');
        });

        Schema::table('acara_undangan', function (Blueprint $table): void {
            $table->index(['undangan_id', 'tanggal_acara', 'waktu_mulai'], 'idx_acara_undangan_jadwal');
        });

        Schema::table('galeri_undangan', function (Blueprint $table): void {
            $table->index(['undangan_id', 'urutan', 'id'], 'idx_galeri_undangan_urutan');
        });

        Schema::table('amplop_digital', function (Blueprint $table): void {
            $table->index('undangan_id', 'idx_amplop_undangan');
        });

        Schema::table('buku_tamu', function (Blueprint $table): void {
            $table->index(['undangan_id', 'created_at'], 'idx_buku_tamu_undangan_created');
            $table->index(['undangan_id', 'status_kehadiran', 'created_at'], 'idx_buku_tamu_undangan_status');
            $table->index(['status_kehadiran', 'created_at'], 'idx_buku_tamu_status_created');
            $table->index('created_at', 'idx_buku_tamu_created');
        });

        Schema::table('tamu_undangan', function (Blueprint $table): void {
            $table->index(['undangan_id', 'created_at'], 'idx_tamu_undangan_created');
            $table->index(['undangan_id', 'kategori_tamu_id'], 'idx_tamu_undangan_kategori');
            $table->index(['undangan_id', 'nama_tamu'], 'idx_tamu_undangan_nama');
            $table->index(['undangan_id', 'nomor_wa'], 'idx_tamu_undangan_wa');
            $table->index('kategori_tamu_id', 'idx_tamu_kategori');
        });

        // Deduplikasi aman sebelum memasang unique constraint pada kategori_tamu (undangan_id, nama)
        $duplikatKategori = DB::table('kategori_tamu')
            ->select('undangan_id', 'nama', DB::raw('MIN(id) as keep_id'))
            ->groupBy('undangan_id', 'nama')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplikatKategori as $dup) {
            $idsHapus = DB::table('kategori_tamu')
                ->where('undangan_id', $dup->undangan_id)
                ->where('nama', $dup->nama)
                ->where('id', '!=', $dup->keep_id)
                ->pluck('id');

            if ($idsHapus->isNotEmpty()) {
                DB::table('tamu_undangan')
                    ->whereIn('kategori_tamu_id', $idsHapus)
                    ->update(['kategori_tamu_id' => $dup->keep_id]);

                DB::table('kategori_tamu')
                    ->whereIn('id', $idsHapus)
                    ->delete();
            }
        }

        Schema::table('kategori_tamu', function (Blueprint $table): void {
            $table->unique(['undangan_id', 'nama'], 'uniq_kategori_tamu_undangan_nama');
        });

        Schema::table('transaksi', function (Blueprint $table): void {
            $table->index(['status', 'created_at', 'total_bayar'], 'idx_transaksi_status_created_total');
            $table->index(['status', 'paket', 'created_at'], 'idx_transaksi_status_paket_created');
            $table->index(['undangan_id', 'status', 'created_at'], 'idx_transaksi_undangan_status');
            $table->index(['pengguna_id', 'created_at'], 'idx_transaksi_pengguna_created');
            $table->index('created_at', 'idx_transaksi_created');
            $table->index('promo_id', 'idx_transaksi_promo');
            $table->index('tema_id', 'idx_transaksi_tema');
        });

        Schema::table('promo', function (Blueprint $table): void {
            $table->index(['aktif', 'kode'], 'idx_promo_aktif_kode');
            $table->index('created_at', 'idx_promo_created');
        });

        Schema::table('musik_latar', function (Blueprint $table): void {
            $table->index(['aktif', 'urutan', 'judul'], 'idx_musik_aktif_urutan_judul');
        });

        Schema::table('log_aktivitas_admin', function (Blueprint $table): void {
            $table->index(['entitas', 'created_at', 'id'], 'idx_log_entitas_created_id');
            $table->index(['created_at', 'id'], 'idx_log_created_id');
            $table->index(['entitas', 'entitas_id'], 'idx_log_entitas_ref');
            $table->index('admin_id', 'idx_log_admin');
        });
    }

    public function down(): void
    {
        Schema::table('log_aktivitas_admin', function (Blueprint $table): void {
            $table->dropIndex('idx_log_entitas_created_id');
            $table->dropIndex('idx_log_created_id');
            $table->dropIndex('idx_log_entitas_ref');
            $table->dropIndex('idx_log_admin');
        });

        Schema::table('musik_latar', function (Blueprint $table): void {
            $table->dropIndex('idx_musik_aktif_urutan_judul');
        });

        Schema::table('promo', function (Blueprint $table): void {
            $table->dropIndex('idx_promo_aktif_kode');
            $table->dropIndex('idx_promo_created');
        });

        Schema::table('transaksi', function (Blueprint $table): void {
            $table->dropIndex('idx_transaksi_status_created_total');
            $table->dropIndex('idx_transaksi_status_paket_created');
            $table->dropIndex('idx_transaksi_undangan_status');
            $table->dropIndex('idx_transaksi_pengguna_created');
            $table->dropIndex('idx_transaksi_created');
            $table->dropIndex('idx_transaksi_promo');
            $table->dropIndex('idx_transaksi_tema');
        });

        Schema::table('kategori_tamu', function (Blueprint $table): void {
            $table->dropUnique('uniq_kategori_tamu_undangan_nama');
        });

        Schema::table('tamu_undangan', function (Blueprint $table): void {
            $table->dropIndex('idx_tamu_undangan_created');
            $table->dropIndex('idx_tamu_undangan_kategori');
            $table->dropIndex('idx_tamu_undangan_nama');
            $table->dropIndex('idx_tamu_undangan_wa');
            $table->dropIndex('idx_tamu_kategori');
        });

        Schema::table('buku_tamu', function (Blueprint $table): void {
            $table->dropIndex('idx_buku_tamu_undangan_created');
            $table->dropIndex('idx_buku_tamu_undangan_status');
            $table->dropIndex('idx_buku_tamu_status_created');
            $table->dropIndex('idx_buku_tamu_created');
        });

        Schema::table('amplop_digital', function (Blueprint $table): void {
            $table->dropIndex('idx_amplop_undangan');
        });

        Schema::table('galeri_undangan', function (Blueprint $table): void {
            $table->dropIndex('idx_galeri_undangan_urutan');
        });

        Schema::table('acara_undangan', function (Blueprint $table): void {
            $table->dropIndex('idx_acara_undangan_jadwal');
        });

        Schema::table('undangan', function (Blueprint $table): void {
            $table->dropIndex('idx_undangan_status_berlaku');
            $table->dropIndex('idx_undangan_berlaku');
            $table->dropIndex('idx_undangan_pengguna_created');
            $table->dropIndex('idx_undangan_pengguna_status');
            $table->dropIndex('idx_undangan_tema_created');
            $table->dropIndex('idx_undangan_created');
            $table->dropIndex('idx_undangan_musik');
        });

        Schema::table('tema', function (Blueprint $table): void {
            $table->dropIndex('idx_tema_aktif_id');
            $table->dropIndex('idx_tema_kategori');
        });

        Schema::table('pengguna', function (Blueprint $table): void {
            $table->dropIndex('idx_pengguna_peran_created');
            $table->dropIndex('idx_pengguna_created');
        });
    }
};
