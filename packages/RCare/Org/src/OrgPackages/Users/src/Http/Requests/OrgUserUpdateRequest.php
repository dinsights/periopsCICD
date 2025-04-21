<?php
namespace RCare\Org\OrgPackages\Users\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class OrgUserUpdateRequest extends FormRequest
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
        return validationRules(True, 
            [
                'f_name'                => 'required|alpha_spaces|max:50',
                'l_name'                => 'required|alpha_spaces|max:50',
                // 'email'                 => 'required|email:rfc,dns|unique:ren_core.users,email,'.$request->id,
                // 'email' => [
                //     'required',
                //     // 'email:rfc,dns',
                //     Rule::unique('ren_core.users', 'email')->ignore($request->id, 'id'), // Exclude the current record from the unique check
                // ],
                'email' => [
                    'required',
                    // 'email:rfc,dns',
                    Rule::unique('ren_core.users', 'email')->ignore($request->id, 'id'), // Exclude the current record from the unique check
                    'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                ],
                // 'role'                  => 'required|integer',
                // 'report_to'             => 'required|integer',
                // 'status'                => 'required|integer', 
                'country_code'          => 'required',
                'number'                => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number')->ignore($request->id, 'id'),
                'dob'                   => 'nullable',
                'gender'                => 'nullable',
               /* 'practice__id'          => 'required',*/
                // 'profile_img'           => 'required',
                // 'category_id'           => 'required',
            //    'extension'              =>'nullable|min:2|regex:/^[0-9]*$/',
            //     'office_id'             => 'nullable|integer',
            //     "emp_id"                => 'required|alpha_num|max:10|unique:ren_core.users,emp_id,'.$request->id
            ]
        );

    }
}
