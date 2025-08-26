<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class ConsentPropertyApplicationsFormRequest extends FormRequest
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

            'district_id' => 'required|integer',
            'place' => 'required|string|min:1|max:60',
            'description' => 'required',
            'attachment' => 'required|file',
            'property_type'=>'required|string'
        ];

        return $rules;
    }

    /**
     * Get the request's data from the request.
     *
     *
     * @return array
     */
    public function getData()
    {
        $data = $this->only(['district_id', 'place', 'description', 'attachment','property_type']);
        return $data;
    }

}
