<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // C1, C2, C3, C4
            $table->string('name');
            $table->enum('type', ['benefit', 'cost']);
            $table->unsignedInteger('importance_rank'); // 1, 2, 3, 4
            $table->decimal('weight_roc', 8, 4)->default(0.0000);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('code');
            $table->index('importance_rank');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('criteria');
    }
};

