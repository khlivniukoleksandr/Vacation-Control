<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('published_weeks', function (Blueprint $table) {
        if (!Schema::hasColumn('published_weeks', 'start_of_week')) {
            $table->date('start_of_week')->unique()->after('id');
        }
        if (!Schema::hasColumn('published_weeks', 'published_at')) {
            $table->timestamp('published_at')->nullable()->after('start_of_week');
        }
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('published_weeks', function (Blueprint $table) {
            //
        });
    }
};
