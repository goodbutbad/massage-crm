<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'username',
        'email',
        'avatar_url',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function masterProfile()
    {
        return $this->hasOne(MasterProfile::class);
    }
    public function services()
    {
        return $this->belongsToMany(Service::class, 'master_service', 'master_id', 'service_id');
    }
    public function timePoints()
    {
        return $this->hasMany(MasterTimePoint::class, 'master_id');
    }

    public function masterTimePoints()
    {
        return $this->timePoints();
    }
    public function appointments()
{
    return $this->hasMany(Appointment::class, 'client_id')
                ->with(['service', 'master'])
                ->orderBy('date', 'desc')
                ->orderBy('time', 'desc');
}
    public function masterAppointments()
    {
        return $this->hasMany(Appointment::class, 'master_id');
    }




    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function getFullNameAttribute(): string
{
    return "{$this->last_name} {$this->first_name}";
}
public function getMasterFullnameAttribute(): string
{
    return "{$this->first_name} {$this->last_name}";
}
public function getPhoneNumberAttribute($value)
{
    return $value ? str_replace(['(', ')', ' ', '-'], '', $value) : null;
}
public function getInitialsAttribute()
{
    return mb_substr($this->first_name ?? 'A', 0, 1) .
           mb_substr($this->last_name ?? 'A', 0, 1);
}
public function getShortNameAttribute()
{
    return $this->first_name ? mb_substr($this->first_name, 0, 1) . '. ' . $this->last_name : '';
}
public function getExperienceYearsAttribute()
{
    return $this->masterProfile ? $this->masterProfile->experience_years : 0;
}

}