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
        Schema::create('ren_core.fax_vendor', function (Blueprint $table) {
            $table->id();
             $table->string('vendor_name');
            $table->unsignedBigInteger('client_id');
            $table->string('header_format')->nullable();
            $table->string('header_clientid_attribute_name')->nullable();
            $table->string('access_token')->nullable();
            $table->string('file_path_request_url')->nullable();
            $table->string('file_path_request_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.fax_vendor');
    }
};
