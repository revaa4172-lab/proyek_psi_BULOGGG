<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('nilai_kriteria_agen', function (Blueprint $table) {
            $table->id('id_nilai');
            $table->unsignedBigInteger('id_agen');
            $table->unsignedBigInteger('id_kriteria');
            $table->decimal('nilai', 12, 2);
            $table->string('periode', 20);
            $table->timestamps();

            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria')->onDelete('cascade');
            $table->unique(['id_agen', 'id_kriteria', 'periode'], 'nilai_kriteria_agen_unik');
            $table->index(['periode', 'id_agen']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('nilai_kriteria_agen');
    }
};

