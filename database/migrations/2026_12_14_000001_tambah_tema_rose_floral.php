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

        if (! DB::table('tema')->where('slug', 'rose-floral')->exists()) {
            $now = now();
            DB::table('tema')->insert([
                'nama_tema' => 'Rose Floral',
                'slug' => 'rose-floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.rose-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-rose-floral.webp',
                'aktif' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('tema')) {
            return;
        }

        DB::table('tema')->where('slug', 'rose-floral')->delete();
    }
};
