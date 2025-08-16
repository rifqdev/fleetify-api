<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceHistory;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * @OA\Tag(
 *     name="Attendance",
 *     description="API Endpoints for Employee Attendance"
 * )
 *
 * @OA\Schema(
 *     schema="Attendance",
 *     title="Attendance",
 *     description="Attendance model",
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID of the attendance record"
 *     ),
 *     @OA\Property(
 *         property="employee_id",
 *         type="string",
 *         description="Employee ID"
 *     ),
 *     @OA\Property(
 *         property="attendance_id",
 *         type="string",
 *         description="Unique attendance ID"
 *     ),
 *     @OA\Property(
 *         property="clock_in",
 *         type="string",
 *         format="date-time",
 *         description="Clock-in timestamp"
 *     ),
 *     @OA\Property(
 *         property="clock_out",
 *         type="string",
 *         format="date-time",
 *         nullable=true,
 *         description="Clock-out timestamp"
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
 *
 * @OA\Schema(
 *     schema="AttendanceLog",
 *     title="AttendanceLog",
 *     description="Attendance log with accuracy details",
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID of the attendance record"
 *     ),
 *     @OA\Property(
 *         property="employee_id",
 *         type="string",
 *         description="Employee ID"
 *     ),
 *     @OA\Property(
 *         property="employee_name",
 *         type="string",
 *         description="Name of the employee"
 *     ),
 *     @OA\Property(
 *         property="department_name",
 *         type="string",
 *         description="Name of the department"
 *     ),
 *     @OA\Property(
 *         property="clock_in",
 *         type="string",
 *         format="date-time",
 *         description="Clock-in timestamp"
 *     ),
 *     @OA\Property(
 *         property="clock_out",
 *         type="string",
 *         format="date-time",
 *         nullable=true,
 *         description="Clock-out timestamp"
 *     ),
 *     @OA\Property(
 *         property="clock_in_accuracy",
 *         type="string",
 *         enum={"On Time", "Late"},
 *         description="Accuracy of clock-in time"
 *     ),
 *     @OA\Property(
 *         property="clock_out_accuracy",
 *         type="string",
 *         enum={"On Time", "Early"},
 *         description="Accuracy of clock-out time"
 *     )
 * )
 */
class AttendanceController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/attendance/clock-in",
     *     tags={"Attendance"},
     *     summary="Record employee clock-in",
     *     operationId="clockIn",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"employee_id"},
     *             @OA\Property(property="employee_id", type="string", example="EMP001"),
     *             @OA\Property(property="description", type="string", nullable=true, example="Morning clock-in")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Clock-in recorded successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Attendance")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=409,
     *         description="Employee already clocked in today"
     *     )
     * )
     */
    public function clockIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|string|max:50|exists:employee,employee_id',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $employeeId = $request->input('employee_id');
        $description = $request->input('description');

        // Check if the employee has already clocked in today
        $today = Carbon::today();
        $existingAttendance = Attendance::where('employee_id', $employeeId)
            ->whereDate('clock_in', $today)
            ->first();

        if ($existingAttendance) {
            return response()->json(['message' => 'Employee already clocked in today'], 409);
        }

        $attendanceId = (string) Str::uuid();
        $clockInTime = Carbon::now();

        $attendance = Attendance::create([
            'employee_id' => $employeeId,
            'attendance_id' => $attendanceId,
            'clock_in' => $clockInTime,
            'clock_out' => null, // Clock out will be updated later
        ]);

        AttendanceHistory::create([
            'employee_id' => $employeeId,
            'attendance_id' => $attendanceId,
            'date_attendance' => $clockInTime,
            'attendance_type' => 1, // 1 = In
            'description' => $description,
        ]);

        return response()->json($attendance, 201);
    }

    /**
     * @OA\Put(
     *     path="/api/attendance/clock-out",
     *     tags={"Attendance"},
     *     summary="Record employee clock-out",
     *     operationId="clockOut",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"employee_id"},
     *             @OA\Property(property="employee_id", type="string", example="EMP001"),
     *             @OA\Property(property="description", type="string", nullable=true, example="End of day clock-out")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Clock-out recorded successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Attendance")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Employee has not clocked in today or already clocked out"
     *     )
     * )
     */
    public function clockOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|string|max:50|exists:employee,employee_id',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $employeeId = $request->input('employee_id');
        $description = $request->input('description');

        // Find today's attendance record for the employee that has not been clocked out yet
        $today = Carbon::today();
        $attendance = Attendance::where('employee_id', $employeeId)
            ->whereDate('clock_in', $today)
            ->whereNull('clock_out')
            ->first();

        if (is_null($attendance)) {
            return response()->json(['message' => 'Employee has not clocked in today or already clocked out'], 404);
        }

        $clockOutTime = Carbon::now();
        $attendance->update([
            'clock_out' => $clockOutTime,
        ]);

        AttendanceHistory::create([
            'employee_id' => $employeeId,
            'attendance_id' => $attendance->attendance_id,
            'date_attendance' => $clockOutTime,
            'attendance_type' => 2, // 2 = Out
            'description' => $description,
        ]);

        return response()->json($attendance);
    }

    /**
     * @OA\Get(
     *     path="/api/attendance/logs",
     *     tags={"Attendance"},
     *     summary="Get list of employee attendance logs with accuracy",
     *     operationId="getAttendanceLogs",
     *     @OA\Parameter(
     *         name="date",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string", format="date", example="2025-08-16"),
     *         description="Filter by date (YYYY-MM-DD)"
     *     ),
     *     @OA\Parameter(
     *         name="departement_id",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer", example=1),
     *         description="Filter by department ID"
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
     *             @OA\Property(property="logs", type="array", @OA\Items(ref="#/components/schemas/AttendanceLog")),
     *             @OA\Property(property="total_present", type="integer"),
     *             @OA\Property(property="total_ontime", type="integer"),
     *             @OA\Property(property="total_late", type="integer"),
     *             @OA\Property(property="current_page", type="integer"),
     *             @OA\Property(property="last_page", type="integer"),
     *             @OA\Property(property="total", type="integer"),
     *             @OA\Property(property="per_page", type="integer")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error"
     *     )
     * )
     */
    public function getAttendanceLogs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'nullable|date_format:Y-m-d',
            'departement_id' => 'nullable|integer|exists:departement,id',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $query = Attendance::with(['employee.department']);

        if ($request->has('date')) {
            $query->whereDate('clock_in', $request->input('date'));
        }

        if ($request->has('departement_id')) {
            $departmentId = $request->input('departement_id');
            $query->whereHas('employee.department', function ($q) use ($departmentId) {
                $q->where('id', $departmentId);
            });
        }

        $perPage = $request->input('per_page', 15); // Default to 15 items per page
        $attendances = $query->paginate($perPage);

        $result = $attendances->map(function ($attendance) {
            $employee = $attendance->employee;
            $department = $employee->department;

            $clockInTime = Carbon::parse($attendance->clock_in);
            $clockOutTime = Carbon::parse($attendance->clock_out);

            $maxClockInTime = Carbon::parse($department->max_clock_in_time);
            $maxClockOutTime = Carbon::parse($department->max_clock_out_time);

            $clockInAccuracy = $clockInTime->lte($maxClockInTime) ? 'On Time' : 'Late';
            $clockOutAccuracy = 'On Time'; // Default to On Time

            // If clock out is after max clock out time, it's Late
            if ($clockOutTime->gt($maxClockOutTime)) {
                $clockOutAccuracy = 'Late';
            }
            // If clock out is significantly before max clock out time, it's Early
            // Let's define "significantly before" as more than 5 minutes before max_clock_out_time
            else if ($clockOutTime->lt($maxClockOutTime->subMinutes(5))) {
                $clockOutAccuracy = 'Early';
            }

            return [
                'id' => $attendance->id,
                'employee_id' => $employee->employee_id,
                'employee_name' => $employee->name,
                'department_name' => $department->departement_name,
                'clock_in' => $attendance->clock_in,
                'clock_out' => $attendance->clock_out,
                'clock_in_accuracy' => $clockInAccuracy,
                'clock_out_accuracy' => $clockOutAccuracy,
            ];
        });

        // Calculate total counts from the entire result set, not just the current page's data
        // This requires fetching all data first, then paginating.
        // Or, calculate totals from the paginated data's 'total' property and the 'logs' (data) array.
        // For simplicity and to avoid re-fetching all data, we'll calculate ontime/late from the current page's logs
        // and use the paginator's total for total_present.
        $totalPresent = $attendances->total(); // Total records across all pages
        $totalOntime = $result->where('clock_in_accuracy', 'On Time')->count();
        $totalLate = $result->where('clock_in_accuracy', 'Late')->count();

        return response()->json([
            'logs' => $result,
            'total_present' => $totalPresent,
            'total_ontime' => $totalOntime,
            'total_late' => $totalLate,
            'current_page' => $attendances->currentPage(),
            'last_page' => $attendances->lastPage(),
            'total' => $attendances->total(),
            'per_page' => $attendances->perPage(),
        ]);
    }
}