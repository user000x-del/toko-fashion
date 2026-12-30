<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$product->name}}</title>
</head>

<body>
    <x-layout :title="$product->name">
        <a href="{{route('products.index')}}" class="text-sm text-neutral-500 hover:underline">&larr; Kembali</a>
        <div class="mt-4 grid gap-8 md:grid-cols-2">
            <div class="flex aspect-[3/4] items-center justify-center bg-neutral-100 text-sm text-neutral-400 group-hover:bg-neutral-200">
                Belum ada foto
            </div>
            <div>
                <p class="text-xs uppercase text-neutral-500">{{$product->category->name}}</p>
                <h1 class="text-3xl font-semibold">{{$product->name}}</h1>
                <p class="m-2 text-xl">Rp{{number_format($product->price, 0, ',' , '.')}}</p>
                <p class="mt-4 text-neutral-600">{{$product->description}}</p>
                
                @if ($totalStock > 0)
                    <p class="mt-4 text-sm text-green-700">Tersedia ({{$totalStock}}pcs)</p>
                @else
                    <p class="mt-4 text-sm text-red-600">Stock habis</p>
                @endif

                <h2 class="mt-6 mb-2 font-medium">Stock per ukuran dan warna</h2>
                <table class="w-full border border-neutral-200 text-center text-sm">
                    <thead class="bg-neutral-100">
                        <tr>
                            <th class="p-2 text-left">Warna</th>
                            @foreach ($sizes as $size)
                                <th class="p-2">{{$size}}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($variantsByColor as $color => $variants)
                        <tr class="border-t border-neutral-200">
                            <td class="p-2 text-left">{{$color}}</td>
                            @foreach ($sizes as $size)
                            @php($stock = $variants->firstWhere('size', $size)?->stock ?? 0)
                            <td class="p-2{{$stock ? '' : 'text-neutral-400'}}">{{$stock ?: 'Habis'}}</td>                            
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </x-layout>
</body>

</html>