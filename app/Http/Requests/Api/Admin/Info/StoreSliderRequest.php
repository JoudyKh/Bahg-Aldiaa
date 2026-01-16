<?php

namespace App\Http\Requests\Api\Admin\Info;

use Illuminate\Foundation\Http\FormRequest;
/**
 * @OA\Schema(
 *     schema="StoreSliderRequest",
 *     type="object",
 *     title="store slider images Request",
 *     description="Request body for store slider image",
 *             @OA\Property(
*                     property="type",
*                     description="image type",
*                     type="string",
*                     example="home"
*                 ),
 *             @OA\Property(
*                     property="file",
*                     description="image file to upload",
*                     type="string",
*                     format="binary"
*                 ),
 * )
 */
class StoreSliderRequest extends FormRequest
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
            // 'image_sliders' => ['required','array'] ,
            // 'image_sliders.*.type' => ['required','string' , 'max:255'] ,
            // 'image_sliders.*.image' => ['required','image' , 'distinct' , 'mimes:png,jpg,jpeg,svg'] ,
            'type' => ['required','string' , 'max:255'] ,
            'file' => ['required','image' , 'distinct' , 'mimes:png,jpg,jpeg,svg'] ,
        ];
    }
}
