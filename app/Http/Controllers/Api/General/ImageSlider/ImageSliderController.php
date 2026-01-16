<?php

namespace App\Http\Controllers\Api\General\ImageSlider;

use App\Http\Controllers\Controller;
use App\Services\General\ImageSlider\ImageSliderService;
class ImageSliderController extends Controller
{
    public function __construct(protected ImageSliderService $imageSliderService)
    {}
   /**
 * @OA\Get(
 *     path="/infos/image-slider",
 *     operationId="getPublicImageSlider",
 *     tags={"App", "App - ImageSlider"},
 *     security={{ "bearerAuth": {}, "accept": "application/json" }},
 *     summary="Retrieve all image sliders for the public",
 *     description="Fetches all image sliders visible to the public.",
 *     @OA\Response(
 *         response=200,
 *         description="Successfully returns image sliders.",
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized - Invalid or missing token"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Internal Server Error - Unexpected error"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/admin/infos/image-slider",
 *     operationId="getAdminImageSlider",
 *     tags={"Admin", "Admin - ImageSlider"},
 *     security={{ "bearerAuth": {}, "accept": "application/json" }},
 *     summary="Retrieve all image sliders for admin",
 *     description="Fetches all image sliders with admin-specific details.",
 *     @OA\Response(
 *         response=200,
 *         description="Successfully returns image sliders with admin details.",
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized - Invalid or missing token"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Internal Server Error - Unexpected error"
 *     )
 * )
 */
    public function index()
    {
        return success($this->imageSliderService->group());
    }
}