@extends('layouts.app', ['title' => 'Gio hang NeoMart'])

@section('content')
    <section class="hero-panel rounded-4 p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="text-uppercase small fw-semibold text-primary mb-2">Gio hang</p>
                <h1 class="h2 fw-bold mb-1">San pham dang chuan bi dat mua</h1>
                <p class="text-secondary mb-0">Nguoi dung co the thay doi so luong truoc khi chuyen sang buoc dat hang.</p>
            </div>
            <a class="btn btn-outline-dark" href="{{ route('products.index') }}">Tiep tuc mua sam</a>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="surface rounded-4 p-4">
                @forelse ($items as $item)
                    <div class="row g-3 align-items-center border-bottom py-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <img class="rounded border" src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" width="88" height="88" style="object-fit: cover">
                                <div>
                                    <h2 class="h5 fw-bold mb-1">{{ $item['name'] }}</h2>
                                    <div class="small text-secondary">Toi da {{ $item['stock'] }} san pham</div>
                                    <span class="badge {{ $item['stock'] > 10 ? 'text-bg-success' : 'text-bg-warning' }}">
                                        {{ $item['stock'] > 10 ? 'Con hang' : 'Sap het hang' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="fw-bold text-primary">{{ number_format($item['price'], 0, ',', '.') }}đ</div>
                            <div class="small text-secondary">Tam tinh {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</div>
                        </div>
                        <div class="col-md-3">
                            <form method="post" action="{{ route('cart.update', $item['product_id']) }}" class="d-flex gap-2">
                                @csrf
                                @method('put')
                                <input class="form-control" name="quantity" type="number" min="1" max="{{ $item['stock'] }}" value="{{ $item['quantity'] }}">
                                <button class="btn btn-outline-primary" type="submit">Luu</button>
                            </form>
                            <form method="post" action="{{ route('cart.destroy', $item['product_id']) }}" class="mt-2">
                                @csrf
                                @method('delete')
                                <button class="btn btn-link text-danger p-0 text-decoration-none" type="submit">Xoa san pham</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-secondary">
                        Gio hang dang trong. Hay quay lai trang san pham de bat dau mua sam.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-xl-4">
            <div class="surface rounded-4 p-4">
                <h2 class="h4 fw-bold mb-3">Tom tat don tam</h2>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>Tien hang</span>
                    <strong>{{ number_format($subtotal, 0, ',', '.') }}đ</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>Phi giao hang</span>
                    <strong>{{ number_format($shippingFee, 0, ',', '.') }}đ</strong>
                </div>
                <div class="d-flex justify-content-between py-3 fs-5">
                    <span>Tong thanh toan</span>
                    <strong class="text-primary">{{ number_format($subtotal + $shippingFee, 0, ',', '.') }}đ</strong>
                </div>
                @if ($items->isNotEmpty())
                    <a class="btn btn-primary w-100" href="{{ route('checkout.show') }}">Tien hanh dat hang</a>
                @endif
            </div>
        </div>
    </div>
@endsection
