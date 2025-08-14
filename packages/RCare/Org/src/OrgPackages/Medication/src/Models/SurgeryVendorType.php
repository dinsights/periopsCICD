<?php


namespace RCare\Org\OrgPackages\Medication\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;
use RCare\Org\OrgPackages\Medication\src\Models\SurgeryVendorDevices;
use RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use RCare\System\Traits\DatesTimezoneConversion;

class SurgeryVendorType extends Model
{
    use HasFactory;

    protected $table = 'ren_core.surgery_vendor_type';

    protected $fillable = [
        'surgery_id',
        'vendor_type_id',
        'status',
        'created_by',
        'updated_by',
    ];

    // Optional: Define relationships
    public function surgery()
    {
        return $this->belongsTo(Medication::class,'surgery_id');
    }

    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }

    public function vendorsType()
    {
        return $this->belongsTo(VendorTypes::class, 'vendor_type_id');
    }

    public function devices() {
        return $this->belongsTo(SurgeryVendorDevices::class,'surgery_id');        
    }
}
