<?php

namespace App\Http\Requests\Api\Admin\Branch;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBranchRequest extends FormRequest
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
            'ar_name' => '',
            'en_name' => '',
            'ar_description' => '',
            'en_description' => '',
            'ar_location' => '',
            'en_location' => '',
            'email' => 'email',
            'phone' => 'string',
            'is_special' => 'boolean',
            'video' => ['file' , 'mimes:mp4,avi,mkv,mov,flv,webm,ogv' , 'max:10240'] ,
            'images' => 'array|min:1',
            'images.*' => 'image|mimes:png,jpg,jpeg',
            'delete_images' => 'array',
            'delete_images.*' => 'exists:branch_images,id,branch_id, ' . $this->route('branch')->id,
            'employees' => 'array|min:1',
            'employees.*.ar_name' => 'required|string|max:255',
            'employees.*.en_name' => 'required|string|max:255',
            'employees.*.ar_job' => 'required|string|max:255',
            'employees.*.en_job' => 'required|string|max:255',
            'employees.*.image' => 'required|image|mimes:png,jpg,jpeg,svg,max:10240',
            'delete_employees' => 'array',
            'delete_employees.*' => 'exists:employees,id,branch_id, ' . $this->route('branch')->id,
        ];
    }
}
