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
        Schema::create('ranking_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');
            $table->foreignId('application_id')->nullable()->constrained('rice_applications')->onDelete('set null');
            $table->string('period', 20); // e.g. '2026-11'
            $table->decimal('final_score', 8, 4);
            $table->unsignedInteger('rank_position');
            $table->string('priority_level', 50)->default('Prioritas sedang'); // Prioritas tinggi, Prioritas sedang, Prioritas rendah
            $table->timestamp('calculated_at');
            $table->timestamps();

            $table->index(['period', 'rank_position']);
            $table->index(['agent_id', 'period']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ranking_results');
    }
};

