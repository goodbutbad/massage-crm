<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentReport extends Model
{
    protected $table = 'appointment_reports';
    protected $fillable = [
        'appointment_id',
        'payment_type',
        'payment_proof',
        'notes',
        'amount'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}