<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

class MasterController extends Controller
{
    public function index(Request $request)
    {
        $masters = User::with(['services', 'masterProfile'])
            ->where('role', 'master')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('client.masters.index', compact('masters'));
    }
}
