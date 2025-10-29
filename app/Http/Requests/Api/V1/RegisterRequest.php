<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Traits\ApiResponse;
class RegisterRequest extends FormRequest
{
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
            'first_name'       => ['required','string'],
            'last_name'        => ['required','string'],
            'other_name'       => ['nullable','string'],
            'referral'         => ['nullable','string'],
            'phone'            => ['required','string'],
            'email'            => ['required','string', 'email', 'unique:users,email'],
            'password'         => ['required','string', 'confirmed', 'min:8'],
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            (new ApiResponse($validator->errors()))->validationErrorResponse()
            );
    }
}
