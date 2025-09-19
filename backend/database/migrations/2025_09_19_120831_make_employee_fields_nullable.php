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
        Schema::table('employees', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->change();
            $table->string("place_of_birth")->nullable()->change();
            $table->string("passport_number", 20)->nullable()->change();
            $table->date("passport_expiration_date")->nullable()->change();
            $table->string("bsn", 20)->nullable()->change();
            $table->foreignId("city_id")->nullable()->change();
            $table->string("postcode", 15)->nullable()->change();
            $table->string("street", 50)->nullable()->change();
            $table->string("iban", 50)->change();
            $table->string("bank_account_name",50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            //
        });
    }
};
