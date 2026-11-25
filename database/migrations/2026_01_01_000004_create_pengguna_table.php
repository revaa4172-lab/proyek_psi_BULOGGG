<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->unsignedBigInteger('id_peran');
            $table->string('nama_lengkap');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_terverifikasi_pada')->nullable();
            $table->string('kata_sandi');
            $table->enum('peran', ['Admin', 'Agen'])->default('Agen');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->string('token_ingat', 100)->nullable();
            $table->timestamps();

            $table->foreign('id_peran')->references('id_peran')->on('peran')->onDelete('restrict');
            $table->index('peran');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengguna');
    }
};

