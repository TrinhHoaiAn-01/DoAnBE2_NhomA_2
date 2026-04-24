@extends('layouts.app', ['title' => 'NeoMart - Tài khoản cá nhân'])

@section('content')
    <div class="row g-4">
        <aside class="col-lg-2">
            <div class="surface rounded p-3">
                <div class="nav flex-column nav-pills gap-2">
                    <button class="nav-link text-start active" type="button">Hồ sơ</button>
                    <button class="nav-link text-start" type="button" disabled>{{ $user->role?->name ?? 'Khách hàng' }}</button>
                </div>
            </div>
        </aside>
        <main class="col-lg-10">
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <section class="surface rounded p-4 h-100">
                        <h2 class="section-title">Trạng thái tài khoản</h2>
                        <div class="d-flex align-items-center gap-3 my-3">
                            <img
                                class="rounded-circle"
                                src="{{ $user->avatar_url ?: 'https://placehold.co/120x120?text=User' }}"
                                alt="{{ $user->name }}"
                                width="88"
                                height="88"
                                style="object-fit: cover"
                            >
                            <div>
                                <div class="fw-bold">{{ $user->name }}</div>
                                <div class="text-secondary">{{ $user->email }}</div>
                                <span class="status-pill {{ $user->status === 'active' ? 'status-ok' : 'status-bad' }}">
                                    {{ $user->status === 'active' ? 'Đang hoạt động' : 'Tạm khóa' }}
                                </span>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            @if ($user->hasRole('admin'))
                                <a class="btn btn-primary" href="{{ route('admin.orders.index') }}">Mở khu quản trị</a>
                            @endif
                            <form method="post" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-primary w-100" type="submit">Đăng xuất</button>
                            </form>
                        </div>
                    </section>
                </div>
                <div class="col-lg-6">
                    <section class="surface rounded p-4 h-100">
                        <h2 class="section-title">Đơn hàng gần đây</h2>
                        <div class="vstack gap-3 mt-3">
                            @forelse ($user->orders as $order)
                                <div class="d-flex justify-content-between border-bottom pb-3">
                                    <div>
                                        <div class="fw-semibold">{{ $order->order_number }}</div>
                                        <div class="small text-secondary">{{ $order->created_at?->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="small text-secondary text-uppercase">{{ $order->status }}</div>
                                        <div class="fw-semibold">{{ number_format((float) $order->total, 0, ',', '.') }}&dstrok;</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-secondary">Bạn chưa có đơn hàng nào.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            <section class="surface rounded p-4 mb-4">
                <h1 class="h3 fw-bold">Hồ sơ cá nhân</h1>
                <form method="post" action="{{ route('account.update') }}" class="mt-4">
                    @csrf
                    @method('put')

                    <div class="row g-3 align-items-start">
                        <div class="col-auto">
                            <img
                                class="rounded-circle"
                                src="{{ $user->avatar_url ?: 'https://placehold.co/120x120?text=User' }}"
                                alt="{{ $user->name }}"
                                width="120"
                                height="120"
                                style="object-fit: cover"
                            >
                        </div>
                        <div class="col-md-5">
                            <input class="form-control mb-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" placeholder="Họ tên" required>
                            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                            <input class="form-control @error('email') is-invalid @enderror" name="email" type="email" value="{{ old('email', $user->email) }}" placeholder="Email" required>
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <input class="form-control mb-2 @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Số điện thoại">
                            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                            <input class="form-control @error('avatar_url') is-invalid @enderror" name="avatar_url" value="{{ old('avatar_url', $user->avatar_url) }}" placeholder="URL ảnh đại diện">
                            @error('avatar_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" type="submit">Cập nhật</button>
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label" for="password">Mật khẩu mới</label>
                            <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Nhập lại mật khẩu mới</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password">
                        </div>
                    </div>
                </form>
            </section>
        </main>
    </div>
@endsection
