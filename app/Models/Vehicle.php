<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $guarded = [];

    public function chassis()
    {
        return $this->belongsTo(Chassis::class, 'chassis_id');
    }

    public function drivetrain()
    {
        return $this->belongsTo(Drivetrain::class, 'drivetrain_id');
    }

    public function steering()
    {
        return $this->belongsTo(Steering::class, 'steering_id');
    }

    public function wheels()
    {
        return $this->belongsTo(Wheels::class, 'wheels_id');
    }

    public function seats()
    {
        return $this->belongsTo(Seats::class, 'seats_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
