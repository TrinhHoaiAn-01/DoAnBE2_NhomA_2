<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'NeoMart' }}</title>
    <link href="{{ asset('bootstrap-lib/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/neomart.css') }}" rel="stylesheet">
</head>
<body>
    @php($cartCount = collect(session('cart', []))->sum('quantity'))

    <div class="container-fluid py-4">
        <div class="browser-frame mx-auto">
            <div class="p-3 p-lg-4">
                <nav class="nm-navbar rounded p-3 mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-lg-2">
                            <a class="navbar-brand brand-mark fs-4 text-decoration-none" href="{{ route('home') }}">NeoMart</a>
                        </div>
                        <div class="col-6 col-lg-1 d-grid">
                            <a class="btn btn-light border" href="{{ route('products.index') }}">Danh mục</a>
                        </div>
                        <div class="col-6 col-lg-1 d-grid">
                            <a class="btn btn-light border" href="{{ auth()->check() ? route('account.show') : route('login') }}">
                                {{ auth()->check() ? 'Tài khoản' : 'Đăng nhập' }}
                            </a>
                        </div>
                        <div class="col-6 col-lg-2 d-grid">
                            <a class="btn btn-primary" href="{{ route('cart.index') }}">
                                <i class="fa-solid fa-cart-shopping me-2"></i>Giỏ hàng
                                <span id="cartBadge" class="badge text-bg-light ms-1">{{ $cartCount }}</span>
                            </a>
                        </div>
                        @auth
                            <div class="col-12 col-lg d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                                @if (auth()->user()->hasRole('admin'))
                                    <a class="btn btn-light border btn-sm" href="{{ route('admin.orders.index') }}">Quản trị</a>
                                @endif
                                <span class="small text-secondary">{{ auth()->user()->name }}</span>
                            </div>
                        @else
                            <div class="col-12 col-lg d-flex justify-content-lg-end">
                                <a class="btn btn-outline-dark btn-sm" href="{{ route('register') }}">Đăng ký</a>
                            </div>
                        @endauth
                    </div>
                </nav>

                @include('partials.flash')
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap-lib/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/neomart-interactions.js') }}"></script>
</body>
</html>
