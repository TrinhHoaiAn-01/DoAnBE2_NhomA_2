@extends('layouts.app', ['title' => 'Danh sach san pham NeoMart'])

@section('content')
    <section class="hero-panel rounded-4 p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="text-uppercase small fw-semibold text-primary mb-2">Danh sach san pham</p>
                <h1 class="h2 fw-bold mb-1">Hang hoa dang mo ban tai NeoMart</h1>
                <p class="text-secondary mb-0">Day la man hinh danh sach san pham dau tien duoc dua vao Laravel Blade tu layout demo.</p>
            </div>
            <div class="soft-surface rounded-4 px-3 py-2">
                <div class="small text-secondary">Tong san pham</div>
                <div class="fs-4 fw-bold">{{ $products->count() }}</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-4">
            @foreach ($categories as $category)
                <a class="btn btn-sm {{ $selectedCategory === $category->slug ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('products.index', ['category' => $category->slug]) }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </section>

    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="surface rounded-4 p-4">
                <h2 class="h5 fw-bold mb-3">Tim kiem va loc</h2>
                <form class="vstack gap-3">
                    <div>
                        <label class="form-label" for="search">Tu khoa</label>
                        <input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Ten san pham hoac thuong hieu">
                    </div>
                    <div>
                        <label class="form-label" for="category">Danh muc</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Tat ca danh muc</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary" type="submit">Ap dung</button>
                    <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Lam moi</a>
                </form>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xxl-3 g-4">
                @forelse ($products as $product)
                    <div class="col">
                        <article class="surface rounded-4 p-3 h-100">
                            <img class="w-100 rounded-4 mb-3 border" src="{{ $product->image_url }}" alt="{{ $product->name }}" style="height: 200px; object-fit: cover">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <div>
                                    <div class="small text-secondary">{{ $product->category?->name }}{{ $product->brand ? ' - '.$product->brand : '' }}</div>
                                    <h2 class="h5 fw-bold mb-0">{{ $product->name }}</h2>
                                </div>
                                <span class="badge {{ $product->stock > 10 ? 'text-bg-success' : ($product->stock > 0 ? 'text-bg-warning' : 'text-bg-danger') }}">
                                    {{ $product->stock > 10 ? 'Con hang' : ($product->stock > 0 ? 'Sap het' : 'Het hang') }}
                                </span>
                            </div>
                            <p class="text-secondary small">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
                            <div class="d-flex align-items-center justify-content-between mt-3">
                                <div>
                                    <div class="fs-5 fw-bold text-primary">{{ number_format((float) $product->price, 0, ',', '.') }}đ</div>
                                    @if ($product->original_price)
                                        <div class="small text-secondary text-decoration-line-through">{{ number_format((float) $product->original_price, 0, ',', '.') }}đ</div>
                                    @endif
                                </div>
                                <span class="small text-secondary">SKU {{ $product->sku }}</span>
                            </div>
                            <form class="mt-3" method="post" action="{{ route('cart.store', $product) }}">
                                @csrf
                                <div class="d-grid gap-2">
                                    <a class="btn btn-outline-dark" href="{{ route('products.show', $product) }}">Xem chi tiet</a>
                                    <button class="btn btn-primary" type="submit" @disabled($product->stock === 0)>
                                        {{ $product->stock === 0 ? 'Het hang' : 'Them vao gio hang' }}
                                    </button>
                                </div>
                            </form>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="surface rounded-4 p-4 text-center text-secondary">Khong tim thay san pham phu hop.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
