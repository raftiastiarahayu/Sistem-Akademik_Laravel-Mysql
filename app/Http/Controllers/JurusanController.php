<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $query = Jurusan::withCount(['mahasiswas', 'matakuliahs']);
        if ($request->search) {
            $query->where('nama_jurusan', 'like', '%' . $request->search . '%');
        }
        $jurusans = $query->paginate(10);
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:10',
        ]);
        Jurusan::create($request->only('nama_jurusan', 'akreditasi'));
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:10',
        ]);
        $jurusan->update($request->only('nama_jurusan', 'akreditasi'));
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus!');
    }

    public function show(Jurusan $jurusan)
    {
        $jurusan->load(['mahasiswas', 'matakuliahs']);
        return view('jurusan.show', compact('jurusan'));
    }
}