<?php

namespace RCare\Org\OrgPackages\DomainFeatures\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DomainFeaturesAddRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    /*public function authorize()
    {
        return true;
    }*/

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'url'                 => 'required|url',
            'features'            => 'required',
            'digit_in_otp'        => 'required|integer|min:1|max:5',
            'otp_max_attempts'    => 'required',
            'password_attempts'   => 'required|integer|min:1|max:3',
            'no_of_days'          => 'required|integer|min:1|max:3',
            'otp_text'            => 'nullable|required_without:otp_email|boolean',
            'otp_sent_mode' => [
                //This hidden field is added only to show error messages.
                function ($attribute, $value, $fail) {
                    if (!$this->otp_text && !$this->otp_email) {
                        $fail('At least one of text or email must be selected.');
                    }
                },
            ],
            'otp_email'           => 'nullable|required_without:otp_text|boolean',
            'session_timeout'     => 'required|integer|min:1|max:5',
            'logoutpoptime'       => 'required|integer|min:1|max:5',
            'idle_time_redirect'  => 'required|integer|min:1|max:5',
            'block_time'          => 'required|integer|min:1|max:5',
            'file'                => 'nullable|mimes:jpeg,jpg,png',
            'business_start_time' => 'required|date_format:H:i:s',
            'business_end_time'   => 'required|date_format:H:i:s|after:business_start_time',
        ];
    }
}