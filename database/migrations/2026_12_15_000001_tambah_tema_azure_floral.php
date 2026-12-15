<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'azure-floral'],
            [
                'nama_tema' => 'Azure Floral',
                'kategori' => 'floral',
                'tier' => 'eksklusif',
                'harga' => 129000,
                'lokasi_view' => 'tema.azure-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-azure-floral.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'azure-floral')->delete();
    }
};
