<?php

namespace App\Http\Controllers;

use App\Models\ClassSection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassSectionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ClassSection::class);

        $query = ClassSection::query()
            ->with([
                'classLevel',
                'academicYear',
                'homeroomTeacher',
            ])
            ->withCount('studentEnrollments');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('section_name', 'like', "%{$search}%");
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('class_level_id')) {
            $query->where('class_level_id', $request->class_level_id);
        }

        return response()->json(
            $query->latest()->paginate(15)
        );
    }


    public function store(Request $request)
    {
        $this->authorize('create', ClassSection::class);

        $validated = $request->validate([
            'class_level_id' => [
                'required',
                'integer',
                'exists:class_levels,id',
            ],
            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,id',
            ],
            'homeroom_teacher_id' => [
                'nullable',
                'integer',
                'exists:teachers,id',
            ],
            'section_name' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:65535'],
        ]);

        $classSection = ClassSection::create($validated);

        return response()->json([
            'message' => 'Class section created successfully.',
            'data' => $classSection->load([
                'classLevel',
                'academicYear',
                'homeroomTeacher',
            ]),
        ], 201);
    }


    public function show(ClassSection $classSection)
    {
        $this->authorize('view', $classSection);

        $classSection->load([
            'classLevel',
            'academicYear',
            'homeroomTeacher',
            'studentEnrollments.student',
            'subjects',
            'classSubjects.teacher',
        ]);

        return response()->json([
            'data' => $classSection,
        ]);
    }


    public function update(Request $request, ClassSection $classSection)
    {
        $this->authorize('update', $classSection);

        $validated = $request->validate([
            'class_level_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:class_levels,id',
            ],
            'academic_year_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:academic_years,id',
            ],
            'homeroom_teacher_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:teachers,id',
            ],
            'section_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],
            'room' => ['sometimes', 'nullable', 'string', 'max:255'],
            'capacity' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $classLevelId = $validated['class_level_id'] ?? $classSection->class_level_id;
        $academicYearId = $validated['academic_year_id'] ?? $classSection->academic_year_id;
        $sectionName = $validated['section_name'] ?? $classSection->section_name;

        $duplicate = ClassSection::query()
            ->where('class_level_id', $classLevelId)
            ->where('academic_year_id', $academicYearId)
            ->where('section_name', $sectionName)
            ->where('id', '!=', $classSection->id)
            ->exists();

        if ($duplicate) {
            return response()->json([
                'message' => 'This class section already exists for the selected class level and academic year.',
        ], 422);
    }

        $classSection->update($validated);

        return response()->json([
            'message' => 'Class section updated successfully.',
            'data' => $classSection->fresh()->load([
                'classLevel',
                'academicYear',
                'homeroomTeacher',
            ]),
        ]);
}

    public function destroy(ClassSection $classSection)
    {
        $this->authorize('delete', $classSection);

        $classSection->delete();

        return response()->json([
            'message' => 'Class section deleted successfully.',
        ]);
    }


}
