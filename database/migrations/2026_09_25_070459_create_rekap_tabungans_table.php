<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rekap_tabungan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nasabah_id')
                ->constrained('nasabahs')
                ->cascadeOnDelete();

            $table->foreignId('ao_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->string('jenis_tabungan');
            $table->decimal('nominal', 15, 2);
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rekap_tabungan');
    }
};