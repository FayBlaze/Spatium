<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('patrons')) {
            return;
        }

        Schema::create('patrons', function (Blueprint $table): void {
            $table->id();
            $table->string('uid')->unique();
            $table->string('nama');
            $table->string('instansi');
            $table->string('no_hp', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patrons');
    }
};