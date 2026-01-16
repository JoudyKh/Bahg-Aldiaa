<?php

namespace App\Services\General\Product;
use App\Constants\Constants;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductService
{
    /**
     * Create a new class instance.
     */
    protected $isAdmin;

    public function __construct()
    {
        $this->isAdmin = Auth::user()?->hasRole(Constants::ADMIN_ROLE);
    }
    public function getAll($request, $parentSection = null)
    {
        $products = Product::query();
        if ($parentSection != 'all') {
            $parentSection = Section::findOrFail($parentSection);
            $products = $parentSection->products();
        }
        if ($request->trash && $this->isAdmin) {
            $products->onlyTrashed();
        }
        if ($request->is_special) {
            $products->where('is_special', 1);
        }
        if ($request->search) {
            if ($request->sort_by === 'name') {
                $products->where(function ($query) use ($request) {
                    $query->where('name->en', 'LIKE', "%{$request->search}%")
                        ->orWhere('name->ar', 'LIKE', "%{$request->search}%");
                });
            }
        }
        if ($request->sort_by == 'price') {
            if ($request->start_price && $request->end_price)
                $products->whereBetween('price', [$request->start_price, $request->end_price]);
            elseif ($request->start_price && $request->end_price == null)
                $products->where('price', '>=', $request->start_price);
            elseif ($request->end_price && $request->start_price == null)
                $products->where('price', '<=', $request->end_price);
        }

        $products = $products->orderBy('created_at', 'desc')->with('section')->paginate(config("app.pagination_limit"));
        return ProductResource::collection($products);
    }

    public function getMostOrdered()  
    {  
        $products = Product::with(['section'])  
        ->join('order_items', 'products.id', '=', 'order_items.product_id')  
        ->select(  
            'products.id',  
            'products.name',  
            'products.price',  
            'products.description',  
            'products.image',  
            'products.quantity', 
            'products.is_special',
            DB::raw('SUM(order_items.count) as total_count')  
        )  
        ->groupBy('products.id', 'products.name', 'products.price', 'products.description', 'products.image', 'products.quantity', 'products.is_special')  
        ->orderBy('total_count', 'desc')  
        ->take(10)  
        ->get();
    
        return ProductResource::collection($products);  
    }  
}
