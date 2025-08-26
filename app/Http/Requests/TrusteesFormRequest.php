<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;

class TrusteesFormRequest extends FormRequest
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
      'trust_incorporation_id' => 'nullable',
      'region_id' => 'nullable|integer',
      'district_id' => 'nullable|integer',
      'ward_id' => 'nullable|integer',
      'first_name' => 'required|string|min:2|max:20',
      'middle_name' => 'nullable|string|min:2|max:20',
      'last_name' => 'required|string|min:2|max:20',
      'postal_address' => 'required|string|min:1|max:191',
      'phone_number' => 'required|string',
      'fax' => 'nullable|string',
      'house_number' => 'nullable|string',
      'email_address' => 'nullable|string',
      'photo' => 'nullable|mimes:jpeg,png,jpg|max:1024',
      'cv' => 'nullable|mimes:pdf|max:1024',
      'copy_identity' => 'nullable|mimes:pdf|max:1024',
      'identity_number' => 'required|string',
      'identity_type_id' => 'required|numeric',
      'nationality' => 'required|string',
      'nin' => 'nullable|string',
      'country_id' => 'nullable|integer',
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
    $data = $this->only(['trust_incorporation_id', 'region_id', 'district_id', 'ward_id', 'first_name', 'middle_name', 'last_name', 'postal_address', 'phone_number', 'fax', 'house_number', 'email_address', 'photo', 'identity_number', 'nationality', 'cv', 'copy_identity', 'identity_number', 'identity_type_id', 'nin', 'country_id']);

    if ($data['nin']) {
      $data['is_verified'] = true;
      $data['is_tanzanian'] = true;
    } else if ($data["nationality"] == "1") {
      $data["country_id"] = 220;
      $data['is_tanzanian'] = true;
      $data['is_verified'] = false;
    }

    return $data;
  }
}
