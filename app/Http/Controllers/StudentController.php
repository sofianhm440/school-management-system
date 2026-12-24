<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Student::class);

        $user = $request->user();

        $query = Student::query()
            ->with(['user', 'parents', 'enrollments.classSection']);

        if (!$user->hasAnyRole([
            'super_admin',
            'admin_sekolah',
            'kepala_sekolah',
        ])) {
            $teacher = $user->teacher;

            if (!$teacher) {
                abort(403);
            }

            $query->whereHas('enrollments.classSection', function ($classQuery) use ($teacher) {
                $classQuery->where('homeroom_teacher_id', $teacher->id)
                    ->orWhereHas('classSubjects', function ($subjectQuery) use ($teacher) {
                        $subjectQuery->where('teacher_id', $teacher->id);
                    });
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%")
                    ->orWhere('national_student_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Student::class);

        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id', 'unique:students,user_id'],
            'student_number' => ['required', 'string', 'max:255', 'unique:students,student_number'],
            'national_student_number' => ['nullable', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'religion' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'string', 'max:255'],
            'admission_date' => ['required', 'date'],
            'status' => ['sometimes', Rule::in([
                'active', 'graduated', 'transferred', 'withdrawn',
            ])],

            'parents' => ['sometimes', 'array'],
            'parents.*.parent_id' => [
                'required',
                'integer',
                'distinct',
                'exists:parents,id',
            ],
            'parents.*.relationship' => [
                'required',
                Rule::in(['father', 'mother', 'guardian']),
            ],
            'parents.*.is_primary' => ['sometimes', 'boolean'],
            'parents.*.is_emergency_contact' => ['sometimes', 'boolean'],
        ]);

        $student = DB::transaction(function () use ($validated) {
            $parents = $validated['parents'] ?? [];
            unset($validated['parents']);

            $student = Student::create($validated);

            if (!empty($parents)) {
                $this->syncParents($student, $parents);
            }

            return $student;
        });

        return response()->json([
            'message' => 'Student created successfully.',
            'data' => $student->load(['user', 'parents', 'enrollments']),
        ], 201);
    }

    public function show(Student $student)
    {
        $this->authorize('view', $student);

        return response()->json([
            'data' => $student->load([
                'user',
                'parents',
                'enrollments.classSection',
                'invoices',
                'schoolDocuments',
            ]),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $this->authorize('update', $student);

        $validated = $request->validate([
            'user_id' => [
                'sometimes',
                'nullable',
                'exists:users,id',
                Rule::unique('students', 'user_id')->ignore($student->id),
            ],
            'student_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'student_number')->ignore($student->id),
            ],
            'national_student_number' => ['sometimes', 'nullable', 'string', 'max:255'],
            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
            'gender' => ['sometimes', 'required', Rule::in(['male', 'female'])],
            'birth_place' => ['sometimes', 'nullable', 'string', 'max:255'],
            'birth_date' => ['sometimes', 'nullable', 'date', 'before_or_equal:today'],
            'religion' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address' => ['sometimes', 'nullable', 'string'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'photo' => ['sometimes', 'nullable', 'string', 'max:255'],
            'admission_date' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', Rule::in([
                'active', 'graduated', 'transferred', 'withdrawn',
            ])],

            'parents' => ['sometimes', 'array'],
            'parents.*.parent_id' => [
                'required',
                'integer',
                'distinct',
                'exists:parents,id',
            ],
            'parents.*.relationship' => [
                'required',
                Rule::in(['father', 'mother', 'guardian']),
            ],
            'parents.*.is_primary' => ['sometimes', 'boolean'],
            'parents.*.is_emergency_contact' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($student, $validated) {
            $parents = $validated['parents'] ?? null;
            unset($validated['parents']);

            $student->update($validated);

            // Relasi hanya disinkronkan jika parents dikirim.
            if ($parents !== null) {
                $this->syncParents($student, $parents);
            }
        });

        return response()->json([
            'message' => 'Student updated successfully.',
            'data' => $student->fresh()->load([
                'user', 'parents', 'enrollments',
            ]),
        ]);
    }

    public function destroy(Student $student)
    {
        $this->authorize('delete', $student);

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully.',
        ]);
    }

    private function syncParents(Student $student, array $parents): void
    {
        $syncData = [];

        foreach ($parents as $parent) {
            $syncData[$parent['parent_id']] = [
                'relationship' => $parent['relationship'],
                'is_primary' => $parent['is_primary'] ?? false,
                'is_emergency_contact' => $parent['is_emergency_contact'] ?? false,
            ];
        }

        $student->parents()->sync($syncData);
    }
}