@extends('admin.gauGau')

@section('title','Sửa sản phẩm')

@section('content')
<h3 class="btn-primary">Sửa sản phẩm</h3>
<br>
<div class="admin-card-header">
    <div class="header-left">
        <a href="{{ route('Admin.SanPham.DsSanPham') }}" class="btn-back">←</a>
        <h3 >Về danh sách</h3>
    </div>
</div>
<br>
<form method="POST" action="{{ route('Admin.SanPham.update', $sanpham->id) }}">
    @csrf

    <label>Tên sản phẩm</label>
    <input type="text" name="Tensanpham" value="{{ $sanpham->Tensanpham }}" required>

    <label>Giá</label>
    <input type="number" name="gia" value="{{ $sanpham->gia }}" required>

    <label>Giá giảm</label>
    <input type="number" name="gia_giam" value="{{ $sanpham->gia_giam }}">

    <label>Số lượng</label>
    <input type="number" name="Soluong" value="{{ $sanpham->Soluong }}">

    <label>Mô tả</label>
    <textarea name="Mota">{{ $sanpham->Mota }}</textarea>
    <hr>
    <label>Màu</label>
    <input type="text" name="mau" value="{{ $chonlua->mau ?? '' }}">
    <label>Size</label>
    <input type="text" name="size" value="{{ $chonlua->size ?? '' }}">
    <br><br>
    <button type="submit" class="btn-edit">Cập nhật</button>
</form>
@endsection
