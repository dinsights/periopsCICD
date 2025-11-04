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
            'name' => [
                'required',
                // 'regex:/^(?!.*[-\']{2})(?!.*\s{2})[a-zA-ZÀ-ÖØ-öø-ÿ0-9\s\'-]+$/'
                // 'regex:/^(?!.*[-\']{2})[a-zA-ZÀ-ÖØ-öø-ÿ0-9\s\'-]+$/' //allow multiple space
            ],
            'duration' => 'nullable|regex:/^\d+(\.\d+)?$/'  

        ];
    }
}
