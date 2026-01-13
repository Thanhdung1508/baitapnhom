<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-wrapper">
    <aside class="sidebar">
        <h2>gauGau Admin</h2>

        <a href="{{ route('admin.home') }}"
           class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('Admin.SanPham.DsSanPham') }}"
           class="{{ request()->routeIs('Admin.SanPham.DsSanPham') ? 'active' : '' }}">
            Sản phẩm
        </a>

        <a href="{{ route('Admin.SanPham.DsDonHang') }}"
        class="{{ request()->routeIs('Admin.SanPham.DsDonHang') ? 'active' : '' }}">Đơn hàng</a>
    </aside>

    <main class="content">
        @yield('content')
    </main>
</div>

</body>
</html>
