<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\Practices\src\Models\Practices;
class ClinicTemplate extends Model
{
    //
    use DatesTimezoneConversion;
    protected $table ='ren_core.template_clinics';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $population_include = [
        "id"
    ];
    
    protected $dates = [
        'created_at',
        'updated_at'
    ];  
    protected $fillable = [
        'id',
        'template_type',
        'template_id',
        'clinic_id',
        'status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    public function template(){
        return $this->belongsTo('RCare\Ccm\Models\Template','template_type_id');
    }

    public function users(){
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }

    public static function findclinic($id){ 
        return self::where('template_id', $id)
               ->where('template_type', 'ct')
               ->get();
    }

    public function contentTemplate()
    {
        return $this->belongsTo(ContentTemplate::class, 'template_id', 'id');
    }

    public function clinic()
    {
        return $this->belongsTo(Practices::class, 'clinic_id', 'id');
    }

    // public function clinic()
    // {
    //     return $this->belongsTo(Practices::class, 'clinic_id')->where('status', 1);
    // }

}
