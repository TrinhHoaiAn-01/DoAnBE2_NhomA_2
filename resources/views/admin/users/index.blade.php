@extends('layouts.admin', ['title' => '4.11. Quản trị người dùng'])

@section('admin-search-placeholder', 'Tìm tên, email, số điện thoại...')

@section('content')
    <div class="toolbar rounded p-3 mb-3">
        <form class="row g-3 align-items-center">
            <div class="col-md-5">
                <input class="form-control" name="search" value="{{ $search }}" placeholder="Tìm tên, email hoặc số điện thoại...">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="role">
                    <option value="">Tất cả vai trò</option>
                    @foreach ($roles as $roleItem)
                        <option value="{{ $roleItem->code }}" @selected($role === $roleItem->code)>{{ $roleItem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="status">
                    <option value="">Trạng thái</option>
                    <option value="active" @selected($status === 'active')>Đang hoạt động</option>
                    <option value="locked" @selected($status === 'locked')>Tạm khóa</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Áp dụng</button>
            </div>
        </form>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="small text-secondary">Đang hoạt động {{ $activeCount }} | Tạm khóa {{ $lockedCount }}</div>
            <a class="btn btn-sm btn-light border" href="{{ route('admin.users.index') }}">Bỏ lọc</a>
        </div>
    </div>

    <div class="row g-4">
        <main class="col-xl-8">
            <div class="table-responsive surface">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Người dùng</th>
                            <th>Liên hệ</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Đơn hàng</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $user->name }}</div>
                                    <div class="small text-secondary">{{ $user->created_at?->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>
                                    <div>{{ $user->email }}</div>
                                    <div class="small text-secondary">{{ $user->phone ?: 'Chưa cập nhật' }}</div>
                                </td>
                                <td>{{ $user->role?->name ?? 'Chưa gán' }}</td>
                                <td>
                                    <span class="status-pill {{ $user->status === 'active' ? 'status-ok' : 'status-bad' }}">
                                        {{ $user->status === 'active' ? 'Đang hoạt động' : 'Tạm khóa' }}
                                    </span>
                                </td>
                                <td>{{ $user->orders_count }}</td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.index', ['user' => $user->id, 'search' => $search ?: null, 'role' => $role ?: null, 'status' => $status ?: null]) }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Chưa có người dùng nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>

        <aside class="col-xl-4">
            <section class="surface rounded p-4" id="user-editor">
                <h2 class="section-title mb-3">{{ $editing ? 'Cập nhật người dùng' : 'Chọn người dùng để sửa' }}</h2>

                @if ($editing)
                    <div class="soft-surface rounded p-3 mb-4">
                        <div class="fw-semibold">{{ $editing->role?->name ?? 'Chưa gán vai trò' }}</div>
                        <div class="small text-secondary">Tổng đơn hàng {{ $editing->orders_count }}</div>
                    </div>

                    <form method="post" action="{{ route('admin.users.update', $editing) }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label class="form-label" for="name">Họ tên</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $editing->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $editing->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Số điện thoại</label>
                            <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $editing->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="status_field">Trạng thái</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status_field" name="status" required>
                                <option value="active" @selected(old('status', $editing->status) === 'active')>Đang hoạt động</option>
                                <option value="locked" @selected(old('status', $editing->status) === 'locked')>Tạm khóa</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
                            <a class="btn btn-outline-secondary" href="{{ route('admin.users.index', ['search' => $search ?: null, 'role' => $role ?: null, 'status' => $status ?: null]) }}">Đóng</a>
                        </div>
                    </form>
                @else
                    <p class="text-secondary mb-0">
                        Chọn một tài khoản trong bảng bên trái để cập nhật thông tin liên hệ và trạng thái hoạt động.
                    </p>
                @endif
            </section>
        </aside>
    </div>
@endsection
