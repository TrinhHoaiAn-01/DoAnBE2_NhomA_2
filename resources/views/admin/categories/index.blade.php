@extends('layouts.admin', ['title' => '4.9. Quản trị danh mục'])

@section('admin-search-placeholder', 'Tìm danh mục, slug...')

@section('content')
    <div class="toolbar rounded p-3 mb-3">
        <form class="row g-3 align-items-center">
            <div class="col-md-5">
                <input class="form-control" name="search" value="{{ $search }}" placeholder="Tìm danh mục theo tên hoặc slug...">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" @selected($status === 'active')>Đang hiển thị</option>
                    <option value="inactive" @selected($status === 'inactive')>Tạm ẩn</option>
                </select>
            </div>
            <div class="col-md-2">
                <a class="btn btn-light border w-100" href="{{ route('admin.categories.index') }}">Bỏ lọc</a>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="fa-solid fa-filter me-2"></i>Lọc
                </button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <main class="col-xl-8">
            <div class="table-responsive surface">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Danh mục</th>
                            <th>Danh mục cha</th>
                            <th>Sản phẩm</th>
                            <th>Thứ tự</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="status-pill status-ok"><i class="fa-solid {{ $category->icon ?: 'fa-box' }}"></i></span>
                                        <div>
                                            <div class="fw-bold">{{ $category->name }}</div>
                                            <div class="small text-secondary">{{ strtoupper($category->slug) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>-</td>
                                <td>{{ $category->products_count }}</td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    <span class="status-pill {{ $category->is_active ? 'status-ok' : 'status-warn' }}">
                                        {{ $category->is_active ? 'Đang hiển thị' : 'Tạm ẩn' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.categories.index', ['category' => $category->id]) }}" title="Sửa">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="post" action="{{ route('admin.categories.destroy', $category) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Xóa">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Chưa có danh mục nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>

        <aside class="col-xl-4">
            <section class="surface rounded p-4" id="category-form">
                <h2 class="section-title mb-3">{{ $editing ? 'Cập nhật danh mục' : 'Thêm danh mục' }}</h2>

                <form method="post" action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}">
                    @csrf
                    @if ($editing)
                        @method('put')
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="name">Tên danh mục</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $editing?->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="icon">Icon FontAwesome</label>
                        <input class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $editing?->icon ?? 'fa-box') }}">
                        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="sort_order">Thứ tự hiển thị</label>
                        <input class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $editing?->sort_order ?? 0) }}">
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Mô tả ngắn</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $editing?->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Cho phép hiển thị trên storefront</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">{{ $editing ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
                        @if ($editing)
                            <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Đóng</a>
                        @endif
                    </div>
                </form>
            </section>
        </aside>
    </div>
@endsection
