<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Artikel</h2>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-purple-600 p-6">

                <div class="mb-6">
                    <a href="{{ route('articles.create') }}"
                       style="background-color: #16a34a; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold; text-decoration: none; display: inline-block;">
                        + Tambah Data Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 text-gray-700 text-sm uppercase leading-normal">
                                <th class="py-3 px-6 text-center border font-bold w-12">No</th>
                                <th class="py-3 px-6 text-left border font-bold">Judul Artikel</th>
                                <th class="py-3 px-6 text-left border font-bold">Penulis</th>
                                <th class="py-3 px-6 text-center border font-bold">Tanggal</th>
                                <th class="py-3 px-6 text-center border font-bold w-48">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-600 text-sm font-light">
                            @forelse ($articles as $index => $item)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="py-3 px-6 text-center border">{{ $loop->iteration }}</td>
                                <td class="py-3 px-6 text-left border font-medium text-gray-800">{{ $item->judul }}</td>
                                <td class="py-3 px-6 text-left border">{{ $item->penulis }}</td>
                                <td class="py-3 px-6 text-center border">{{ $item->tanggal_publikasi }}</td>

                                <td class="py-3 px-6 text-center border">
                                    <div class="flex items-center justify-center gap-2" style="display: flex; gap: 10px; justify-content: center;">

                                        <a href="{{ route('articles.edit', $item->id) }}"
                                           style="background-color: #16a34a; color: white; padding: 6px 12px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 12px;">
                                            EDIT
                                        </a>

                                        <form action="{{ route('articles.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 4px; font-weight: bold; border: none; cursor: pointer; font-size: 12px;">
                                                HAPUS
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500">
                                    Belum ada data.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
