<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:50'],
        ]);

        $users = User::query()
            ->with(['roles:id,name,slug'])
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($validated['role'] ?? null, fn ($query, $role) => $query->whereHas('roles', fn ($roleQuery) => $roleQuery->where('slug', $role)))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $roles = Role::query()->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun administrator yang sedang digunakan.');
        }

        if ($user->hasRole('administrator')) {
            return back()->with('error', 'Akun administrator tidak dapat dihapus dari halaman ini.');
        }

        $user->forceDelete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function updateRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'role' => ['required', 'string', 'exists:roles,slug'],
        ]);

        $user = User::query()->where('email', $validated['email'])->firstOrFail();

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun yang sedang digunakan.');
        }

        if ($user->hasRole('administrator') && $validated['role'] !== 'administrator') {
            return back()->with('error', 'Role administrator lain tidak dapat diubah dari halaman ini.');
        }

        $role = Role::query()->where('slug', $validated['role'])->firstOrFail();

        $allowedRoles = ['participant', 'organizer', 'administrator'];

        if (! in_array($validated['role'], $allowedRoles, true)) {
            return back()->with('error', 'Role yang dipilih tidak dapat ditetapkan.');
        }

        $user->roles()->sync([$role->id]);

        $roleLabel = $role->name;

        return back()->with('success', 'Role '.$roleLabel.' berhasil diterapkan kepada '.$user->email.'.');
    }
}
