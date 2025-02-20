<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Medication\src\Models\ClinicPhysicianSurgery;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\QCTemplates\src\Models\QuestionnaireTemplate;
use RCare\Org\OrgPackages\Users\src\Models\Users;

class TemplateMapping extends Model
{
    use HasFactory;
    use DatesTimezoneConversion;

    protected $table = 'ren_core.template_mapping'; // Define the table name if it's different from Laravel's default
    protected $primaryKey = 'id';
    public $timestamps = true; // Enable timestamps

    protected $population_include = [
        "id"
    ];
    
    protected $dates = [
        'created_at',
        'updated_at'
    ];  

    protected $fillable = [
        'id',
        'clinic_physician_surgery_id',
        'content_template_id',
        'decision_tree_template_id',
        'created_by',
        'updated_by'
    ];

    public function clinicPhysicianSurgery()
    {
        return $this->belongsTo(ClinicPhysicianSurgery::class, 'clinic_physician_surgery_id');
    }

    public function contentTemplate()
    {
        return $this->belongsTo(ContentTemplate::class, 'content_template_id');
    }

    public function decisionTreeTemplate()
    {
        return $this->belongsTo(QuestionnaireTemplate::class, 'decision_tree_template_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}
