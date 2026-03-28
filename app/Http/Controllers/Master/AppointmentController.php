<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AppointmentController extends Controller
{

    public function index()
{
    $master = Auth::user();
    $now    = Carbon::now();
    $today  = $now->toDateString();
 
    $base = Appointment::with(['client', 'service'])
        ->where('master_id', $master->id)
        ->where('status', 'pending');
 
    // 1. Предстоящие — дата >= сегодня и время ещё не прошло
    $upcoming = (clone $base)
        ->where(fn($q) =>
            $q->where('date', '>', $today)
              ->orWhere(fn($q2) =>
                  $q2->where('date', $today)
                     ->where('time', '>', $now->format('H:i:s'))
              )
        )
        ->orderBy('date')
        ->orderBy('time')
        ->get();
 
    // 2. Возможно опаздывают — сегодня, время прошло от 10 до 60 мин назад
    $lateFrom = $now->copy()->subMinutes(60)->format('H:i:s');
    $lateTo   = $now->copy()->subMinutes(10)->format('H:i:s');
 
    $late = (clone $base)
        ->where('date', $today)
        ->whereBetween('time', [$lateFrom, $lateTo])
        ->orderBy('time')
        ->get();
 
    // 3. Просроченные — дата < сегодня, или сегодня но время > 60 мин назад
    $overdueLimit = $now->copy()->subMinutes(60)->format('H:i:s');
 
    $overdue = Appointment::with(['client', 'service'])
        ->where('master_id', $master->id)
        ->where('status', 'pending')
        ->where(fn($q) =>
            $q->where('date', '<', $today)
              ->orWhere(fn($q2) =>
                  $q2->where('date', $today)
                     ->where('time', '<', $overdueLimit)
              )
        )
        ->orderByDesc('date')
        ->orderByDesc('time')
        ->get();
 
    // 4. Подтверждённые — статус confirmed, сегодня
    $confirmed = Appointment::with(['client', 'service'])
        ->where('master_id', $master->id)
        ->where('status', 'confirmed')
        ->orderBy('date')
        ->orderBy('time')
        ->get();
 
    return view('master.profile.appointments', compact('upcoming', 'late', 'overdue', 'confirmed', 'now'));
}
    public function complete(Request $request, Appointment $appointment)
    {
        $this->authorizeMaster($appointment);

        $request->validate([
            'payment_type'  => ['required', 'in:cash,transfer'],
            'payment_proof' => ['required_if:payment_type,transfer', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'notes'         => ['nullable', 'string', 'max:1000'],
            'amount'        => ['required', 'numeric', 'min:0'],
        ]);

        $proofPath = null;
        if ($request->payment_type === 'transfer' && $request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $appointment->update(['status' => 'completed']);

        AppointmentReport::create([
            'appointment_id' => $appointment->id,
            'payment_type'   => $request->payment_type,
            'payment_proof'  => $proofPath,
            'notes'          => $request->notes,
            'amount'         => $request->amount,
        ]);

        return response()->json(['success' => true, 'message' => 'Запись завершена.']);
    }

    public function confirm(Appointment $appointment)
    {
        $this->authorizeMaster($appointment);

        $appointment->update([
            'status'       => 'confirmed',
            'confirmed_at' => Carbon::now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Приход клиента подтверждён.']);
    }

    public function miss(Appointment $appointment)
    {
        $this->authorizeMaster($appointment);

        $appointment->update(['status' => 'missed']);

        return response()->json(['success' => true, 'message' => 'Запись помечена как пропущенная.']);
    }

    private function authorizeMaster(Appointment $appointment): void
    {
        abort_if($appointment->master_id !== Auth::id(), 403);
    }
}