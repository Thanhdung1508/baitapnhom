<?php

namespace App\Http\Controllers;

use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\Success;
use Carbon\Carbon;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
    $request->validate([
        'email' => 'required|email',
        'MatKhau' => 'required'
    ]);
    $user = NguoiDung::where('email', $request->email)->first();
    if (!$user || !Hash::check($request->MatKhau, $user->MatKhau)) {
        return back()->with('error', 'Sai email hoặc mật khẩu');
    }
    if ($user->TrangThai != 1) {
        return back()->with('error', 'Tài khoản chưa xác thực OTP');
    }
    session(['user' => $user]);
   
    if ($user->Vaitro === 'admin') {
    return redirect()->route('admin.home');
    }
    return redirect()->route('home')->with('success', 'Đăng nhập thành công');
    }

   public function registerAjax(Request $request)
    {
    $request->validate([
        'Ten' => 'required',
        'email' => 'required|email',
        'MatKhau' => 'required|min:6'
    ]);
    $user = NguoiDung::where('email', $request->email)->first();
    if ($user && $user->TrangThai == 1) {
        return response()->json([
            'message' => 'Email đã được đăng ký'
        ], 422);
    }
    $otp = rand(100000, 999999);
    if ($user) {
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5)
        ]);
    } else {
        $user = NguoiDung::create([
            'Manguoidung' => uniqid('ND'),
            'Ten' => $request->Ten,
            'email' => $request->email,
            'MatKhau' => Hash::make($request->MatKhau),
            'Vaitro' => 'user',
            'TrangThai' => 0,
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5)
        ]);
    }
    Mail::to($user->email)->send(new OtpMail($otp));
    session([
        'otp_user_id' => $user->id
    ]);
    return response()->json([
        'success' => true,
        'email' => $user->email
    ]);
    }
    public function verifyOtpAjax(Request $request)
    {
    $request->validate([
        'otp' => 'required'
    ]);
    $user = NguoiDung::find(session('otp_user_id'));
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Phiên OTP hết hạn'
        ], 419);
    }
    if ($user->otp !== $request->otp) {
        return response()->json([
            'success' => false,
            'message' => 'OTP không đúng'
        ], 422);
    }
    if (now()->gt($user->otp_expires_at)) {
        return response()->json([
            'success' => false,
            'message' => 'OTP đã hết hạn'
        ], 422);
    }
    $user->update([
        'otp' => null,
        'otp_expires_at' => null,
        'TrangThai' => 1,
        'email_verified_at' => now()
    ]);
    session()->forget('otp_user_id');
    return response()->json([
        'success' => true
    ]);
    }
}
