<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'lavender-floral'],
            [
                'nama_tema' => 'Lavender Floral',
                'kategori' => 'floral',
                'harga' => 129000,
                'lokasi_view' => 'tema.lavender-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-lavender-floral.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'lavender-floral')->delete();
    }
};
