<?php
namespace RCare\Patients\Models;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper; 
use RCare\System\Traits\DatesTimezoneConversion;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatientVendorRefferal extends Model
{
    
    protected $population_include = [
        "id"
    ]; 
  
    protected $dates = [ 
        'created_at',
        'updated_at', 
        'schedule_start_date',
    ];
	protected $primaryKey = 'id';
	

    // Define the actual table name (including schema if needed)
    protected $table = 'patients.patient_vendor_refferal';

    protected $fillable = [
        'vendor_type_id',
        'vendor_id',
        'patient_id',
        'comment', 
        'relevant_clinical_notes',
        'site_specific_instructions',
        'schedule_start_date',
        'schedule_time',
        'refferal_status',
        'status',
        'devices',
        'attachment_documents',
        'created_by',
        'updated_by', 
    ];

    
    public function vendors()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\Vendors', 'vendor_id');
    }
    public function vendorsTypes()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\Vendors\src\Models\VendorTypes', 'vendor_type_id');
    }
    public function users()
    {
         return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }
}
