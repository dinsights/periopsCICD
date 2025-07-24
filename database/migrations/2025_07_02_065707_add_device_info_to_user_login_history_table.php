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
        // Drop columns if they already exist
        DB::statement('ALTER TABLE ren_core.user_login_history DROP COLUMN IF EXISTS ip_address');
        DB::statement('ALTER TABLE ren_core.user_login_history DROP COLUMN IF EXISTS user_agent');
        DB::statement('ALTER TABLE ren_core.user_login_history DROP COLUMN IF EXISTS device_hash');
        DB::statement('ALTER TABLE ren_core.user_login_history DROP COLUMN IF EXISTS fingerprint');

        // Add new columns
        Schema::table('ren_core.user_login_history', function (Blueprint $table) {
            $table->string('ip_address', 255)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->string('device_hash', 255)->nullable();
            $table->string('fingerprint', 255)->nullable();
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.user_login_history', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'user_agent', 'device_hash', 'fingerprint']);
        });
    }
};
