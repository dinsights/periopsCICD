<?php


namespace RCare\Org\OrgPackages\Medication\src\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use RCare\System\Traits\DatesTimezoneConversion;

class SurgeryVendorDevices extends Model
{
    use HasFactory;

    protected $table = 'ren_core.surgery_vendor_devices';

    protected $fillable = [
        'suregry_id',
        'vendor_type_id',
        'device_id',
        'status',
        'created_by',
        'updated_by',
    ];
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }

    public function DeviceName()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\VendorServices','device_id');
    }
    // Optional: Define relationships
    // public function surgery()
    // {
    //     return $this->belongsTo(Surgery::class);
    // }

    // public function creator()
    // {
    //     return $this->belongsTo(User::class, 'created_by');
    // }

    // public function updater()
    // {
    //     return $this->belongsTo(User::class, 'updated_by');
    // }
}
