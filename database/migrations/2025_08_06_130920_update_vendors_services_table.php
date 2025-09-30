<?php use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

class UpdateVendorsServicesTable extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE ren_core.vendors_services DROP COLUMN vendor_id');
        DB::statement('ALTER TABLE ren_core.vendors_services RENAME COLUMN service_id TO vendor_type_id');
        DB::statement('ALTER TABLE ren_core.vendors_services ALTER COLUMN device TYPE VARCHAR(255)');
    }
 
    public function down()
    {
        DB::statement('ALTER TABLE ren_core.vendors_services ADD COLUMN vendor_id BIGINT');
        DB::statement('ALTER TABLE ren_core.vendors_services RENAME COLUMN vendor_type_id TO service_id');
        DB::statement('ALTER TABLE ren_core.vendors_services ALTER COLUMN device TYPE JSON');
    }
}
