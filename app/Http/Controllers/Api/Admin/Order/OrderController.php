<?php

namespace App\Http\Controllers\Api\Admin\Order;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\UserOrder;
use App\Services\Admin\Order\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {}
     /**
     * @OA\Get(
     *       path="/admin/orders",
     *      @OA\Parameter(
     *      name="user_id",
     *      in="query",
     *      description="user id to show his order ",
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *      @OA\Parameter(
     *      name="status",
     *      in="query",
     *      description=" orders by status, pass it 1 for pending or 2 for rejected or 3 for preparing or 4 for completed",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *       operationId="admin-all-orders",
     *      tags={"Admin", "Admin - Orders"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       summary="GET ALL  orders",
     *       description="show all order",
     *       @OA\Response(
     *           response=201,
     *           description="product stored successfully",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example=""),
     *           )
     *       ),
     *       @OA\Response(
     *           response=422,
     *           description="Validation error",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example="The given data was invalid."),
     *           )
     *       ),
     *  )
     */
    public function index(Request $request)
    {
        try{
            return success($this->orderService->index($request));
        }catch (\Throwable $th) {
            return error($th->getMessage() , [$th->getMessage()] , 400) ;
        }
    }
    /**
     * @OA\Get(
     *       path="/admin/orders/{id}",
     *      @OA\Parameter(
     *      name="id",
     *      in="path",
     *      description="the order id ",
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *       operationId="admin-show-order",
     *      tags={"Admin", "Admin - Orders"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       summary="show one order",
     *       description="show one order",
     *       @OA\Response(
     *           response=201,
     *           description="product stored successfully",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example=""),
     *           )
     *       ),
     *       @OA\Response(
     *           response=422,
     *           description="Validation error",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example="The given data was invalid."),
     *           )
     *       ),
     *  )
     */
    public function show(UserOrder $userOrder)
    {
        return success(OrderResource::make($userOrder));
    }
        /**
     * @OA\Post(
     *       path="/admin/orders/{id}/{status}",
     *      @OA\Parameter(
     *      name="id",
     *      in="path",
     *      description="the order id ",
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *       operationId="admin-update-order",
     *      tags={"Admin", "Admin - Orders"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       summary="update order  status",
     *       description="update  status of order with the provided information",
     *       @OA\Parameter(
     *         name="_method",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
     *     ),
     *     @OA\Parameter(
     *     name="status",
     *     in="path",
     *     description="pass it rejected or preparing or completed ",
     *     @OA\Schema(
     *         type="string"
     *     )
     *      ),
     *       @OA\Response(
     *           response=201,
     *           description="product stored successfully",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example="order status udpated successfully"),
     *           )
     *       ),
     *       @OA\Response(
     *           response=422,
     *           description="Validation error",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example="The given data was invalid."),
     *           )
     *       ),
     *  )
     */
    public function update(UserOrder $userOrder, string $status)
    {
        try{
            return success($this->orderService->update($userOrder, $status));
        }catch (\Throwable $th) {
            return error($th->getMessage() , [$th->getMessage()] , 400) ;
        }
    }
        /**
     * @OA\Delete(
     *     path="/admin/orders/{id}",
     *     tags={"Admin", "Admin - Orders"},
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
        try{
            return success($this->orderService->destroy($userOrder));
        }catch (\Throwable $th) {
            return error($th->getMessage() , [$th->getMessage()] , 400) ;
        }
    }
}