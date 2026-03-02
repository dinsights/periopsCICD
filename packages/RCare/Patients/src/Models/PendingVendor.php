<?php

namespace RCare\Patients\Models;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper; 
use RCare\System\Traits\DatesTimezoneConversion;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;

class PendingVendor extends Model
{
    use HasFactory;

    protected $table = 'ren_core.pending_vendors';

    protected $population_include = [
        "id"
    ]; 
  
    protected $dates = [ 
        'created_at',
        'updated_at', 
    ];

    protected $fillable = [
        'physician_id',
        'vendor_name',
        'vendor_type_id',
        'fax_number',
        'npi_number',
        'tax_id',
        'hipaa_compliant',
        'address1',
        'city',
        'state',
        'zip_code',
        'first_name',
        'middle_name',
        'last_name',
        'country_code',
        'phone_number',
        'email',
        'status',
        'admin_notes',
        'comment',              // ✅ add this
        'default',    // ✅ add this
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => 'string', // Ensure status is treated as string
    ];

    public function physician()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users', 'physician_id');
    }

    // Vendor type (e.g. pharmacy, lab, etc.)
    public function vendorType()
    {
        return $this->belongsTo(VendorTypes::class, 'vendor_type_id');
    }

    /**
     * Relationships
     */
}
