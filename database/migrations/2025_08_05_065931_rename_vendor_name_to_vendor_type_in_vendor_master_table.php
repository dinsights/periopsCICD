<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Rename table within the same schema
        DB::statement('ALTER TABLE ren_core.vendors_master RENAME TO ren_core.vendors_type');

        // Rename column inside the new table
        DB::statement('ALTER TABLE ren_core.vendors_type RENAME COLUMN vendor_name TO type');
    }

    public function down(): void
    {
        // Rename column back
        DB::statement('ALTER TABLE ren_core.vendors_type RENAME COLUMN type TO vendor_name');

        // Rename table back
        DB::statement('ALTER TABLE ren_core.vendors_type RENAME TO ren_core.vendors_master');
    }
};
