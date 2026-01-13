<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>

    {{-- Email KHÔNG load CSS ngoài được → nhúng inline --}}
    <style>
        @include('emails.style')
    </style>
</head>
<body>
    <div class="mail-wrapper">
        <div class="mail-card">
            <h2>Đặt hàng thành công 🎉</h2>

            <p>Xin chào <b>{{ $order->Hoten }}</b>,</p>

            <p>
                Đơn hàng của bạn đã được ghi nhận thành công.
                Chúng tôi sẽ xử lý và liên hệ với bạn trong thời gian sớm nhất.
            </p>

            <div class="order-info">
                <p><b>Mã đơn hàng:</b> #{{ $order->id }}</p>
                <p><b>Ngày đặt:</b> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p><b>Tổng thanh toán:</b> {{ number_format($order->Tongtien) }} VNĐ</p>
            </div>

            <p class="thanks">
                Cảm ơn bạn đã tin tưởng và mua sắm tại <b>SOMETHING</b>.
            </p>

            <p class="signature">
                Trân trọng,<br>
                Đội ngũ SOMETHING
            </p>
        </div>
    </div>
</body>
</html>
