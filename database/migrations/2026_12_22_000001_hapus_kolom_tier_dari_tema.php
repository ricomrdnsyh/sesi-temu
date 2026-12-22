<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tema', 'tier')) {
            Schema::table('tema', function (Blueprint $table): void {
                $table->dropColumn('tier');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('tema', 'tier')) {
            Schema::table('tema', function (Blueprint $table): void {
                $table->string('tier', 30)->default('basic')->after('kategori');
            });
        }
    }
};
