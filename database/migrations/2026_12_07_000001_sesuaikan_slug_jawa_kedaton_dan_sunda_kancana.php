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

        $pemetaan = [
            'adat-jawa' => 'jawa-kedaton',
            'sunda-heritage' => 'sunda-kancana',
        ];

        foreach ($pemetaan as $lama => $baru) {
            if (DB::table('tema')->where('slug', $lama)->exists() && ! DB::table('tema')->where('slug', $baru)->exists()) {
                DB::table('tema')->where('slug', $lama)->update([
                    'slug' => $baru,
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('tema')) {
            return;
        }

        $pemetaan = [
            'jawa-kedaton' => 'adat-jawa',
            'sunda-kancana' => 'sunda-heritage',
        ];

        foreach ($pemetaan as $lama => $baru) {
            if (DB::table('tema')->where('slug', $lama)->exists() && ! DB::table('tema')->where('slug', $baru)->exists()) {
                DB::table('tema')->where('slug', $lama)->update([
                    'slug' => $baru,
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
