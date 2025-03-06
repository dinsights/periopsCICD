<?php

namespace RCare\Org\OrgPackages\DomainFeatures\src\Models;

use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    protected $table = 'ren_core.domains';

    protected $fillable = [
        'domain_name', 
        'description', 
        'created_at', 
        'updated_at', 
        'created_by', 
        'updated_by',
    ];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'domain_feature_config')
                    ->withPivot('is_enabled', 'value')
                    ->withTimestamps();
    }

    public function users()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\users\src\Models\users', 'updated_by');
    }
}
