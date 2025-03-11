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
        Schema::table('ren_core.content_templates', function (Blueprint $table) {
            $table->smallInteger('mandatory_module')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.content_templates', function (Blueprint $table) {
            $table->dropColumn('mandatory_module');
            //
        });
    }
};
