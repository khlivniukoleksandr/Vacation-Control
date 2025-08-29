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
        Schema::create('vacation_usages', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId("employee_id")->constrained("employees");
            $table->date("start_date");
            $table->date("end_date");
            $table->enum("status", ["requested", "confirmed", "declined"])->default("requested");
            $table->integer("hours_used");
            $table->text("comment")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacation_usages');
    }
};


