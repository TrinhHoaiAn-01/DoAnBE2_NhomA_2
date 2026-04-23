@extends('layouts.app', ['title' => 'NeoMart - Trang chủ khách hàng'])

@section('content')
    <section class="hero-panel rounded p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="text-uppercase small fw-bold text-primary mb-2">Flash sale theo giờ</p>
                <h1 class="display-6 fw-bold">Mua khuyến mãi cho giỏ hàng hằng ngày</h1>
                <p class="text-secondary mb-4">
                    Voucher, combo bán chạy và gợi ý sản phẩm được sắp xếp để người dùng chọn mua nhanh hơn
                    trong những khung giờ ưu đãi của NeoMart.
                </p>
                <a class="btn btn-primary" href="{{ route('products.index') }}">Xem ưu đãi</a>
            </div>
            <div class="col-lg-5">
                <img
                    class="img-fluid rounded"
                    src="{{ $featuredProducts->first()?->image_url ?? 'https://placehold.co/600x320?text=NeoMart%20Flash%20Sale' }}"
                    alt="NeoMart flash sale"
                >
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <div class="row g-3 mb-4">
            @foreach ($categories->take(5) as $category)
                <div class="col-6 col-md">
                    <a
                        class="soft-surface rounded d-flex align-items-center justify-content-center gap-2 p-3 text-decoration-none"
                        href="{{ route('products.index', ['category' => $category->slug]) }}"
                    >
                        <i class="fa-solid {{ $category->icon ?: 'fa-box' }}"></i>
                        <span class="fw-semibold">{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Sản phẩm nổi bật</h2>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('products.index') }}">Xem tất cả</a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
        @forelse ($featuredProducts as $product)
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
                <div class="surface rounded p-4 text-center text-secondary">Chưa có sản phẩm được mở bán.</div>
            </div>
        @endforelse
    </div>
@endsection
