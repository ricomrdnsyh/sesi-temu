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
            'luxury-noir' => 'noir-elegance',
            'royal-ivory' => 'ivory-elegance',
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
            'noir-elegance' => 'luxury-noir',
            'ivory-elegance' => 'royal-ivory',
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
