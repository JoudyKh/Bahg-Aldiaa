<?php
namespace App\Http\Controllers\Api\App\Favorite;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;


class FavoriteController extends Controller
{
    /**
     * @OA\Get(
     *     path="/favorites",
     *     tags={"App", "App - Favorite"},
     *     summary="all product in favorites",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Cart item created successfully",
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
    public function index()
    {
        $user = auth()->user();
        return success(ProductResource::collection($user->favorites));
    }
    /**
     * @OA\Get(
     *     path="/favorites/{id}",
     *     tags={"App", "App - Favorite"},
     *     summary="Add a new product to the favorite",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Parameter(
    *         name="id",
    *         in="path",
    *         required=true,
    *         @OA\Schema(type="integer")
    *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Cart item created successfully",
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

    public function store(Product $product)
    {
        $user = auth()->user();
        $user->favorites()->attach($product->id);
        return success();
    }
     /**
     * @OA\Delete(
     *     path="/favorites/{id}",
     *     tags={"App", "App - Favorite"},
     *     summary="delete a product from the favorite",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
      *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the product to be deleted"
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Cart item created successfully",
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
    public function destroy(Product $product)
    {
        $user = auth()->user();
        $user->favorites()->detach($product->id);
        return success();
    }
}