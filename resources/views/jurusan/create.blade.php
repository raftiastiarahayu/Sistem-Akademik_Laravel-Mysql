@extends('layouts.app')
@section('title', 'Tambah Jurusan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('jurusan.index') }}" class="text-blue-600 text-sm flex items-center gap-1 mb-4">← Kembali ke
            Jurusan</a>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Jurusan</h1>
    </div>

    <div class="card p-8" style="max-width:560px">
        <form method="POST" action="{{ route('jurusan.store') }}">
            @csrf
            <div class="mb-5">
                <label>Nama Jurusan</label>
                <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan') }}"
                    placeholder="cth: Teknik Informatika">
                @error('nama_jurusan')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <div class="mb-6">
                <label>Akreditasi</label>
                <select name="akreditasi">
                    <option value="">-- Pilih Akreditasi --</option>
                    @foreach(['A', 'B', 'C'] as $ak)
                        <option value="{{ $ak }}" {{ old('akreditasi') === $ak ? 'selected' : '' }}>{{ $ak }}</option>
                    @endforeach
                </select>
                @error('akreditasi')<p style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary w-full" style="padding:12px">Simpan Jurusan</button>
        </form>
    </div>
@endsection