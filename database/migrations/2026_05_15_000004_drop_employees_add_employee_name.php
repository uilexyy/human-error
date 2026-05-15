<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('human_errors', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
            $table->string('employee_name')->after('id');
        });

        Schema::dropIfExists('employees');
    }

    public function down(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique();
            $table->string('name');
            $table->string('position');
            $table->string('department');
            $table->date('joined_at')->nullable();
            $table->timestamps();
        });

        Schema::table('human_errors', function (Blueprint $table) {
            $table->dropColumn('employee_name');
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
        });
    }
};
