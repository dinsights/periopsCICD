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
        Schema::create('ren_core.vendor_referal_orders_status_history', function (Blueprint $table) {
            $table->bigIncrements('id');
                $table->uuid('order_id');
                $table->unsignedBigInteger('patient_id')->nullable();
                $table->unsignedBigInteger('physician_id')->nullable();
                $table->unsignedBigInteger('vendor_id')->nullable();
                $table->string('order_status', 255)->nullable();
                $table->text('vendor_notes')->nullable();
                $table->timestamps(); // created_at, updated_at
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
            });
        }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.vendor_referal_orders_status_history');
    }
};
