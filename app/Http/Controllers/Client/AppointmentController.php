<?php

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Master;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AppointmentController extends Controller
{
    public function book(Request $request)
    {
        $request->validate([
            'master_id'  => ['required', 'integer', 'exists:users,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'date'       => ['required', 'date', 'after_or_equal:today'],
            'time'       => ['required', 'date_format:H:i'],
        ]);

        $clientId    = Auth::id();
        $slotTime    = $request->time . ':00';
        $duration    = Service::findOrFail($request->service_id)->duration;
        $slotStart   = Carbon::parse($request->date . ' ' . $slotTime);
        $slotEnd     = $slotStart->copy()->addMinutes($duration);
        $service     = Service::findOrFail($request->service_id);

        // 1. Слот уже занят у этого мастера
        $taken = Appointment::where('master_id', $request->master_id)
            ->where('date', $request->date)
            ->where('time', $slotTime)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($taken) {
            return response()->json([
                'success' => false,
                'message' => 'Этот слот уже занят, выберите другое время.',
            ], 422);
        }

        // 2. У клиента уже есть запись в пересекающееся время (у любого мастера)
        $conflict = Appointment::where('client_id', $clientId)
            ->where('date', $request->date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->with('service')
            ->get()
            ->first(function ($appointment) use ($slotStart, $slotEnd) {
                $existStart = Carbon::parse($appointment->date . ' ' . $appointment->time);
                $existEnd   = $existStart->copy()->addMinutes($appointment->service->duration);
                // Пересечение: новый слот начинается до конца существующего
                // и заканчивается после начала существующего
                return $slotStart->lt($existEnd) && $slotEnd->gt($existStart);
            });

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'У вас уже есть запись в это время.',
            ], 422);
        }

        // 3. Лимит активных броней — не более 5
        $activeCount = Appointment::where('client_id', $clientId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        if ($activeCount >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'У вас слишком много активных записей. Дождитесь завершения или отмените лишние.',
            ], 422);
        }


        Appointment::create([
            'client_id'  => $clientId,
            'master_id'  => $request->master_id,
            'service_id' => $request->service_id,
            'date'       => $request->date,
            'time'       => $slotTime,
            'status'     => 'pending',
            'service_price' => $service->price,
            'service_duration' => $service->duration,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Запись успешно создана!',
        ]);
    }
}