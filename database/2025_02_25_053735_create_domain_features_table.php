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
        Schema::create('ren_core.domain_features', function (Blueprint $table) {
            $table->id();
            $table->string('url', 255)->nullable();
            $table->string('features', 255)->nullable();
            $table->integer('digit_in_otp')->nullable();
            $table->integer('password_attempts')->nullable();
            $table->integer('otp_max_attempts')->nullable();
            $table->integer('otp_text')->nullable();
            $table->integer('otp_email')->nullable();
            $table->integer('no_of_days')->nullable();
            $table->integer('idle_time_redirect')->nullable();
            $table->integer('session_timeout')->default(30);
            $table->integer('logoutpoptime')->default(30);
            $table->integer('block_time')->nullable();
            $table->string('instance', 20)->nullable();
            $table->string('logo', 255)->nullable();
            $table->integer('idle_time_for_timer_reset')->default(30);
            $table->smallInteger('version')->default(0);
            $table->integer('status')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->foreign('created_by')->references('id')->on('ren_core.users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('ren_core.users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ren_core.domain_features');
    }
};
