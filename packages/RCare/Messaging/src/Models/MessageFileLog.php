<?php

namespace RCare\Messaging\Models;
use RCare\System\Support\DashboardFetchable;
use RCare\System\Support\ModelMapper;
use RCare\System\Support\GeneratedFillableModel;
use RCare\System\Traits\DatesTimezoneConversion;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class MessageFileLog extends Model
{
    //
    use DashboardFetchable, ModelMapper,DatesTimezoneConversion;
    protected $table ='ccm.message_file_log';

        /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $timestamps = true;
    protected $population_include = [
        "id"
    ]; 
    

    protected $dates = [
        'created_at',
        'updated_at',
    ];
 
    protected $fillable = [
        'id', 
        'message_log_id',
        'file_name',
        'created_by',
        'updated_by'
    ]; 
	
	
} 