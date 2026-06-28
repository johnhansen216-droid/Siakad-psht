<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTahunAkademikRequest;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $tahunAkademik = TahunAkademik::when($search, function ($query) use ($search) {
            $query->where('tahun', 'like', "%{$search}%")
                ->orWhere('semester', 'like', "%{$search}%");
        })->orderBy('tahun', 'desc')->orderBy('semester')->paginate(10);

        return view('admin.tahun-akademik.index', compact('tahunAkademik', 'search'));
    }

    public function create()
    {
        return view('admin.tahun-akademik.create');
    }

    public function store(StoreTahunAkademikRequest $request)
    {
        TahunAkademik::create($request->validated());

        return redirect()
            ->route('admin.tahun-akademik.index')
            ->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function edit(TahunAkademik $tahunAkademik)
    {
        return view('admin.tahun-akademik.edit', compact('tahunAkademik'));
    }

    public function update(StoreTahunAkademikRequest $request, TahunAkademik $tahunAkademik)
    {
        $tahunAkademik->update($request->validated());

        return redirect()
            ->route('admin.tahun-akademik.index')
            ->with('success', 'Tahun akademik berhasil diupdate.');
    }

    public function destroy(TahunAkademik $tahunAkademik)
    {
        $tahunAkademik->delete();

        return redirect()
            ->route('admin.tahun-akademik.index')
            ->with('success', 'Tahun akademik berhasil dihapus.');
    }
}
