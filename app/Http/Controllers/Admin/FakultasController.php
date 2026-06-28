<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFakultasRequest;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class FakultasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $fakultas = Fakultas::when($search, function ($query) use ($search) {
            $query->where('kode', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%");
        })->orderBy('kode')->paginate(10);

        return view('admin.fakultas.index', compact('fakultas', 'search'));
    }

    public function create()
    {
        return view('admin.fakultas.create');
    }

    public function store(StoreFakultasRequest $request)
    {
        Fakultas::create($request->validated());

        return redirect()
            ->route('admin.fakultas.index')
            ->with('success', 'Fakultas berhasil ditambahkan.');
    }

    public function edit(Fakultas $fakulta)
    {
        return view('admin.fakultas.edit', compact('fakulta'));
    }

    public function update(StoreFakultasRequest $request, Fakultas $fakulta)
    {
        $fakulta->update($request->validated());

        return redirect()
            ->route('admin.fakultas.index')
            ->with('success', 'Fakultas berhasil diupdate.');
    }

    public function destroy(Fakultas $fakulta)
    {
        $fakulta->delete();

        return redirect()
            ->route('admin.fakultas.index')
            ->with('success', 'Fakultas berhasil dihapus.');
    }
}
