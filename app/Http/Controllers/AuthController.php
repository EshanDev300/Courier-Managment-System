<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class AuthController
 * 
 * Handles the administrative and customer authentications dynamically 
 * scaling the native Laravel session handlers.
 */
class AuthController extends Controller
{
    /**
     * Algorithm 1: Execute User Authentication Validation
     * 
     * Validates incoming credentials against the 'users' schema.
     * Generates a dynamic session tracking cookie on success and branches router.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticate(Request $request)
    {
        // 1. Sanitize payload against SQL Injection vectors
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Query BCrypt algorithm in database core
        if (Auth::attempt($credentials)) {
            // 3. Regen session to defeat fixation attacks
            $request->session()->regenerate();
            
            // 4. Extract Role Matrix for Dashboard routing
            $role = Auth::user()->role;
            return redirect()->intended('/dashboard/' . $role);
        }

        // 5. Hard Bounce unauthorized pings with error message
        return back()->withErrors([
            'email' => 'The provided credentials do not match our secure records.',
        ])->onlyInput('email');
    }
    
    /**
     * Execute Session Termination
     * Invokes Laravel native guard obliteration methods.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}
