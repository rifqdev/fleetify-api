<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/dashboard",
     *      operationId="getDashboardStats",
     *      tags={"Dashboard"},
     *      summary="Get dashboard statistics",
     *      description="Returns summary data for the dashboard.",
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(
     *              type="object",
     *              @OA\Property(property="total_employees", type="integer", example=50),
     *              @OA\Property(property="total_departments", type="integer", example=5),
     *              @OA\Property(property="employees_clocked_in_today", type="integer", example=45),
     *              @OA\Property(property="absent_employees", type="integer", example=5)
     *          )
     *       )
     * )
     */
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();

        $today = Carbon::today();
        $employeesClockedInToday = Attendance::whereDate('clock_in', $today)->count();
        $absentEmployees = $totalEmployees - $employeesClockedInToday;

        return response()->json([
            'total_employees' => $totalEmployees,
            'total_departments' => $totalDepartments,
            'employees_clocked_in_today' => $employeesClockedInToday,
            'absent_employees' => $absentEmployees,
        ]);
    }
}