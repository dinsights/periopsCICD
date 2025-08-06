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
        Schema::table('message_log', function (Blueprint $table) {
        // If using a schema like `ccm`, use raw SQL
        DB::statement('ALTER TABLE ccm.message_log ADD COLUMN template_id BIGINT NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('message_log', function (Blueprint $table) {
             DB::statement('ALTER TABLE ccm.message_log DROP COLUMN template_id');
        });
    }
};
