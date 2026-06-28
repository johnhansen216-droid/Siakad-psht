<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $mahasiswa = Mahasiswa::with(['user', 'programStudi', 'dosenWali'])
            ->when($search, function ($query) use ($search) {
                $query->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })->orderBy('nama')->paginate(10);

        return view('admin.mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function create()
    {
        $programStudi = ProgramStudi::orderBy('nama')->get();
        $dosen = Dosen::orderBy('nama')->get();

        return view('admin.mahasiswa.create', compact('programStudi', 'dosen'));
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $user = User::create([
            'username' => $request->nim,
            'name' => $request->nama,
            'email' => $request->email ?? $request->nim.'@siakad.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create($request->validated() + ['user_id' => $user->id]);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan. Akun login: username '.$user->username.', password: password');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $programStudi = ProgramStudi::orderBy('nama')->get();
        $dosen = Dosen::orderBy('nama')->get();

        return view('admin.mahasiswa.edit', compact('mahasiswa', 'programStudi', 'dosen'));
    }

    public function update(StoreMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($request->validated());

        $mahasiswa->user->update([
            'name' => $request->nama,
        ]);

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil diupdate.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil dihapus.');
    }
}
