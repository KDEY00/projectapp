<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Temporary hardcoded credentials
        if ($request->username === 'kk' && $request->password === '1234') {
            // Set session
            // $request->session()->put('logged_in', true);

            // Redirect to main app screen (user.index)
            return redirect()->route('user.index');
        }

        return back()->withErrors(['username' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('logged_in');
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}
