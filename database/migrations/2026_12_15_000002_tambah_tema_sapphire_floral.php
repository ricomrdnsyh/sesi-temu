<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'sapphire-floral'],
            [
                'nama_tema' => 'Sapphire Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.sapphire-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-sapphire-floral.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'sapphire-floral')->delete();
    }
};
