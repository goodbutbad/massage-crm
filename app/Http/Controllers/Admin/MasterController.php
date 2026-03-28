<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\MasterProfile;
use App\Models\MasterTimePoint; 
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MasterController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'master' )
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.masters.index', compact('users'));
    }

    public function create()
    {
        return view('admin.masters.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([...$data, 'role' => 'master']);
        

        return redirect()->route('admin.masters.index')
            ->with('success', 'Мастер создан');
    }

  

public function edit(User $master)
{
    $master->load([
        'masterProfile',
        'masterTimePoints',
        'services',
    ]);

    $services = Service::with(['category', 'difficulty'])
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    $attachedServiceIds = $master->services->pluck('id')->toArray();

    // Расписание: weekday => ['start' => '09:00', 'end' => '18:00', 'break' => 30]
    $schedule = $master->masterTimePoints
        ->keyBy('weekday')
        ->map(fn($point) => [
            'start' => substr($point->start_time, 0, 5),
            'end'   => substr($point->end_time,   0, 5),
            'break' => (int) $point->break_after,
        ]);

    return view('admin.masters.edit', [
        'master'             => $master,
        'profile'            => $master->masterProfile ?? new MasterProfile(),
        'weekdays'           => $this->weekdays,
        'schedule'           => $schedule,
        'services'           => $services,
        'attachedServiceIds' => $attachedServiceIds,
    ]);
}


// ── ТАКЖЕ обнови show() — он тоже использует start_time ───

public function show(User $master)
{
    $master->load([
        'masterProfile',
        'masterTimePoints',
        'services.category',
        'services.difficulty',
    ]);

    // weekday => ['start' => '09:00', 'end' => '18:00', 'break' => 30]
    $schedule = $master->masterTimePoints
        ->keyBy('weekday')
        ->map(fn($point) => [
            'start' => substr($point->start_time, 0, 5),
            'end'   => substr($point->end_time,   0, 5),
            'break' => (int) $point->break_after,
        ]);

    $hasProfile = $master->masterProfile !== null;

    return view('admin.masters.show', [
        'master'     => $master,
        'profile'    => $master->masterProfile,
        'weekdays'   => $this->weekdays,
        'schedule'   => $schedule,
        'hasProfile' => $hasProfile,
        'services'   => $master->services,
    ]);
}

    // ----------------------------------------------------------------
    // UPDATE
    // ----------------------------------------------------------------
    public function update(Request $request, User $master)
{
    $request->validate([
        'avatar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'bio'              => ['nullable', 'string', 'max:2000'],
        'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],

        'schedule'         => ['nullable', 'array'],
        'schedule.*.start' => ['required_with:schedule', 'date_format:H:i'],
        'schedule.*.end'   => ['required_with:schedule', 'date_format:H:i', 'after:schedule.*.start'],
        'schedule.*.break' => ['nullable', 'integer', 'min:0', 'max:60'],

        'service_ids'      => ['nullable', 'array'],
        'service_ids.*'    => ['integer', 'exists:services,id'],
    ]);

    DB::transaction(function () use ($request, $master) {

        // 1. Аватар
        if ($request->hasFile('avatar')) {
            if ($master->avatar_url) {
                Storage::disk('public')->delete($master->avatar_url);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $master->update(['avatar_url' => $path]);
        }

        // 2. Профиль мастера
        MasterProfile::updateOrCreate(
            ['user_id' => $master->id],
            [
                'bio'              => $request->input('bio'),
                'experience_years' => $request->input('experience_years', 0),
            ]
        );

        // 3. Расписание — полная замена
        MasterTimePoint::where('master_id', $master->id)->delete();

        $schedule = $request->input('schedule', []);

        if ($schedule) {
            $rows = [];
            foreach ($schedule as $weekday => $block) {
                if (empty($block['start']) || empty($block['end'])) continue;

                $rows[] = [
                    'master_id'   => $master->id,
                    'weekday'     => (int) $weekday,
                    'start_time'  => $block['start'],
                    'end_time'    => $block['end'],
                    'break_after' => (int) ($block['break'] ?? 0),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
            if ($rows) {
                MasterTimePoint::insert($rows);
            }
        }

        // 4. Услуги — sync pivot
        $master->services()->sync($request->input('service_ids', []));
    });

    return redirect()
        ->route('admin.masters.index')
        ->with('success', "Профиль мастера «{$master->full_name}» успешно обновлён.");
}


    // ----------------------------------------------------------------
    // DESTROY
    // ----------------------------------------------------------------
    public function destroy(User $master)
    {
        // Удаляем аватар с диска при удалении мастера
        if ($master->avatar_url) {
            Storage::disk('public')->delete($master->avatar_url);
        }

        $master->delete();

        return back()->with('success', 'Мастер удалён');
    }

        private array $weekdays = [
        1 => 'Понедельник',
        2 => 'Вторник',
        3 => 'Среда',
        4 => 'Четверг',
        5 => 'Пятница',
        6 => 'Суббота',
        0 => 'Воскресенье',
    ];
}