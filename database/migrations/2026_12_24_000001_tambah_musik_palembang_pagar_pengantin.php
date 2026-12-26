<?php

use App\Models\MusikLatar;
use App\Models\Tema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (Schema::hasTable('musik_latar')) {
            foreach (Tema::katalogMusikBawaan() as $musik) {
                DB::table('musik_latar')->updateOrInsert(
                    ['path_file' => $musik['path_file']],
                    [
                        'judul' => $musik['judul'],
                        'artis' => $musik['artis'],
                        'kategori' => $musik['kategori'],
                        'aktif' => true,
                        'urutan' => $musik['urutan'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }

            Cache::forget(MusikLatar::CACHE_AKTIF_KEY);
        }

        if (Schema::hasTable('tema') && Schema::hasTable('undangan')) {
            $idTemaPalembang = DB::table('tema')
                ->where('slug', 'palembang-ampera')
                ->value('id');

            if ($idTemaPalembang) {
                DB::table('undangan')
                    ->where('tema_id', $idTemaPalembang)
                    ->where('musik_latar', 'musik/zapin-melayu-instrumental.mp3')
                    ->update([
                        'musik_latar' => 'musik/palembang-pagar-pengantin.mp3',
                        'updated_at' => $now,
                    ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tema') && Schema::hasTable('undangan')) {
            $idTemaPalembang = DB::table('tema')
                ->where('slug', 'palembang-ampera')
                ->value('id');

            if ($idTemaPalembang) {
                DB::table('undangan')
                    ->where('tema_id', $idTemaPalembang)
                    ->where('musik_latar', 'musik/palembang-pagar-pengantin.mp3')
                    ->update([
                        'musik_latar' => 'musik/zapin-melayu-instrumental.mp3',
                    ]);
            }
        }

        if (Schema::hasTable('musik_latar')) {
            DB::table('musik_latar')
                ->where('path_file', 'musik/palembang-pagar-pengantin.mp3')
                ->delete();

            Cache::forget(MusikLatar::CACHE_AKTIF_KEY);
        }
    }
};
