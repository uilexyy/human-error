<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('human_errors', 'unit_id')) {
            Schema::table('human_errors', function (Blueprint $table) {
                $table->dropColumn('unit_id');
            });
        }

        Schema::table('human_errors', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('human_errors', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });
    }
};
