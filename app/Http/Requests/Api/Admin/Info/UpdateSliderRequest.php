<?php

namespace App\Http\Requests\Api\Admin\Info;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *     schema="UpdateSliderRequest",
 *     type="object",
 *     title="Update Slider Images Request",
 *     description="Request body for updating slider images. You can upload multiple images.",
 *     @OA\Property(
 *         property="file",
 *         description="Image file to upload",
 *         type="string",
 *         format="binary"
 *     )
 * )
 */
class UpdateSliderRequest extends FormRequest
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
            // 'image_sliders' => ['array'] ,
            // 'images_sliders.*.id' => ['required', 'exists:image_sliders,id'],
            // 'image_sliders.*.file' => ['required', 'image' , 'distinct' , 'mimes:png,jpg,jpeg,svg'] ,
            'file' => ['required','image' , 'distinct' , 'mimes:png,jpg,jpeg,svg'] ,
        ];
    }
}
