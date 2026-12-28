<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$product->name}}</title>
</head>
<body>
    <div>
     <h1>{{$product->name}}</h1>
     <p>{{$product->description}}</p>
     <p>Rp {{number_format($product->price, 0, ',','.')}}</p>
        <ul>
            @foreach($product->variants as $variant)
            <li>
                {{$variant->size}} / {{$variant->color}}: stok {{$variant->stock}}
            </li>
            @endforeach 
        </ul>
        <a href="{{route('products.index')}}">Kembali</a>
    </div>
</body>
</html>
