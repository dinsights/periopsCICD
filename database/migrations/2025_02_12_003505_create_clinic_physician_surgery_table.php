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
        Schema::create('ren_core.clinic_physician_surgery', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('clinic_id')->nullable()->index();
            $table->unsignedBigInteger('physician_id')->nullable()->index();
            $table->unsignedBigInteger('surgery_id')->nullable()->index();
            $table->tinyInteger('status')->default(1)->comment('1 = Active, 0 = Inactive');
            $table->timestamps(); // created_at, updated_at
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            // Foreign Keys
            $table->foreign('clinic_id')->references('id')->on('ren_core.practices')->onDelete('set null');
            $table->foreign('physician_id')->references('id')->on('ren_core.providers')->onDelete('set null');
            $table->foreign('surgery_id')->references('id')->on('ren_core.surgery')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('ren_core.users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('ren_core.users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.clinic_physician_surgery');
    }
};
