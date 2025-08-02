<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengguna;
use App\Models\Peran;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $roles = Peran::all(); // Ambil semua data peran dari database
        return view('auth.login', ['roles' => $roles]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role_id' => 'required|exists:peran,id_peran' // Pastikan role_id valid
        ]);

        // Cari user berdasarkan username, password (plain text), dan id_peran
        $user = Pengguna::where('username', $request->username)
                    ->where('password', $request->password)
                    ->where('id_peran', $request->role_id)
                    ->first();

        if ($user) {
            Auth::login($user);
            
            // Redirect berdasarkan nama_peran
            $roleName = $user->peran->nama_peran;
            return match ($roleName) {
                'Admin' => redirect()->route('admin.dashboard'),
                'Petugas Pendaftaran' => redirect()->route('pendaftaran.dashboard'),
                'Dokter' => redirect()->route('dokter.dashboard'),
                'Kasir' => redirect()->route('kasir.dashboard'),
                default => redirect('/')
            };
        }

        return back()->withErrors([
            'username' => 'Kombinasi username, password, dan role tidak valid.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}