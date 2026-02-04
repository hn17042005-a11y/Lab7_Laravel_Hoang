<?php

use Illuminate\Support\Facades\Route;

// Route mặc định (Trang chủ Laravel)
Route::get('/', function () {
    return view('welcome');
});

// --- BÀI 2: BASIC ROUTING & VIEWS ---

// 1. Route Home: Trả về chuỗi thông báo
Route::get('/home', function () {
    return "Chào mừng đến với Laravel";
});

// 2. Route About: Trả về thông tin cá nhân
Route::get('/about', function () {
    // Bạn sửa thông tin của mình vào đây nhé
    return "Họ tên: Nguyễn Văn A - Lớp: WD18301 - MSSV: PS12345";
});

// 3. Route Contact: Trả về View (Giao diện)
Route::get('/contact', function () {
    return view('contact'); // Gọi đến file contact.blade.php
});
// --- BÀI 3: DYNAMIC ROUTE & CALCULATION ---

// 1. Route tính tổng (Tham số bắt buộc)
// URL mẫu: /tong/5/10
Route::get('/tong/{a}/{b}', function ($a, $b) {
    // Ép kiểu sang số để đảm bảo tính toán đúng
    $tong = (int)$a + (int)$b; 
    return "Tổng của $a và $b là: $tong";
});

// 2. Route thông tin sinh viên (Tham số tùy chọn)
// URL mẫu: /sinh-vien/Tuan (không nhập tuổi -> lấy mặc định)
// Dấu ? ở {age?} nghĩa là "có cũng được, không có cũng không sao"
Route::get('/sinh-vien/{name}/{age?}', function ($name, $age = 20) {
    return "Thông tin sinh viên: $name - Tuổi: $age";
});
// --- BÀI 4 (CHALLENGE): ROUTE GROUP & VALIDATION ---

// 1. Nhóm Route Admin (Gom nhóm các đường dẫn bắt đầu bằng /admin)
Route::prefix('admin')->group(function () {
    
    // URL: /admin/dashboard
    Route::get('/dashboard', function () {
        return "Chào mừng Admin đến với Dashboard";
    });

    // URL: /admin/users
    Route::get('/users', function () {
        return "Danh sách quản lý người dùng";
    });
});

// 2. Route Check Date (Ràng buộc dữ liệu đầu vào)
// Route này chỉ chạy nếu bạn nhập ĐÚNG định dạng ngày tháng
Route::get('/check-date/{day}/{month}/{year}', function ($day, $month, $year) {
    return "Bạn đã nhập ngày hợp lệ: Ngày $day tháng $month năm $year";
})->where([
    'day'   => '(0?[1-9]|[12][0-9]|3[01])', // Regex: Chấp nhận từ 1-31 (cả 01, 05...)
    'month' => '(0?[1-9]|1[0-2])',          // Regex: Chấp nhận từ 1-12
    'year'  => '[0-9]{4}'                   // Regex: Năm phải đúng 4 chữ số
]);