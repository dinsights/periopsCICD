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
        Schema::create('ren_core.fax_retry_histories', function (Blueprint $table) {
           $table->id();
            $table->unsignedBigInteger('fax_log_id');
            $table->integer('retry_num');
            $table->string('status')->default('pending'); // pending, success, failed
            $table->string('error')->nullable();
            $table->timestamp('attempted_at')->nullable();
            $table->timestamps();

            $table->foreign('fax_log_id')->references('id')->on('ren_core.fax_log_history')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.fax_retry_histories');
    }
};
