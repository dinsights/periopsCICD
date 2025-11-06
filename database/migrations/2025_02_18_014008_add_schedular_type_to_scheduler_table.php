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
        // Add columns only if they don't already exist
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            if (!Schema::hasColumn('ren_core.scheduler', 'scheduler_type')) {
                $table->tinyInteger('scheduler_type')
                    ->after('day_before_surgery')
                    ->default(0)
                    ->comment('0 = Pre-Surgery, 1 = Post-Surgery');
            }

            if (!Schema::hasColumn('ren_core.scheduler', 'template_type')) {
                $table->string('template_type', 10)
                    ->after('scheduler_type')
                    ->nullable()
                    ->comment('DT = Decision Tree, CT = Content Template');
            }
        });

        // Update only if the column exists
        if (Schema::hasColumn('ren_core.scheduler', 'template_type')) {
            DB::table('ren_core.scheduler')->update(['template_type' => 'CT']);

            // Make it NOT NULL if needed
            Schema::table('ren_core.scheduler', function (Blueprint $table) {
                $table->string('template_type', 10)->nullable(false)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ren_core.scheduler', function (Blueprint $table) {
            if (Schema::hasColumn('ren_core.scheduler', 'scheduler_type')) {
                $table->dropColumn('scheduler_type');
            }

            if (Schema::hasColumn('ren_core.scheduler', 'template_type')) {
                $table->dropColumn('template_type');
            }
        });
    }
};
