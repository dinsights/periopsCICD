<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ClinicTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\PhysicianTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\SurgeryTemplate;

class ContentTemplate extends Model
{
    //
    use DatesTimezoneConversion;
    protected $table ='ren_core.content_templates';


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
        'content_title', 
        'module_id', 
        'component_id', 
        'stage_id', 
        'stage_code', 
        'template_type_id', 
        'content', 
        'created_at', 
        'updated_at', 
        'created_by', 
        'updated_by', 
        'status', 
        'device_id',
        'questionnaire_link',
        'file_upload_path',
        'mandatory_module'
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

    public static function getContent($template_id)
    {
        return ContentTemplate::where("template_type_id", $template_id)->where("status", 1)->orderBy('id','DESC')->get();
    }

    public static function getActiveContentScripts() 
    {
        return ContentTemplate::where('status', 1)
        ->whereNotNull('content_title')
        ->orderBy('content_title','ASC')->get();
    }
    
    public static function getContentScripts($module_id, $submodule_id, $stage_id, $step_id,$device_id) 
    {
        
            return ContentTemplate::where("module_id", 8)
            ->where("status", 1)
            ->orderBy('id','ASC')->get();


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

    // public function clinicTemplates()
    // {
    //     return $this->hasMany(ClinicTemplate::class, 'template_id', 'id');
    // }

    // public function physicianTemplates()
    // {
    //     return $this->hasMany(PhysicianTemplate::class, 'template_id', 'id');
    // }

    // public function surgeryTemplates()
    // {
    //     return $this->hasMany(SurgeryTemplate::class, 'template_id', 'id');
    // }
    public function clinicTemplates()
    {
        return $this->hasMany(ClinicTemplate::class, 'template_id')
        ->where('status', 1)
        ->with('clinic');
    }
    
    public function physicianTemplates()
    {
        return $this->hasMany(PhysicianTemplate::class, 'template_id')
        ->where('status', 1)
        ->with('provider.users_physician');
    }
    
    public function surgeryTemplates()
    {
        return $this->hasMany(SurgeryTemplate::class, 'template_id')
            ->where('status', 1)
            ->with('surgery');
    }

}
