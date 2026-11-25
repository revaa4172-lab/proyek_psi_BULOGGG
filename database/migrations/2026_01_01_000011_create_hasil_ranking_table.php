<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hasil_ranking', function (Blueprint $table) {
            $table->id('id_ranking');
            $table->unsignedBigInteger('id_agen');
            $table->unsignedBigInteger('id_pengajuan')->nullable();
            $table->string('periode', 20);
            $table->decimal('skor_akhir', 8, 4);
            $table->unsignedInteger('peringkat');
            $table->string('tingkat_prioritas', 50)->default('Prioritas Sedang');
            $table->timestamp('waktu_hitung');
            $table->timestamps();

            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->foreign('id_pengajuan')->references('id_pengajuan')->on('pengajuan_beras')->nullOnDelete();
            $table->index(['periode', 'peringkat']);
            $table->index(['id_agen', 'periode']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('hasil_ranking');
    }
};

