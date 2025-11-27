<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ⚠️ If you already have data in this column, you’ll lose it unless migrated manually
        Schema::table('ren_core.physician_responses', function (Blueprint $table) {
            $table->dropColumn('order_id');
        });

        Schema::table('ren_core.physician_responses', function (Blueprint $table) {
            $table->uuid('order_id')->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('ren_core.physician_responses', function (Blueprint $table) {
            $table->dropColumn('order_id');
        });

        Schema::table('ren_core.physician_responses', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->after('id');
        });
    }
};
