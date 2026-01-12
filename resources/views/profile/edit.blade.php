<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Artikel') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto">
        <div class="bg-white p-6 shadow rounded">
            <h2 class="text-xl mb-4 font-bold">Edit Artikel: {{ $article->judul }}</h2>

            <form action="{{ route('articles.update', $article->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Judul</label>
                    <input type="text" name="judul"
                           class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ $article->judul }}" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Penulis</label>
                    <input type="text" name="penulis"
                           class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ $article->penulis }}" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Tanggal Publikasi</label>
                    <input type="date" name="tanggal_publikasi"
                           class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ $article->tanggal_publikasi }}" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2 font-bold text-gray-700">Isi Artikel</label>
                    <textarea name="isi" rows="10"
                              class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                              required>{{ $article->isi }}</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Artikel</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
