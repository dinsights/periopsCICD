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
          Schema::table('ren_core.user_login_history', function (Blueprint $table) {
            $table->dropColumn('fingerprint');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.user_login_history', function (Blueprint $table) {
            $table->text('fingerprint')->nullable();
        });
    }
};
