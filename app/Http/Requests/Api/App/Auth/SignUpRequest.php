<?php

namespace App\Http\Requests\Api\App\Auth;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\AuthCode;
use Carbon\Carbon;


class SignUpRequest extends FormRequest
{
    use HandlesValidationErrorsTrait;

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
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'image' => 'file|mimes:png,jpg,jpeg',
            'verification_code' => 'required|string|max:4|min:4',


        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $verificationCode = $this->input('verification_code');
            $isValidCode = AuthCode::where('email', $this->email)
                ->where('code', $verificationCode)
                ->where('expired_at', '>', Carbon::now()->format('Y-m-d H:i:s'))->first();

            if (!$isValidCode) {
                $validator->errors()->add('verification_code', __('messages.The_provided_verification_code_is_invalid'));
            }
        });
    }
}
