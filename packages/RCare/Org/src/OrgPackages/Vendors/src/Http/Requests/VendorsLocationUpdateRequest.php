<?php
namespace RCare\Org\OrgPackages\Vendors\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorsLocationUpdateRequest extends FormRequest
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
                'vendor_id' =>'required|integer', 
                'f_name' => 'required|alpha_spaces|max:50', 
                'l_name' => 'required|alpha_spaces|max:50',
                'm_name' =>'nullable',
                'email' => 'required',Rule::unique('ren_core.users', 'email')->ignore($request->id, 'id'), 
                'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/', // Exclude the current record from the unique check
                'country_code'          => 'required',
                'mob'                => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number')->ignore($request->id, 'id'),
            ]
        );

    }
}
