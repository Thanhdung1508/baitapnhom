@extends('Admin.gauGau')

@section('title','Đơn hàng')

@section('content')

<div class="header-left">
    <h1 class="page-title">Danh sách đơn hàng</h1>
</div>
@if(session('success'))
    <div class="card" style="color:#166534;">
        {{ session('success') }}
    </div>
@endif
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>SĐT</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        @foreach($donhang as $dh)
            <tr>
                <td>#DH{{ $dh->id }}</td>
                <td>{{ $dh->Hoten }}</td>
                <td>{{ $dh->Sodienthoai }}</td>
                <td>{{ number_format($dh->Tongtien) }} đ</td>

                <td>
                    @if($dh->Trangthai == 'Cho')
                        <span class="btn btn-edit">Chờ</span>
                    @elseif($dh->Trangthai == 'DangTienHanh')
                        <span class="btn btn-add">Đang xử lý</span>
                    @elseif($dh->Trangthai == 'HoanThanh')
                        <span class="btn btn-primary">Hoàn thành</span>
                    @else
                        <span class="btn btn-delete">Hủy</span>
                    @endif
                </td>

                <td>
                    @if($dh->TrangThaiTT == 'paid')
                        <span class="btn btn-add">Đã thanh toán</span>
                    @else
                        <span class="btn btn-delete">Chưa TT</span>
                    @endif
                </td>

                <td>
                    @if($dh->Trangthai == 'Cho')
                        <form action="{{ route('Admin.SanPham.DuyetDonHang',$dh->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary">Duyệt</button>
                        </form>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
