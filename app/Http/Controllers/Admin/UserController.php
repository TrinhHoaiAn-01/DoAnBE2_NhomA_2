<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $role = $request->string('role')->toString();
        $status = $request->string('status')->toString();

        return view('admin.users.index', [
            'users' => User::query()
                ->with('role')
                ->withCount('orders')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($nested) use ($search): void {
                        $nested
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
                })
                ->when($role !== '', function ($query) use ($role): void {
                    $query->whereHas('role', function ($roleQuery) use ($role): void {
                        $roleQuery->where('code', $role);
                    });
                })
                ->when($status !== '', function ($query) use ($status): void {
                    $query->where('status', $status);
                })
                ->latest()
                ->get(),
            'search' => $search,
            'role' => $role,
            'status' => $status,
            'roles' => Role::query()->orderBy('name')->get(),
            'editing' => $request->filled('user')
                ? User::query()->with('role')->withCount('orders')->find($request->integer('user'))
                : null,
            'activeCount' => User::query()->where('status', 'active')->count(),
            'lockedCount' => User::query()->where('status', 'locked')->count(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:active,locked'],
        ]);

        $user->update($data);

        ActivityLogger::log($request->user(), 'update_user', 'user', $user->id, 'Cập nhật thông tin tài khoản '.$user->email);

        return to_route('admin.users.index')->with('status', 'Đã cập nhật thông tin người dùng.');
    }
}
