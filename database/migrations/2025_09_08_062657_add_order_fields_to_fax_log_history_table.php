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
        Schema::table('ren_core.fax_log_history', function (Blueprint $table) {
             $table->uuid('order_id')->nullable()->unique()->after('id');
    $table->string('order_type')->nullable()->after('order_id');
    $table->string('order_status')->nullable()->after('order_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.fax_log_history', function (Blueprint $table) {
             // ✅ Drop added columns in reverse order
            $table->dropColumn(['order_status', 'order_type', 'order_id']);
        });
    }
};
