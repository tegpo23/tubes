<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tulis Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto mt-10 max-w-2xl">
    <div class="bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tulis Artikel Baru</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong class="font-bold">Ada Kesalahan:</strong>
                <ul class="list-disc list-inside mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Utama (Wajib)</label>
                <input type="file" name="gambar" class="w-full p-2 border rounded bg-gray-50">
                <p class="text-xs text-gray-500 mt-1">*Format: JPG, PNG. Maks 2MB.</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Judul Artikel</label>
                <input type="text" name="judul" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Contoh: Kegiatan Porseni 2025...">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Isi Berita</label>
                <textarea name="konten" rows="8" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Tulis detail beritanya di sini..."></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('articles.index') }}" class="text-gray-500 hover:text-gray-700 py-2 px-4">Batal</a>
                <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700 transition">TERBITKAN</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>