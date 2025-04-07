<?php

namespace RCare\Org\OrgPackages\DomainFeatures\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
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

    public function rules(){       
         $id = $this->route('id') ?? $this->input('id'); // Get ID from route or input

        return [
            'url' => [
                'required',
                'url',
                Rule::unique('ren_core.domain_features', 'url')
                    ->ignore($id, 'id') // Ignore the same record on update
                    // ->whereNull('deleted_at'), // If soft deletes are used
            ],
            'features'            => 'required',
            'digit_in_otp'        => 'required|integer|min:1|max_digits:5',
            'otp_max_attempts'    => 'required|integer|min:1|max:10',
            'password_attempts'   => 'required|integer|min:1|max:10|max_digits:3',
            'no_of_days'          => 'required|integer|min:1|max_digits:3',
            'otp_text'            => 'nullable|required_without:otp_email|boolean',
            'otp_sent_mode' => [
                function ($attribute, $value, $fail) {
                    if (!$this->otp_text && !$this->otp_email) {
                        $fail('At least one of text or email must be selected.');
                    }
                },
            ],
            'otp_email'           => 'nullable|required_without:otp_text|boolean',
            'session_timeout'     => 'required|integer|min:1|max_digits:5',
            'logoutpoptime'       => 'required|integer|min:1|max_digits:5',
            'idle_time_redirect'  => 'required|integer|min:1|max_digits:5',
            'block_time'          => 'required|integer|min:1|max_digits:5',
            'file'                => 'nullable|mimes:jpeg,jpg,png|max:2048',
            'business_start_time' => 'required|date_format:H:i:s',
            'business_end_time'   => 'required|date_format:H:i:s|after:business_start_time',
        ];
    }

}