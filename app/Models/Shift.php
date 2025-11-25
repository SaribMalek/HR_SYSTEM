<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'grace_period',
    ];

    public function userShifts()
    {
        return $this->hasMany(UserShift::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_shifts')
            ->withPivot('effective_date')
            ->withTimestamps();
    }
}
