<?php

namespace App\Http\Requests\Api\Admin\Product;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
    public function rules()
    {
        return [
            'ar_name' => 'string',
            'en_name' => 'string',
            'ar_description' => 'string',
            'en_description' => 'string',
            'price' => 'numeric',
            'image' => 'mimes:jpeg,png,jpg',
            'is_special' => 'boolean',
            'quantity' => 'numeric',
        ];
    }
}
