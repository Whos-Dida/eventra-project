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
}
