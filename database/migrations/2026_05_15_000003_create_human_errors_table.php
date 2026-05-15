<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('human_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('error_category_id')->constrained('error_categories')->cascadeOnDelete();
            $table->text('description');
            $table->text('root_cause')->nullable();
            $table->text('impact')->nullable();
            $table->text('action_taken')->nullable();
            $table->text('preventive_action')->nullable();
            $table->string('status')->default('open'); // open, investigating, resolved, closed
            $table->timestamp('occurred_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('human_errors');
    }
};
