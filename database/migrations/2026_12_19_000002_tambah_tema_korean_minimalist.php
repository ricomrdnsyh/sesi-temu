<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'korean-minimalist'],
            [
                'nama_tema' => 'Korean Minimalist',
                'kategori' => 'modern',
                'tier' => 'premium',
                'harga' => 99000,
                'lokasi_view' => 'tema.korean-minimalist.index',
                'gambar_pratinjau' => 'aset-demo/tema-korean-minimalist.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'korean-minimalist')->delete();
    }
};
