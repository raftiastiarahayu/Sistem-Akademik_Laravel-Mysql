@extends('layouts.app')
@section('title', 'Detail Mata Kuliah')

@section('content')
    <div class="mb-6">
        <a href="{{ route('matakuliah.index') }}" class="text-blue-600 text-sm flex items-center gap-1 mb-4">← Kembali ke
            Mata Kuliah</a>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Detail Mata Kuliah</h1>
            <a href="{{ route('matakuliah.edit', $matakuliah->id_matakuliah) }}" class="btn-edit">Edit Mata Kuliah</a>
        </div>
    </div>

    <div class="card p-6 mb-6">
        <div class="flex items-center gap-5 mb-6">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#f0fdf4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#059669"
                    class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $matakuliah->nama_matakuliah }}</h2>
                <p style="font-family:monospace;color:#2563eb;font-weight:600">
                    MK{{ str_pad($matakuliah->id_matakuliah, 3, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Nama Mata Kuliah</p>
                <p class="font-bold text-gray-800">{{ $matakuliah->nama_matakuliah }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Kode MK</p>
                <p class="font-bold text-gray-800" style="font-family:monospace">
                    MK{{ str_pad($matakuliah->id_matakuliah, 3, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Jumlah SKS</p>
                <p class="text-3xl font-bold text-blue-600">{{ $matakuliah->sks }} <span
                        class="text-sm text-gray-400 font-normal">SKS</span></p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Program Studi</p>
                <p class="font-bold text-gray-800">{{ $matakuliah->jurusan->nama_jurusan ?? '-' }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Status</p>
                <span class="badge-a">Aktif</span>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Ditambahkan</p>
                <p class="font-bold text-gray-800">{{ $matakuliah->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>
@endsection