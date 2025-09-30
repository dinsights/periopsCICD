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
        Schema::create('ren_core.vendor_referal_orders', function (Blueprint $table) {
            $table->id();
             // ✅ UUID order_id
        $table->uuid('order_id')->unique()->after('id');
        $table->string('order_type')->nullable()->after('order_id');
        $table->string('order_status')->nullable()->after('order_type');

        $table->unsignedBigInteger('patient_referral_id')->nullable()->after('order_status');
        $table->unsignedBigInteger('vendor_id');
        $table->unsignedBigInteger('physician_id');
        $table->string('fax_id')->nullable()->after('physician_id');
        $table->string('fax_from', 255)->nullable()->after('patient_referral_id');
        $table->string('fax_to', 255)->nullable()->after('fax_from');
        $table->string('status')->nullable();
        $table->text('log')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.vendor_referal_orders');
    }
};
