<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
</head>
<body>
    <div>
        <h1>Daftar Produk</h1>
        <ul>
            @foreach ($products as $product)
            <li>
                <a href="{{route('products.show', $product)}}">{{$product->name}}</a>
                ({{$product->category->name}}) - Rp {{number_format($product->price, 0, ',', '.')}}
            </li>
            @endforeach
        </ul>
    </div>

</body>
</html>