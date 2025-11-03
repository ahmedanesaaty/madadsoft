<?php

namespace App\Http\Requests\Api;

use App\Traits\GeneralTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContactRequset extends FormRequest
{
    use GeneralTrait;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mobile' => 'required|string',
            'active' => 'boolean',
            'name_teller_account' => 'string',
            'transfer_type' => 'integer|in:1,0',
            'currency' => 'string',
            'target' => 'string',
            'account_id' => 'required|integer',
        ];
    }

    public function failedValidation(Validator $validator)
    {

        throw new HttpResponseException($this->returnError($validator->errors(), "تحقق من البيانات"));
    }
}
