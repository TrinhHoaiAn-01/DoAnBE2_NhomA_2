@extends('layouts.app', ['title' => 'NeoMart - Đăng nhập'])

@section('content')
    <div class="row g-4 justify-content-center">
        <aside class="col-lg-3">
            <div class="surface rounded p-3 h-100">
                <div class="nav flex-column nav-pills gap-2">
                    <button class="nav-link text-start active" type="button">Đăng nhập</button>
                    <a class="nav-link text-start" href="{{ route('register') }}">Đăng ký</a>
                </div>
            </div>
        </aside>
        <main class="col-lg-7">
            <section class="surface rounded p-4 h-100">
                <h1 class="h3 fw-bold mb-3">Đăng ký / đăng nhập</h1>
                <p class="text-secondary mb-4">
                    Sử dụng tài khoản đã đăng ký để tiếp tục mua hàng, xem giỏ hàng và quản lý thông tin cá nhân.
                </p>

                <form method="post" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="vstack gap-3">
                        <div>
                            <input
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="Email"
                                required
                                autofocus
                            >
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <input
                                class="form-control @error('password') is-invalid @enderror"
                                name="password"
                                type="password"
                                placeholder="Mật khẩu"
                                required
                            >
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary flex-fill" type="submit">Đăng nhập</button>
                            <a class="btn btn-outline-primary flex-fill" href="{{ route('register') }}">Đăng ký</a>
                        </div>
                    </div>
                </form>
            </section>
        </main>
    </div>
@endsection
