@extends('layouts.app', ['title' => $product->name.' - NeoMart'])

@section('content')
    <div class="mb-4">
        <a class="text-decoration-none small fw-semibold" href="{{ route('products.index') }}">
            <i class="fa-solid fa-arrow-left me-2"></i>Quay lai danh sach san pham
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="surface rounded-4 p-3">
                <img class="w-100 rounded-4 border" src="{{ $product->image_url }}" alt="{{ $product->name }}" style="height: 420px; object-fit: cover">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="surface rounded-4 p-4 h-100">
                <div class="small text-secondary mb-2">{{ $product->category?->name }}{{ $product->brand ? ' - '.$product->brand : '' }}</div>
                <h1 class="display-6 fw-bold mb-3">{{ $product->name }}</h1>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="fs-3 fw-bold text-primary">{{ number_format((float) $product->price, 0, ',', '.') }}đ</div>
                    @if ($product->original_price)
                        <div class="text-secondary text-decoration-line-through">{{ number_format((float) $product->original_price, 0, ',', '.') }}đ</div>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge text-bg-light border">SKU {{ $product->sku }}</span>
                    <span class="badge {{ $product->stock > 10 ? 'text-bg-success' : ($product->stock > 0 ? 'text-bg-warning' : 'text-bg-danger') }}">
                        {{ $product->stock > 10 ? 'Con hang' : ($product->stock > 0 ? 'Sap het hang' : 'Het hang') }}
                    </span>
                </div>
                <p class="text-secondary">{{ $product->description }}</p>

                <div class="row row-cols-2 g-3 mb-4">
                    <div class="col">
                        <div class="soft-surface rounded-4 p-3">
                            <div class="small text-secondary">Danh muc</div>
                            <div class="fw-semibold">{{ $product->category?->name }}</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="soft-surface rounded-4 p-3">
                            <div class="small text-secondary">Thuong hieu</div>
                            <div class="fw-semibold">{{ $product->brand ?: 'Dang cap nhat' }}</div>
                        </div>
                    </div>
                </div>

                <form class="mt-4" method="post" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <div class="d-grid gap-2 d-sm-flex">
                        <button class="btn btn-primary btn-lg" type="submit" @disabled($product->stock === 0)>Them vao gio hang</button>
                        <a class="btn btn-outline-dark btn-lg" href="{{ route('cart.index') }}">Xem gio hang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <section class="surface rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-uppercase small text-secondary fw-semibold mb-2">Lien quan</p>
                <h2 class="h3 fw-bold mb-0">San pham cung danh muc</h2>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @forelse ($relatedProducts as $related)
                <div class="col">
                    <article class="soft-surface rounded-4 p-3 h-100">
                        <img class="w-100 rounded-4 border mb-3" src="{{ $related->image_url }}" alt="{{ $related->name }}" style="height: 180px; object-fit: cover">
                        <div class="small text-secondary">{{ $related->brand }}</div>
                        <h3 class="h5 fw-bold">{{ $related->name }}</h3>
                        <div class="fw-bold text-primary mb-3">{{ number_format((float) $related->price, 0, ',', '.') }}đ</div>
                        <a class="btn btn-outline-dark w-100" href="{{ route('products.show', $related) }}">Xem chi tiet</a>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="soft-surface rounded-4 p-4 text-secondary">Chua co san pham lien quan trong danh muc nay.</div>
                </div>
            @endforelse
        </div>
    </section>
@endsection
