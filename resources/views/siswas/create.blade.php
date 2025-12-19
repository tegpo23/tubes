<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto mt-10 max-w-lg">
    <div class="bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah Data Siswa</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong class="font-bold">Gagal Menyimpan!</strong>
                <ul class="list-disc list-inside mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Foto Siswa</label>
                <input type="file" name="image" class="w-full p-2 border rounded bg-gray-50">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">NIS</label>
                <input type="number" name="nis" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Masukkan NIS">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="nama" class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Masukkan Nama Siswa">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kelas</label>
                <select name="kelas" class="w-full p-3 border rounded bg-white">
                    <option value="X RPL">X RPL</option>
                    <option value="XI RPL">XI RPL</option>
                    <option value="XII RPL">XII RPL</option>
                    <option value="X TKJ">X TKJ</option>
                    <option value="XI TKJ">XI TKJ</option>
                    <option value="XII TKJ">XII TKJ</option>
                </select>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('siswas.index') }}" class="text-gray-500 hover:text-gray-700 py-2">Batal</a>
                <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700 transition">SIMPAN</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>