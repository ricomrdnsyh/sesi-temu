<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas_admin', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('aksi', 60)->index();
            $table->string('entitas', 50)->index();
            $table->unsignedBigInteger('entitas_id')->nullable();
            $table->string('ringkasan', 255);
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas_admin');
    }
};
