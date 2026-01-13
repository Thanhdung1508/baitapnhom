@extends('admin.gauGau')

@section('title','Thêm sản phẩm')

@section('content')
<h3 class="btn-primary">Thêm sản phẩm</h3>
<br>
<div class="admin-card-header">
    <div class="header-left">
        <a href="{{ route('Admin.SanPham.DsSanPham') }}" class="btn-back">←</a>
        <h3>Về Danh Sách</h3>
    </div>
</div>
<br>
<form method="POST" action="{{ route('Admin.SanPham.store') }}">
    @csrf
    <label>Tên sản phẩm</label>
    <input type="text" name="Tensanpham" required>

    <label>Danh mục</label>
    <input type="number" name="Madanhmuc" required>

    <label>Giá</label>
    <input type="number" name="gia" required>

    <label>Giá giảm</label>
    <input type="number" name="gia_giam">

    <label>Số lượng</label>
    <input type="number" name="Soluong" value="0">

    <label>Mô tả</label>
    <textarea name="Mota"></textarea>

    <hr>

    <label>Màu</label>
    <input type="text" name="mau">

    <label>Size</label>
    <input type="text" name="size">
    <br><br>
    <button type="submit" class="btn-edit"> Lưu</button>
</form>
@endsection
