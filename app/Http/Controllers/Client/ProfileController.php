<?php

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
    $user = Auth::user()->load(['appointments.service', 'appointments.master']);

    $upcoming  = $user->appointments->whereIn('status', ['pending'])->count();
    $completed = $user->appointments->where('status', 'completed')->count();

    return view('client.profile.index', compact('user', 'upcoming', 'completed'));
}
    public function settings()
    {
        return view('client.profile.settings');
    }
    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:users,phone_number,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
        ]);

        $user->update($validatedData);

        return redirect()->route('profile')->with('success', 'Настройки профиля обновлены.');
    }
}
