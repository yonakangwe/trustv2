<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class TrustIncorporationsFormRequest extends FormRequest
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
            'proposed_title' => 'required|bail|string',
            'cert_registrar_political_parties' =>'nullable|mimes:pdf',
            'cert_registrar_mha' =>'nullable|mimes:pdf',
            'cert_registration_bmt' =>'nullable|mimes:pdf',
            'cert_registration_basata' =>'nullable|mimes:pdf',
            'certificate_number' => 'nullable|numeric',
            'year_registration' => 'nullable|numeric',
            'supreme_authority'=> 'nullable|string',
            'dispute_settlement' => 'required|string',
            'existing_status' => "required|numeric",
            'country_id' => 'required|integer',
            'ward_id' => 'nullable|integer',
            'box_number'=> 'required|numeric',
            'common_seal_affix' => 'nullable|string|min:0|max:191',
            'lands_proposed_body' => 'required|string|min:3|max:191',
            'persons_cease_circumstances' => 'required|string|min:3|max:191',
            'trust_category_id' => 'required',
            'trust_category_name' => 'nullable|string|min:3|max:191',
            'trust_subject' => 'required',
            'trustees_appointed_by' => 'required|nullable',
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
        $data = $this->only(['existing_status','year_registration','certificate_number','cert_registration_basata','cert_registration_bmt','cert_registrar_mha','cert_registrar_political_parties','supreme_authority','dispute_settlement','proposed_title', 'country_id', 'ward_id','box_number', 'common_seal_affix','lands_proposed_body', 'persons_cease_circumstances', 'trust_category_id', 'trust_category_name', 'trust_subject', 'trustees_appointed_by']);
        $data['user_id'] = \Auth::Id();
        return $data;
    }

}
