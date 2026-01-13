<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập | Đăng ký</title>
    <link rel="stylesheet" href="{{ asset('css/Login.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div class="auth-box">

    {{-- LOGIN --}}
    <form id="loginBox" method="POST" action="{{ route('login') }}">
        @csrf
        <h2>Đăng nhập</h2>

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="MatKhau" placeholder="Mật khẩu" required>

        <button type="submit">Đăng nhập</button>

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <p class="switch">
            Chưa có tài khoản?
            <a onclick="showRegister()">Đăng ký</a>
        </p>
    </form>

    {{-- REGISTER --}}
    <form id="registerBox">
        @csrf
        <h2>Đăng ký</h2>

        <input type="text" name="Ten" placeholder="Họ tên" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="MatKhau" placeholder="Mật khẩu" required>

        <button type="submit">Gửi OTP</button>

        <p class="switch">
            <a onclick="showLogin()">Quay lại đăng nhập</a>
        </p>
    </form>

    {{-- OTP --}}
    <form id="otpBox">
        @csrf
        <h2>Xác thực OTP</h2>

        <input type="text" name="otp" placeholder="Nhập mã OTP" required>

        <button type="submit">Xác nhận</button>
    </form>

</div>

<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
