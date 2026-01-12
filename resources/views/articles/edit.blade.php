<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Artikel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-blue-600">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">Form Edit Artikel</h2>

                <form action="{{ route('articles.update', $article->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul Artikel</label>
                        <input type="text" name="judul" value="{{ old('judul', $article->judul) }}"
                               class="w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Penulis</label>
                        <input type="text" name="penulis" value="{{ old('penulis', $article->penulis) }}"
                               class="w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Publikasi</label>
                        <input type="date" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $article->tanggal_publikasi) }}"
                               class="w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Isi Artikel</label>
                        <textarea name="isi" rows="6"
                                  class="w-full border border-gray-300 rounded-md shadow-sm p-2" required>{{ old('isi', $article->isi) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200 mt-4">

                        <a href="{{ route('dashboard') }}"
                           style="background-color: #6b7280; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold; text-decoration: none; display: inline-block;">
                            BATAL
                        </a>

                        <button type="submit"
                                style="background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold; border: none; cursor: pointer;">
                            UPDATE DATA
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
