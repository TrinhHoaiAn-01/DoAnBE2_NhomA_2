@extends('layouts.app', ['title' => 'NeoMart - Danh mục sản phẩm'])

@section('content')
    @php
        $activeLabel = $selectedCategoryModel?->name ?? ($search !== '' ? 'Kết quả tìm kiếm' : 'Tất cả sản phẩm');
    @endphp

    <div class="soft-surface rounded p-3 mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('home') }}">Trang chủ</a></li>
                <li class="breadcrumb-item">Danh mục</li>
                <li class="breadcrumb-item active" aria-current="page">{{ $activeLabel }}</li>
            </ol>
        </nav>
    </div>

    <div class="toolbar rounded p-3 mb-3">
        <form class="row g-3 align-items-center">
            <div class="col-md-6">
                <input class="form-control" name="search" value="{{ $search }}" placeholder="Tìm trong danh mục...">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="category">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-fill" type="submit">Áp dụng</button>
                <a class="btn btn-light border" href="{{ route('products.index') }}">Bỏ lọc</a>
            </div>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3" id="categoryGrid">
        @forelse ($products as $product)
            @php
                $discountPercent = $product->original_price && $product->original_price > $product->price
                    ? (int) round((1 - ((float) $product->price / (float) $product->original_price)) * 100)
                    : null;
                if ($product->stock === 0) {
                    $statusClass = 'status-bad';
                    $statusLabel = 'Hết hàng';
                    $badgeLabel = 'Hết hàng';
                } elseif ($product->stock <= 10) {
                    $statusClass = 'status-warn';
                    $statusLabel = 'Sắp hết';
                    $badgeLabel = $discountPercent ? '-'.$discountPercent.'%' : 'Sắp hết';
                } else {
                    $statusClass = 'status-ok';
                    $statusLabel = 'Còn hàng';
                    $badgeLabel = $discountPercent ? '-'.$discountPercent.'%' : 'Mới';
                }
            @endphp
            <div class="col">
                <article class="product-card rounded p-3">
                    <img class="product-thumb rounded mb-3" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <div class="d-flex justify-content-between gap-2 align-items-start">
                        <div>
                            <h3 class="h6 fw-bold mb-1">{{ $product->name }}</h3>
                            <div class="small text-secondary">
                                {{ $product->brand ?: 'NeoMart' }} - {{ $product->category?->name ?? 'Chưa phân loại' }}
                            </div>
                        </div>
                        <span class="badge text-bg-warning">{{ $badgeLabel }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <div>
                            <div class="fw-bold text-primary">{{ number_format((float) $product->price, 0, ',', '.') }}&dstrok;</div>
                            @if ($product->original_price)
                                <del class="small text-secondary">{{ number_format((float) $product->original_price, 0, ',', '.') }}&dstrok;</del>
                            @endif
                        </div>
                        <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a class="btn btn-outline-primary btn-sm flex-fill" href="{{ route('products.show', $product) }}">Chi tiết</a>
                        <form class="flex-fill" method="post" action="{{ route('cart.store', $product) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm w-100 js-add-cart" type="submit" @disabled($product->stock === 0)>
                                Thêm giỏ
                            </button>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="surface rounded p-4 text-center text-secondary">Không tìm thấy sản phẩm phù hợp.</div>
            </div>
        @endforelse
    </div>
@endsection
