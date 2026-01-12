<!DOCTYPE html>
<html lang="id">
<head>
    <title>Mental Health Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50">
    <nav class="p-6 bg-white shadow flex justify-between">
        <h1 class="text-2xl font-bold text-green-600">MentalHealth+</h1>
        <div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-gray-700 underline">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 underline">Login Admin</a>
                @endauth
            @endif
        </div>
    </nav>

    <div class="container mx-auto mt-10 p-4">
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Artikel Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($articles as $article)
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <span class="text-sm text-green-500 font-bold">{{ $article->tanggal_publikasi }}</span>
                <h3 class="text-xl font-bold mt-2">{{ $article->judul }}</h3>
                <p class="text-gray-600 mt-2">{{ Str::limit($article->isi, 100) }}</p>
                <div class="mt-4 text-sm text-gray-500">Penulis: {{ $article->penulis }}</div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
