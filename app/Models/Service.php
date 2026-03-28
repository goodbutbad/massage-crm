<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category_id',
        'difficulty_id',
        'name',
        'icon',
        'description',
        'duration',
        'price',
        'original_price',
        'is_active',
        'sort_order',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function difficulty()
    {
        return $this->belongsTo(ServiceDifficulty::class, 'difficulty_id');
    }

    public function masters()
    {
        return $this->belongsToMany(User::class, 'master_service', 'service_id', 'master_id');
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }


   
}
