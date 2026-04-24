@extends('layouts.admin', ['title' => '4.12. Phân quyền vai trò và nhật ký hệ thống'])

@section('admin-search-placeholder', 'Tìm kiếm nghiệp vụ...')

@section('content')
    @php
        $permissionColumns = [
            'view' => 'Xem',
            'create' => 'Thêm',
            'edit' => 'Sửa',
            'delete' => 'Xóa',
            'approve' => 'Duyệt',
        ];
        $moduleLabels = [
            'admin' => 'Quản trị',
            'storefront' => 'Giao diện khách',
            'products' => 'Sản phẩm',
            'orders' => 'Đơn hàng',
        ];
        $permissionScope = collect($selectedRole?->permission_scope ?? []);
        $extraPermissions = $permissionScope
            ->flatten()
            ->unique()
            ->diff(array_keys($permissionColumns))
            ->values();
    @endphp

    <div class="row g-4">
        <main class="col-xl-8">
            <div class="row g-4 mb-4">
                <section class="col-md-5">
                    <div class="surface rounded p-4 h-100">
                        <h2 class="section-title">Danh sách vai trò</h2>
                        @foreach ($roles as $role)
                            <a
                                class="d-flex justify-content-between border-bottom py-2 text-decoration-none"
                                href="{{ route('admin.roles-reports.index', ['role' => $role->id]) }}"
                            >
                                <span>
                                    <strong>{{ strtoupper($role->code) }}</strong><br>
                                    <span class="text-secondary">{{ $role->name }}</span>
                                </span>
                                <span>{{ $role->users_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
                <section class="col-md-7">
                    <div class="surface rounded p-4 h-100">
                        <h2 class="section-title">Tùy chỉnh quyền</h2>
                        @if ($selectedRole)
                            <div class="small text-secondary mb-3">{{ $selectedRole->description }}</div>
                            <div class="table-responsive">
                                <table class="table table-sm permission-grid">
                                    <thead>
                                        <tr>
                                            <th>Module</th>
                                            @foreach ($permissionColumns as $label)
                                                <th>{{ $label }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($permissionScope as $module => $permissions)
                                            <tr>
                                                <td>{{ $moduleLabels[$module] ?? ucfirst(str_replace('_', ' ', $module)) }}</td>
                                                @foreach ($permissionColumns as $permission => $label)
                                                    <td>
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            @checked(in_array($permission, $permissions, true))
                                                            disabled
                                                        >
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ count($permissionColumns) + 1 }}" class="text-center text-secondary py-3">
                                                    Chưa có dữ liệu quyền cho vai trò này.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($extraPermissions->isNotEmpty())
                                <div class="small text-secondary mt-3">
                                    Quyền khác: {{ $extraPermissions->implode(', ') }}
                                </div>
                            @endif
                        @else
                            <div class="text-secondary">Chưa có vai trò nào trong hệ thống.</div>
                        @endif
                    </div>
                </section>
            </div>

            <section class="surface p-4">
                <h2 class="section-title">Nhật ký hệ thống</h2>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Thời gian</th>
                                <th>Người dùng</th>
                                <th>Hành động</th>
                                <th>Đối tượng</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td>{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $log->user?->name ?? 'Hệ thống' }}</td>
                                    <td>{{ $log->action }}</td>
                                    <td>{{ $log->target_type }}{{ $log->target_id ? '#'.$log->target_id : '' }}</td>
                                    <td>{{ $log->description }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Chưa có nhật ký nào được ghi nhận.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
@endsection
