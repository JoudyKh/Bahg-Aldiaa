<?php

namespace App\Http\Controllers\Api\General\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SectionResource;
use App\Models\Product;
use App\Models\Section;
use App\Services\General\Product\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService)
    {}
    /**
     * @OA\Get(
     *       path="/{parentSection}/products",
     *       @OA\Parameter(
     *       name="parentSection",
     *       in="path",
     *       description="pass the  section id ",
     *       required=true,
     *       @OA\Schema(
     *           type="integer"
     *       )
     *        ),
     *      @OA\Parameter(
     *         name="is_special",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *         )
     *     ),
     *    @OA\Parameter(
     *      name="search",
     *      in="query",
     *      description=" ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="sort_by",
     *      in="query",
     *      description="pass name or price, if passed price you have to send start_price or end_price or both of them ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="start_price",
     *      in="query",
     *      description="",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="end_price",
     *      in="query",
     *      description=" ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *       operationId="app/products",
     *       summary="get section products data",
     *       tags={"App", "App - Products"},
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Response(response=200, description="Successful operation"),
     *   )
     * @OA\Get(
     *       path="/all/products",
     *       summary="get section products data",
     *       tags={"App", "App - Products"},
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *    @OA\Parameter(
     *         name="is_special",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *         )
     *     ),
     *    @OA\Parameter(
     *      name="search",
     *      in="query",
     *      description=" ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="sort_by",
     *      in="query",
     *      description="pass name or price, if passed price you have to send start_price or end_price or both of them ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="start_price",
     *      in="query",
     *      description="",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="end_price",
     *      in="query",
     *      description=" ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *      @OA\Response(response=200, description="Successful operation"),
     *   )
     *
     * @OA\Get(
     *        path="/admin/{parentSection}/products",
     *        @OA\Parameter(
     *        name="parentSection",
     *        in="path",
     *        description="pass the  section id ",
     *        required=true,
     *        @OA\Schema(
     *            type="integer"
     *        )
     *         ),
     *        @OA\Parameter(
     *         name="trash",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *            )
     *        ),
     *   @OA\Parameter(
     *         name="is_special",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *         )
     *     ),
     *     @OA\Parameter(
     *      name="search",
     *      in="query",
     *      description="",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *     @OA\Parameter(
     *      name="sort_by",
     *      in="query",
     *      description="pass name or price, if passed price you have to send start_price or end_price or both of them ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="start_price",
     *      in="query",
     *      description="",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="end_price",
     *      in="query",
     *      description=" ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *        operationId="admin/products",
     *        summary="get section products data",
     *        tags={"Admin", "Admin - Products"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       @OA\Response(response=200, description="Successful operation"),
     *    )
     * @OA\Get(
     *        path="/admin/all/products",
     *        @OA\Parameter(
     *         name="trash",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *            )
     *        ),
     *      @OA\Parameter(
     *         name="is_special",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *         )
     *     ),
     *    @OA\Parameter(
     *      name="search",
     *      in="query",
     *      description="",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="sort_by",
     *      in="query",
     *      description="pass name or price, if passed price you have to send start_price or end_price or both of them ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="start_price",
     *      in="query",
     *      description="",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *    @OA\Parameter(
     *      name="end_price",
     *      in="query",
     *      description=" ",
     *      @OA\Schema(
     *          type="string"
     *      )
     *       ),
     *        operationId="admin/products/all",
     *        summary="get all products data",
     *        tags={"Admin", "Admin - Products"},
     *       security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *       @OA\Response(response=200, description="Successful operation"),
     *    )
     */

    public function index(Request $request, $parentSection = null)
    {
        return success($this->productService->getAll($request, $parentSection));
    }

    /**
     * @OA\Get(
     *       path="/{parentSection}/products/{product}",
     *      operationId="app/product",
     *      summary="get product data ",
     *      tags={"App", "App - Products"},
     *       @OA\Parameter(
     *      name="parentSection",
     *      in="path",
     *      description="pass the section id ",
     *      required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *      @OA\Parameter(
     *      name="product",
     *      in="path",
     *      description="pass the product id  ",
     *      required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Response(response=200, description="Successful operation"),
     *  )
     *
     * @OA\Get(
     *        path="/admin/{parentSection}/products/{productId}",
     *       operationId="admin/product",
     *       summary="get product data ",
     *       tags={"Admin", "Admin - Products"},
     *        @OA\Parameter(
     *       name="parentSection",
     *       in="path",
     *       description="pass the section id ",
     *       required=true,
     *       @OA\Schema(
     *           type="integer"
     *       )
     *        ),
     *       @OA\Parameter(
     *       name="product",
     *       in="path",
     *       description="pass the product id  ",
     *       required=true,
     *       @OA\Schema(
     *           type="integer"
     *       )
     *        ),
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Response(response=200, description="Successful operation"),
     *   )
     */
    public function show($parentSection,Product $product)
    {
        return success(ProductResource::make($product));
    }
    /**
     * @OA\Get(
     *       path="/{parentSection}/products/most/ordered/products",
     *      operationId="app/product/mostOrdered",
     *      summary="get most orderd products data ",
     *      tags={"App", "App - Products"},
     *       @OA\Parameter(
     *      name="parentSection",
     *      in="path",
     *      description="pass the section id ",
     *      required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Response(response=200, description="Successful operation"),
     *  )
     *
     * @OA\Get(
     *        path="/admin/{parentSection}/products/most/ordered/products",
     *       operationId="admin/product/mostOrderd",
     *       summary="get most orderd products data ",
     *       tags={"Admin", "Admin - Products"},
     *        @OA\Parameter(
     *       name="parentSection",
     *       in="path",
     *       description="pass the section id ",
     *       required=true,
     *       @OA\Schema(
     *           type="integer"
     *       )
     *        ),
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Response(response=200, description="Successful operation"),
     *   )
     */
    public function getMostOrdered()
    {
        return success($this->productService->getMostOrdered());
    }

}
