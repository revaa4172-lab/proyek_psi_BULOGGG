<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kuesioner_csat', function (Blueprint $table) {
            $table->id('id_csat');
            $table->unsignedBigInteger('id_distribusi')->unique();
            $table->unsignedBigInteger('id_agen');
            $table->unsignedTinyInteger('skor_ketepatan_waktu');
            $table->unsignedTinyInteger('skor_kesesuaian_jumlah');
            $table->unsignedTinyInteger('skor_kondisi_beras');
            $table->unsignedTinyInteger('skor_kemudahan');
            $table->decimal('skor_rata_rata', 5, 2);
            $table->text('ulasan')->nullable();
            $table->timestamp('tanggal_isi');
            $table->timestamps();

            $table->foreign('id_distribusi')->references('id_distribusi')->on('distribusi')->onDelete('cascade');
            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->index('id_agen');
            $table->index('tanggal_isi');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kuesioner_csat');
    }
};

