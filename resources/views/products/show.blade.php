<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$product->name}}</title>
</head>

<body>
    <x-layout :title="$product->name">
        <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
        <p class="mt-2 text-neutral-600">{{ $product->description }}</p>
        <p class="mt-2 font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

        <ul class="mt-4 list-disc pl-5">
            @foreach ($product->variants as $variant)
                <li>{{ $variant->size }} / {{ $variant->color }}: stok {{ $variant->stock }}</li>
            @endforeach
        </ul>

        <a href="{{ route('products.index') }}" class="mt-6 inline-block underline">Kembali</a>
    </x-layout>
</body>

</html>