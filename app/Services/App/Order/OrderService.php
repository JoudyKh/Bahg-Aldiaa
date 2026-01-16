<?php

namespace App\Services\App\Order;
use App\Constants\Constants;
use App\Http\Requests\Api\App\Order\CreateOrderRequest;
use App\Http\Resources\CartItemResource;
use App\Http\Resources\OrderResource;
use App\Models\UserOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function index(Request $request)
    {
        $user = auth()->user();
        $orders = $user->orders();
        if ($request->status) {

            if ($request->status == 1)
                $status = Constants::ORDER_STATUSES['pending']['en'];
            elseif ($request->status == 2)
                $status = Constants::ORDER_STATUSES['rejected']['en'];
            elseif ($request->status == 3)
                $status = Constants::ORDER_STATUSES['preparing']['en'];
            elseif ($request->status == 4)
                $status = Constants::ORDER_STATUSES['completed']['en'];

            $orders = $orders->where('status->en', $status);
        }
        $orders = $orders->orderBy('created_at', 'desc')->paginate(config("app.pagination_limit"));
        return OrderResource::collection($orders);
    } 
    public function store(CreateOrderRequest $request)
    {
        return DB::transaction(function () use ($request){
            $data = $request->validated();
            $user = auth()->user();
            $cartItems = $user->cartProducts()->get();
    
            foreach ($cartItems as $cartItem) {
                if ($cartItem->pivot->count > $cartItem->quantity) {
                    throw new \Exception(__('messages.out_of_stock'), 422);
                }
            }
    
            $totalPrice = $cartItems->sum(function ($cartItem) {
                return $cartItem->price * $cartItem->pivot->count;
            });
    
            $order = $user->orders()->create([
                'total_price' => $totalPrice,
                'user_id' => $user->id,
                'status' => Constants::ORDER_STATUSES['pending'],
                'location_id' => $data['location_id'], 
            ]);
    
            $orderItemsData = $cartItems->mapWithKeys(function ($cartItem) {
                return [
                    $cartItem->id => [
                        'product_id' => $cartItem->pivot->product_id,
                        'count' => $cartItem->pivot->count,
                    ],
                ];
            })->toArray();
    
            $order->order_products()->attach($orderItemsData);
    
            foreach ($cartItems as $cartItem) {
                $newQuantity = $cartItem->quantity - $cartItem->pivot->count;
                $cartItem->update(['quantity' => $newQuantity]);
            }
    
            $user->cartProducts()->detach();
    
            return OrderResource::make($order);
        });
    }
    public function destroy(UserOrder $userOrder)
    {
        $pendingStatus = Constants::ORDER_STATUSES['pending']['en'];
        if ($userOrder->getTranslation('status', 'en') === $pendingStatus) {
            $userOrder->deleteOrFail();
            return true;
        }
        throw new \Exception(__('messages.can_not_delete_order'), 422);
    }
}
