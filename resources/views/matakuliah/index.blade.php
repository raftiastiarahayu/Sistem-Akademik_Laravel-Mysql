@extends('layouts.app')
@section('title', 'Data Mata Kuliah')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Mata Kuliah</h1>
            <p class="text-gray-500 text-sm">Kelola mata kuliah per jurusan</p>
        </div>
        <a href="{{ route('matakuliah.create') }}" class="btn-primary">+ Tambah Mata Kuliah</a>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    <div class="card p-6 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama mata kuliah..."
                style="max-width:300px">
            <button type="submit" class="btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('matakuliah.index') }}" class="btn-primary" style="background:#6b7280">Reset</a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matakuliahs as $i => $mk)
                    <tr>
                        <td>{{ $matakuliahs->firstItem() + $i }}</td>
                        <td style="font-family:monospace;font-weight:600;color:#2563eb">
                            MK{{ str_pad($mk->id_matakuliah, 3, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="font-semibold">{{ $mk->nama_matakuliah }}</td>
                        <td>
                            <span
                                style="background:#eff6ff;color:#2563eb;padding:2px 10px;border-radius:20px;font-size:13px;font-weight:700">
                                {{ $mk->sks }} SKS
                            </span>
                        </td>
                        <td>{{ $mk->jurusan->nama_jurusan ?? '-' }}</td>
                        <td><span class="badge-a">Aktif</span></td>
                        <td class="flex gap-2">
                            <a href="{{ route('matakuliah.show', $mk->id_matakuliah) }}" class="btn-lihat">Lihat</a>
                            <a href="{{ route('matakuliah.edit', $mk->id_matakuliah) }}" class="btn-edit">Edit</a>
                            <form method="POST" action="{{ route('matakuliah.destroy', $mk->id_matakuliah) }}"
                                onsubmit="return confirm('Yakin hapus mata kuliah ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#9ca3af;padding:40px">Belum ada data mata kuliah</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $matakuliahs->withQueryString()->links() }}</div>
    </div>
@endsection