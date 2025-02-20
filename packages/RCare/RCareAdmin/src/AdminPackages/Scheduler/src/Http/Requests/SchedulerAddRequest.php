<?php
namespace RCare\RCareAdmin\AdminPackages\Scheduler\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SchedulerAddRequest extends FormRequest 
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    { 
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return validationRules(True,
            [
                'day_before_surgery'  => 'required|integer', 
                'time_of_execution'   => 'required|date_format:H:i:s', // Validates time in HH:mm (24-hour format)//'required', 
                'content_temp_id'     => 'required',
                'scheduler_type'      => 'required',
            ]
        );

    }
}
