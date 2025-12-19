<!DOCTYPE html>
<html lang="id">
<head>
    <title>Sistem Informasi Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    @if(auth()->user()->role == 'admin')
    <aside class="w-64 bg-slate-800 text-white flex flex-col hidden md:flex">
        <div class="h-16 flex items-center justify-center border-b border-slate-700">
            <h1 class="text-xl font-bold tracking-wider">SCHOOL <span class="text-blue-400">APP</span></h1>
        </div>

        <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
            <p class="px-4 text-xs font-semibold text-slate-400 uppercase">Menu Utama</p>
            
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-blue-600 rounded-lg text-white">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <p class="px-4 text-xs font-semibold text-slate-400 uppercase mt-4">Manajemen Data</p>
            
            <a href="{{ route('siswas.index') }}" class="flex items-center px-4 py-2 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Data Siswa
            </a>
            
            <a href="{{ route('gurus.index') }}" class="flex items-center px-4 py-2 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Data Guru
            </a>

            <a href="{{ route('articles.index') }}" class="flex items-center px-4 py-2 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Artikel / Berita
            </a>
        </nav>

        <div class="p-4 border-t border-slate-700 flex items-center gap-3">
            <img class="h-8 w-8 rounded-full bg-gray-300" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" alt="">
            <div>
                <p class="text-sm font-medium">{{ Str::limit(auth()->user()->name, 15) }}</p>
                <p class="text-xs text-slate-400 capitalize">{{ auth()->user()->role }}</p>
            </div>
        </div>
    </aside>
    @endif

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
            <div class="flex items-center gap-4">
                @if(auth()->user()->role != 'admin')
                    <h2 class="text-lg font-bold text-purple-600">SCHOOL APP</h2>
                @endif
                <h2 class="text-lg font-semibold text-gray-700">Dashboard Overview</h2>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">Logout</button>
            </form>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Siswa</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalSiswa }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-full text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Guru</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalGuru }}</h3>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-full text-purple-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Berita Terbit</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalArtikel ?? 0 }}</h3>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-full text-orange-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-700">📰 Kabar Sekolah Terkini</h3>
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('articles.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
                            @endif
                        </div>
                        <div class="grid gap-4">
                            @forelse($artikelTerbaru as $artikel)
                                <div class="bg-white p-4 rounded-xl shadow-sm flex gap-4 hover:shadow-md transition">
                                    <div class="w-24 h-24 bg-gray-200 rounded-lg flex-shrink-0 overflow-hidden">
                                        @if($artikel->gambar)
                                            <img src="{{ asset('storage/articles/'.$artikel->gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="https://via.placeholder.com/150" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-xs text-orange-500 font-bold bg-orange-50 px-2 py-1 rounded">Berita</span>
                                        <h4 class="font-bold text-gray-800 mt-2">{{ $artikel->judul }}</h4>
                                        <p class="text-sm text-gray-500 line-clamp-2 mt-1">{{ Str::limit($artikel->konten, 100) }}</p>
                                        <div class="text-xs text-gray-400 mt-2">{{ $artikel->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white p-6 rounded-xl text-center text-gray-400 border border-dashed border-gray-300">
                                    Belum ada berita terbaru. <br>
                                    @if(auth()->user()->role == 'admin')
                                        <a href="{{ route('articles.create') }}" class="mt-2 inline-block text-blue-500 text-sm font-bold hover:underline">+ Tulis Berita</a>
                                    @endif
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-gray-700">👨‍🏫 Daftar Guru Pengajar</h3>
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('gurus.index') }}" class="text-sm text-blue-500">Kelola Guru &rarr;</a>
                            @endif
                        </div>
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                                <tr>
                                    <th class="px-6 py-3">Nama Guru</th>
                                    <th class="px-6 py-3">Mata Pelajaran</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($guruTerbaru as $guru)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $guru->nama }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $guru->mapel }}</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Aktif</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="px-6 py-4 text-center text-gray-400">Data guru kosong.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="space-y-8">
                    
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="font-bold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Struktur Pimpinan</h3>
                        <div class="space-y-4">
                            @foreach($pengurusInti as $p)
                            <div class="flex items-center gap-4">
                                <img class="w-12 h-12 rounded-full border border-gray-200" src="https://ui-avatars.com/api/?name={{ urlencode($p->nama) }}&background=random">
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $p->nama }}</p>
                                    <p class="text-xs text-blue-600 font-semibold">{{ $p->jabatan }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if(auth()->user()->role == 'admin')
                            <button class="w-full mt-6 py-2 border border-gray-200 rounded-lg text-sm text-gray-500 hover:bg-gray-50">Edit Struktur</button>
                        @endif
                    </div>

                    <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <h3 class="font-bold text-lg mb-2">SMK Merdeka Belajar</h3>
                            <p class="text-blue-100 text-sm mb-4">Jl. Pendidikan No. 123, Jakarta Selatan</p>
                            <div class="text-xs space-y-1 opacity-80">
                                <p>📞 (021) 555-0123</p>
                                <p>✉️ info@smkmerdeka.sch.id</p>
                            </div>
                            @if(auth()->user()->role == 'admin')
                                <button class="mt-4 bg-white/20 hover:bg-white/30 text-white text-xs py-2 px-4 rounded transition">Update Info Sekolah</button>
                            @endif
                        </div>
                        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>
                    </div>

                </div>

            </div>

        </main>
    </div>

</body>
</html>