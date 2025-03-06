<?php

namespace RCare\Org\OrgPackages\DomainFeatures\src\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $table = 'ren_core.features';

    protected $fillable = [
        'feature_name', 
        'description',
        'created_at', 
        'updated_at', 
        'created_by', 
        'updated_by',
    ];

    public function domains()
    {
        return $this->belongsToMany(Domain::class, 'domain_feature_config')
                    ->withPivot('is_enabled', 'value')
                    ->withTimestamps();
    }

    public function users()
    {
        return $this->belongsTo('RCare\Org\OrgPackages\users\src\Models\users', 'updated_by');
    }
}
