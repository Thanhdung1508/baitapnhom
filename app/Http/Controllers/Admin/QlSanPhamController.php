<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Choice;
use Illuminate\Support\Str;

class QlSanPhamController extends Controller
{
    public function index()
    {
        $sanpham = Products::orderBy('id', 'desc')->get();
        return view('Admin.SanPham.DsSanPham', compact('sanpham'));
    }
    public function create()
    {
        return view('Admin.SanPham.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'Tensanpham' => 'required',
            'gia' => 'required|numeric',
            'Madanhmuc' => 'required'
        ]);

        $sanpham = Products::create([
            'Madanhmuc' => $request->Madanhmuc,
            'Tensanpham' => $request->Tensanpham,
            'slug' => Str::slug($request->Tensanpham),
            'gia' => $request->gia,
            'gia_giam' => $request->gia_giam,
            'Mota' => $request->Mota,
            'Soluong' => $request->Soluong ?? 0,
            'admin_id' => session('user')->id
        ]);
        SanPhamChonLua::create([
            'Masanpham' => $sanpham->id,
            'mau' => $request->mau,
            'size' => $request->size,
            'gioitinh' => $request->gioitinh ?? 'Unisex'
        ]);
        return redirect()->route('Admin.SanPham.DsSanPham')
            ->with('success', 'Thêm sản phẩm thành công');
    }
    public function edit($id)
    {
        $sanpham = Products::findOrFail($id);
        $chonlua = Choice::where('Masanpham', $id)->first();
        return view('Admin.SanPham.edit', compact('sanpham', 'chonlua'));
    }
    public function update(Request $request, $id)
    {
        $sanpham = Products::findOrFail($id);
        $sanpham->update([
            'Tensanpham' => $request->Tensanpham,
            'slug' => Str::slug($request->Tensanpham),
            'gia' => $request->gia,
            'gia_giam' => $request->gia_giam,
            'Mota' => $request->Mota,
            'Soluong' => $request->Soluong
        ]);
        Choice::updateOrCreate(
            ['Masanpham' => $id],
            [
                'mau' => $request->mau,
                'size' => $request->size,
                'gioitinh' => $request->gioitinh
            ]
        );
        return redirect()->route('Admin.SanPham.DsSanPham')
            ->with('success', 'Cập nhật thành công');
    }
    public function destroy($id)
    {
        Products::findOrFail($id)->delete();
        return back()->with('success', 'Đã xoá sản phẩm');
    }
}
