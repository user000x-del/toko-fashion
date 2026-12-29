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
         <form action="{{route('products.index')}}" method="GET" class="mb-4 flex gap-2">
                @if ($selectedCategory)
                    <input type="hidden" name="kategori" value="{{$selectedCategory}}">
                @endif

            <input type="search" name="q" value="{{$search}}" placeholder="Cari Produk..." class="w-full max-w-sm border border-neutral-300 px-3 py-2">
            <button type="submit" class="bg-neutral-900 px-4 py-2 text-white">Cari</button>
            </form>
            <nav class="mb-6 flex flex-wrap gap-2 text-sm">
                <a href="{{route('products.index', array_filter(['q'=> $search]))}}" class="border px-3 py-1 {{$selectedCategory === '' ? 'bg-neutral-900 text-white' : 'border-neutral-300'}}">
                    Semua
                </a>

                @foreach ($categories as $category)
                <a href="{{route('products.index', array_filter(['kategori'=> $category->slug, 'q'=> $search]))}}" class="border px-3 py-1 {{$selectedCategory === $category->slug ? 'bg-neutral-900 text-white' : 'border-neutral-300'}}">
                    {{$category->name}}
                </a>
                @endforeach
            </nav>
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