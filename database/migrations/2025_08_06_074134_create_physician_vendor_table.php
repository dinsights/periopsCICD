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
        Schema::create('ren_core.physician_vendor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('physician_id');
            $table->unsignedBigInteger('vendor_id');
            $table->tinyInteger('status')->default(1)->comment('0 = Inactive, 1 = Active');
            $table->timestamps();

             // Foreign keys
            $table->foreign('physician_id')->references('id')->on('ren_core.users')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('ren_core.vendors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.physician_vendor');
    }
};
