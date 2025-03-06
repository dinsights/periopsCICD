<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;

class SurgeryTemplate extends Model
{
    //
    use DatesTimezoneConversion;
    protected $table ='ren_core.template_surgeries';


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
        'surgery_id',
        'status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    public function template(){
        return $this->belongsTo('RCare\Ccm\Models\Template','template_type_id');
    }

    public function service(){
        return $this->belongsTo('RCare\Org\OrgPackages\Modules\src\Models\Module','module_id');
    }

    public function subservice(){
        return $this->belongsTo('RCare\Org\OrgPackages\Modules\src\Models\ModuleComponents','component_id');
    }

    public function users(){
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','updated_by');
    }
    

    public static function find($id){ 
        return self::where('id',$id)->first();
    }
    public function stage(){
        return $this->belongsTo('RCare\Org\OrgPackages\Stages\src\Models\Stage','stage_id');
    }

    public function step(){
        return $this->belongsTo('RCare\Org\OrgPackages\StageCodes\src\Models\StageCode','stage_code');
    }

    public function contentTemplate()
    {
        return $this->belongsTo(ContentTemplate::class, 'template_id', 'id');
    }

    public function surgery()
    {
        return $this->belongsTo(Medication::class, 'surgery_id', 'id');
    }
    // public function surgery()
    // {
    //     return $this->belongsTo(Medication::class, 'surgery_id')->where('status', 1);
    // }



}
