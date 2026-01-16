<?php

namespace App\Http\Controllers\Api\General\Section;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectionResource;
use App\Models\Section;
use App\Services\General\Section\SectionService;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function __construct(protected SectionService $sectionService)
    {}
    /**
     * @OA\Get(
     *       path="/sections",
     *       operationId="app/super-sections",
     *       summary="get super sections data",
     *       tags={"App", "App - Sections"},
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *      @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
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
     *      @OA\Response(response=200, description="Successful operation"),
     *   )
     * @OA\Get(
     *      path="/sections/{parentSection}",
     *      operationId="app/sections",
     *      summary="get sub sections data",
     *      tags={"App", "App - Sections"},
     *      @OA\Parameter(
     *      name="parentSection",
     *      in="path",
     *      description="pass the parent section id ",
     *      required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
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
     *     @OA\Response(response=200, description="Successful operation"),
     *  )
     * @OA\Get(
     *      path="/admin/sections",
     *      operationId="admin/super-sections",
     *      summary="get super sections data",
     *      tags={"Admin", "Admin - Section"},
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="trash",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *         )
     *     ),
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
     *     @OA\Response(response=200, description="Successful operation"),
     *  )
     *  @OA\Get(
     *     path="/admin/sections/{parentSection}",
     *     operationId="admin/sections",
     *     summary="get sub sections data",
     *     tags={"Admin", "Admin - Section"},
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *     name="parentSection",
     *     in="path",
     *     description="pass the parent section id ",
     *     required=true,
     *     @OA\Schema(
     *         type="integer"
     *     )
     *      ),
     *     @OA\Parameter(
     *         name="trash",
     *         in="query",
     *         required=false,
     *         @OA\Schema(
     *             type="integer",
     *             enum={0, 1},
     *             example=1
     *         )
     *     ),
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
     *    security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */

    public function index(Request $request, Section $parentSection = null)
    {
        return $this->sectionService->getAll($request, $parentSection);
    }

    /**
     * @OA\Get(
     *      path="/sections/detail/{section_id}",
     *      operationId="app/section",
     *      summary="get sub section data ",
     *      tags={"App", "App - Sections"},
     *       @OA\Parameter(
     *      name="section_id",
     *      in="path",
     *      description="pass the parent section ",
     *      required=true,
     *      @OA\Schema(
     *          type="integer"
     *      )
     *       ),
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         description="Locale of the branch data (optional)",
     *         required=false,
     *         @OA\Schema(type="string", enum={"ar", "en"})
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     *  )
     *
     * @OA\Get(
     *     path="/admin/sections/detail/{section_id}",
     *     operationId="admin/section",
     *     summary="get section data ",
     *     tags={"Admin", "Admin - Section"},
     *     @OA\Parameter(
     *     name="section_id",
     *     in="path",
     *     description="pass the section ",
     *     required=true,
     *     @OA\Schema(
     *         type="integer"
     *     )
     *      ),
     *    security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function show(Section $section)
    {
        return success(SectionResource::make($section));
    }

}
