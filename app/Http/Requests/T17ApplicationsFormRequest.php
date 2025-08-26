<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class T17ApplicationsFormRequest extends FormRequest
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
        $rules = [

            'user_id' => 'nullable',
            'trust_incorporation_id' => 'nullable',
            'form_change' => 'nullable|string|min:15',
            'effect_change' => 'nullable|string|min:15',
            'date_change' => 'nullable|date',
            'letter_attachment' => 'nullable|mimes:pdf|max:8192',
            'formt17_attachment' => 'nullable|mimes:pdf|max:8192',
            'constitution_attachment' => 'nullable|mimes:pdf|max:8192'
        ];

        return $rules;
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
        $data = $this->only(['user_id', 'trust_incorporation_id', 'form_change', 'effect_change', 'date_change', 'letter_attachment', 'formt17_attachment', 'constitution_attachment']);
        $data['user_id'] = Auth::Id();
        return $data;
    }
}
