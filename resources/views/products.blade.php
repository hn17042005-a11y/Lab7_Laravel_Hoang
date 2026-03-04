<!DOCTYPE html>
<html>
<head>
    <title>Bài 2 - Danh sách sản phẩm</title>
</head>
<body>
    <h1>Danh sách sản phẩm</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Tên sản phẩm</th>
                <th>Giá thành</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product['name'] }}</td>
                    
                    <td style="{{ $product['price'] > 10000000 ? 'color: red; font-weight: bold;' : '' }}">
                        
                        {{ number_format($product['price']) }} VNĐ
                        
                        @if($product['price'] > 10000000)
                            (Vip)
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>