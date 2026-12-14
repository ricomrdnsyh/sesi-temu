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

        if (DB::table('tema')->where('slug', 'velvet-garden')->exists()
            && ! DB::table('tema')->where('slug', 'enchanted-floral')->exists()) {
            DB::table('tema')->where('slug', 'velvet-garden')->update([
                'nama_tema' => 'Enchanted Floral',
                'slug' => 'enchanted-floral',
                'lokasi_view' => 'tema.enchanted-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-enchanted-floral.webp',
                'updated_at' => now(),
            ]);
        }

        DB::table('tema')
            ->where('lokasi_view', 'tema.velvet-garden.index')
            ->update([
                'lokasi_view' => 'tema.enchanted-floral.index',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('tema')) {
            return;
        }

        if (DB::table('tema')->where('slug', 'enchanted-floral')->exists()
            && ! DB::table('tema')->where('slug', 'velvet-garden')->exists()) {
            DB::table('tema')->where('slug', 'enchanted-floral')->update([
                'nama_tema' => 'Velvet Garden Motion',
                'slug' => 'velvet-garden',
                'lokasi_view' => 'tema.velvet-garden.index',
                'gambar_pratinjau' => 'aset-demo/tema-velvet-garden.webp',
                'updated_at' => now(),
            ]);
        }
    }
};
