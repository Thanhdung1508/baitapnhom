@extends('admin.gauGau')

@section('title','Quản lý sản phẩm')

@section('content')
<div class="admin-card-header">
    <div class="header-left">
        <h3>Danh sách sản phẩm</h3>
    </div>
<br>
    <a href="{{ route('Admin.SanPham.create') }}" class="btn-primary">Thêm sản phẩm</a>
</div>
<br>
    <div class="admin-card-body">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
            @foreach($sanpham as $sp)
                <tr>
                    <td>{{ $sp->Tensanpham }}</td>
                    <td>{{ number_format($sp->gia) }}đ</td>
                    <td>{{ $sp->Soluong }}</td>
                    <td class="action">
                        <a href="{{ route('Admin.SanPham.edit',$sp->id) }}" class="btn-edit">Sửa</a>

                        <form method="POST"
                              action="{{ route('Admin.SanPham.destroy',$sp->id) }}"
                              style="display:inline">
                            @csrf
                            <button class="btn-delete"
                                    onclick="return confirm('Xoá sản phẩm?')">
                                Xoá
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
