<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $username = $credentials['username'];

        $user = User::where('username', $username)->first();

        if (! $user) {
            $mahasiswa = Mahasiswa::where('nim', $username)->first();
            if ($mahasiswa) {
                $user = $mahasiswa->user;
            }
        }

        if (! $user) {
            $dosen = Dosen::where('nidn', $username)->first();
            if ($dosen) {
                $user = $dosen->user;
            }
        }

        if (! $user || ! Auth::attempt([
            'username' => $user->username,
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {

            return back()->withErrors([
                'username' => 'Username/NIM/NIDN atau Password salah.',
            ])->onlyInput('username');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'dosen') {
            return redirect()->route('dosen.dashboard');
        }

        if ($user->role === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }

        Auth::logout();

        return redirect()->route('login');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
