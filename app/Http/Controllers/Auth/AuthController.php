<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function getLogin()
    {
        return view('auth.login');
    }
    public function getRegister()
    {
        return view('auth.register');
    }
    public function postLogin(Request $request)
    {
       $credentials = $request->validate([
            'email'    => 'required|string', 
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('home');
        }

        return redirect()->back()->with('error', 'Invalid credentials');
    }
    public function postRegister(Request $request)
    {
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'username'     => 'required|string|max:255|unique:users,username',
            'email'        => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20|unique:users,phone_number',
            'password'     => 'required|string|min:8',
        ]);
         
         $user = User::create($validated);

        Auth::login($user);

        return redirect()->route('home');
    }
    public function postLogout(Request $request)
    {
      Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
