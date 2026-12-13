<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rooms')) {
            return;
        }

        Schema::create('rooms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('buildings_id')
                ->constrained('buildings')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nama');
            $table->enum('jenis', ['aula', 'kelas']);
            $table->unsignedInteger('kapasitas');
            $table->boolean('sound')->default(false);
            $table->boolean('projector')->default(false);
            $table->boolean('videotron')->default(false);
            $table->boolean('perlu_validasi')->default(false);
            $table->enum('status', ['tersedia', 'maintenance'])->default('tersedia');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['buildings_id', 'jenis', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
