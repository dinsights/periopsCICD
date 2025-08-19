<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFaxNumberColumnOnVendorAndLocation extends Migration
{
    public function up()
    {
        // Remove fax_number from ren_core.vendors_location
        Schema::table('ren_core.vendors_location', function (Blueprint $table) {
            if (Schema::hasColumn('ren_core.vendors_location', 'fax_number')) {
                $table->dropColumn('fax_number');
            }
        });

        // Add fax_number to vendor
        Schema::table('ren_core.vendors', function (Blueprint $table) {
            if (!Schema::hasColumn('ren_core.vendors', 'fax_number')) {
                $table->string('fax_number')->nullable()->after('email');
            }
        });
    }

    public function down()
    {
        // Re-add fax_number to ren_core.vendors_location
        Schema::table('ren_core.vendors_location', function (Blueprint $table) { 
            $table->string('fax_number')->nullable()->after('email');
        });

        // Drop fax_number from vendor
        Schema::table('ren_core.vendors', function (Blueprint $table) {
            $table->dropColumn('fax_number');
        });
    }
}
 