<?php

namespace App\Http\Requests\Api\Admin\Branch;

use Illuminate\Foundation\Http\FormRequest;

class CreateBranchRequest extends FormRequest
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

    //todo add employees to swagger 
    public function rules(): array
    {
        return [
            'ar_name' => 'required',
            'en_name' => 'required',
            'ar_description' => 'required',
            'en_description' => 'required',
            'ar_location' => 'required',
            'en_location' => 'required',
            'email' => 'required|email',
            'phone' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:png,jpg,jpeg',
            'is_special' => 'required|boolean',
            // 'video' => ['required', 'file', 'mimes:mp4,avi,mkv,mov,flv,webm,ogv', 'max:10240'],
            'video' => ['required', 'file'  , 'max:10240'],
            // 'image' => ['required' , 'image' , 'mimes:png,jpg,jpeg' , 'max:10240'] ,
            'employees' => 'required|array|min:1',
            'employees.*.ar_name' => 'required|string|max:255',
            'employees.*.en_name' => 'required|string|max:255',
            'employees.*.ar_job' => 'required|string|max:255',
            'employees.*.en_job' => 'required|string|max:255',
            'employees.*.image' => 'required|image|mimes:png,jpg,jpeg,svg|max:10240',
        ];
    }
}
