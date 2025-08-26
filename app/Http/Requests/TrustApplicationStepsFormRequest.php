<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class TrustApplicationStepsFormRequest extends FormRequest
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
            'service_id' => 'required',
            'service_name' => 'required|string|min:1|max:191',
            'service_type_id' => 'required',
            'status' => 'boolean',
            'step1' => 'boolean',
            'step10' => 'boolean',
            'step2' => 'boolean',
            'step3' => 'boolean',
            'step4' => 'boolean',
            'step5' => 'boolean',
            'step6' => 'boolean',
            'step7' => 'boolean',
            'step8' => 'boolean',
            'step9' => 'boolean',
            'user_id' => 'required',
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
        $data = $this->only(['service_id', 'service_name', 'service_type_id', 'status', 'step1', 'step10', 'step2', 'step3', 'step4', 'step5', 'step6', 'step7', 'step8', 'step9', 'user_id']);
        $data['status'] = $this->has('status');
        $data['step1'] = $this->has('step1');
        $data['step10'] = $this->has('step10');
        $data['step2'] = $this->has('step2');
        $data['step3'] = $this->has('step3');
        $data['step4'] = $this->has('step4');
        $data['step5'] = $this->has('step5');
        $data['step6'] = $this->has('step6');
        $data['step7'] = $this->has('step7');
        $data['step8'] = $this->has('step8');
        $data['step9'] = $this->has('step9');

        return $data;
    }

}
