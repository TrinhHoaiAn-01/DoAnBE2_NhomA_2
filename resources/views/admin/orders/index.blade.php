@extends('layouts.admin', ['title' => 'NeoMart Admin - Don hang'])

@section('content')
    <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start mb-4">
        <div>
            <p class="text-uppercase text-secondary small fw-semibold mb-2">Quan tri don hang</p>
            <h1 class="h2 fw-bold mb-1">Don hang can xu ly</h1>
            <p class="text-secondary mb-0">Theo doi don cho xac nhan, dang chuan bi va da giao tren mot man hinh.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="soft-surface rounded-4 p-3">
                <div class="small text-secondary">Cho xac nhan</div>
                <div class="fs-4 fw-bold">{{ $pendingCount }}</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="soft-surface rounded-4 p-3">
                <div class="small text-secondary">Dang giao</div>
                <div class="fs-4 fw-bold">{{ $shippingCount }}</div>
            </div>
        </div>
    </div>

    <div class="surface rounded-4 p-3 p-lg-4 mb-4">
        <form class="row g-3 align-items-end">
            <div class="col-lg-9">
                <label class="form-label" for="status">Loc theo trang thai</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tat ca</option>
                    @foreach (['pending' => 'Cho xac nhan', 'processing' => 'Dang chuan bi', 'shipping' => 'Dang giao', 'completed' => 'Hoan tat', 'cancelled' => 'Da huy'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Ap dung</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">Bo loc</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="surface rounded-4 p-4 h-100">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ma don</th>
                                <th>Khach hang</th>
                                <th>Thanh toan</th>
                                <th>Trang thai</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $order->order_number }}</div>
                                        <div class="small text-secondary">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $order->recipient_name }}</div>
                                        <div class="small text-secondary">{{ $order->phone }}</div>
                                    </td>
                                    <td>
                                        <div class="text-capitalize">{{ $order->payment_method }}</div>
                                        <div class="small text-secondary">{{ number_format((float) $order->total, 0, ',', '.') }}đ</div>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-light border">{{ $order->status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.index', ['order' => $order->id]) }}">Xem</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Chua co don hang nao.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="surface rounded-4 p-4">
                <h2 class="h4 fw-bold mb-3">{{ $editing ? 'Cap nhat don hang' : 'Chon don hang de xem' }}</h2>

                @if ($editing)
                    <div class="soft-surface rounded-4 p-3 mb-4">
                        <div class="fw-semibold">{{ $editing->order_number }}</div>
                        <div class="small text-secondary">{{ $editing->recipient_name }} - {{ $editing->address }}</div>
                    </div>

                    <div class="mb-4">
                        @foreach ($editing->items as $item)
                            <div class="d-flex justify-content-between border-bottom py-2 gap-3">
                                <div>
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    <div class="small text-secondary">SL {{ $item->quantity }}</div>
                                </div>
                                <strong>{{ number_format((float) $item->line_total, 0, ',', '.') }}đ</strong>
                            </div>
                        @endforeach
                    </div>

                    <form method="post" action="{{ route('admin.orders.update', $editing) }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label class="form-label" for="status_update">Trang thai</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status_update" name="status" required>
                                @foreach (['pending' => 'Cho xac nhan', 'processing' => 'Dang chuan bi', 'shipping' => 'Dang giao', 'completed' => 'Hoan tat', 'cancelled' => 'Da huy'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $editing->status) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="note">Ghi chu van hanh</label>
                            <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="4">{{ old('note', $editing->note) }}</textarea>
                            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Cap nhat don</button>
                            <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}">Dong</a>
                        </div>
                    </form>
                @else
                    <div class="soft-surface rounded-4 p-3 text-secondary">
                        Chon mot don hang o bang ben trai de xem chi tiet san pham, thong tin giao hang va cap nhat trang thai.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
