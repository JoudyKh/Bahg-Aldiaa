<?php

namespace App\Http\Requests\Api\Admin\Section;

use App\Constants\Constants;
use App\Models\Section;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HandlesValidationErrorsTrait;

class StoreSectionRequest extends FormRequest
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
        //trim(null) returns "" not null
        $this->merge([
            'type' => $this->route('type') ? trim($this->route('type')) : 'sections',
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return array_merge(
            Constants::SECTIONS_TYPES[$this->type]['rules']['create'],
            ['type' => 'in:' . implode(',', array_keys(Constants::SECTIONS_TYPES))]
        );
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $parentSection =$this->route('parentSection');
            if ($parentSection) {
                if ($parentSection->products()->count() > 0)
                    $validator->errors()->add('parent_section', 'section can not has sub sections because it has products ');
            }
//            else {
//                $validator->errors()->add('parent_section', 'invalid parent section');
//            }


        });
    }
}
