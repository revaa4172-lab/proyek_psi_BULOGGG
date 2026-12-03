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
        Schema::create('rice_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number')->unique(); // e.g. ARC-20261024-001
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('quantity_requested_kg', 10, 2);
            $table->decimal('remaining_stock_kg', 10, 2);
            $table->date('needed_date');
            $table->string('period')->nullable(); // <-- KOLOM INI DITAMBAHKAN DI SINI
            $table->enum('status', ['pending', 'verified', 'approved', 'rejected'])->default('pending');
            $table->decimal('approved_quota_kg', 10, 2)->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('application_number');
            $table->index('status');
            $table->index(['agent_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rice_applications');
    }
};