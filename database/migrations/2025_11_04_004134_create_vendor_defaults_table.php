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
        Schema::create('ren_core.vendor_defaults', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_type');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('practice_id');
            $table->boolean('default')->default(false);
            $table->boolean('status')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps(); 

            $table->unique(['vendor_type', 'vendor_id', 'practice_id']); // prevent duplicates
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.vendor_defaults');
    }
};


