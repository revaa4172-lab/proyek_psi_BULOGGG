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
        Schema::create('csat_questionnaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->unique()->constrained('receipts')->onDelete('cascade');
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');
            $table->unsignedTinyInteger('score_timeliness'); // 1 - 5
            $table->unsignedTinyInteger('score_quantity_accuracy'); // 1 - 5
            $table->unsignedTinyInteger('score_quality'); // 1 - 5
            $table->unsignedTinyInteger('score_service'); // 1 - 5
            $table->decimal('total_score', 5, 2); // Average score (e.g. 4.75)
            $table->text('comments')->nullable();
            $table->timestamp('filled_at');
            $table->timestamps();

            $table->index('agent_id');
            $table->index('receipt_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('csat_questionnaires');
    }
};

