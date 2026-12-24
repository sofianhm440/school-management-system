<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Teacher::class);

        $query = Teacher::query()->with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('employment_status', $request->status);
        }

        return response()->json(
            $query->latest()->paginate(15)
        );
    }

    public function store(Request $request)
    {
        $this->authorize('create', Teacher::class);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exist:users,id', 'unique:teachers,user_id'],
             'employee_number' => ['required', 'string', 'max:255', 'unique:teachers,employee_number'],
             'national_teacher_number' => ['nullable', 'string', 'max:255'],
             'full_name' => ['required', 'string', 'max:255'],
              'gender' => ['required', Rule::in(['male', 'female'])],
              'birth_date' => ['nullable', 'date'],
              'phone' => ['nullable', 'string', 'max:20'],
             'address' => ['nullable', 'string'],
             'education' => ['nullable', 'string', 'max:255'],
             'employment_status' => [
                'sometimes',
                Rule::in(['permanent', 'contract', 'honorary']),
             ],
             'hire_date' => ['required', 'date'],
             'photo' => ['nullable', 'string', 'max:255'],
        ]);

        $teacher = DB::transaction(function() use ($validated) {
            return Teacher::create($validated);
        });

        return response()->json([
            'message' => 'Teacher created successfully.',
            'data' => $teacher->load('user'),
        ], 201);
    }

    public function show(Teacher $teacher)
    {
        $this->authorize('view', $teacher);

        $teacher->load([
            'user',
            'classSubjects',
            'attendances',
            'learningMaterials',
            'assignments',
            'quizzes',
        ]);

        return response()->json([
            'data' => $teacher,
        ]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $this->authorize('update', $teacher);

        $validated = $request->validate([
            'user_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('teachers', 'user_id')->ignore($teacher->id),
            ],
            'employee_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('teachers', 'employee_number')->ignore($teacher->id),
            ],
            'national_teacher_number' => ['sometimes', 'nullable', 'string', 'max:255'],
            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
            'gender' => ['sometimes', 'required', Rule::in(['male', 'female'])],
            'birth_date' => ['sometimes', 'nullable', 'date'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string'],
            'education' => ['sometimes', 'nullable', 'string', 'max:255'],
            'employment_status' => [
                'sometimes',
                Rule::in(['permanent', 'contract', 'honorary']),
            ],
            'hire_date' => ['sometimes', 'required', 'date'],
            'photo' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $teacher->update($validated);

        return response()->json([
            'message' => 'Teacher updated successfully.',
            'data' => $teacher->fresh()->load('user'),
        ]);
    }

    public function destroy(Teacher $teacher)
    {
        $this->authorize('delete', $teacher);

        $teacher->delete();

        return response()->json([
            'message' => 'Teacher deleted successfully.',
        ]);
    }
}