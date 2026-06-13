<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'login' => 'required|string',
                'password' => 'required|string'
            ]);

            // Query user by username or email
            $user = User::where('username', $data['login'])
                ->orWhere('email', $data['login'])
                ->first();

            // Check if user exists and password is correct
            if (!$user || !Hash::check($data['password'], $user->password)) {
                return back()
                    ->withErrors(['login' => 'Username atau password tidak valid.'])
                    ->withInput();
            }

            // Check if user account is active (null-safe)
            if (($user->status ?? null) !== 'aktif') {
                return back()
                    ->withErrors(['login' => 'Akun Anda tidak aktif. Hubungi administrator.'])
                    ->withInput();
            }

            // Set session
            session([
                'user_id' => $user->id,
                'role' => $user->role,
                'last_activity' => now()
            ]);

            return redirect()->route($user->role . '.dashboard');

        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());
            return back()
                ->withErrors(['login' => 'Terjadi kesalahan saat login. Silakan coba lagi.'])
                ->withInput();
        }
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
