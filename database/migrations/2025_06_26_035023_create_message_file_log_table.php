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
        Schema::create('ccm.message_file_log', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('message_log_id');   // Foreign key to message_log table
            $table->string('file_name');                    // Only the file name, no path
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            
            $table->foreign('message_log_id')->references('id')->on('ccm.message_log')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ccm.message_file_log');
    }
};
