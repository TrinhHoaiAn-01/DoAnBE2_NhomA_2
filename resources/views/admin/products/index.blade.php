@extends('layouts.admin', ['title' => '4.10. Quản trị sản phẩm'])

@section('admin-search-placeholder', 'Tìm sản phẩm, SKU, thương hiệu...')

@section('content')
    <div class="toolbar rounded p-3 mb-3">
        <form class="row g-3 align-items-center">
            <div class="col-md-4">
                <input class="form-control" name="search" value="{{ $search }}" placeholder="Tìm sản phẩm ...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-light border w-100" type="submit">Tìm</button>
            </div>
            <div class="col-md-3">
                <a class="btn btn-outline-primary w-100" href="{{ route('admin.products.index') }}">Bỏ lọc</a>
            </div>
            <div class="col-md-3">
                <a class="btn btn-primary w-100" href="#product-form">
                    <i class="fa-solid fa-plus me-2"></i>{{ $editing ? 'Đang sửa' : 'Thêm sản phẩm' }}
                </a>
            </div>
        </form>
        <div class="small text-secondary mt-3">
            Tổng sản phẩm {{ $productCount }} | Tồn kho thấp {{ $lowStockCount }}
        </div>
    </div>

    <div class="row g-4">
        <main class="col-xl-8">
            <div class="table-responsive surface">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            @php
                                if ($product->stock === 0) {
                                    $stockClass = 'status-bad';
                                    $stockLabel = 'Hết hàng';
                                } elseif ($product->stock <= 10) {
                                    $stockClass = 'status-warn';
                                    $stockLabel = 'Sắp hết';
                                } else {
                                    $stockClass = 'status-ok';
                                    $stockLabel = 'Còn hàng';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img
                                            class="rounded border"
                                            src="{{ $product->image_url }}"
                                            alt="{{ $product->name }}"
                                            width="56"
                                            height="56"
                                            style="object-fit: cover"
                                        >
                                        <div>
                                            <div class="fw-bold">{{ $product->name }}</div>
                                            <div class="small text-secondary">{{ $product->sku }}{{ $product->brand ? ' - '.$product->brand : '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category?->name }}</td>
                                <td>{{ number_format((float) $product->price, 0, ',', '.') }}&dstrok;</td>
                                <td><span class="status-pill {{ $stockClass }}">{{ $product->stock }}</span></td>
                                <td>
                                    <span class="status-pill {{ $product->is_active ? 'status-ok' : 'status-warn' }}">
                                        {{ $product->is_active ? 'Đang bán' : 'Tạm ẩn' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.index', ['product' => $product->id]) }}" title="Sửa">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="post" action="{{ route('admin.products.destroy', $product) }}">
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
                                <td colspan="6" class="text-center text-secondary py-4">Chưa có sản phẩm nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>

        <aside class="col-xl-4">
            <section class="surface rounded p-4" id="product-form">
                <h2 class="section-title mb-3">{{ $editing ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm' }}</h2>

                <form method="post" action="{{ $editing ? route('admin.products.update', $editing) : route('admin.products.store') }}">
                    @csrf
                    @if ($editing)
                        @method('put')
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="category_id">Danh mục</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Chọn danh mục</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $editing?->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="name">Tên sản phẩm</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $editing?->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sku">SKU</label>
                            <input class="form-control @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $editing?->sku) }}" required>
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label" for="brand">Thương hiệu</label>
                            <input class="form-control @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $editing?->brand) }}">
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="image_url">URL ảnh</label>
                            <input class="form-control @error('image_url') is-invalid @enderror" id="image_url" name="image_url" value="{{ old('image_url', $editing?->image_url) }}">
                            @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="form-label" for="price">Giá bán</label>
                            <input class="form-control @error('price') is-invalid @enderror" id="price" name="price" type="number" min="0" step="1000" value="{{ old('price', $editing?->price) }}" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="original_price">Giá gốc</label>
                            <input class="form-control @error('original_price') is-invalid @enderror" id="original_price" name="original_price" type="number" min="0" step="1000" value="{{ old('original_price', $editing?->original_price) }}">
                            @error('original_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="stock">Tồn kho</label>
                            <input class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $editing?->stock ?? 0) }}" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label" for="description">Mô tả</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $editing?->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check form-switch my-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true))>
                        <label class="form-check-label" for="is_active">Cho phép bán trên storefront</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">{{ $editing ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button>
                        @if ($editing)
                            <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Đóng</a>
                        @endif
                    </div>
                </form>
            </section>
        </aside>
    </div>
@endsection
