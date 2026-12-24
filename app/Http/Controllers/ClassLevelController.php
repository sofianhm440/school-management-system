<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassLevelController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ClassLevel::class);

        $query = ClassLevel::query()
            ->withCount('classSections');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('level_number')) {
            $query->where('level_number', $request->level_number);
        }

        return response()->json(
            $query->orderBy('level_number')->paginate(15)
        );
    }

    public function store(Request $request)
{
    $this->authorize('create', ClassLevel::class);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'level_number' => [
            'required',
            'integer',
            'min:0',
            'max:255',
            'unique:class_levels,level_number',
        ],
    ]);

    $classLevel = ClassLevel::create($validated);

    return response()->json([
        'message' => 'Class level created successfully.',
        'data' => $classLevel,
    ], 201);
}

public function show(ClassLevel $classLevel)
{
    $this->authorize('view', $classLevel);

    $classLevel->load([
        'classSections.academicYear',
    ]);

    return response()->json([
        'data' => $classLevel,
    ]);
}

public function update(Request $request, ClassLevel $classLevel)
{
    $this->authorize('update', $classLevel);

    $validated = $request->validate([
        'name' => ['sometimes', 'required', 'string', 'max:255'],
        'level_number' => [
            'sometimes',
            'required',
            'integer',
            'min:0',
            'max:255',
            Rule::unique('class_levels', 'level_number')
                ->ignore($classLevel->id),
        ],
    ]);

    $classLevel->update($validated);

    return response()->json([
        'message' => 'Class level updated successfully.',
        'data' => $classLevel->fresh(),
    ]);
}

public function destroy(ClassLevel $classLevel)
{
    $this->authorize('delete', $classLevel);

    $classLevel->delete();

    return response()->json([
        'message' => 'Class level deleted successfully.',
    ]);
}
}
