<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Hàm của Bài 1 (Giữ nguyên)
    public function index()
    {
        $data = ['name' => 'Nguyen Van A', 'age' => 20, 'school' => 'Đại học CNTT'];
        return view('welcome', compact('data'));
    }

    // --- THÊM HÀM MỚI CHO BÀI 2 VÀO ĐÂY ---
    public function products()
    {
        $products = [
            ['name' => 'iPhone 15', 'price' => 22000000],
            ['name' => 'Oppo A58', 'price' => 4500000],
            ['name' => 'Samsung S24', 'price' => 18000000],
            ['name' => 'Xiaomi Note', 'price' => 3000000],
        ];

        // Trả về view tên là 'products' (chúng ta sẽ tạo file này ở bước 2)
        return view('products', compact('products'));
    }
    // ... các hàm cũ giữ nguyên ...

    // Thêm hàm này cho Bài 4
    public function multiplication($n)
    {
        // Kiểm tra xem $n có phải là số không
        if (!is_numeric($n)) {
            // Nếu không phải số, trả về view kèm thông báo lỗi
            return view('multiplication', ['n' => $n, 'error' => true]);
        }

        // Nếu là số, trả về view bình thường
        return view('multiplication', ['n' => $n, 'error' => false]);
    }
}