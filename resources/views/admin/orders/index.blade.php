@extends('layouts.admin', ['title' => '4.13. Quản trị đơn hàng'])

@section('admin-search-placeholder', 'Tìm mã đơn, khách hàng...')

@section('content')
    @php
        $statusLabels = [
            'pending' => 'Chờ xác nhận',
            'processing' => 'Chờ đóng gói',
            'shipping' => 'Đang giao',
            'completed' => 'Hoàn tất',
            'cancelled' => 'Đã hủy',
        ];
        $statusClasses = [
            'pending' => 'status-warn',
            'processing' => 'status-warn',
            'shipping' => 'status-ok',
            'completed' => 'status-ok',
            'cancelled' => 'status-bad',
        ];
    @endphp

    <div class="toolbar rounded p-3 mb-3">
        <form class="row g-3 align-items-center">
            <div class="col-md-4">
                <select class="form-select" name="status">
                    <option value="">Tất cả trạng thái</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-light border w-100" type="submit">Lọc</button>
            </div>
            <div class="col-md-2">
                <a class="btn btn-outline-primary w-100" href="{{ route('admin.orders.index') }}">Bỏ lọc</a>
            </div>
            <div class="col-md-4 text-md-end small text-secondary">
                Chờ xác nhận {{ $pendingCount }} | Đang giao {{ $shippingCount }}
            </div>
        </form>
    </div>

    <div class="row g-4">
        <main class="col-xl-7">
            <section class="surface p-4">
                <h2 class="section-title">Đơn hàng cần xử lý</h2>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách</th>
                                <th>Trạng thái</th>
                                <th>Thanh toán</th>
                                <th>Tổng</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>
                                        <div>{{ $order->recipient_name }}</div>
                                        <div class="small text-secondary">{{ $order->phone }}</div>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $statusClasses[$order->status] ?? 'status-warn' }}">
                                            {{ $statusLabels[$order->status] ?? strtoupper($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->payment_method === 'bank' ? 'Đã thanh toán' : 'COD' }}</td>
                                    <td>{{ number_format((float) $order->total, 0, ',', '.') }}&dstrok;</td>
                                    <td>
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.index', ['order' => $order->id, 'status' => $status ?: null]) }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Chưa có đơn hàng nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="surface rounded p-4 mt-4">
                <h2 class="section-title">Đơn cần ưu tiên</h2>
                @forelse ($orders->take(3) as $order)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $order->order_number }} - {{ $order->recipient_name }}</span>
                        <span class="small text-secondary">{{ $statusLabels[$order->status] ?? strtoupper($order->status) }}</span>
                    </div>
                @empty
                    <div class="text-secondary">Không có đơn ưu tiên nào.</div>
                @endforelse
            </section>
        </main>

        <aside class="col-xl-5">
            @if ($editing)
                <section class="surface rounded p-4 mb-3">
                    <h2 class="section-title">Thông tin khách hàng</h2>
                    <p class="mb-1 fw-bold">{{ $editing->recipient_name }}</p>
                    <p class="text-secondary mb-1">{{ $editing->phone }}</p>
                    <p class="text-secondary mb-0">{{ $editing->address }}</p>
                </section>

                <section class="surface rounded p-4 mb-3">
                    <h2 class="section-title">Sản phẩm trong đơn</h2>
                    @foreach ($editing->items as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
                            <strong>{{ number_format((float) $item->line_total, 0, ',', '.') }}&dstrok;</strong>
                        </div>
                    @endforeach
                </section>

                <section class="surface rounded p-4">
                    <h2 class="section-title">Cập nhật trạng thái</h2>
                    <form method="post" action="{{ route('admin.orders.update', $editing) }}" class="mt-3">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $editing->status) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <textarea class="form-control @error('note') is-invalid @enderror" name="note" rows="4" placeholder="Ghi chú vận hành">{{ old('note', $editing->note) }}</textarea>
                            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Cập nhật đơn</button>
                            <a class="btn btn-outline-secondary" href="{{ route('admin.orders.index', ['status' => $status ?: null]) }}">Đóng</a>
                        </div>
                    </form>
                </section>
            @else
                <section class="surface rounded p-4">
                    <h2 class="section-title">Xử lý đơn hàng</h2>
                    <p class="text-secondary mb-0">
                        Chọn một đơn hàng ở bảng bên trái để xem thông tin giao hàng, chi tiết sản phẩm và cập nhật trạng thái vận hành.
                    </p>
                </section>
            @endif
        </aside>
    </div>
@endsection
