<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{


public function index()
{
    $master = Auth::user()->load(['masterProfile', 'services.category']);
 
    return view('master.profile.index', compact('master'));
}
 
public function settings()
{
    $master = Auth::user();
 
    return view('master.profile.settings', compact('master'));
}
 
public function updateSettings(Request $request)
{
    $user = Auth::user();
 
    $request->validate([
        'first_name'   => ['required', 'string', 'max:255'],
        'last_name'    => ['required', 'string', 'max:255'],
        'phone_number' => ['required', 'string', 'max:20', 'unique:users,phone_number,' . $user->id],
        'email'        => ['required', 'email', 'unique:users,email,' . $user->id],
        'username'     => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
    ]);
 
    $user->update($request->only(['first_name', 'last_name', 'phone_number', 'email', 'username']));
 
    return back()->with('success', 'Данные успешно обновлены.');
}
}