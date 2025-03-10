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
        return [
            'day_before_surgery'  => 'required|integer|min:1',
            'time_of_execution'   => 'required|date_format:H:i:s', // Validates time in HH:mm:ss (24-hour format)
            'scheduler_type'      => 'required',
            'template_type'       => 'required',
            'content_temp_id'     => 'required_if:template_type,CT',
            'que_temp_id'         => 'required_if:template_type,DT',
            'comments'            => 'nullable|string|max:250',
        ];
        

    }
}
