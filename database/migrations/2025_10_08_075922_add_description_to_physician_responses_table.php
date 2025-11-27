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
        // Use raw SQL for schema-qualified table
        DB::statement('ALTER TABLE ren_core.physician_responses ADD COLUMN description TEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE ren_core.physician_responses DROP COLUMN description');
    }
};
