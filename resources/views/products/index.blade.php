<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
</head>
<body>
    <div>
       <x-layout title="Daftar Produk">
        <h1 class="mb-6 text-2xl font-semibold">Daftar Produk</h1>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @forelse ($products as $product)
            <a href="{{route('products.show', $product)}}" class="group">
                <div class="flex aspect-[3/4] items-center justify-center bg-neutral-100 text-sm text-neutral-400 group-hover:bg-neutral-200">
                    belum ada foto
                </div>
                <p class="mt-3 text-xs uppercase text-neutral-500">{{$product->category->name}}</p>
                <h2 class="font-medium group-hover:underline">{{$product->name}}</h2>
                <p class="text-sm">Rp {{number_format($product->price, 0, ',','.')}}</p>
                @if (! $product->variants_sum_stock)
                <p class="text-sm text-red-600">Stock habis</p>
                @endif
            </a>
            @empty
                <p class="col-span-full text-neutral-500">Belum ada produk.</p>
            @endforelse
        </div>
        <div class="mt-8">{{$products->links()}}</div>
       </x-layout>
    </div>

</body>
</html>