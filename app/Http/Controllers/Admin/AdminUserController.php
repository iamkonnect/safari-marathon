<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminUserRequest;
use App\Http\Requests\UpdateAdminUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.users.index', [
            'users' => User::query()
                ->select(['id', 'name', 'email', 'role', 'active', 'created_at'])
                ->orderBy('name')
                ->paginate(25),
            'roles' => UserRole::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.users.form', [
            'user' => new User(['active' => true, 'role' => UserRole::Organiser]),
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()->route('admin.settings.users.index')->with('status', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('admin.settings.users.form', [
            'user' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(UpdateAdminUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $isRemovingSuperAdminAccess = $user->hasRole(UserRole::SuperAdmin)
            && ($validated['role'] !== UserRole::SuperAdmin->value || ! $validated['active']);

        if ($isRemovingSuperAdminAccess
            && User::query()
                ->where('role', UserRole::SuperAdmin->value)
                ->where('active', true)
                ->count() <= 1) {
            return back()->withErrors([
                'role' => 'At least one active super administrator must remain.',
            ]);
        }

        $user->update($validated);

        return redirect()->route('admin.settings.users.index')->with('status', 'User updated.');
    }
}
