<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ren_core.vendors', function (Blueprint $table) {
            $table->id(); // id (primary key)
            $table->unsignedBigInteger('vendor_id')->nullable(); // if referring to another vendor or user
            $table->string('type')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('npi_number')->nullable();
            $table->boolean('hippa_compliment')->default(false);
            $table->string('address')->nullable();
            $table->string('country_code', 5)->nullable();
            $table->string('mob', 20)->nullable(); // phone/mobile number
            $table->tinyInteger('status')->default(1); // 1 = active, 0 = inactive
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.vendors');
    }
}
