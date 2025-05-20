<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Models;
use RCare\Org\OrgPackages\Medication\src\Models\Medication;
use Illuminate\Database\Eloquent\Model;
use Eloquent;
use DB;
use RCare\System\Traits\DatesTimezoneConversion;

class QuestionnaireTemplate extends Model
{
    //
    use DatesTimezoneConversion;
    protected $table ='ren_core.questionnaire_templates';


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
        'question',
        'updated_by',
        'created_by',
        'status',
        'sequence',
        'add_to_patient_status',
        'one_time_entry',
        'display_months',
        'score',
        'tags',
        'surgery',

        'content'

        'mandatory_module'

    ];

    public function template(){
        return $this->belongsTo('RCare\Org\OrgPackages\QCTemplates\src\Models\TemplateTypes','template_type_id');
    }

    // public function service(){
    //     return $this->belongsTo('RCare\Org\OrgPackages\Modules\src\Models\Module','module_id');
    // }

    // public function subservice(){
    //     return $this->belongsTo('RCare\Ccm\Models\RcareSubServices','component_id');
    // }

    public function module(){
        return $this->belongsTo('RCare\Org\OrgPackages\Modules\src\Models\Module','module_id');
    }

    public function components(){
        return $this->belongsTo('RCare\Org\OrgPackages\Modules\src\Models\ModuleComponents','component_id');
    }

    public function users(){
        return $this->belongsTo('RCare\Org\OrgPackages\Users\src\Models\Users','created_by');
    }

    public function stage(){
        return $this->belongsTo('RCare\Org\OrgPackages\Stages\src\Models\Stage','stage_id');
    }

    public function step(){
        return $this->belongsTo('RCare\Org\OrgPackages\StageCodes\src\Models\StageCode','stage_code');
    }
	
	public function surgeries(){
        return $this->belongsTo('RCare\Org\OrgPackages\Medication\src\Models\Medication','surgery');
    }

    // public function moduleComponents(){
    //     return $this->belongsTo('RCare\Org\OrgPackages\Modules\src\Models\ModuleComponents','component_id');
    // }

    public static function getQuestionnaire($template_id)
    {
        //echo $template_id;
        return QuestionnaireTemplate::where("template_type_id", $template_id)->get();
    }
    public static function activeTemplate()
    {
        return QuestionnaireTemplate::where("template_type_id", 6)->where('status',1)->get(); 
    }

    public static function questionaireSurgeyNameTemp()
    {
        // return self::where('template_type_id', 6)
        //     ->where('questionnaire_templates.status', 1)
        //     ->join('ren_core.surgery as surgeries', 'questionnaire_templates.surgery', '=', 'surgeries.id')
        //     ->select('surgeries.name as surgery_name', 'questionnaire_templates.content_title', 'questionnaire_templates.id')
        //     ->get();

        // return QuestionnaireTemplate::where('template_type_id', 6)
        // ->where('questionnaire_templates.status', 1)
        // ->join('ren_core.surgery as surgeries', function ($join) {
        //     $join->whereRaw("surgeries.id = ANY(STRING_TO_ARRAY(questionnaire_templates.surgery, ',')::BIGINT[])");
        // })
        // ->select('questionnaire_templates.id', 'questionnaire_templates.content_title', 'questionnaire_templates.surgery', 'surgeries.id as surgery_id', 'surgeries.name as surgery_name')
        // ->get();
                    

        // return QuestionnaireTemplate::where('template_type_id', 6)
        // ->where('questionnaire_templates.status', 1)
        // ->join('ren_core.template_surgeries ts', 'ts.template_id', '=' , 'questionnaire_templates.id')
        // ->join('ren_core.surgery s', 's.id', '=' , 'ts.surgery_id')
        // ->select('s.name as surgery_name', 'questionnaire_templates.content_title', 'questionnaire_templates.id')
        // ->get();

        // $query  = "SELECT s.name as surgery_name , qt.content_title, qt.id
        // FROM ren_core.questionnaire_templates qt
        // JOIN ren_core.template_surgeries ts ON ts.template_id = qt.id
        // JOIN ren_core.surgery s ON s.id = ts.surgery_id
        // WHERE qt.template_type_id = 6 and qt.status = 1";

        $query  = QuestionnaireTemplate::where('template_type_id', 6)
        ->where('questionnaire_templates.status', 1)
        ->select('questionnaire_templates.content_title', 'questionnaire_templates.id')
        ->get();
        return $query;
        // return DB::select($query);

        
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