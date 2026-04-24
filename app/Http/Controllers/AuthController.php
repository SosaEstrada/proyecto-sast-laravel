<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
  
    public function showRegister()
    {
        return view('auth.register');
    }

   
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'password' => $request->password // Se hashea automáticamente si tienes cast 'hashed'
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    
    public function showLogin()
    {
        return view('auth.login');
    }

   
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only('name', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'name' => 'Credenciales incorrectas'
        ])->withInput();
    }

   
    public function dashboard()
    {
        $totalUsers = User::count();
        $todayUsers = User::whereDate('created_at', today())->count();
        $latestUsers = User::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalUsers',
            'todayUsers',
            'latestUsers'
        ));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('register');
    }
}