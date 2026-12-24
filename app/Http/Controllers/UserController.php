<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles:id,name')
            ->latest()
            ->paginate(15);

        return response()->json($users);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($validated['role_id']);

        if (
            $role->name === 'super_admin' &&
            !$request->user()->hasRole('super_admin')
        ) {
            abort(403, 'Tidak boleh menetapkan role Super Admin.');
        }

$user = DB::transaction(function () use ($validated, $role) {
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->roles()->sync([$role->id]);

        return $user;
});


        return response()->json([
            'message' => 'User berhasil dibuat.',
            'user' => $user->load('roles'),
        ], 201);
    }

    public function show(User $user)
    {
        return response()->json(
            $user->load('roles')
        );
    }

   public function update(Request $request, User $user)
{
    // Admin Sekolah tidak boleh mengubah akun Super Admin.
    if (
        $user->hasRole('super_admin') &&
        !$request->user()->hasRole('super_admin')
    ) {
        abort(403, 'Tidak boleh mengubah akun Super Admin.');
    }

    // User tidak boleh mengubah role akunnya sendiri.
    if (
        $request->user()->id === $user->id &&
        $request->has('role_id')
    ) {
        abort(403, 'Tidak boleh mengubah role akun sendiri.');
    }

    $validated = $request->validate([
        'name' => ['sometimes', 'required', 'string', 'max:255'],
        'email' => [
            'sometimes',
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        'role_id' => ['sometimes', 'required', 'exists:roles,id'],
    ]);

    // Ambil role baru jika role_id dikirim.
    if (isset($validated['role_id'])) {
        $role = Role::findOrFail($validated['role_id']);

        // Admin Sekolah tidak boleh memberikan role Super Admin.
        if (
            $role->name === 'super_admin' &&
            !$request->user()->hasRole('super_admin')
        ) {
            abort(403, 'Tidak boleh memberikan role Super Admin.');
        }

        $user->roles()->sync([$role->id]);
    }

    // Jika password null, pertahankan password lama.
    if (isset($validated['password']) && $validated['password'] === null) {
        unset($validated['password']);
    }

    unset($validated['role_id']);

    $user->update($validated);

    return response()->json([
        'message' => 'User berhasil diperbarui.',
        'user' => $user->load('roles'),
    ]);
}

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return response()->json([
                'message' => 'Tidak bisa menghapus akun sendiri.',
            ], 422);
        }

        if (
            $user->hasRole('super_admin') &&
            !$request->user()->hasRole('super_admin')
        ) {
            abort(403, 'Tidak boleh menghapus Super Admin.');
        }

        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.',
        ]);
    }
}
