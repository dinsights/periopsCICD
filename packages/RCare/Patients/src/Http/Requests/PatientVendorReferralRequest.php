<?php

namespace RCare\Patients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;

class PatientVendorReferralRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ✅ Allow all users for now; adjust as needed
    }

    public function rules(): array
    {
        return [
            'vendor_type'     => ['required', 'exists:ren_core.vendor_type,id'],

        // 'device_id'       => [
        //     Rule::requiredIf(function () {
        //         return $this->input('vendor_type') == 1; // DME type
        //     }),
        //     'array',
        // ],
        //'device_id.*'     => 'exists:ren_core.devices,id',
            'device_id' => 'required_if:vendor_type,1|array',
            // 'vendor_id'                  => 'nullable|exists:ren_core.vendors,id',
            // 'all_vendor_id'              => 'nullable|exists:ren_core.vendors,id',
            // 'vendor_id'     => 'nullable|exists:ren_core.vendors,id|required_without:all_vendor_id',
            // 'all_vendor_id' => 'nullable|exists:ren_core.vendors,id|required_without:vendor_id',
            'practice_id'               => 'required|exists:ren_core.practices,id',
            'provider_id'               => 'required|exists:ren_core.users,id',

          //  'fname'                     => 'required|string|max:255',
          //  'lname'                     => 'required|string|max:255',
          //  'mname'                     => 'nullable|string|max:255',
          //  'suffix'                    => 'nullable|string|max:20',

           // 'dob'                       => 'required|date|before:today',
           // 'gender'                    => 'required|in:0,1,2,3', // assuming 0 => Male, etc.

         //   'country_code'              => 'nullable|string|max:5',
         //   'mob'                       => 'required|string|max:15',
          //  'email'                     => 'required|email|max:255',

          //  'surgery_id'                => 'required', // replace with your actual table name
          //  'surgery_date'             => 'required|date|after_or_equal:today',

            'schedule_start_date'      => 'required|date|after_or_equal:today',
           // 'schedule_time'            => 'required|string', // adjust format if needed
             // ✅ Enforce HHMMSS 24-hour format for schedule_time
           'schedule_time' => [
                'required',
                'regex:/^(?:[01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/'
            ],


           // 'comment'                  => 'nullable|string|max:2000',
           // 'relevant_clinical_notes' => 'nullable|string|max:2000',
         //   'site_specific_instructions' => 'nullable|string|max:2000',
            'ref_via' => ['required', Rule::in(['sent_via_fax', 'sent_via_portal'])],
           // 'ref_via'                  => 'required|in:sent_via_fax,sent_via_portal',
        ];
    }

    public function messages(): array
    {
        return [
            'ref_via.required' => 'You must select how to send the referral (Fax or Portal).',
            'device_id.required_if'      => 'Please select at least one device',
            'schedule_time.regex' => 'The schedule time must be in HH:MM:SS 24-hour format (e.g., 15:30:00 for 3:30 PM). Hours must be between 00 and 23.',
        ];
    }
}
 