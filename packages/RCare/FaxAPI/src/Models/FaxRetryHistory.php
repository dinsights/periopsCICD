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

class FaxRetryHistory extends Model
{
    protected $table = 'ren_core.fax_retry_histories';

    protected $fillable = [
        'fax_log_id',
        'retry_num',
        'status',
        'error',
        'attempted_at',
    ];

    public function faxLog()
    {
        return $this->belongsTo(FaxLogHistory::class, 'fax_log_id');
    }
}
  