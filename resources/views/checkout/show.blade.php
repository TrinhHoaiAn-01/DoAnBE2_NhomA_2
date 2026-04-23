@extends('layouts.app', ['title' => 'Thanh toan NeoMart'])

@section('content')
    <section class="hero-panel rounded-4 p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <p class="text-uppercase small fw-semibold text-primary mb-2">Dat hang</p>
                <h1 class="h2 fw-bold mb-1">Xac nhan thong tin giao hang</h1>
                <p class="text-secondary mb-0">Thu thap thong tin nguoi nhan, phuong thuc thanh toan va tao don hang tu gio hang hien tai.</p>
            </div>
            <a class="btn btn-outline-dark" href="{{ route('cart.index') }}">Quay lai gio hang</a>
        </div>
    </section>

    @if ($lastOrder && $items->isEmpty())
        <div class="surface rounded-4 p-4 mb-4">
            <p class="text-uppercase small text-secondary fw-semibold mb-2">Don hang vua tao</p>
            <h2 class="h3 fw-bold mb-3">Ma don {{ $lastOrder->order_number }}</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="soft-surface rounded-4 p-3">
                        <div class="small text-secondary">Nguoi nhan</div>
                        <div class="fw-semibold">{{ $lastOrder->recipient_name }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="soft-surface rounded-4 p-3">
                        <div class="small text-secondary">Trang thai</div>
                        <div class="fw-semibold text-capitalize">{{ $lastOrder->status }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="soft-surface rounded-4 p-3">
                        <div class="small text-secondary">Tong tien</div>
                        <div class="fw-semibold">{{ number_format((float) $lastOrder->total, 0, ',', '.') }}đ</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($items->isNotEmpty())
        <div class="row g-4">
            <div class="col-xl-7">
                <div class="surface rounded-4 p-4">
                    <form method="post" action="{{ route('checkout.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="recipient_name">Nguoi nhan</label>
                                <input class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required>
                                @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">So dien thoai</label>
                                <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Dia chi giao hang</label>
                                <input class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}" required>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="payment_method">Phuong thuc thanh toan</label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                    <option value="cod" @selected(old('payment_method') === 'cod')>COD</option>
                                    <option value="bank" @selected(old('payment_method') === 'bank')>Chuyen khoan</option>
                                </select>
                                @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="note">Ghi chu</label>
                                <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="4">{{ old('note') }}</textarea>
                                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <button class="btn btn-primary btn-lg mt-4" type="submit">Tao don hang</button>
                    </form>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="surface rounded-4 p-4">
                    <h2 class="h4 fw-bold mb-3">Tom tat gio hang</h2>
                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between border-bottom py-2 gap-3">
                            <div>
                                <div class="fw-semibold">{{ $item['name'] }}</div>
                                <div class="small text-secondary">SL {{ $item['quantity'] }}</div>
                            </div>
                            <strong>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</strong>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between py-2 border-bottom mt-2">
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
                </div>
            </div>
        </div>
    @endif
@endsection
