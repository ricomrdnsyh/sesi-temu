<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'dayak-borneo'],
            [
                'nama_tema' => 'Dayak Borneo',
                'kategori' => 'adat',
                'harga' => 129000,
                'lokasi_view' => 'tema.dayak-borneo.index',
                'gambar_pratinjau' => 'aset-demo/tema-dayak-borneo.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'dayak-borneo')->delete();
    }
};
