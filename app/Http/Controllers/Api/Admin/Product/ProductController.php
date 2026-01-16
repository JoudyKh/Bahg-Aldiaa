<?php

namespace App\Http\Controllers\Api\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\Product\StoreProductRequest;
use App\Http\Requests\Api\Admin\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Section;
use App\Services\Admin\Product\ProductService;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService)
    {}
    /**
     * @OA\Post(
     *       path="/admin/{parentSection}/products",
     *      @OA\Parameter(
     *      name="parentSection",
     *      in="path",
     *      description="the product section id ",
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *       operationId="post-product",
     *      tags={"Admin", "Admin - Products"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       summary="Store Products  data",
     *       description="Store  Product with the provided information",
     *       @OA\RequestBody(
     *           required=true,
     *           description="Product data",
     *               @OA\MediaType(
     *               mediaType="multipart/form-data",
     *               @OA\Schema(
     *               required={"ar_name","en_name","ar_description","en_description","price","quantity", "image", "is_special"},
     *               @OA\Property(property="ar_name", type="string", example="Arabic product name "),
     *               @OA\Property(property="en_name", type="string", example="English product name "),
     *               @OA\Property(property="ar_description", type="string", example="Arabic product description "),
     *               @OA\Property(property="en_description", type="string", example="English product description "),
     *               @OA\Property(property="price", type="double", example="46457.5"),
     *               @OA\Property(property="quantity", type="integer", example="10"),
     *               @OA\Property(property="is_special",  type="integer", enum={0, 1}),
     *               @OA\Property(
     *                      property="image",
     *                      type="string",
     *                      format="binary",
     *                      description="Image file to upload"
     *                  ),
     *           ),
     *    ),
     *       ),
     *       @OA\Response(
     *           response=201,
     *           description="product stored successfully",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example="product udpated successfully"),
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
    public function store(StoreProductRequest $request, Section $parentSection)
    {
        try{
            return success($this->productService->store($request, $parentSection), 201);
        }catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
        
    }


    /**
     * @OA\Post(
     *       path="/admin/{parentSection}/products/{product_id}",
     *      @OA\Parameter(
     *      name="parentSection",
     *      in="path",
     *      description="the parent product id ",
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     @OA\Parameter(
     *       name="product_id",
     *       in="path",
     *       description="pass the product id  ",
     *       required=true,
     *       @OA\Schema(
     *           type="integer"
     *       )
     *        ),
     *       operationId="update-product",
     *      tags={"Admin", "Admin - Products"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       summary="update Products  data",
     *       description="update  Product with the provided information",
     *       @OA\Parameter(
     *         name="_method",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
     *     ),
     *       @OA\RequestBody(
     *           required=true,
     *           description="Product data",
     *               @OA\MediaType(
     *               mediaType="multipart/form-data",
     *               @OA\Schema(
     *               @OA\Property(property="ar_name", type="string", example="Arabic product name "),
     *               @OA\Property(property="en_name", type="string", example="English product name "),
     *               @OA\Property(property="ar_description", type="string", example="Arabic product description "),
     *               @OA\Property(property="en_description", type="string", example="English product description "),
     *               @OA\Property(property="price", type="double", example="25456.34 "),
     *               @OA\Property(property="quantity", type="integer", example="10"),
     *               @OA\Property(property="is_special",  type="integer", enum={0, 1}),
     *               @OA\Property(
     *                      property="image",
     *                      type="string",
     *                      format="binary",
     *                      description="Image file to upload"
     *                  ),
     *           ),
     *    ),
     *       ),
     *       @OA\Response(
     *           response=201,
     *           description="product stored successfully",
     *           @OA\JsonContent(
     *               @OA\Property(property="message", type="string", example="product udpated successfully"),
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
    public function update(UpdateProductRequest $request, Section $parentSection, Product $product)
    {
        try{
            return success($this->productService->update($request, $parentSection, $product));
        }catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }


    /**
     * @OA\Delete(
     *     path="/admin/{parentSection}/products/{id}/force",
     *     summary="ForceDelete a Product",
     *     tags={"Admin", "Admin - Products"},
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *      name="id",
     *      in="path",
     *      description=" ID of the product to force delete",
     *      required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     @OA\Parameter(
     *         name="parentSection",
     *         in="path",
     *         description="the parent product id",
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="product deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="product not found"
     *     )
     * )
     *  @OA\Delete(
     *     path="/admin/{parentSection}/products/{id}",
     *     tags={"Admin", "Admin - Products"},
     *     summary="SoftDelete a product or brand",
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *      name="id",
     *      in="path",
     *      description=" ID of the product",
     *       required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     @OA\Parameter(
     *         name="parentSection",
     *         in="path",
     *         description="the parent product id",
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


    public function delete($parentSection, $id = null ,$force = null)
    {
        try{
            return success($this->productService->delete($id, $parentSection, $force));
        }catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
     /**
     * @OA\Get(
     *     path="/admin/{parentSection}/products/{id}/restore",
     *     tags={"Admin", "Admin - Products"},
     *     summary="Restore a soft-deleted product",
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *      name="id",
     *      in="path",
     *      description=" ID of the product",
     *       required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     @OA\Parameter(
     *         name="parentSection",
     *         in="path",
     *         description="the parent product id",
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
    public function restore($parentSection, $id)
    {
        try{
            return success($this->productService->restore($id));
        }catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
      /**  @OA\Get(
        *     path="/admin/home/count",
        *     summary="Get products count",
        *     tags={"Admin" , "Admin - Home"},
        *     security={{ "bearerAuth": {}, "accept": "application/json" }},
        *     @OA\Response(
        *         response=200,
        *         description="Successful operation",
        *     ),
        *     @OA\Response(
        *         response=500,
        *         description="Internal Server Error"
        *     )
        * )
        */
    public function productCount()
    { 
        $count = Product::count('id');
        return success($count);
    }
}
