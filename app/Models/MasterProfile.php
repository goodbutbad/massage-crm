<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterProfile extends Model
{
    protected $table = 'master_profiles';

    protected $fillable = [
        'user_id',
        'bio',
        'experience_years',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
