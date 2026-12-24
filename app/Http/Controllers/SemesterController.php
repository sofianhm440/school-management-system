<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Semester::class);

        $query = Semester::query()
            ->with('academicYear')
            ->withCount([
                'studentAttendances',
                'learningMaterials',
                'assignments',
                'grades',
                'quizzes',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('academicYear', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('name')) {
            $query->where('name', $request->name);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return response()->json(
            $query->latest('start_date')->paginate(15)
        );
    }

    public function store(Request $request)
    {
        $this->authorize('create', Semester::class);

        $validated = $request->validate([
            'academic_year_id' => [
                'required',
                'integer',
                'exist:academic_years,id',
            ],
            'name' => [
                'required',
                'in:odd,even',
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $semester = Semester::create($validated);

        return response()->json([
            'message' => 'Semester created successfully.',
            'data' => $semester->load('academicYear'),
        ], 201);
    }


    public function show(Semester $semester)
    {
        $this->authorize('view', $semester);

        $semester->load([
            'academicYear',
            'studentAttendances',
            'learningMaterials',
            'assignments',
            'grades',
            'quizzes',
        ]);

        return response()->json([
            'data' => $semester,
        ]);
    }


    public function update(Request $request, Semester $semester)
    {
        $this->authorize('update', $semester);

        $validated = $request->validate([
            'academic_year_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:academic_years,id',
            ],
            'name' => ['sometimes', 'required', 'in:odd,even'],
            'start_date' => ['sometimes', 'required', 'date'],
            'end_date' => ['sometimes', 'required', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $startDate = $validated['start_date'] ?? $semester->start_date;
        $endDate = $validated['end_date'] ?? $semester->end_date;

        if ($endDate <= $startDate) {
            return response()->json([
                'message' => 'End date must be after start date.',
            ], 422);
        }

        $semester->update($validated);

        return response()->json([
            'message' => 'Semester updated successfully.',
            'data' => $semester->fresh()->load('academicYear'),
        ]);
    }

    public function destroy(Semester $semester)
    {
        $this->authorize('delete', $semester);

        $semester->delete();

        return response()->json([
            'message' => 'semester deleted successfully.',
        ]);
    }

}
