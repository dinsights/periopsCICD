<?php
namespace RCare\Org\OrgPackages\Practices\src\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class practicesAddRequest extends FormRequest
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
    public function rules(Request $request)
    {
        $emailRules = [
            'nullable',
            'regex:/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', // Improved regex
        ];
        
        if ($request->id) {
            $emailRules[] = Rule::unique('ren_core.practices', 'email')->ignore($request->id, 'id');
        } else {
            $emailRules[] = Rule::unique('ren_core.practices', 'email');
        }

        return validationRules(True,
            [
                'name'                  => 'required|min:2|regex:/^[a-zA-Z\d\-_().,\s]+$/i',
                'number'                => 'required|max:14|phone',//'required|min:6|alpha_num',
                // 'location'              => 'required|min:2|regex:/^[a-zA-Z0-9.-]*$/',
                'location'              => 'required|min:2|regex:/^[a-zA-Z0-9 .-]+$/',
                'phone'                 => 'required|max:14|phone', 
                // 'key_contact'           => 'required|min:2|regex:/^[a-zA-Z0-9,.-]*$/',
                // 'key_contact'           => 'required|min:2|regex:/^[a-zA-Z0-9,.\s-]*$/', //for space
                // 'address'               => 'required|min:3|address',
                'address'               => 'required|min:3|regex:/^[a-zA-Z0-9,.\s-]*$/',
                // 'outgoing_phone_number' => 'required|max:14|phone',
                // 'billable'              => 'nullable|boolean',
                // 'practice_group'        => 'nullable|integer',
                // 'practice_type'         => 'required'
                // 'email'                    =>'nullable',
                'email' => $emailRules,
            ]
        );

    }
}
