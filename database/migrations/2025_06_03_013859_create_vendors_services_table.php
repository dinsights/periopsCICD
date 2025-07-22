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
        Schema::create('ren_core.vendors_services', function (Blueprint $table) {
            $table->id(); // id (primary key)
            $table->string('service_id')->nullable();
            $table->string('cpd_code')->nullable();
            $table->json('device');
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
        Schema::dropIfExists('ren_core.vendors_services');
    }
};
