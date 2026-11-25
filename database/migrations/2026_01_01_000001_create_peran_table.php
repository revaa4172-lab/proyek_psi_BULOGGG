<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('peran', function (Blueprint $table) {
            $table->id('id_peran');
            $table->string('kode_peran', 50)->unique();
            $table->string('nama_peran', 100);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('peran');
    }
};

