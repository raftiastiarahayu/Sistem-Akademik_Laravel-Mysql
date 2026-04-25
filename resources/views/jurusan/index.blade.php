@extends('layouts.app')
@section('title', 'Data Jurusan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Jurusan</h1>
            <p class="text-gray-500 text-sm">Kelola program studi yang tersedia</p>
        </div>
        <a href="{{ route('jurusan.create') }}" class="btn-primary">+ Tambah Jurusan</a>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    <div class="card p-6 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama jurusan..."
                style="max-width:300px">
            <button type="submit" class="btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('jurusan.index') }}" class="btn-primary" style="background:#6b7280">Reset</a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Jurusan</th>
                    <th>Akreditasi</th>
                    <th>Jml Mahasiswa</th>
                    <th>Jml Matakuliah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurusans as $i => $j)
                    <tr>
                        <td>{{ $jurusans->firstItem() + $i }}</td>
                        <td class="font-semibold">{{ $j->nama_jurusan }}</td>
                        <td>
                            <span
                                class="{{ $j->akreditasi === 'A' ? 'badge-a' : ($j->akreditasi === 'B' ? 'badge-b' : 'badge-c') }}">
                                {{ $j->akreditasi }}
                            </span>
                        </td>
                        <td>{{ $j->mahasiswas_count }} mahasiswa</td>
                        <td>{{ $j->matakuliahs_count }} matakuliah</td>
                        <td class="flex gap-2">
                            <a href="{{ route('jurusan.show', $j->id_jurusan) }}" class="btn-lihat">Lihat</a>
                            <a href="{{ route('jurusan.edit', $j->id_jurusan) }}" class="btn-edit">Edit</a>
                            <form method="POST" action="{{ route('jurusan.destroy', $j->id_jurusan) }}"
                                onsubmit="return confirm('Yakin hapus jurusan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#9ca3af;padding:40px">Belum ada data jurusan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $jurusans->withQueryString()->links() }}</div>
    </div>
@endsection