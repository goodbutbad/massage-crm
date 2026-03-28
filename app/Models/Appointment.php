<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';
    protected $fillable = [
        'client_id',
        'master_id',
        'service_id',
        'status',
        'service_price',
        'service_duration',
        'date',
        'time',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function master()
    {
        return $this->belongsTo(User::class, 'master_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Модель Appointment
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'Ожидает',
            'completed' => 'Завершено',
            'confirmed' => 'Подтверждено',
            'cancelled' => 'Отменено',
            'missed'    => 'Пропущено',
            default     => $this->status,
        };
    }

    public function getStatusClassAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'upcoming',
            'completed' => 'completed',
            'confirmed' => 'confirmed',
            'cancelled' => 'cancelled',
            'missed'    => 'missed',
            default     => 'upcoming',
        };
    }
}
