<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', AcademicYear::class);

        $query = AcademicYear::query()
            ->withCount([
                'classSections',
                'studentEnrollments',
                'semesters',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->has('is_active')) {
            $query->where(
                'is_active',
                $request->boolean('is_active')
            );
        }

        return response()->json(
            $query->latest('start_date')->paginate(15)
        );
    }


public function store(Request $request)
{
    $this->authorize('create', AcademicYear::class);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:academic_years,name'],
        'start_date' => ['required', 'date'],
        'end_date' => ['required', 'date', 'after:start_date'],
        'is_active' => ['sometimes', 'boolean'],
    ]);

    $academicYear = AcademicYear::create($validated);

    return response()->json([
        'message' => 'Academic year created successfully.',
        'data' => $academicYear,
    ], 201);
}


public function show(AcademicYear $academicYear)
{
    $this->authorize('view', $academicYear);

    $academicYear->load([
        'classSections',
        'studentEnrollments',
        'semesters',
    ]);

    return response()->json([
        'data' => $academicYear,
    ]);
}


public function update(Request $request, AcademicYear $academicYear)
{
    $this->authorize('update', $academicYear);

    $validated = $request->validate([
        'name' => [
            'sometimes',
            'required',
            'string',
            'max:255',
            Rule::unique('academic_years', 'name')->ignore($academicYear->id),
        ],
        'start_date' => ['sometimes', 'required', 'date'],
        'end_date' => ['sometimes', 'required', 'date'],
        'is_active' => ['sometimes', 'boolean'],
    ]);

    $startDate = $validated['start_date'] ?? $academicYear->start_date;
    $endDate = $validated['end_date'] ?? $academicYear->end_date;

    if ($endDate <= $startDate) {
        return response()->json([
            'message' => 'End date must be after start date.',
        ], 422);
    }

    $academicYear->update($validated);

    return response()->json([
        'message' => 'Academic year updated successfully.',
        'data' => $academicYear->fresh(),
    ]);
}


public function destroy(AcademicYear $academicYear)
{
    $this->authorize('delete', $academicYear);

    $academicYear->delete();

    return response()->json([
        'message' => 'Academic year deleted successfully.',
    ]);
}


}
