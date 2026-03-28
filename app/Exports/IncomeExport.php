<?php

namespace App\Exports;

use App\Models\AppointmentReport;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IncomeExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(
        private Carbon $from,
        private Carbon $to
    ) {}

    public function collection()
    {
        return AppointmentReport::with(['appointment.master', 'appointment.service', 'appointment.client'])
            ->whereBetween('created_at', [$this->from, $this->to])
            ->orderBy('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Дата',
            'Клиент',
            'Мастер',
            'Услуга',
            'Длительность (мин)',
            'Способ оплаты',
            'Сумма (₽)',
            'Заметки',
        ];
    }

    public function map($report): array
    {
        return [
            $report->id,
            Carbon::parse($report->created_at)->format('d.m.Y H:i'),
            $report->appointment->client->full_name ?? '—',
            $report->appointment->master->full_name ?? '—',
            $report->appointment->service->name ?? '—',
            $report->appointment->service->duration ?? '—',
            $report->payment_type === 'cash' ? 'Наличные' : 'Перевод',
            $report->amount,
            $report->notes ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}