<?php

namespace App\Http\Controllers\Api\App\Cart;

use App\Http\Requests\Api\App\Cart\UpdateCartItemRequest;
use App\Models\Product;
use App\Models\Section;
use App\Models\CartItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\App\Cart\CartItemService;
use App\Http\Resources\CartItemResource;
use App\Http\Requests\Api\App\Cart\CreateCartItemRequest;

class CartItemController extends Controller
{
    public function __construct(protected CartItemService $cartItemService){}

    /**
     * @OA\Get(
     *     path="/cart/items",
     *     summary="List all cart items for the current user",
     *     tags={"App", "App - Cart"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="List of cart items",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/CartItemResource")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized - User not authenticated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Unauthorized")
     *         )
     *     )
     * )
     */
    public function index()
    {
        return success($this->cartItemService->getForCurrentUser()) ;
    }



         /**
     * @OA\Post(
     *     path="/cart/items",
     *     tags={"App", "App - Cart"},
     *     summary="Add a new item to the cart",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/CreateCartItemRequest") ,
     *         )
     *      ),
     *     @OA\Response(
     *         response=201,
     *         description="Cart item created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/CartItemResource")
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
    public function store(CreateCartItemRequest $request)
    {
        try {
            return success($this->cartItemService->store($request));
        } catch (\Throwable $th) {
            return error($th->getMessage() , [$th->getMessage()] , 422) ;
        }
    }
         /**
     * @OA\Post(
     *     path="/cart/items/update",
     *     tags={"App", "App - Cart"},
     *     summary="update count of product in cart",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *    @OA\Parameter(
     *         name="_method",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/UpdateCartItemRequest") ,
     *         )
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Cart item updated successfully",
     *         @OA\JsonContent(ref="#/components/schemas/CartItemResource")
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
    public function update(UpdateCartItemRequest $request)
    {
        try {
            return success($this->cartItemService->update($request));
        } catch (\Throwable $th) {
            return error($th->getMessage() , [$th->getMessage()] , 422) ;
        }
    }

     /**
     * @OA\Delete(
     *     path="/cart/items/{id}",
     *     summary="Remove an item from the cart",
     *     tags={"App", "App - Cart"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the cart item to be deleted"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Cart item deleted successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Not Found - Cart item not found",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Cart item not found")
     *         )
     *     )
     * )
     */
    public function delete($id)
    {
        $user = auth()->user();
        $user->cartProducts()->detach($id);
        return success();
    }
}
