<?php

namespace App\Http\Controllers\Api\App\Order;

use App\Constants\Constants;
use App\Http\Requests\Api\App\Order\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\UserOrder;
use App\Services\App\Order\OrderService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {
    }
    /**
     * @OA\Get(
     *     path="/orders",
     *     tags={"App", "App - Order"},
     *     summary="all user orders",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
     *     @OA\Parameter(
     *      name="status",
     *      in="query",
     *      description=" orders by status, pass it 1 for pending or 2 for rejected or 3 for preparing or 4 for completed",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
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
    public function index(Request $request)
    {

        try {
            return success($this->orderService->index($request));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 422);
        }
    }
    /**
     * @OA\Post(
     *     path="/orders",
     *     tags={"App", "App - Order"},
     *     summary="Create order",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      description="create order , you can add many cart items to the order",
     *     @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="location_id",
     *                     description="user location id",
     *                     type="integer",
     *                     example="1"
     *                 ),
     * )
     * )
     * ),
     *      @OA\Response(
     *         response=201,
     *         description="Order created successfully"
     *     ),
     *     @OA\Response(
     *          response=400,
     *          description="Invalid request parameters"
     *      ),
     *       @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid.")
     *         )
     *     )
     * )
     */
    public function store(CreateOrderRequest $request)
    {
        try {
            return success($this->orderService->store($request));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 422);
        }
    }
    /**
     * @OA\Get(
     *     path="/orders/{id}",
     *     tags={"App", "App - Order"},
     *     summary="show one user order",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the order to be deleted"
     *     ),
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
    public function show(UserOrder $userOrder)
    {
        return success(OrderResource::make($userOrder));
    }
    /**
     * @OA\Delete(
     *     path="/orders/{id}",
     *     tags={"App", "App - Order"},
     *     summary="delete an order with pending status",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the order to be deleted"
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="order deleted successfuly",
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
    public function destroy(UserOrder $userOrder)
    {
        try {
            return success($this->orderService->destroy($userOrder));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }

    }

}
