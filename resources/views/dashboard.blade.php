@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center"
                style="background: linear-gradient(135deg,#2563eb,#1d4ed8)">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white"
                    class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Beranda</h1>
                <p class="text-gray-500 text-sm">Sistem Informasi Akademik Mahasiswa</p>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="stat-card" style="background: linear-gradient(135deg, #2563eb, #1d4ed8)">
                <p class="text-white/70 text-sm font-medium mb-1">Total Jurusan</p>
                <p class="text-4xl font-bold text-white">{{ $totalJurusan }}</p>
                <p class="text-white/60 text-xs mt-2">Program studi aktif</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #7c3aed, #6d28d9)">
                <p class="text-white/70 text-sm font-medium mb-1">Total Mahasiswa</p>
                <p class="text-4xl font-bold text-white">{{ $totalMahasiswa }}</p>
                <p class="text-white/60 text-xs mt-2">Terdaftar aktif</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #059669, #047857)">
                <p class="text-white/70 text-sm font-medium mb-1">Total Mata Kuliah</p>
                <p class="text-4xl font-bold text-white">{{ $totalMatakuliah }}</p>
                <p class="text-white/60 text-xs mt-2">Tersedia di semua jurusan</p>
            </div>
        </div>

        {{-- 3 Menu Cards --}}
        <div class="grid grid-cols-3 gap-6">
            <a href="{{ route('jurusan.index') }}"
                class="card p-6 flex items-center gap-4 hover:shadow-lg transition-shadow cursor-pointer">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
                    style="background:#eff6ff">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#2563eb" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Jurusan</p>
                    <p class="text-gray-500 text-xs mt-0.5">Kelola data jurusan</p>
                </div>
            </a>

            <a href="{{ route('mahasiswa.index') }}"
                class="card p-6 flex items-center gap-4 hover:shadow-lg transition-shadow cursor-pointer">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
                    style="background:#f5f3ff">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#7c3aed" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Mahasiswa</p>
                    <p class="text-gray-500 text-xs mt-0.5">Kelola data mahasiswa</p>
                </div>
            </a>

            <a href="{{ route('matakuliah.index') }}"
                class="card p-6 flex items-center gap-4 hover:shadow-lg transition-shadow cursor-pointer">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
                    style="background:#f0fdf4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#059669" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Mata Kuliah</p>
                    <p class="text-gray-500 text-xs mt-0.5">Kelola mata kuliah</p>
                </div>
            </a>
        </div>

    </div>
@endsection