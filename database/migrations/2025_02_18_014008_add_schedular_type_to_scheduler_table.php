<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            $table->tinyInteger('scheduler_type')
                ->after('day_before_surgery')
                ->default(0)
                ->comment('0 = Pre-Surgery, 1 = Post-Surgery');

            $table->string('template_type', 10)
                ->after('scheduler_type')
                ->nullable() // Make it nullable first
                ->comment('DT = Decision Tree, CT = Content Template');
        });

        // Step 2: Update existing rows with a default value
        DB::table('ren_core.scheduler')->update(['template_type' => 'CT']);

        // Step 3: Alter the column to make it NOT NULL
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            $table->string('template_type', 10)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            $table->dropColumn('scheduler_type');
            $table->dropColumn('template_type');
        });
    }
};
