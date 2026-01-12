<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto">
        <div class="bg-white p-6 shadow rounded">
            <h2 class="text-xl mb-4 font-bold">Tulis Artikel Baru</h2>
            <form action="{{ route('articles.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label>Judul</label>
                    <input type="text" name="judul" class="w-full border p-2 rounded" required>
                </div>
                <div class="mb-4">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="w-full border p-2 rounded" required>
                </div>
                <div class="mb-4">
                    <label>Tanggal Publikasi</label>
                    <input type="date" name="tanggal_publikasi" class="w-full border p-2 rounded" required>
                </div>
                <div class="mb-4">
                    <label>Isi Artikel</label>
                    <textarea name="isi" rows="5" class="w-full border p-2 rounded" required></textarea>
                </div>
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
