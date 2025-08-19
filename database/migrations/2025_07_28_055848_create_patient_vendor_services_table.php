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
        Schema::create('patients.patient_vendor_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id')->nullable(); // if referring to another vendor or user
            $table->string('fname')->nullable();
            $table->string('lname')->nullable();
            $table->string('mname')->nullable();
            $table->string('email')->nullable();
            $table->string('country_code', 5)->nullable();
            $table->string('mob', 20)->nullable(); // phone/mobile number
            $table->tinyInteger('gender'); // 
            $table->date('dob')->nullable();
            $table->string('add1')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('zipcode')->nullable();
            $table->json('devices')->nullable(); 
            $table->string('mrn')->nullable();
            $table->string('physician_notes')->nullable();
            $table->unsignedBigInteger('vendor_service_id')->nullable();
            $table->unsignedBigInteger('vendor_service_location_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients.patient_vendor_services');
    }
};
