<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'NeoMart Admin' }}</title>
    <link href="{{ asset('bootstrap-lib/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/neomart.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container-fluid py-4">
        <div class="admin-shell">
            <aside class="admin-sidebar rounded p-4">
                <a class="brand-mark fs-3 mb-4 d-inline-block text-decoration-none text-white" href="{{ route('home') }}">NEOMART</a>
                <nav class="nav flex-column gap-2">
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="fa-solid fa-layer-group me-2"></i>Danh mục
                    </a>
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                        <i class="fa-solid fa-box me-2"></i>Sản phẩm
                    </a>
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <i class="fa-solid fa-receipt me-2"></i>Đơn hàng
                    </a>
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="fa-solid fa-users me-2"></i>Người dùng
                    </a>
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.roles-reports.*') ? 'active' : '' }}" href="{{ route('admin.roles-reports.index') }}">
                        <i class="fa-solid fa-user-shield me-2"></i>Phân quyền
                    </a>
                </nav>
                <div class="mt-4 d-grid gap-2">
                    <a class="btn btn-light border btn-sm" href="{{ route('home') }}">Về giao diện khách</a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm w-100" type="submit">Đăng xuất</button>
                    </form>
                </div>
            </aside>
            <main>
                <div class="toolbar rounded p-3 mb-3">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg">
                            <h1 class="h4 fw-bold mb-0">{{ $title ?? 'NeoMart Admin' }}</h1>
                        </div>
                        <div class="col-md-4">
                            <input class="form-control" placeholder="@yield('admin-search-placeholder', 'Tìm kiếm nghiệp vụ...')">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-light border w-100" type="button">
                                {{ auth()->user()->name }}
                            </button>
                        </div>
                    </div>
                </div>

                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('bootstrap-lib/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/neomart-interactions.js') }}"></script>
</body>
</html>
