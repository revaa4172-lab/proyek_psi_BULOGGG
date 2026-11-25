<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hak_akses', function (Blueprint $table) {
            $table->id('id_hak_akses');
            $table->string('kode_hak_akses', 100)->unique();
            $table->string('nama_modul', 150);
            $table->string('grup_modul', 100)->default('Panel Admin');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hak_akses');
    }
};

