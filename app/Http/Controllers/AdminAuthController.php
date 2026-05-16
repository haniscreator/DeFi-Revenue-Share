<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Process login with hard‑coded credentials.
     */
    public function login(Request $request)
    {
        $email    = $request->input('email');
        $password = $request->input('password');

        if ($email === 'admin@gmail.com' && $password === '123456789') {
            $request->session()->put('admin_logged_in', true);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['Invalid credentials']);
    }
}
?>
