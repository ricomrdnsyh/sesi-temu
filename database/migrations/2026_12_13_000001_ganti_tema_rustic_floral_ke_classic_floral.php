<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tema')) {
            return;
        }

        if (DB::table('tema')->where('slug', 'rustic-floral')->exists()
            && ! DB::table('tema')->where('slug', 'classic-floral')->exists()) {
            DB::table('tema')->where('slug', 'rustic-floral')->update([
                'nama_tema' => 'Classic Floral',
                'slug' => 'classic-floral',
                'lokasi_view' => 'tema.classic-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-classic-floral.webp',
                'updated_at' => now(),
            ]);
        }

        DB::table('tema')
            ->where('lokasi_view', 'tema.rustic-floral.index')
            ->update([
                'lokasi_view' => 'tema.classic-floral.index',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('tema')) {
            return;
        }

        if (DB::table('tema')->where('slug', 'classic-floral')->exists()
            && ! DB::table('tema')->where('slug', 'rustic-floral')->exists()) {
            DB::table('tema')->where('slug', 'classic-floral')->update([
                'nama_tema' => 'Rustic Floral',
                'slug' => 'rustic-floral',
                'lokasi_view' => 'tema.rustic-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-rustic-floral.webp',
                'updated_at' => now(),
            ]);
        }
    }
};
