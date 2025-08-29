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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string("first_name", 20);
            $table->string("last_name", 40);
            $table->date('date_of_birth');
            $table->string("place_of_birth");
            $table->enum("sex", ["M", "F"]);
            $table->date('hiring_date');
            $table->date('contract_end_date')->nullable();
            $table->boolean('is_permanent')->default(false);
            $table->integer('hours_per_week');
            $table->string("passport_number", 20)->unique();
            $table->date("passport_expiration_date");
            $table->string("bsn", 20)->unique();
            $table->foreignId("city_id")->constrained("cities");
            $table->string("postcode", 15);
            $table->string("street", 50);
            $table->string("iban", 50)->unique();
            $table->string("name", 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
