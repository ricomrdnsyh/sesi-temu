<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'blossom-floral'],
            [
                'nama_tema' => 'Blossom Floral',
                'kategori' => 'floral',
                'harga' => 129000,
                'lokasi_view' => 'tema.blossom-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-blossom-floral.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'blossom-floral')->delete();
    }
};
