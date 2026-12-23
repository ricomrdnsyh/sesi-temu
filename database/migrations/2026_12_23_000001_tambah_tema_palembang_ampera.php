<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'palembang-ampera'],
            [
                'nama_tema' => 'Palembang Ampera',
                'kategori' => 'adat',
                'harga' => 129000,
                'lokasi_view' => 'tema.palembang-ampera.index',
                'gambar_pratinjau' => 'aset-demo/tema-palembang-ampera.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'palembang-ampera')->delete();
    }
};
