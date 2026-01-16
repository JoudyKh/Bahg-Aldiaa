<?php

namespace App\Http\Controllers\Api\Admin\Offer;

use App\Models\Offer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Http\Requests\Api\Admin\Offer\StoreOfferRequest;
use App\Http\Requests\Api\Admin\Offer\UpdateOfferRequest;
use App\Services\Admin\Offer\OfferService as AdminOfferService;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function __construct(protected AdminOfferService $offerService)
    {
    }



    /**
     * @OA\Post(
     *     path="/admin/offers",
     *     tags={"Admin" , "Admin - Offer"},
     *     summary="Create a new offer",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/StoreOfferRequest") ,
     *         )
     *      ),
     *     @OA\Response(
     *         response=201,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/OfferResource")
     *     )
     * )
     */
    public function store(StoreOfferRequest $request)
    {
        try {
            return success( $this->offerService->store($request->validated()), 201);
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/admin/offers/{id}",
     *     tags={"Admin", "Admin - Offer"},
     *     summary="Update an existing offer (simulated PUT request)",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="_method",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/UpdateOfferRequest")
     *         )
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/OfferResource")
     *     )
     * )
     */
    public function update(Offer $offer, UpdateOfferRequest $request)
    {
        try {
            // update() modifies the object it self .
            $this->offerService->update($offer, $request->validated());
            return success(OfferResource::make($offer));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }

    /**
     * @OA\Delete(
     *     path="/admin/offers/{id}/force",
     *     tags={"Admin", "Admin - Offer"},
     *     summary="SoftDelete an offer",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the offer to delete",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     *
     * * @OA\Delete(
     *     path="/admin/offers/{id}",
     *     tags={"Admin", "Admin - Offer"},
     *     summary="ForceDelete an offer",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the offer to delete",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     */
    public function delete($id, $force = null)
    {
        try{
            return success($this->offerService->delete($id, $force));
        }catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
    /**
     * @OA\Get(
     *     path="/admin/offers/{id}/restore",
     *     tags={"Admin", "Admin - Offer"},
     *     summary="Restore a soft-deleted offer",
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     */
    public function restore($id)
    {
        try{
            return success($this->offerService->restore($id));
        }catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }

    }
}
