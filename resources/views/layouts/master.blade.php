<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Laravel Lab</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/home">Trang chủ</a>
                <a class="nav-link" href="/contact">Liên hệ</a>
                <a class="nav-link" href="/products">Sản phẩm</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer class="bg-light text-center py-3 mt-5">
        <p>&copy; 2024 Bản quyền thuộc về Lớp Laravel</p>
    </footer>

</body>
</html>