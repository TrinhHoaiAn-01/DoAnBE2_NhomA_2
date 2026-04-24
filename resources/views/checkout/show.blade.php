@extends('layouts.app', ['title' => 'NeoMart - Thanh toán'])

@section('content')
    @if ($lastOrder && $items->isEmpty())
        <div class="surface rounded p-4">
            <h1 class="h3 fw-bold mb-3">Đơn hàng đã được tạo</h1>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="soft-surface rounded p-3">
                        <div class="small text-secondary">Mã đơn</div>
                        <div class="fw-semibold">{{ $lastOrder->order_number }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="soft-surface rounded p-3">
                        <div class="small text-secondary">Người nhận</div>
                        <div class="fw-semibold">{{ $lastOrder->recipient_name }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="soft-surface rounded p-3">
                        <div class="small text-secondary">Tổng tiền</div>
                        <div class="fw-semibold">{{ number_format((float) $lastOrder->total, 0, ',', '.') }}&dstrok;</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lastOrder->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format((float) $item->line_total, 0, ',', '.') }}&dstrok;</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($items->isNotEmpty())
        <h1 class="h3 fw-bold mb-3">Thanh toán và xác nhận đơn</h1>
        <div class="row g-4">
            <main class="col-lg-7">
                <form id="checkoutForm" method="post" action="{{ route('checkout.store') }}">
                    @csrf
                    <div class="accordion vstack gap-3" id="checkoutAccordion">
                        <section class="soft-surface rounded p-4">
                            <h2 class="section-title mb-3">Thông tin người nhận</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input
                                        class="form-control @error('recipient_name') is-invalid @enderror"
                                        name="recipient_name"
                                        value="{{ old('recipient_name', auth()->user()->name) }}"
                                        placeholder="Người nhận"
                                        required
                                    >
                                    @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <input
                                        class="form-control @error('phone') is-invalid @enderror"
                                        name="phone"
                                        value="{{ old('phone', auth()->user()->phone) }}"
                                        placeholder="Số điện thoại"
                                        required
                                    >
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <input class="form-control" value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>
                        </section>
                        <section class="soft-surface rounded p-4">
                            <h2 class="section-title mb-3">Địa chỉ giao hàng</h2>
                            <textarea
                                class="form-control @error('address') is-invalid @enderror"
                                name="address"
                                rows="3"
                                required
                            >{{ old('address') }}</textarea>
                            @error('address')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </section>
                        <section class="soft-surface rounded p-4">
                            <h2 class="section-title mb-3">Thanh toán và ghi chú</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <select class="form-select @error('payment_method') is-invalid @enderror" name="payment_method" required>
                                        <option value="cod" @selected(old('payment_method', 'cod') === 'cod')>COD</option>
                                        <option value="bank" @selected(old('payment_method') === 'bank')>Chuyển khoản</option>
                                    </select>
                                    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control @error('note') is-invalid @enderror" name="note" rows="3" placeholder="Ghi chú cho đơn hàng">{{ old('note') }}</textarea>
                                    @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </section>
                    </div>
                </form>
            </main>
            <aside class="col-lg-5">
                <div class="surface rounded p-4 h-100">
                    <h2 class="section-title">Tóm tắt đơn hàng</h2>
                    <div class="vstack gap-3 my-4">
                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between">
                                <span>{{ $item['name'] }} x{{ $item['quantity'] }}</span>
                                <strong>{{ number_format((float) ($item['price'] * $item['quantity']), 0, ',', '.') }}&dstrok;</strong>
                            </div>
                        @endforeach
                    </div>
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
                    <button class="btn btn-primary w-100 mt-4" type="submit" form="checkoutForm">Đặt hàng</button>
                </div>
            </aside>
        </div>
    @endif
@endsection
