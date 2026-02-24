<?php

namespace RCare\Org\OrgPackages\Medication\src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicationRequest extends FormRequest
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
            // 'name' => 'required|regex:/^[a-zA-Z\s\/-]+$/',
            'code' => 'nullable',
            'name' => [
                'nullable',
                // 'regex:/^(?!.*[-\']{2})(?!.*\s{2})[a-zA-ZÀ-ÖØ-öø-ÿ0-9\s\'-]+$/'
                // 'regex:/^(?!.*[-\']{2})[a-zA-ZÀ-ÖØ-öø-ÿ0-9\s\'-]+$/' //allow multiple space
            ],
            'duration' => 'nullable|regex:/^\d+(\.\d+)?$/' ,
            'category' => 'required',
            'sub_category' => 'required',

            // 'category' => 'required|integer|exists:ren_core.category,id',
            // 'sub_category' => 'required|integer|exists:ren_core.sub_category,id', 

        ];
    }

     public function messages()
    {
        return [
            'category.required' => 'Category is required.',
            'category.exists' => 'Selected category is invalid.',
            'sub_category.required' => 'Sub-category is required.',
            'sub_category.exists' => 'Selected sub-category is invalid.',
        ];
    }
}
