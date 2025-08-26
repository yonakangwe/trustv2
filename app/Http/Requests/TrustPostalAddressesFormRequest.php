<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class TrustPostalAddressesFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
                         'active' => 'boolean',
            'box_number' => 'nullable|numeric|string|min:1|max:10',
            'country_id' => 'nullable|numeric|min:0',
            't16_application_id' => 'nullable',
            'trust_incorporation_id' => 'nullable',
            'ward_id' => 'nullable',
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
        $data = $this->only(['active', 'box_number', 'country_id', 't16_application_id', 'trust_incorporation_id', 'ward_id']);
        $data['active'] = $this->has('active');

        return $data;
    }

}
