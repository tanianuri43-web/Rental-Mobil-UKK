<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request)
    {
        // 1. Validasi Input (Username/Email dan Password)
        $credentials = $request->validate([
            // Laravel akan mencoba login dengan 'email' atau 'username' (jika field di DB ada)
            // Karena form Anda menggunakan nama field 'email', kita validasi sebagai email.
            'email' => ['required', 'string'], 
            'password' => ['required', 'string'],
        ]);

        // 2. Coba Lakukan Otentikasi
        if (Auth::attempt($credentials)) {
            // Regenerasi session untuk mencegah session hijacking
            $request->session()->regenerate();
            
            // 3. Logika Pengalihan (Redirect) berdasarkan Peran (Role)
            if (Auth::user()->role === 'admin') {
                // Pengalihan untuk Admin
                return redirect()->intended('/admin/report'); 
            }

            // Pengalihan untuk User Biasa
            return redirect()->intended('/user/dashboard'); 
        }

        // 4. Otentikasi Gagal
        return back()->withErrors([
            'email' => 'Kombinasi Email/Username dan Password tidak valid.',
        ])->onlyInput('email');
    }

    /**
     * Handle the logout process. (Opsional, tapi penting)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}