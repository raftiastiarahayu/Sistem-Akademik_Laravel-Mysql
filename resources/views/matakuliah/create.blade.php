@extends('layouts.app')
@section('title', 'Tambah Mata Kuliah')

@section('content')
    <div class="mb-6">
        <a href="{{ route('matakuliah.index') }}" class="text-blue-600 text-sm flex items-center gap-1 mb-4">← Kembali ke
            Mata Kuliah</a>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Mata Kuliah</h1>
    </div>

    <div class="card p-8" style="max-width:560px">
        <form method="POST" action="{{ route('matakuliah.store') }}">
            @csrf
            <div class="mb-5">
                <label>Nama Mata Kuliah</label>
                <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah') }}"
                    placeholder="cth: Algoritma dan Pemrograman">
                @error('nama_matakuliah')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-5">
                <label>Jumlah SKS</label>
                <select name="sks">
                    <option value="">-- Pilih SKS --</option>
                    @foreach([1, 2, 3, 4, 5, 6] as $s)
                        <option value="{{ $s }}" {{ old('sks') == $s ? 'selected' : '' }}>{{ $s }} SKS</option>
                    @endforeach
                </select>
                @error('sks')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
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
            <button type="submit" class="btn-primary w-full" style="padding:12px">Simpan Mata Kuliah</button>
        </form>
    </div>
@endsection