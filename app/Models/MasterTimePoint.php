<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterTimePoint extends Model
{
    protected $fillable = ['master_id', 'weekday', 'break_after', 'start_time', 'end_time'];

    public function master()
    {
        return $this->belongsTo(User::class, 'master_id');
    }
}
