<?php
namespace RCare\Org\OrgPackages\Vendors\src\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Http\Request; 
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class VendorsLocationAddRequest extends FormRequest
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
            [   'vendor_id'  => 'required|integer', 
                'f_name'     => 'required|alpha_spaces|max:50', 
                'l_name'     => 'required|alpha_spaces|max:50',
                'm_name'      =>'nullable',
                'email' => [
                    'required',
                    // 'email:rfc,dns',
                    Rule::unique('ren_core.users', 'email'),
                    'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.(com|net|org|edu|gov|co\.uk|in)$/',
                    // ->where(function ($query) {
                    //     return $query->where('status', 1);
                    // }),
                ],
                'password' => [
                    'required',
                    Password::min(8) 
                        ->mixedCase() 
                        ->numbers()
                        ->symbols(),
                ],
                'country_code'   => 'required',
                'mob'            => 'required|regex:/^\(\d{3}\) \d{3}-\d{4}$/',Rule::unique('ren_core.users', 'number'),
                
            ]
        );

    }
}
