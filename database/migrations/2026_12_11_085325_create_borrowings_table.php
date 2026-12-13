<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('borrowings')) {
            return;
        }

        Schema::create('borrowings', function (Blueprint $table): void {
            $table->id();
            $table->string('kode')->unique();
            $table->enum('jenis', ['aula', 'kelas']);
            $table->foreignId('patrons_id')
                ->constrained('patrons')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('admins_id')
                ->constrained('admins')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->text('keperluan');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['jenis', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};