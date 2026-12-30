<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserApi extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $per_page = $request->integer('per_page', 10);
        $page = $request->integer('page', 1);

        $query = User::withoutSuperAdmin()->with('roles');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate($per_page, ['*'], 'page', $page);

        $data = $users->getCollection()
            ->map(fn (User $a) => $a->transformed());

        $output = $users->toArray();
        $output['data'] = $data;

        return $this->apiResponseOk(
            data: $output,
            message: 'Users retrieved successfully.'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'theme_preference' => ['nullable', 'string', 'in:light,dark,system'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'theme_preference' => $validated['theme_preference'] ?? 'system',
        ]);

        if (! empty($validated['roles'])) {
            $user->roles()->sync($validated['roles']);
        }

        $user->load('roles');

        return $this->apiResponseOk(
            data: $user->transformed(),
            message: 'User created successfully.',
            status: 201
        );
    }

    public function show(string|int $id): JsonResponse
    {
        $user = User::withoutSuperAdmin()
            ->with('roles')
            ->find($id);

        if (! $user) {
            return $this->apiResponseNotFound('User not found.');
        }

        return $this->apiResponseOk(
            data: $user->transformed(),
            message: 'User retrieved successfully.'
        );
    }

    public function update(Request $request, string|int $id): JsonResponse
    {
        $user = User::withoutSuperAdmin()->find($id);

        if (! $user) {
            return $this->apiResponseNotFound('User not found.');
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'theme_preference' => ['nullable', 'string', 'in:light,dark,system'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $updateData = collect($validated)
            ->only(['name', 'email', 'theme_preference'])
            ->toArray();

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        if (! empty($updateData)) {
            $user->update($updateData);
        }

        if (array_key_exists('roles', $validated)) {
            $user->roles()->sync($validated['roles'] ?? []);
        }

        $user->load('roles');

        return $this->apiResponseOk(
            data: $user->transformed(),
            message: 'User updated successfully.'
        );
    }

    public function destroy(Request $request, string|int $id): JsonResponse
    {
        $user = User::withoutSuperAdmin()->find($id);

        if (! $user) {
            return $this->apiResponseNotFound('User not found.');
        }

        if ((int) $request->user()->id === (int) $user->id) {
            return $this->apiResponseError('Cannot delete your own account.', 422);
        }

        $user->delete();

        return $this->apiResponseOk(
            data: null,
            message: 'User deleted successfully.'
        );
    }

    public function me(Request $request): JsonResponse
    {
        return $this->apiResponseOk(
            data: $request->user()->transformed(),
            message: 'User retrieved successfully.'
        );
    }
}
