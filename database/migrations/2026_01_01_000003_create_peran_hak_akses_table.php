<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('peran_hak_akses', function (Blueprint $table) {
            $table->id('id_peran_hak_akses');
            $table->unsignedBigInteger('id_peran');
            $table->unsignedBigInteger('id_hak_akses');
            $table->timestamps();

            $table->foreign('id_peran')->references('id_peran')->on('peran')->onDelete('cascade');
            $table->foreign('id_hak_akses')->references('id_hak_akses')->on('hak_akses')->onDelete('cascade');
            $table->unique(['id_peran', 'id_hak_akses'], 'peran_hak_akses_unik');
        });
    }

    public function down()
    {
        Schema::dropIfExists('peran_hak_akses');
    }
};

