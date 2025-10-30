<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Redirect based on role
            if ($user->is_admin) {
                return redirect()->intended('/admin');
            } else {
                return redirect()->intended('/buku');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function createAdmin()
    {
        // Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@perpus.com',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Create Giblar (Anggota)
        User::create([
            'name' => 'Giblar',
            'email' => 'giblar@gmail.com',
            'password' => Hash::make('12345678'),
            'is_admin' => false,
        ]);

        return 'Admin dan Giblar created!';
    }
}
