@extends('layouts.app')
@section('title', 'Detail Jurusan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('jurusan.index') }}" class="text-blue-600 text-sm flex items-center gap-1 mb-4">← Kembali ke
            Jurusan</a>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Detail Jurusan</h1>
            <a href="{{ route('jurusan.edit', $jurusan->id_jurusan) }}" class="btn-edit">Edit Jurusan</a>
        </div>
    </div>

    {{-- Info Utama --}}
    <div class="card p-6 mb-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background:#eff6ff">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#2563eb"
                    class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $jurusan->nama_jurusan }}</h2>
                <span
                    class="{{ $jurusan->akreditasi === 'A' ? 'badge-a' : ($jurusan->akreditasi === 'B' ? 'badge-b' : 'badge-c') }}">
                    Akreditasi {{ $jurusan->akreditasi }}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div style="background:#f8faff;border-radius:12px;padding:16px;text-align:center">
                <p class="text-3xl font-bold text-blue-600">{{ $jurusan->mahasiswas->count() }}</p>
                <p class="text-gray-500 text-sm mt-1">Total Mahasiswa</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px;text-align:center">
                <p class="text-3xl font-bold text-blue-600">{{ $jurusan->matakuliahs->count() }}</p>
                <p class="text-gray-500 text-sm mt-1">Total Mata Kuliah</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px;text-align:center">
                <p class="text-3xl font-bold text-blue-600">{{ $jurusan->matakuliahs->sum('sks') }}</p>
                <p class="text-gray-500 text-sm mt-1">Total SKS</p>
            </div>
        </div>
    </div>

    {{-- Daftar Mahasiswa --}}
    <div class="card overflow-hidden mb-6">
        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Daftar Mahasiswa</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurusan->mahasiswas as $i => $m)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td style="font-family:monospace;font-weight:600;color:#2563eb">{{ $m->nim }}</td>
                        <td class="font-semibold">{{ $m->nama }}</td>
                        <td style="color:#9ca3af;font-size:13px">{{ $m->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#9ca3af;padding:30px">Belum ada mahasiswa di jurusan ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Daftar Matakuliah --}}
    <div class="card overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Daftar Mata Kuliah</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurusan->matakuliahs as $i => $mk)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td style="font-family:monospace;font-weight:600;color:#2563eb">
                            MK{{ str_pad($mk->id_matakuliah, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="font-semibold">{{ $mk->nama_matakuliah }}</td>
                        <td><span
                                style="background:#eff6ff;color:#2563eb;padding:2px 10px;border-radius:20px;font-size:13px;font-weight:700">{{ $mk->sks }}
                                SKS</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#9ca3af;padding:30px">Belum ada mata kuliah di jurusan
                            ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection