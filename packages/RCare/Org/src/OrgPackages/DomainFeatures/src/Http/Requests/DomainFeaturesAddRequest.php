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
            'digit_in_otp'        => 'required',
            'otp_max_attempts'    => 'required',
            'password_attempts'   => 'required',
            'no_of_days'          => 'required|integer|min:1',
            'otp_text'            => 'nullable|required_without:otp_email|boolean',
            'otp_email'           => 'nullable|required_without:otp_text|boolean',
            'session_timeout'     => 'required',
            'logoutpoptime'       => 'required',
            'idle_time_redirect'  => 'required',
            'block_time'          => 'required',
        ];
    }
}
