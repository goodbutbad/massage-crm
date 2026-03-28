<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceDifficulty extends Model
{
    protected $table = 'service_difficulties';

    protected $fillable = [
        'slug',
        'label',
        'icon',
        'css_class',
        'sort_order',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function getCssClassAttribute(): string
    {
        return match($this->slug) {
            'hard'   => 'hard',
            'medium' => 'medium',
            default  => 'easy',
        };
    }
}
