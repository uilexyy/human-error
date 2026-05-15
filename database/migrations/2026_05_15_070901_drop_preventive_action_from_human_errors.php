<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('human_errors', function (Blueprint $table) {
            $table->dropColumn('preventive_action');
        });
    }

    public function down(): void
    {
        Schema::table('human_errors', function (Blueprint $table) {
            $table->text('preventive_action')->nullable();
        });
    }
};
