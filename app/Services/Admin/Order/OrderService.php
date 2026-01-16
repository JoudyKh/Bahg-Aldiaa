<?php

namespace App\Services\Admin\Order;
use App\Constants\Constants;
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
        $orders = UserOrder::query();
        if ($request->user_id) {
            $orders = $orders->where('user_id', $request->user_id);
        }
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
    public function update(UserOrder $userOrder, string $status)
    {
        return DB::transaction(function () use ($userOrder, $status) {
            if ($status === 'rejected') {
                $userOrder->update(['status' => Constants::ORDER_STATUSES['rejected']]);
            } else {
                foreach ($userOrder->order_products as $product) {
                    $newQuantity = $product->quantity - $product->pivot->count;
                    if ($newQuantity < 0) {
                        throw new \Exception(__('messages.out_of_stock'), 422);
                    }
                    $product->update(['quantity' => $newQuantity]);
                }
                $userOrder->update(['status' => Constants::ORDER_STATUSES[$status]]);
            }

            $userOrder = UserOrder::find($userOrder->id);
            return OrderResource::make($userOrder);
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
