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
        Schema::create('ren_core.surgery_vendor_devices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('suregry_id');
            $table->unsignedBigInteger('vendor_type_id');
            $table->unsignedBigInteger('device_id');
            $table->tinyInteger('status')->default(1)->comment('1 = active, 0 = inactive');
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
        Schema::dropIfExists('ren_core.surgery_vendor_devices');
    }
};
