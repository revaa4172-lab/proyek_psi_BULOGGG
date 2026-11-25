<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dokumentasi_pesanan', function (Blueprint $table) {
            $table->id('id_dokumentasi');
            $table->unsignedBigInteger('id_distribusi')->unique();
            $table->unsignedBigInteger('id_agen');
            $table->string('file_bukti');
            $table->enum('tipe_media', ['foto', 'video'])->default('foto');
            $table->text('keterangan_dokumentasi');
            $table->timestamp('waktu_upload');
            $table->timestamps();

            $table->foreign('id_distribusi')->references('id_distribusi')->on('distribusi')->onDelete('cascade');
            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->index('id_agen');
            $table->index('tipe_media');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dokumentasi_pesanan');
    }
};

