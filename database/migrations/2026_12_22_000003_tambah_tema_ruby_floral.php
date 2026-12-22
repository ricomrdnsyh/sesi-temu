<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sekarang = now();

        DB::table('tema')->updateOrInsert(
            ['slug' => 'ruby-floral'],
            [
                'nama_tema' => 'Ruby Floral',
                'kategori' => 'floral',
                'harga' => 129000,
                'lokasi_view' => 'tema.ruby-floral.index',
                'gambar_pratinjau' => 'aset-demo/tema-ruby-floral.webp',
                'aktif' => true,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]
        );
    }

    public function down(): void
    {
        DB::table('tema')->where('slug', 'ruby-floral')->delete();
    }
};
