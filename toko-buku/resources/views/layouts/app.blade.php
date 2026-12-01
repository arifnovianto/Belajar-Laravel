<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Buku')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    <nav class="bg-green-700 shadow-lg">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-white text-xl font-bold">📚 Toko Buku</a>
            <div class="flex gap-6">
                <a href="/" class="text-green-100 hover:text-white">Home</a>
                <a href="/buku" class="text-green-100 hover:text-white">Buku</a>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl mx-auto w-full px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-green-700 text-green-100 text-center py-4 text-sm">
        &copy; {{ date('Y') }} Toko Buku
    </footer>

</body>
</html>
