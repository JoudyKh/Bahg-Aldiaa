<?php

namespace App\Http\Controllers\Api\General\Offer;

use App\Http\Resources\OfferResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\General\Offer\OfferService as GeneralOfferService;

class OfferController extends Controller
{
    public function __construct(protected GeneralOfferService $offerService){}

    /**
     * @OA\Get(
     *     path="/offers",
     *     tags={"General", "General - Offer"},
     *     summary="Retrieve a list of offers",
     *     @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/OfferResource")
     *             ),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Invalid request parameters"
     *     )
     * )
     *
     *
     * @OA\Get(
     *      path="/admin/offers",
     *      tags={"Admin", "Admin - Offer"},
     *      summary="Retrieve a list of offers",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Parameter(
     *          name="trash",
     *          in="query",
     *          required=false,
     *          @OA\Schema(
     *              type="integer",
     *              enum={0, 1},
     *              example=1
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(
     *              type="object",
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *                  @OA\Items(ref="#/components/schemas/OfferResource")
     *              ),
     *              @OA\Property(property="links", type="object"),
     *              @OA\Property(property="meta", type="object")
     *          )
     *      ),
     *      @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      )
     *  )
     */
    public function index(Request $request)
    {
        return $this->offerService->getAll($request) ;
    }
    public function show(Offer $offer)
    {
        return success(OfferResource::make($offer)) ;
    }
}
