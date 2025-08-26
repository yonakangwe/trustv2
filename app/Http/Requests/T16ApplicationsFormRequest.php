<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class T16ApplicationsFormRequest extends FormRequest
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

            'box_number' => 'nullable|numeric',
            'country_id' => 'nullable|numeric',
            'formt16_attachment' => 'nullable|file',
            'minute_attachment' => 'nullable|file',
            'ward_id' => 'nullable|numeric',
            'date_of_minute' => 'nullable|date',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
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
        $data = $this->only(['box_number', 'country_id', 'formt16_attachment', 'minute_attachment', 'ward_id', 'date_of_minute']);
        return $data;
    }
}
