<?php


namespace RCare\Org\OrgPackages\Medication\src\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use RCare\System\Traits\DatesTimezoneConversion;

class SurgeryVendorType extends Model
{
    use HasFactory;

    protected $table = 'ren_core.surgery_vendor_type';

    protected $fillable = [
        'surgery_id',
        'vendor_type',
        'status',
        'created_by',
        'updated_by',
    ];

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
