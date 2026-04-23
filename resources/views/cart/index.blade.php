@extends('layouts.app', ['title' => 'NeoMart - Giỏ hàng'])

@section('content')
    <h1 class="h3 fw-bold mb-3">Giỏ hàng của bạn</h1>

    <div class="row g-4">
        <div class="col-lg-8">
            @if ($items->isNotEmpty())
                <div class="table-responsive surface">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php
                                    if ($item['stock'] === 0) {
                                        $statusClass = 'status-bad';
                                        $statusLabel = 'Hết hàng';
                                    } elseif ($item['stock'] <= 10) {
                                        $statusClass = 'status-warn';
                                        $statusLabel = 'Sắp hết';
                                    } else {
                                        $statusClass = 'status-ok';
                                        $statusLabel = 'Còn hàng';
                                    }
                                @endphp
                                <tr data-price="{{ $item['price'] }}">
                                    <td>
                                        <div class="d-flex gap-3 align-items-center">
                                            <img class="thumb-sm rounded" src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}">
                                            <div>
                                                <div class="fw-bold">{{ $item['name'] }}</div>
                                                <div class="small text-secondary">Tồn kho {{ $item['stock'] }}</div>
                                                <form method="post" action="{{ route('cart.destroy', $item['product_id']) }}" class="mt-1">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-link p-0 text-danger text-decoration-none small" type="submit">Xóa sản phẩm</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format((float) $item['price'], 0, ',', '.') }}&dstrok;</td>
                                    <td>
                                        <form method="post" action="{{ route('cart.update', $item['product_id']) }}" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('put')
                                            <div class="input-group input-group-sm" style="max-width: 132px">
                                                <button class="btn btn-outline-secondary qty-minus" type="button">-</button>
                                                <input
                                                    class="form-control text-center qty-input"
                                                    name="quantity"
                                                    type="number"
                                                    value="{{ $item['quantity'] }}"
                                                    min="1"
                                                    max="{{ max($item['stock'], 1) }}"
                                                >
                                                <button class="btn btn-outline-secondary qty-plus" type="button">+</button>
                                            </div>
                                            <button class="btn btn-sm btn-outline-primary" type="submit">Lưu</button>
                                        </form>
                                    </td>
                                    <td class="line-total">{{ number_format((float) $item['price'] * $item['quantity'], 0, ',', '.') }}&dstrok;</td>
                                    <td>
                                        <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="alert-surface rounded p-4 mt-4">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    <strong>Kiểm tra tồn kho trước khi chốt đơn</strong>
                </div>
            @else
                <div class="surface rounded p-4 text-center text-secondary">
                    Giỏ hàng đang trống. Hãy quay lại danh mục để bắt đầu mua sắm.
                </div>
            @endif
        </div>

        <aside class="col-lg-4">
            <div class="surface rounded p-4">
                <h2 class="section-title">Tổng thanh toán</h2>
                <div id="cartSummary" class="mt-3">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>Tiền hàng</span>
                        <strong>{{ number_format((float) $subtotal, 0, ',', '.') }}&dstrok;</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>Phí giao hàng</span>
                        <strong>{{ number_format((float) $shippingFee, 0, ',', '.') }}&dstrok;</strong>
                    </div>
                    <div class="d-flex justify-content-between py-3 fs-5">
                        <span>Tổng thanh toán</span>
                        <strong class="text-primary">{{ number_format((float) ($subtotal + $shippingFee), 0, ',', '.') }}&dstrok;</strong>
                    </div>
                </div>
                @if ($items->isNotEmpty())
                    <a class="btn btn-primary w-100 mt-3" href="{{ route('checkout.show') }}">Tiến hành thanh toán</a>
                @else
                    <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('products.index') }}">Tiếp tục mua sắm</a>
                @endif
            </div>
        </aside>
    </div>
@endsection
