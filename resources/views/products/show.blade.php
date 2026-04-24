@extends('layouts.app', ['title' => $product->name.' - NeoMart'])

@section('content')
    @php
        if ($product->stock === 0) {
            $statusClass = 'status-bad';
            $statusLabel = 'Hết hàng';
        } elseif ($product->stock <= 10) {
            $statusClass = 'status-warn';
            $statusLabel = 'Sắp hết';
        } else {
            $statusClass = 'status-ok';
            $statusLabel = 'Còn hàng';
        }
    @endphp

    <div class="soft-surface rounded p-3 mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('home') }}">Trang chủ</a></li>
                <li class="breadcrumb-item">{{ $product->category?->name ?? 'Danh mục' }}</li>
                <li class="breadcrumb-item active" aria-current="page">Chi tiết sản phẩm</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="surface rounded p-3">
                <img class="img-fluid rounded mb-3 w-100" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                <div class="row g-2">
                    @for ($index = 0; $index < 4; $index++)
                        <div class="col-3">
                            <img class="img-fluid rounded border" src="{{ $product->image_url }}" alt="{{ $product->name }} {{ $index + 1 }}">
                        </div>
                    @endfor
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="surface rounded p-4 h-100">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <h1 class="h3 fw-bold">{{ $product->name }}</h1>
                        <p class="text-secondary">
                            Thương hiệu {{ $product->brand ?: 'NeoMart' }} - SKU {{ $product->sku }} -
                            {{ $product->category?->name ?? 'Sản phẩm' }}
                        </p>
                    </div>
                    <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
                <div class="display-6 fw-bold text-primary mb-3">{{ number_format((float) $product->price, 0, ',', '.') }}&dstrok;</div>
                @if ($product->original_price)
                    <div class="text-secondary mb-3">
                        <del>{{ number_format((float) $product->original_price, 0, ',', '.') }}&dstrok;</del>
                    </div>
                @endif

                <form method="post" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <div class="d-flex flex-wrap gap-2 mb-4" style="max-width: 460px">
                        <button class="btn btn-outline-secondary qty-minus" type="button">-</button>
                        <input
                            class="form-control text-center"
                            name="quantity"
                            type="number"
                            min="1"
                            max="{{ max($product->stock, 1) }}"
                            value="1"
                            style="max-width: 90px"
                        >
                        <button class="btn btn-outline-secondary qty-plus" type="button">+</button>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <button class="btn btn-outline-primary px-4 js-add-cart" type="submit" @disabled($product->stock === 0)>
                            <i class="fa-solid fa-cart-plus me-2"></i>Thêm vào giỏ
                        </button>
                        <a class="btn btn-primary px-5" href="{{ route('cart.index') }}">Mua ngay</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <section class="surface rounded p-4">
                <h2 class="section-title">Mô tả và thông số</h2>
                <p class="mb-0 text-secondary">
                    {{ $product->description ?: 'Thông tin sản phẩm đang được cập nhật trong hệ thống NeoMart.' }}
                </p>
            </section>
        </div>
    </div>
@endsection
