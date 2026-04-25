@extends('layouts.app')
@section('title', 'Data Mahasiswa')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Mahasiswa</h1>
            <p class="text-gray-500 text-sm">Kelola data mahasiswa terdaftar</p>
        </div>
        <a href="{{ route('mahasiswa.create') }}" class="btn-primary">+ Tambah Mahasiswa</a>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    <div class="card p-6 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIM..."
                style="max-width:300px">
            <button type="submit" class="btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('mahasiswa.index') }}" class="btn-primary" style="background:#6b7280">Reset</a>
            @endif
        </form>
    </div>

    <div class="card overflow-hidden">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Akreditasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswas as $i => $m)
                    <tr>
                        <td>{{ $mahasiswas->firstItem() + $i }}</td>
                        <td style="font-family:monospace;font-weight:600;color:#2563eb">{{ $m->nim }}</td>
                        <td class="font-semibold">{{ $m->nama }}</td>
                        <td>{{ $m->jurusan->nama_jurusan ?? '-' }}</td>
                        <td>
                            @if($m->jurusan)
                                <span
                                    class="{{ $m->jurusan->akreditasi === 'A' ? 'badge-a' : ($m->jurusan->akreditasi === 'B' ? 'badge-b' : 'badge-c') }}">
                                    {{ $m->jurusan->akreditasi }}
                                </span>
                            @endif
                        </td>
                        <td class="flex gap-2">
                            <a href="{{ route('mahasiswa.show', $m->id_mahasiswa) }}" class="btn-lihat">Lihat</a>
                            <a href="{{ route('mahasiswa.edit', $m->id_mahasiswa) }}" class="btn-edit">Edit</a>
                            <form method="POST" action="{{ route('mahasiswa.destroy', $m->id_mahasiswa) }}"
                                onsubmit="return confirm('Yakin hapus mahasiswa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#9ca3af;padding:40px">Belum ada data mahasiswa</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $mahasiswas->withQueryString()->links() }}</div>
    </div>
@endsection