<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Correct: Only rename the table name (not schema-qualified) within same schema
        DB::statement('ALTER TABLE ren_core.vendors_master RENAME TO vendors_type');

        // Rename column
        DB::statement('ALTER TABLE ren_core.vendors_type RENAME COLUMN vendor_name TO type');
    }

    public function down(): void
    {
        // Rename column back
        DB::statement('ALTER TABLE ren_core.vendors_type RENAME COLUMN type TO vendor_name');

        // Rename table back
        DB::statement('ALTER TABLE ren_core.vendors_type RENAME TO vendors_master');
    }
};
