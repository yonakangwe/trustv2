<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\T14Application;
use App\Models\Trustee;

use Auth;

class T14TrusteesFormRequest extends FormRequest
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
            't14_application_id' => 'nullable',
            'ward_id' => 'nullable',
            'first_name' => 'required|string|min:1|max:20',
            'middle_name' => 'nullable|string|min:0|max:20',
            'last_name' => 'required|string|min:1|max:20',
            'postal_address' => 'required|string|min:1|max:191',
            'phone_number' => 'required|string',
            'fax' => 'nullable|string|',
            'house_number' => 'nullable|string',
            'email_address' => 'nullable|string',
            'photo' => 'nullable|mimes:jpeg,png,jpg|max:1024',
            'cv' => 'nullable|mimes:pdf|max:1024',
            'copy_identity' => 'nullable|max:1024',
            'identity_number' => 'required|string',
            'identity_type_id' => 'required|numeric',
            'nationality' => 'required|string',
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
        $data = $this->only(['t14_application_id', 'ward_id', 'first_name', 'middle_name', 'last_name', 'postal_address', 'phone_number', 'fax', 'house_number', 'email_address', 'photo', 'identity_type_id', 'identity_number', 'cv', 'copy_identity', 'nationality']);

        if (isset($data['t14_application_id'])) {

            $t14Application = T14Application::find($data['t14_application_id']);
            $data['trust_incorporation_id'] = $t14Application->trust_incorporation_id;

            $batch_no =  Trustee::where('trust_incorporation_id', $data['trust_incorporation_id'])
                ->where('batch_status', 1)->first()->batch_no;

            $data['batch_no'] = $batch_no + 1;
        }

        $data['active'] = false;
        return $data;
    }
}
