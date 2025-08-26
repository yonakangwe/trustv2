<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class TrustApplicationProgressesFormRequest extends FormRequest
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
            'comments' => 'nullable|string|min:0|max:16777215',
            'date' => 'nullable|date_format:j/n/Y g:i A',
            'role_id' => 'nullable',
            'service_id' => 'nullable',
            'service_type_id' => 'nullable',
            'status' => 'boolean',
            'user_id' => 'nullable',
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
        $data = $this->only(['active', 'comments', 'date', 'role_id', 'service_id', 'service_type_id', 'status', 'user_id']);
        $data['active'] = $this->has('active');
        $data['status'] = $this->has('status');

        return $data;
    }

}
