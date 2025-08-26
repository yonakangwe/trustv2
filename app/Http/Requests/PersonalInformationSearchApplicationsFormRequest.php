<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class PersonalInformationSearchApplicationsFormRequest extends FormRequest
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
        $rules = [
            'title' => 'required',
            'first_name' => 'required|string|min:1|max:30',
            'middle_name' => 'required|string|min:1|max:30',
            'last_name' => 'required|string|min:1|max:30',
            'gender' => 'required',
            'marital_status' => 'required',
            'date_of_birth' => 'required|date',
            'identity_type' => 'required',
            'identity_number' => 'required',
            'country_id' => 'required|numeric',
            'region_id' => 'nullable|numeric',
            'district_id' => 'nullable|numeric',
            'email_address' => 'nullable|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix|string|max:191',
            'mobile_number' => 'required|regex:/(0)[0-9]{9}/|min:10|max:10'
        ];

        return $rules;
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'email_address.required' => 'A valid Email Address Required',
            'mobile_number.required' => 'A valid mobile number format Required',
        ];
    }

    protected function failedValidation(Validator $validator) {
        $messages = $validator->errors()->all();
        throw new HttpResponseException(response()->json([
          'error' => true,
          'messages' => $messages
        ]));
    }

    /**
     * Get the request's data from the request.
     *
     *
     * @return array
     */
    public function getData()
    {
        $data = $this->only(['title', 'first_name', 'middle_name', 'last_name', 'gender', 'marital_status', 'date_of_birth', 'identity_type', 'identity_number', 'country_id', 'region_id', 'district_id', 'email_address', 'mobile_number']);
        return $data;
    }

}
