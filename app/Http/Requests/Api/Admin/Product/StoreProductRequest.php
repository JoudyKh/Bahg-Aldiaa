<?php

namespace App\Http\Requests\Api\Admin\Product;

use App\Constants\Constants;
use App\Models\Section;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HandlesValidationErrorsTrait;

class StoreProductRequest extends FormRequest
{
    use HandlesValidationErrorsTrait;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'ar_name' => 'required',
            'en_name' => 'required',
            'ar_description' => 'required',
            'en_description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|mimes:jpeg,png,jpg',
            'is_special' => 'required|boolean',
            'quantity' => 'required|numeric',
        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $parentSection =$this->route('parentSection');
            if ($parentSection) {
                if ($parentSection->subSections()->count() > 0)
                    $validator->errors()->add('parent_section', 'section can not has products because it has sub sections ');
            } else {
                $validator->errors()->add('parent_section', 'invalid parent section');
            }


        });
    }
}


