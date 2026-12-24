<?php

namespace App\Http\Controllers;

use App\Models\ParentRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ParentRecord::class);

        $query = ParentRecord::query()
            ->with('user', 'students');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return response()->json(
            $query->latest()->paginate(15)
        );
    }

    public function store(Request $request)
    {
        $this->authorize('create', ParentRecord::class);

            $validated = $request->validate([
                'user_id' => [
                    'required',
                    'integer',
                    'exists:users,id',
                    'unique:parents,user_id',
                ],
                'full_name' => ['required', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'max:20'],
                'email' => ['nullable', 'email', 'max:255'],
                'occupation' => ['nullable', 'string', 'max:255'],
                'address' => ['nullable', 'string'],
            ]);

            $parent = ParentRecord::create($validated);

            return response()->json([
                'message' => 'Parent created successfully.',
                'data' => $parent->load('user', 'students'),
            ], 201);
        }

        public function show(ParentRecord $parent)
        {
            $this->authorize('view', $parent);

            $parent->load([
                'user',
                'students',
            ]);

            return response()->json([
                'data' => $parent,
            ]);
        }

        public function update(Request $request, ParentRecord $parent)
        {
            $this->authorize('update', $parent);

            $validated = $request->validate([
                'user_id' => [
                    'sometimes',
                    'required',
                    'integer',
                    'exists:users,id',
                    Rule::unique('parents', 'user_id')->ignore($parent->id),
                ],
                'full_name' => ['sometimes', 'required', 'string', 'max:255'],
                'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
                'email' => ['sometimes', 'nullable', 'email', 'max:255'],
                'occupation' => ['sometimes', 'nullable', 'string', 'max:255'],
                'address' => ['sometimes', 'nullable', 'string'],
            ]);

            $parent->update($validated);

            return response()->json([
                'message' => 'Parent updated successfully.',
                'data' => $parent->fresh()->load('user', 'students'),
            ]);
        }

        public function destroy(ParentRecord $parent)
        {
            $this->authorize('delete', $parent);

            $parent->delete();

            return response()->json([
                'message' => 'Parent deleted successfully.',
            ]);
        }
}
