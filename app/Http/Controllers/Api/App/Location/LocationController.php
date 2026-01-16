<?php

namespace App\Http\Controllers\Api\App\Location;

use App\Http\Controllers\Controller;
use App\Models\userLocation;
use Illuminate\Http\Request;

class LocationController extends Controller
{
     /**
     * @OA\Get(
     *     path="/locations",
     *     tags={"App", "App - Location"},
     *     summary="all current user locations",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\Response(
     *         response=200,
     *         description="",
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

    public function index()
    {
        $user = auth('sanctum')->user();
        return success($user->locations);
    }
     /**
     * @OA\Post(
     *     path="/locations",
     *     summary="Create a new location",
     *     tags={"App" , "App - Location"},
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     @OA\RequestBody(
    *         required=true,
    *         @OA\MediaType(
    *             mediaType="multipart/form-data",
    *             @OA\Schema(
     *             @OA\Property(
     *                 property="longitude",
     *                 type="string",
     *                 description="longitude",
     *                 example="longitude"
     *             ),
     *             @OA\Property(
     *                 property="latitude",
     *                 type="string",
     *                 description="latitude",
     *                 example="latitude"
     *             ),
     *         )
     * )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="",
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     *     @OA\Response(
     *         response=403,
     *         description="Forbidden"
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal Server Error"
     *     )
     * )
     */
    public function store(Request $request)
    {
        $user = auth('sanctum')->user();
        $longitude = $request->input('longitude');
        $latitude = $request->input('latitude');
        $user->locations()->create(['longitude' => $longitude, 'latitude' => $latitude]);
        return success();
    }
         /**
     * @OA\Delete(
     *     path="/locations/{id}",
     *     tags={"App", "App - Location"},
     *     summary="delete current user location",
     *      security={{ "bearerAuth": {}, "Accept": "json/application" }},
      *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the location"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="",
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
    public function destroy(userLocation $userLocation)
    {
        $userLocation->deleteOrFail();
        return success();
    }
}
