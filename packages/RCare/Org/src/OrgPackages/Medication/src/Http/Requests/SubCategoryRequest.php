<?php

namespace RCare\Org\OrgPackages\Medication\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubCategoryRequest extends FormRequest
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
            //
            // 'description'          => 'required|regex:/^[a-zA-Z0-9-%+().# ]+$/|medication_unique_name', //|unique:ren_core.medication,description,'.$this->id,
            // 'drug_reaction' => 'nullable|regex:/^[a-zA-Z0-9-, ]+$/'
            'category' =>'required',
            'sub_category' => 'required|min:2|max:50|alpha_spaces|unique:ren_core.category,category'
        ];
    }
}
