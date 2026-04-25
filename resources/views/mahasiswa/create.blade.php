@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="mb-6">
        <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 text-sm flex items-center gap-1 mb-4">← Kembali ke
            Mahasiswa</a>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Mahasiswa</h1>
    </div>

    <div class="card p-8" style="max-width:560px">
        <form method="POST" action="{{ route('mahasiswa.store') }}">
            @csrf
            <div class="mb-5">
                <label>NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" placeholder="cth: 123456789">
                @error('nim')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-5">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="cth: Budi Santoso">
                @error('nama')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-6">
                <label>Jurusan</label>
                <select name="id_jurusan">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($jurusans as $j)
                        <option value="{{ $j->id_jurusan }}" {{ old('id_jurusan') == $j->id_jurusan ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jurusan')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary w-full" style="padding:12px">Simpan Mahasiswa</button>
        </form>
    </div>
@endsection