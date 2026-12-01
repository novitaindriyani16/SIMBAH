<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nasabah_tabungans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nasabah_id')
                  ->constrained('nasabahs')
                  ->cascadeOnDelete();

            $table->string('no_rekening')->unique();

            $table->string('jenis_tabungan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nasabah_tabungans');
    }
};