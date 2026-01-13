<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NguoiDung;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       nguoidung::updateOrCreate(
            ['email' => 'meomeoishere@gmail.com'],
            [
                'Manguoidung' => 'ADMIN001',
                'Ten' => 'Admin',
                'email' => 'meomeoishere@gmail.com',
                'MatKhau' => Hash::make('2conmeo'),
                'Vaitro' => 'admin',
                'TrangThai' => 1,
            ]
        );
    }
}
