<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDosenRequest;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $dosen = Dosen::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('nidn', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })->orderBy('nama')->paginate(10);

        return view('admin.dosen.index', compact('dosen', 'search'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(StoreDosenRequest $request)
    {
        $user = User::create([
            'username' => $request->nidn,
            'name' => $request->nama,
            'email' => $request->email ?? $request->nidn.'@siakad.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        Dosen::create($request->validated() + ['user_id' => $user->id]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Dosen berhasil ditambahkan. Akun login: username '.$user->username.', password: password');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(StoreDosenRequest $request, Dosen $dosen)
    {
        $dosen->update($request->validated());

        $dosen->user->update([
            'name' => $request->nama,
        ]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Dosen berhasil diupdate.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Dosen berhasil dihapus.');
    }
}
