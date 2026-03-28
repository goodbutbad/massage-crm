<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentReport;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // ── KPI ───────────────────────────────────────────────
        $stats = [
            'clients'          => User::where('role', 'user')->count(),
            'masters'          => User::where('role', 'master')->count(),
            'appointments_today' => Appointment::whereDate('date', $today)->count(),
            'appointments_month' => Appointment::whereMonth('date', now()->month)
                                               ->whereYear('date', now()->year)->count(),
            'income_month'     => AppointmentReport::whereMonth('created_at', now()->month)
                                                   ->whereYear('created_at', now()->year)
                                                   ->sum('amount'),
        ];

        // ── График: доход по дням текущего месяца ─────────────
        $incomeByDay = AppointmentReport::selectRaw('DATE(created_at) as day, SUM(amount) as total')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        // ── Популярные услуги (топ 5 по завершённым записям) ──
        $topServices = Service::withCount(['masters as bookings_count' => function ($q) {
                $q->join('appointments', 'appointments.master_id', '=', 'master_service.master_id')
                  ->where('appointments.status', 'completed')
                  ->whereColumn('appointments.service_id', 'master_service.service_id');
            }])
            ->orderByDesc('bookings_count')
            ->limit(5)
            ->get();

        // Простой вариант если withCount слишком сложен:
        $topServices = Service::select('services.id', 'services.name')
            ->join('appointments', 'appointments.service_id', '=', 'services.id')
            ->where('appointments.status', 'completed')
            ->selectRaw('services.id, services.name, COUNT(appointments.id) as bookings_count')
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('bookings_count')
            ->limit(5)
            ->get();

        $totalBookings = $topServices->sum('bookings_count') ?: 1;

        // ── Последние 5 записей ────────────────────────────────
        $recentAppointments = Appointment::with(['client', 'master', 'service'])
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->limit(5)
            ->get();

        // ── Активность мастеров сегодня ────────────────────────
        $mastersActivity = User::where('role', 'master')
            ->with(['masterProfile'])
            ->withCount([
                'masterAppointments as today_count' => fn($q) =>
                    $q->whereDate('date', $today)->whereIn('status', ['pending','confirmed','completed']),
                'masterAppointments as completed_total' => fn($q) =>
                    $q->where('status', 'completed'),
            ])
            ->orderByDesc('today_count')
            ->limit(4)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'incomeByDay',
            'topServices',
            'totalBookings',
            'recentAppointments',
            'mastersActivity'
        ));
    }
}