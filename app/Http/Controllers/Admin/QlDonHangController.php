<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class QlDonHangController extends Controller
{
    public function index()
    {
        $donhang = DB::table('donhang')
            ->orderByDesc('created_at')
            ->get();

        return view('Admin.SanPham.DsDonHang', compact('donhang'));
    }

    public function duyet($id)
    {
        DB::table('donhang')
            ->where('id', $id)
            ->update([
                'Trangthai' => 'DangTienHanh'
            ]);

        return redirect()->back()->with('success', 'Đã duyệt đơn hàng');
    }
}
