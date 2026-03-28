<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\MasterTimePoint;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Service::with(['category', 'difficulty'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($request->filled('category')) {
            $query->where('category_id', (int) $request->input('category'));
        }

        if ($request->filled('search')) {
            $term = '%' . $request->input('search') . '%';
            $query->where(fn($q) =>
                $q->where('name', 'like', $term)
                  ->orWhere('description', 'like', $term)
            );
        }

        $services = $query->get();

        $stats = cache()->remember('services_stats', 3600, fn() => [
            'services_count' => Service::where('is_active', true)->count(),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'html'  => view('client.services._cards', compact('services'))->render(),
                'count' => $services->count(),
            ]);
        }

        return view('client.services.index', compact('services', 'categories', 'stats'));
    }

    public function show(Service $service)
    {
        $service->load(['category', 'difficulty']);

        $masters = $service->masters()
            ->with(['masterProfile', 'masterTimePoints'])
            ->get();

        return view('client.services.show', compact('service', 'masters'));
    }

    public function slots(Request $request)
    {
        $request->validate([
            'master_id'  => ['required', 'integer', 'exists:users,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'date'       => ['required', 'date', 'after_or_equal:today'],
        ]);

        $date     = Carbon::parse($request->date);
        $isToday  = $date->isToday();
        $now      = Carbon::now();
        $weekday  = (int) $date->format('w'); // 0=Вс, 1=Пн ... 6=Сб
        $duration = Service::findOrFail($request->service_id)->duration;

        // Рабочие блоки мастера в этот день (теперь у каждого есть start_time и end_time)
        $timePoints = MasterTimePoint::where('master_id', $request->master_id)
            ->where('weekday', $weekday)
            ->orderBy('start_time')
            ->get(['start_time', 'end_time', 'break_after']);

        if ($timePoints->isEmpty()) {
            return response()->json([
                'slots'   => [],
                'message' => 'Мастер не работает в этот день',
            ]);
        }

        // Занятые слоты на эту дату (только confirmed/pending — не cancelled/completed)
        $booked = Appointment::where('master_id', $request->master_id)
            ->where('date', $date->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('time')
            ->map(fn($t) => substr($t, 0, 5))
            ->toArray();

        // Генерируем слоты с шагом $duration внутри каждого рабочего блока
        $slots = [];

        foreach ($timePoints as $block) {
            $current   = Carbon::createFromTimeString($block->start_time);
            $blockEnd  = Carbon::createFromTimeString($block->end_time);
            $lastStart = $blockEnd->copy()->subMinutes($duration);

            $step = $duration + ($block->break_after ?? 0);

            while ($current->lte($lastStart)) {
                $time = $current->format('H:i');

                // Если сегодня — пропускаем уже прошедшее время
                if (!$isToday || $current->gt($now)) {
                    $slots[] = [
                        'time'      => $time,
                        'available' => !in_array($time, $booked),
                    ];
                }

                $current->addMinutes($step);
            }
        }

        return response()->json(['slots' => $slots]);
    }

}