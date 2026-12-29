<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-neutral-900 antialiased">
    <header class="border-b border-neutral-200">
        <div class="border-d border-neutral-200 mx-auto max-w-6xl px-4 py-4">
            <a href="{{route('products.index')}}" class="text-xl font-bold tracking-widest">TOKO BAJUKU</a>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-neutral-200 py-6 text-center text-sm text-neutral-500">
        &copy; {{date('Y')}} Toko Bajuku
    </footer>
</body>
</html>