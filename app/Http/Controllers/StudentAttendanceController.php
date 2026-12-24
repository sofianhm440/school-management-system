<?php

namespace App\Http\Controllers;

use App\Models\StudentAttedance;
use Illuminate\Http\Request;
use App\Models\StudentEnrollment;
use App\Models\Semester;

class StudentAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', StudentAttedance::class);

        $query = StudentAttedance::query()
            ->with([
                'studentEnrollment.student',
                'studentEnrollment.classSection.classLevel',
                'semester',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas(
                'studentEnrollment.student',
                function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('student_number', 'like', "%{$search}%");
                }
            );
        }

        if ($request->filled('attendance_date')) {
            $query->whereDate('attendance_date', $request->attendance_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        return response()->json(
            $query->latest('attendance_date')->paginate(15)
        );
    }

    public function store(Request $request)
{
    $this->authorize('create', StudentAttedance::class);

    $validated = $request->validate([
        'student_enrollment_id' => [
            'required',
            'integer',
            'exists:student_enrollments,id',
        ],
        'semester_id' => [
            'required',
            'integer',
            'exists:semesters,id',
        ],
        'attendance_date' => ['required', 'date'],
        'status' => [
            'required',
            'in:present,sick,permission,absent',
        ],
        'notes' => ['nullable', 'string'],
    ]);

    $enrollment = StudentEnrollment::findOrFail(
    $validated['student_enrollment_id']
);

$semester = Semester::findOrFail(
    $validated['semester_id']
);

if ((int) $semester->academic_year_id !== (int) $enrollment->academic_year_id) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'semester_id' => [
            'The selected semester does not belong to the student academic year.',
        ],
    ]);
}

    $duplicate = StudentAttedance::query()
    ->where('student_enrollment_id', $validated['student_enrollment_id'])
    ->whereDate('attendance_date', $validated['attendance_date'])
    ->exists();

if ($duplicate) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'attendance_date' => [
            'Attendance for this student on this date already exists.',
        ],
    ]);
}

    $attendance = StudentAttedance::create($validated);

    return response()->json([
        'message' => 'Student attendance created successfully.',
        'data' => $attendance->load([
            'studentEnrollment.student',
            'semester',
        ]),
    ], 201);
}

public function show(StudentAttedance $studentAttendance)
{
    $this->authorize('view', $studentAttendance);

    $studentAttendance->load([
        'studentEnrollment.student',
        'studentEnrollment.classSection.classLevel',
        'semester',
    ]);

    return response()->json([
        'data' => $studentAttendance,
    ]);
}

public function update(Request $request, StudentAttedance $studentAttendance)
{
    $this->authorize('update', $studentAttendance);

    $validated = $request->validate([
        'student_enrollment_id' => [
            'sometimes',
            'required',
            'integer',
            'exists:student_enrollments,id',
        ],
        'semester_id' => [
            'sometimes',
            'required',
            'integer',
            'exists:semesters,id',
        ],
        'attendance_date' => ['sometimes', 'required', 'date'],
        'status' => [
            'sometimes',
            'required',
            'in:present,sick,permission,absent',
        ],
        'notes' => ['sometimes', 'nullable', 'string'],
    ]);

    $studentEnrollmentId = $validated['student_enrollment_id']
        ?? $studentAttendance->student_enrollment_id;

    $semesterId = $validated['semester_id']
    ?? $studentAttendance->semester_id;

$enrollment = StudentEnrollment::findOrFail($studentEnrollmentId);
$semester = Semester::findOrFail($semesterId);

if ((int) $semester->academic_year_id !== (int) $enrollment->academic_year_id) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'semester_id' => [
            'The selected semester does not belong to the student academic year.',
        ],
    ]);
}

    $attendanceDate = $validated['attendance_date']
        ?? $studentAttendance->attendance_date->toDateString();

    $duplicate = StudentAttedance::query()
        ->where('student_enrollment_id', $studentEnrollmentId)
        ->whereDate('attendance_date', $attendanceDate)
        ->where('id', '!=', $studentAttendance->id)
        ->exists();

    if ($duplicate) {
        throw \Illuminate\Validation\ValidationException::withMessages([
            'attendance_date' => [
                'Attendance for this student on this date already exists.',
            ],
        ]);
    }

    $studentAttendance->update($validated);

    return response()->json([
        'message' => 'Student attendance updated successfully.',
        'data' => $studentAttendance->fresh()->load([
            'studentEnrollment.student',
            'semester',
        ]),
    ]);
}

public function destroy(StudentAttedance $studentAttendance)
{
    $this->authorize('delete', $studentAttendance);

    $studentAttendance->delete();

    return response()->json([
        'message' => 'Student attendance deleted successfully.',
    ]);
}
}
