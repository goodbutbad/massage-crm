<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppointmentReport;
use App\Exports\IncomeExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'month');

        [$from, $to] = $this->periodRange($period);

        // Базовый запрос за период
        $reports = AppointmentReport::with(['appointment.master', 'appointment.service', 'appointment.client'])
            ->whereBetween('created_at', [$from, $to])
            ->orderByDesc('created_at')
            ->get();

        // Сводная статистика
        $stats = [
            'total'        => $reports->sum('amount'),
            'count'        => $reports->count(),
            'avg'          => $reports->count() ? round($reports->avg('amount')) : 0,
            'cash'         => $reports->where('payment_type', 'cash')->sum('amount'),
            'transfer'     => $reports->where('payment_type', 'transfer')->sum('amount'),
        ];

        // График по дням — сумма за каждый день периода
        $chartData = $reports
            ->groupBy(fn($r) => Carbon::parse($r->created_at)->format('d.m'))
            ->map(fn($group) => $group->sum('amount'))
            ->sortKeys();

        return view('admin.incomes.index', compact('reports', 'stats', 'chartData', 'period', 'from', 'to'));
    }

    public function export(Request $request)
    {
        $period = $request->input('period', 'month');
        [$from, $to] = $this->periodRange($period);

        $filename = "income_{$period}_" . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new IncomeExport($from, $to), $filename);
    }

    private function periodRange(string $period): array
    {
        return match($period) {
            'week'  => [now()->startOfWeek(), now()->endOfWeek()],
            'year'  => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfMonth(), now()->endOfMonth()], // month
        };
    }
}