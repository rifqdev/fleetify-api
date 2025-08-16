<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Fleetify API Documentation",
 *      description="API Documentation for Fleetify application",
 *      @OA\Contact(
 *          email="your-email@example.com"
 *      ),
 *      @OA\License(
 *          name="Apache 2.0",
 *          url="http://www.apache.org/licenses/LICENSE-2.0.html"
 *      )
 * )
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="Fleetify API Server"
 * )
 *
 * @OA\Tag(
 *     name="Departments",
 *     description="API Endpoints of Departments"
 * )
 *
 * @OA\Schema(
 *     schema="Department",
 *     title="Department",
 *     description="Department model",
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID of the department"
 *     ),
 *     @OA\Property(
 *         property="departement_name",
 *         type="string",
 *         description="Name of the department"
 *     ),
 *     @OA\Property(
 *         property="max_clock_in_time",
 *         type="string",
 *         format="time",
 *         description="Maximum clock-in time for the department (HH:MM:SS)"
 *     ),
 *     @OA\Property(
 *         property="max_clock_out_time",
 *         type="string",
 *         format="time",
 *         description="Maximum clock-out time for the department (HH:MM:SS)"
 *     ),
 *     @OA\Property(
 *         property="created_at",
 *         type="string",
 *         format="date-time",
 *         description="Creation timestamp"
 *     ),
 *     @OA\Property(
 *         property="updated_at",
 *         type="string",
 *         format="date-time",
 *         description="Last update timestamp"
 *     )
 * )
 */
class DepartmentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/departments",
     *     tags={"Departments"},
     *     summary="Get list of departments",
     *     operationId="getDepartmentsList",
     *     @OA\Parameter(
     *         name="name",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         description="Filter departments by name"
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer", default=1),
     *         description="Page number"
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer", default=15),
     *         description="Number of items per page"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="current_page", type="integer"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Department")),
     *             @OA\Property(property="first_page_url", type="string"),
     *             @OA\Property(property="from", type="integer"),
     *             @OA\Property(property="last_page", type="integer"),
     *             @OA\Property(property="last_page_url", type="string"),
     *             @OA\Property(property="next_page_url", type="string", nullable=true),
     *             @OA\Property(property="path", type="string"),
     *             @OA\Property(property="per_page", type="integer"),
     *             @OA\Property(property="prev_page_url", type="string", nullable=true),
     *             @OA\Property(property="to", type="integer"),
     *             @OA\Property(property="total", type="integer")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Department::query();

        if ($request->has('name')) {
            $query->where('departement_name', 'like', '%' . $request->input('name') . '%');
        }

        $perPage = $request->input('per_page', 15); // Default to 15 items per page
        $departments = $query->paginate($perPage);
        return response()->json($departments);
    }

    /**
     * @OA\Post(
     *     path="/api/departments",
     *     tags={"Departments"},
     *     summary="Create a new department",
     *     operationId="createDepartment",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"departement_name", "max_clock_in_time", "max_clock_out_time"},
     *             @OA\Property(property="departement_name", type="string", example="HR Department"),
     *             @OA\Property(property="max_clock_in_time", type="string", format="time", example="09:00:00"),
     *             @OA\Property(property="max_clock_out_time", type="string", format="time", example="17:00:00")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Department created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Department")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'departement_name' => 'required|string|max:255|unique:departement',
            'max_clock_in_time' => 'required|date_format:H:i:s',
            'max_clock_out_time' => 'required|date_format:H:i:s',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $department = Department::create($request->all());
        return response()->json($department, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/departments/{id}",
     *     tags={"Departments"},
     *     summary="Get department by ID",
     *     operationId="getDepartmentById",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the department to retrieve"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/Department")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Department not found"
     *     )
     * )
     */
    public function show(string $id)
    {
        $department = Department::find($id);
        if (is_null($department)) {
            return response()->json(['message' => 'Department not found'], 404);
        }
        return response()->json($department);
    }

    /**
     * @OA\Put(
     *     path="/api/departments/{id}",
     *     tags={"Departments"},
     *     summary="Update an existing department",
     *     operationId="updateDepartment",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the department to update"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"departement_name", "max_clock_in_time", "max_clock_out_time"},
     *             @OA\Property(property="departement_name", type="string", example="HR Department"),
     *             @OA\Property(property="max_clock_in_time", type="string", format="time", example="09:00:00"),
     *             @OA\Property(property="max_clock_out_time", type="string", format="time", example="17:00:00")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Department updated successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Department")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Department not found"
     *     )
     * )
     */
    public function update(Request $request, string $id)
    {
        $department = Department::find($id);
        if (is_null($department)) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'departement_name' => 'required|string|max:255|unique:departement,departement_name,' . $id,
            'max_clock_in_time' => 'required|date_format:H:i:s',
            'max_clock_out_time' => 'required|date_format:H:i:s',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $department->update($request->all());
        return response()->json($department);
    }

    /**
     * @OA\Delete(
     *     path="/api/departments/{id}",
     *     tags={"Departments"},
     *     summary="Delete a department",
     *     operationId="deleteDepartment",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID of the department to delete"
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Department deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Department not found"
     *     )
     * )
     */
    public function destroy(string $id)
    {
        $department = Department::find($id);
        if (is_null($department)) {
            return response()->json(['message' => 'Department not found'], 404);
        }
        $department->delete();
        return response()->json(['message' => 'Department deleted successfully'], 204);
    }
}