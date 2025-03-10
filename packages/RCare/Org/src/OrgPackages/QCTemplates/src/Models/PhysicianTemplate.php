<?php

namespace RCare\Org\OrgPackages\QCTemplates\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\QCTemplates\src\Models\ContentTemplate;
use RCare\Org\OrgPackages\Providers\src\Models\Providers;

class PhysicianTemplate extends Model
{
    //
    use DatesTimezoneConversion;
    protected $table ='ren_core.template_physicians';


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
        'physician_id',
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

    public function contentTemplate()
    {
        return $this->belongsTo(ContentTemplate::class, 'template_id', 'id');
    }

    public function physician()
    {
        return $this->belongsTo(Providers::class, 'physician_id', 'physician_id');
    }

    public function provider()
    {
        return $this->belongsTo(Providers::class, 'physician_id', 'physician_id');
    }

    // public function provider()
    // {
    //     return $this->belongsTo(Providers::class, 'physician_id')->where('status', 1);
    // }


}
