<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use Illuminate\View\View;

class RoleReportController extends Controller
{
    public function index(): View
    {
        return view('admin.roles-reports.index', [
            'roles' => Role::query()->withCount('users')->orderBy('name')->get(),
            'logs' => ActivityLog::query()->with('user')->latest()->limit(10)->get(),
        ]);
    }
}
