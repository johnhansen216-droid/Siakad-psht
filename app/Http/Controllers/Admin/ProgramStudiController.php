<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramStudiRequest;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $programStudi = ProgramStudi::with('fakultas')
            ->when($search, function ($query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })->orderBy('fakultas_id')->orderBy('kode')->paginate(10);

        return view('admin.program-studi.index', compact('programStudi', 'search'));
    }

    public function create()
    {
        $fakultas = Fakultas::orderBy('nama')->get();

        return view('admin.program-studi.create', compact('fakultas'));
    }

    public function store(StoreProgramStudiRequest $request)
    {
        ProgramStudi::create($request->validated());

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $programStudi)
    {
        $fakultas = Fakultas::orderBy('nama')->get();

        return view('admin.program-studi.edit', compact('programStudi', 'fakultas'));
    }

    public function update(StoreProgramStudiRequest $request, ProgramStudi $programStudi)
    {
        $programStudi->update($request->validated());

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil diupdate.');
    }

    public function destroy(ProgramStudi $programStudi)
    {
        $programStudi->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
