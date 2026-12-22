<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tema') && Schema::hasColumn('tema', 'kategori')) {
            DB::table('tema')
                ->where('kategori', 'modern')
                ->update(['kategori' => 'minimalist']);

            Schema::table('tema', function (Blueprint $table): void {
                $table->string('kategori', 30)->default('minimalist')->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tema') && Schema::hasColumn('tema', 'kategori')) {
            DB::table('tema')
                ->where('kategori', 'minimalist')
                ->update(['kategori' => 'modern']);

            Schema::table('tema', function (Blueprint $table): void {
                $table->string('kategori', 30)->default('modern')->change();
            });
        }
    }
};
