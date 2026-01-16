<?php

namespace App\Http\Requests\Api\Admin\Info;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *     schema="UpdateInfoRequest",
 *     type="object",
 *     title="Update Info Request",
 *     description="Request body for updating information",
 *     @OA\Property(
 *         property="about-description-en",
 *         type="string",
 *         description="About description in English",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="about-description-ar",
 *         type="string",
 *         description="About description in Arabic",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="contact_us-headline-ar",
 *         type="string",
 *         description="Contact us headline in Arabic",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="contact_us-headline-en",
 *         type="string",
 *         description="Contact us headline in English",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="home-search-en",
 *         type="string",
 *         description="Home search in English",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="home-search-ar",
 *         type="string",
 *         description="Home search in Arabic",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="home-image",
 *         type="string",
 *         format="binary",
 *         description="Image home",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="logo-image",
 *         type="string",
 *         format="binary",
 *         description="Logo image",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="about-video",
 *         type="string",
 *         format="binary",
 *         description="About video",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="contact_us-email",
 *         type="string",
 *         format="email",
 *         description="Contact us email",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="contact_us-phone1",
 *         type="string",
 *         description="Contact us phone number 1",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="contact_us-phone2",
 *         type="string",
 *         description="Contact us phone number 2",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-instagram",
 *         type="string",
 *         description="Footer Instagram",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-facebook",
 *         type="string",
 *         description="Footer Facebook",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-telegram",
 *         type="string",
 *         description="Footer Twitter",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-youtube",
 *         type="string",
 *         description="Footer Pinterest",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-whatsapp",
 *         type="string",
 *         description="Footer WhatsApp",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-rights-en",
 *         type="string",
 *         description="Footer rights in English",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-rights-ar",
 *         type="string",
 *         description="Footer rights in Arabic",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-about-en",
 *         type="string",
 *         description="Footer about in English",
 *         nullable=true
 *     ),
 *     @OA\Property(
 *         property="footer-about-ar",
 *         type="string",
 *         description="Footer about in Arabic",
 *         nullable=true
 *     ),
 *     )
 * )
 */

class UpdateInfoRequest extends FormRequest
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
            // Logo
            'logo-image' => ['image', 'mimes:png,jpg,jpeg', 'max:2048'],

            // Home
            'home-image' => ['image', 'mimes:png,jpg,jpeg', 'max:2048'], 
            'home-search-ar' => ['string'],
            'home-search-en' => ['string'],

            // About
            'about-description-ar' => ['string'],
            'about-description-en' => ['string'],
            // 'about-video' => ['nullable', 'mimes:mp4,avi,mkv,mov,flv,webm,ogv', 'max:10000'], 
            'about-video' => ['nullable', 'max:10000'], 

            // Footer
            'footer-whatsapp' => ['string'], 
            'footer-telegram' => ['string'],
            'footer-youtube' => ['string'],
            'footer-facebook' => ['string'],
            'footer-instagram' => ['string'],
            'footer-rights-ar' => ['string'],
            'footer-rights-en' => ['string'],
            'footer-about-ar' => ['string'],
            'footer-about-en' => ['string'],

            // Contact Us
            'contact_us-headline-ar' => ['string'],
            'contact_us-headline-en' => ['string'],
            'contact_us-phone1' => ['string'],
            'contact_us-phone2' => ['nullable', 'string'],
            'contact_us-email' => ['string', 'email'], // Email validation
        ];
    }
}
