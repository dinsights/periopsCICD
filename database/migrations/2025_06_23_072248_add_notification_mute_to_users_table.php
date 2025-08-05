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
          // Drop the column if it already exists (to avoid error)
        DB::statement("ALTER TABLE ren_core.users DROP COLUMN IF EXISTS notification_mute");

        // Add the column
        Schema::table('ren_core.users', function (Blueprint $table) {
            $table->boolean('notification_mute')->default(true)->after('updated_by');
        });
    }

    /**
     * Reverse the migrations. 
     */
    public function down(): void
    {
        Schema::table('ren_core.users', function (Blueprint $table) {
            $table->dropColumn('notification_mute');
        });
    }
};
