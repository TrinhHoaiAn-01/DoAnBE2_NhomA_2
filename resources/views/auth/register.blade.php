@extends('layouts.app', ['title' => 'NeoMart - Đăng ký'])

@section('content')
    <div class="row g-4 justify-content-center">
        <aside class="col-lg-3">
            <div class="surface rounded p-3 h-100">
                <div class="nav flex-column nav-pills gap-2">
                    <a class="nav-link text-start" href="{{ route('login') }}">Đăng nhập</a>
                    <button class="nav-link text-start active" type="button">Đăng ký</button>
                </div>
            </div>
        </aside>
        <main class="col-lg-7">
            <section class="surface rounded p-4 h-100">
                <h1 class="h3 fw-bold mb-3">Đăng ký tài khoản mới</h1>
                <p class="text-secondary mb-4">
                    Tạo tài khoản để lưu thông tin giao hàng, lịch sử đặt mua và theo dõi đơn hàng thuận tiện hơn.
                </p>

                <form method="post" action="{{ route('register.submit') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Họ tên" required>
                            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <input class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="Số điện thoại">
                            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <input class="form-control @error('email') is-invalid @enderror" name="email" type="email" value="{{ old('email') }}" placeholder="Email" required>
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <input class="form-control @error('password') is-invalid @enderror" name="password" type="password" placeholder="Mật khẩu" required>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <input class="form-control" name="password_confirmation" type="password" placeholder="Nhập lại mật khẩu" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary flex-fill" type="submit">Đăng ký</button>
                        <a class="btn btn-outline-primary flex-fill" href="{{ route('login') }}">Đã có tài khoản</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
@endsection
