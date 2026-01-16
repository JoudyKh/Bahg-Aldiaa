<?php

namespace App\Http\Controllers\Api\Admin\Branch;


use App\Models\Branch;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\BranchResource;
use Illuminate\Support\Facades\Storage;
use App\Services\Admin\Branch\BranchService;
use App\Http\Requests\Api\Admin\Branch\CreateBranchRequest;
use App\Http\Requests\Api\Admin\Branch\UpdateBranchRequest;
use App\Services\Admin\Employee\EmployeeService;


class BranchController extends Controller
{
    public function __construct(protected BranchService $branchService, protected EmployeeService $employeeService)
    {
    }
    /**
    * @OA\Post(
    *     path="/admin/branches",
    *     summary="Create branch with set of images",
    *     description="Create a new branch entry with a set of images upload.",
    *     operationId="createBranchWithImages",
    *     tags={"Admin", "Admin - Branch"},
    *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
    *     @OA\RequestBody(
    *         required=true,
    *         @OA\MediaType(
    *             mediaType="multipart/form-data",
    *             @OA\Schema(
    *     required={"ar_name","en_name","ar_description","en_description", "ar_location", "en_location","email", "phone", "is_special", "video"},
    *                 @OA\Property(
    *                     property="images[]",
    *                     description="Image files to upload",
    *                     type="array",
    *                     @OA\Items(type="string", format="binary")
    *                 ),
    *               @OA\Property(
    *                      property="video",
    *                      type="string",
    *                      format="binary",
    *                      description="video file to upload"
    *                  ),
    *                 @OA\Property(
    *                     property="ar_name",
    *                     description="Arabic name",
    *                     type="string",
    *                     example="Arabic name"
    *                 ),
    *                 @OA\Property(
    *                     property="en_name",
    *                     description="English name",
    *                     type="string",
    *                     example="English name"
    *                 ),
    *                 @OA\Property(
    *                     property="en_description",
    *                     description="English description",
    *                     type="string",
    *                     example="English description"
    *                 ),
    *                 @OA\Property(
    *                     property="ar_description",
    *                     description="Arabic description",
    *                     type="string",
    *                     example="Arabic description"
    *                 ),
    *                 @OA\Property(
    *                     property="ar_location",
    *                     description="Arabic location",
    *                     type="string",
    *                     example="Arabic location"
    *                 ),
    *                 @OA\Property(
    *                     property="en_location",
    *                     description="English location",
    *                     type="string",
    *                     example="English location"
    *                 ),
    *                 @OA\Property(
    *                     property="email",
    *                     description="email",
    *                     type="email",
    *                     example="email@email.com"
    *                 ),
    *                 @OA\Property(
    *                     property="phone",
    *                     description="phone number",
    *                     type="string",
    *                     example="+986343274"
    *                 ),
    *             @OA\Property(property="is_special",  type="integer", enum={0, 1}),
    *             @OA\Property(
    *                     property="employees[0][ar_name]",
    *                     description="employee arabic name, You can add many employees",
    *                     type="string",
    *                     example="name"
    *                 ),
    *             @OA\Property(
    *                     property="employees[0][en_name]",
    *                     description="employee english name",
    *                     type="string",
    *                     example="name"
    *                 ),
    *             @OA\Property(
    *                     property="employees[0][ar_job]",
    *                     description="employee arabic job",
    *                     type="string",
    *                     example="job"
    *                 ),
    *             @OA\Property(
    *                     property="employees[0][en_job]",
    *                     description="employee english job",
    *                     type="string",
    *                     example="job"
    *                 ),
    *               @OA\Property(
    *                      property="employees[0][image]",
    *                      type="string",
    *                      format="binary",
    *                      description="Image file to upload"
    *                  ),
    *             ), 
    *         )
    *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\JsonContent(ref="#/components/schemas/BranchResource")
    *     ),
    *     @OA\Response(
    *         response=400,
    *         description="Bad request"
    *     ),
    *     @OA\Response(
    *         response=404,
    *         description="Not found"
    *     )
    * )
    */
    public function store(CreateBranchRequest $request)
    {
        try {
            return success($this->branchService->storeBranch($request), 201);
        } catch (\Exception $e) {
            return error($e->getMessage(), null, 400);
        }

    }


    /**
     * @OA\Post(
     *     path="/admin/branches/{id}",
     *     summary="Update an existing branch",
     *     description="Update an existing branch entry with a set of images upload (optional).",
     *     operationId="updateBranchWithImages",
     *     tags={"Admin", "Admin - Branch"},
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the branch to update",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="_method",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", enum={"PUT"}, default="PUT")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="images[]",
     *                     description="Image files to upload",
     *                     type="array",
     *                     @OA\Items(type="string", format="binary")
     *                 ),
     *                 @OA\Property(
     *                     property="delete_images[]",
     *                     description="Image IDs to delete",
     *                     type="array",
     *                     @OA\Items(type="integer")
     *                 ),
     *                 @OA\Property(
     *                     property="ar_location",
     *                     description="Arabic location",
     *                     type="string",
     *                     example="Arabic location"
     *                 ),
     *                 @OA\Property(
     *                     property="en_location",
     *                     description="English location",
     *                     type="string",
     *                     example="English location"
     *                 ),
     *                 @OA\Property(
     *                     property="email",
     *                     description="email",
     *                     type="email",
     *                     example="email@email.com"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     description="phone number",
     *                     type="string",
     *                     example="+986343274"
     *                 ),
     *                 @OA\Property(
     *                     property="ar_name",
     *                     description="Arabic name",
     *                     type="string",
     *                     example="Arabic name"
     *                 ),
     *                 @OA\Property(
     *                     property="en_name",
     *                     description="English name",
     *                     type="string",
     *                     example="English name"
     *                 ),
     *                 @OA\Property(
     *                     property="en_description",
     *                     description="English description",
     *                     type="string",
     *                     example="English description"
     *                 ),
     *                 @OA\Property(
     *                     property="ar_description",
     *                     description="Arabic description",
     *                     type="string",
     *                     example="Arabic description"
     *                 ),
     *             @OA\Property(property="is_special",  type="integer", enum={0, 1}),
     *             @OA\Property(
    *                     property="employees[0][ar_name]",
    *                     description="employee arabic name, You can add many employees",
    *                     type="string",
    *                     example="name"
    *                 ),
    *             @OA\Property(
    *                     property="employees[0][en_name]",
    *                     description="employee english name",
    *                     type="string",
    *                     example="name"
    *                 ),
    *             @OA\Property(
    *                     property="employees[0][ar_job]",
    *                     description="employee arabic job",
    *                     type="string",
    *                     example="job"
    *                 ),
    *             @OA\Property(
    *                     property="employees[0][en_job]",
    *                     description="employee english job",
    *                     type="string",
    *                     example="job"
    *                 ),
    *               @OA\Property(
    *                      property="employees[0][image]",
    *                      type="string",
    *                      format="binary",
    *                      description="Image file to upload"
    *                  ),
     *                 @OA\Property(
     *                     property="delete_employees[0]",
     *                     description="employee IDs to delete",
     *                     type="string",
     *                 ),
     *                 @OA\Property(
     *                     property="delete_employees[1]",
     *                     description="employee IDs to delete",
     *                     type="string",
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/BranchResource")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Not found"
     *     )
     * )
     */
    public function update(UpdateBranchRequest $request, Branch $branch)
    {
        try {
            return success($this->branchService->UpdateBranch($request, $branch));
        } catch (\Exception $e) {
            return error($e->getMessage(), null, $e->getCode());
        }
    }

    /**
     * @OA\Delete(
     *     path="/admin/branches/{id}/force",
     *     tags={"Admin", "Admin - Branch"},
     *     summary="ForceDelete a branch",
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the Branch to delete",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     * 
     * * @OA\Delete(
     *     path="/admin/branches/{id}",
     *     tags={"Admin", "Admin - Branch"},
     *     summary="SoftDelete a branch",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the branch to delete",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     security={{ "bearerAuth": {} }},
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
    public function delete($id, $force = null)
    {
        try {
            return success($this->branchService->delete($id, $force));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
    /**
     * @OA\Get(
     *     path="/admin/branches/{id}/restore",
     *     tags={"Admin", "Admin - Branch"},
     *     summary="Restore a soft-deleted branch",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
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
    public function restore($id)
    {
        try {
            return success($this->branchService->restore($id));
        } catch (\Throwable $th) {
            return error($th->getMessage(), [$th->getMessage()], 400);
        }
    }
}
