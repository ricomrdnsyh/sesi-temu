<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimoni', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->foreignId('undangan_id')->nullable()->constrained('undangan')->nullOnDelete();
            $table->foreignId('tema_id')->nullable()->constrained('tema')->nullOnDelete();
            $table->string('nama_tampilan', 100);
            $table->string('keterangan', 100)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('isi');
            $table->string('status', 20)->default('menunggu');
            $table->boolean('unggulan')->default(false);
            $table->string('sumber', 20)->default('client');
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamps();

            $table->unique('pengguna_id');
            $table->index(['status', 'unggulan', 'disetujui_pada'], 'idx_testimoni_landing');
            $table->index(['status', 'created_at'], 'idx_testimoni_status_waktu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimoni');
    }
};
