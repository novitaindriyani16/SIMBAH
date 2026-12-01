<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('nasabahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_rekening')->unique();
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('jenis_tabungan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nasabahs');
    }
};