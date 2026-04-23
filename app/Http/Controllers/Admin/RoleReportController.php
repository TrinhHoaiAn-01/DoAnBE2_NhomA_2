<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleReportController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Role::query()->withCount('users')->orderBy('name')->get();
        $selectedRole = $request->filled('role')
            ? $roles->firstWhere('id', $request->integer('role'))
            : $roles->first();

        return view('admin.roles-reports.index', [
            'roles' => $roles,
            'selectedRole' => $selectedRole,
            'logs' => ActivityLog::query()->with('user')->latest()->limit(10)->get(),
        ]);
    }
}
