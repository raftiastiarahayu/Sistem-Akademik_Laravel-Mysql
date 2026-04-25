@extends('layouts.app')
@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="mb-6">
        <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 text-sm flex items-center gap-1 mb-4">← Kembali ke
            Mahasiswa</a>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Detail Mahasiswa</h1>
            <a href="{{ route('mahasiswa.edit', $mahasiswa->id_mahasiswa) }}" class="btn-edit">Edit Mahasiswa</a>
        </div>
    </div>

    <div class="card p-6 mb-6">
        <div class="flex items-center gap-5 mb-6">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#f5f3ff">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#7c3aed"
                    class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $mahasiswa->nama }}</h2>
                <p style="font-family:monospace;color:#2563eb;font-weight:600;font-size:15px">{{ $mahasiswa->nim }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Nama Lengkap</p>
                <p class="font-bold text-gray-800">{{ $mahasiswa->nama }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">NIM</p>
                <p class="font-bold text-gray-800" style="font-family:monospace">{{ $mahasiswa->nim }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Program Studi</p>
                <p class="font-bold text-gray-800">{{ $mahasiswa->jurusan->nama_jurusan ?? '-' }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Akreditasi Jurusan</p>
                @if($mahasiswa->jurusan)
                    <span
                        class="{{ $mahasiswa->jurusan->akreditasi === 'A' ? 'badge-a' : ($mahasiswa->jurusan->akreditasi === 'B' ? 'badge-b' : 'badge-c') }}">
                        {{ $mahasiswa->jurusan->akreditasi }}
                    </span>
                @else
                    <p class="text-gray-400">-</p>
                @endif
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Terdaftar Sejak</p>
                <p class="font-bold text-gray-800">{{ $mahasiswa->created_at->format('d M Y') }}</p>
            </div>
            <div style="background:#f8faff;border-radius:12px;padding:16px">
                <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Terakhir Diperbarui</p>
                <p class="font-bold text-gray-800">{{ $mahasiswa->updated_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Mata kuliah dari jurusan yang sama --}}
    @if($mahasiswa->jurusan)
        <div class="card overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Mata Kuliah di {{ $mahasiswa->jurusan->nama_jurusan }}</h3>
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
                    @forelse($mahasiswa->jurusan->matakuliahs as $i => $mk)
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
                            <td colspan="4" style="text-align:center;color:#9ca3af;padding:30px">Belum ada mata kuliah</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
@endsection