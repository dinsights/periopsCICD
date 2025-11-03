<?php

namespace RCare\Org\OrgPackages\Providers\src\Models;
use Illuminate\Database\Eloquent\Model;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use Carbon\Carbon;
use RCare\System\Traits\DatesTimezoneConversion;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Org\OrgPackages\Vendors\src\Models\Vendors;


class PhysicianVendor extends Model
{
    protected $table = 'ren_core.physician_vendor';

    protected $fillable = [
        'physician_id',
        'vendor_id',
        'status',
        'created_at',
        'updated_at',
    ];

    public $timestamps = true;

   public function physician()
{
    return $this->belongsTo(Users::class, 'physician_id');
}

public function vendor()
{
    return $this->belongsTo(Vendors::class, 'vendor_id');
}
}