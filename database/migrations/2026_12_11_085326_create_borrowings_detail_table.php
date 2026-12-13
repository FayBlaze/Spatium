<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('borrowings_detail')) {
            return;
        }

        Schema::create('borrowings_detail', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('borrowings_id')
                ->constrained('borrowings')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('rooms_id')
                ->constrained('rooms')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('tanggal')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('validasi')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['rooms_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'deleted_at'], 'idx_bd_kelas_schedule');
            $table->index(['rooms_id', 'tanggal_mulai', 'tanggal_selesai', 'deleted_at'], 'idx_bd_aula_schedule');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings_detail');
    }
};