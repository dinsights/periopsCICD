<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateVendorAndVendorsLocationTables extends Migration
{
    public function up()
    {
        // Remove columns from vendors_location table
        Schema::table('ren_core.vendors_location', function (Blueprint $table) {
            if (Schema::hasColumn('ren_core.vendors_location', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('ren_core.vendors_location', 'tax_id')) {
                $table->dropColumn('tax_id');
            }
            if (Schema::hasColumn('ren_core.vendors_location', 'npi_number')) {
                $table->dropColumn('npi_number');
            }
            if (Schema::hasColumn('ren_core.vendors_location', 'hippa_compliment')) {
                $table->dropColumn('hippa_compliment');
            }
            if (Schema::hasColumn('ren_core.vendors_location', 'address')) {
                $table->dropColumn('address');
            }
        });

        // Add columns to vendor table
        Schema::table('ren_core.vendors', function (Blueprint $table) {
            if (!Schema::hasColumn('vendors', 'type')) {
                $table->string('type')->nullable()->after('vendor_id');
            }
            if (!Schema::hasColumn('vendors', 'tax_id')) {
                $table->string('tax_id')->nullable()->after('type');
            }
            if (!Schema::hasColumn('vendors', 'npi_number')) {
                $table->string('npi_number')->nullable()->after('tax_id');
            }
            if (!Schema::hasColumn('vendors', 'hippa_compliment')) {
                $table->boolean('hippa_compliment')->default(false)->after('npi_number');
            }
            if (!Schema::hasColumn('vendors', 'address_1')) {
                $table->string('address_1')->nullable()->after('hippa_compliment');
            }
            if (!Schema::hasColumn('vendors', 'address_2')) {
                $table->string('address_2')->nullable()->after('address_1');
            }
            if (!Schema::hasColumn('vendors', 'city')) {
                $table->string('city')->nullable()->after('address_2');
            }
            if (!Schema::hasColumn('vendors', 'state')) {
                $table->string('state')->nullable()->after('city');
            }
            if (!Schema::hasColumn('vendors', 'zipcode')) {
                $table->string('zipcode')->nullable()->after('state');
            }
        });
    }

    public function down()
    {
        // Re-add columns to vendors_location table
        Schema::table('ren_core.vendors_location', function (Blueprint $table) {
            $table->string('type')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('npi_number')->nullable();
            $table->boolean('hippa_compliment')->default(false);
            $table->string('address')->nullable();
        });

        // Drop newly added columns from vendor table
        Schema::table('vendor', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'tax_id',
                'npi_number',
                'hippa_compliment',
                'address_1',
                'address_2',
                'city',
                'state',
                'zipcode',
            ]);
        });
    }
}
