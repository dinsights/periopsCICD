<?php

namespace RCare\Patients\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientUploadFile extends Model
{
    use HasFactory;

    protected $table = 'patients.patient_upload_file';

    protected $fillable = [
        'patient_id',
        'file_url',
        'file_name',
        'file_type',
        'created_by',
        'updated_by',
        'last_access_time',
        'preview_count',
        'is_Expired',
    ];

   
}
 