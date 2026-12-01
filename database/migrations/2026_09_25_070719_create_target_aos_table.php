<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('target_ao', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ao_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->integer('bulan');
            $table->integer('tahun');
            $table->decimal('target', 15, 2);

            $table->timestamps();

            $table->unique(['ao_id', 'bulan', 'tahun']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('target_ao');
    }
};