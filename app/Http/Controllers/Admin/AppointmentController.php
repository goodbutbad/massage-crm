<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['client', 'master', 'service'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->whereHas('client', fn($q) => $q->where('username', 'like', $term))
                  ->orWhereHas('master',  fn($q) => $q->where('username', 'like', $term));
        }

        $appointments = $query->paginate(10)->withQueryString();

        $stats = [
            'total'     => Appointment::count(),
            'pending'   => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
            'missed'    => Appointment::where('status', 'missed')->count(),
        ];

        return view('admin.appointments.index', compact('appointments', 'stats'));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Запись удалена.');
    }
}