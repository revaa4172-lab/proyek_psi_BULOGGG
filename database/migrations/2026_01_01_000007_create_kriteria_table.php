<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->string('kode_kriteria', 20)->unique();
            $table->string('nama_kriteria');
            $table->enum('jenis_kriteria', ['Benefit', 'Cost']);
            $table->unsignedInteger('urutan_kepentingan');
            $table->decimal('bobot_roc', 8, 4)->default(0.0000);
            $table->string('sumber_data')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('kode_kriteria');
            $table->index('urutan_kepentingan');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kriteria');
    }
};

