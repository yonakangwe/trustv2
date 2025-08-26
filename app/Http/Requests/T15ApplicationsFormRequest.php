<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Services\T15ApplicationManagementService;
use Auth;

class T15ApplicationsFormRequest extends FormRequest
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
            'fee' => 'required|numeric',
            'formt15_attachment' => 'required|file',
            'penalty' => 'required|numeric',
            'start_date' => 'required|date',
            'trust_incorporation_id' => 'required|integer',
            'end_date' => 'required|date',
            'total_bill_amt' => 'required|numeric',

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
        $data = $this->only(['end_date', 'start_date', 'fee', 'formt15_attachment', 'penalty', 'trust_incorporation_id', 'total_bill_amt']);
        $data['application_id'] = T15ApplicationManagementService::generateApplicationRequestID();
        $data['submitted_date'] = date('Y-m-d');
        $data['user_id'] = \Auth::Id();

        return $data;
    }
}
