<?php

namespace RCare\FaxAPI\Models;

use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
// use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use RCare\System\Traits\DatesTimezoneConversion;

class FaxVendor extends Model
{
    use DashboardFetchable, ModelMapper, DatesTimezoneConversion, HasFactory, Notifiable;

    protected $table = 'ren_core.fax_vendor';

    protected $fillable = [
        'vendor_name',
        'client_id',
        'header_format',
        'header_clientid_attribute_name',
        'access_token',
        'file_path_request_url',
        'file_path_request_type',
    ];
}
