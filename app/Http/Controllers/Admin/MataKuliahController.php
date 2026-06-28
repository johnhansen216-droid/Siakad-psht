<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMataKuliahRequest;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $mataKuliah = MataKuliah::with('programStudi')
            ->when($search, function ($query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })->orderBy('program_studi_id')->orderBy('semester')->orderBy('kode')->paginate(10);

        return view('admin.mata-kuliah.index', compact('mataKuliah', 'search'));
    }

    public function create()
    {
        $programStudi = ProgramStudi::with('fakultas')->orderBy('nama')->get();

        return view('admin.mata-kuliah.create', compact('programStudi'));
    }

    public function store(StoreMataKuliahRequest $request)
    {
        MataKuliah::create($request->validated());

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        $programStudi = ProgramStudi::with('fakultas')->orderBy('nama')->get();

        return view('admin.mata-kuliah.edit', compact('mataKuliah', 'programStudi'));
    }

    public function update(StoreMataKuliahRequest $request, MataKuliah $mataKuliah)
    {
        $mataKuliah->update($request->validated());

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil diupdate.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();

        return redirect()
            ->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
