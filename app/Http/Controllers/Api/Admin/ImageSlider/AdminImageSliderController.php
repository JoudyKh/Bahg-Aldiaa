<?php

namespace App\Http\Controllers\Api\Admin\ImageSlider;

use App\Http\Requests\Api\Admin\Info\StoreSliderRequest;
use App\Http\Requests\Api\Admin\Info\UpdateSliderRequest;
use App\Models\ImageSlider;
use App\Services\Admin\SliderImages\SliderService;
use App\Services\General\ImageSlider\ImageSliderService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdminImageSliderController extends Controller
{
    public function __construct(protected SliderService $sliderService, protected ImageSliderService $imageSliderService)
    {}
    /**
     * @OA\Get(
     *     path="/admin/infos/image-slider/types",
     *     operationId="post-get-image-slider-types",
     *     tags={"Admin", "Admin - ImageSlider"},
     *     security={{ "bearerAuth": {}, "accept": "application/json" }},
     *     summary="Update Site Information",
     *     description="Update various site information including text fields and file uploads.",
     *     @OA\Response(
     *         response=200,
     *         description="Successfully return image sliders types.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="home")
     *         )
     *     )
     * )
     */
    public function getTypes()
    {
        $types = ImageSlider::distinct('type')->pluck('type') ;
        return success($types) ;
    }
  
     /**
     * @OA\Post(
     *     path="/admin/infos/image-slider",
     *     tags={"Admin" , "Admin - ImageSlider"},
     *     summary="Create a new image slider",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/StoreSliderRequest") ,
     *         )
     *      ),
      *     @OA\Response(
     *         response=200,
     *         description="Successfully updated site information.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Site information updated successfully.")
     *         )
     *     ),
     *    @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function store(StoreSliderRequest $request)
    {
        try{
            return success($this->sliderService->store($request));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
    /**
 * @OA\Post(
 *     path="/admin/infos/image-slider/{imageSlider}",
 *     tags={"Admin", "Admin - ImageSlider"},
 *     summary="Update image slider",
 *     security={{ "bearerAuth": {} }},
 *     @OA\Parameter(
 *         name="imageSlider",
 *         in="path",
 *         description="ID of the image slider to update",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Parameter(
 *         name="_method",
 *         in="query",
 *         description="HTTP method override",
 *         required=true,
 *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(ref="#/components/schemas/UpdateSliderRequest")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Successfully updated site information.",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Site information updated successfully.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid.")
 *         )
 *     )
 * )
 */
    public function update(UpdateSliderRequest $request, ImageSlider $imageSlider)
    {
        try{
            return success($this->sliderService->update($request, $imageSlider));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
       /**
 * @OA\Delete(
 *     path="/admin/infos/image-slider/{imageSlider}",
 *     tags={"Admin", "Admin - ImageSlider"},
 *     summary="delete image slider",
 *     security={{ "bearerAuth": {} }},
 *     @OA\Parameter(
 *         name="imageSlider",
 *         in="path",
 *         description="ID of the image slider to delete",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Successfully deleted site information.",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Site information updated successfully.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid.")
 *         )
 *     )
 * )
 */
    public function destroy(ImageSlider $imageSlider)
    {
        if (Storage::exists("public/$imageSlider->file")) {
            Storage::delete("public/$imageSlider->file");
        }
        $imageSlider->deleteOrFail();
        return success();
    }
}
