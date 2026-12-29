<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
    'pet_id',
    'service_id',
    'owner_name',
    'owner_phone',
    'owner_email',
    'appointment_date',
    'appointment_time',
    'status',
    'notes',
];

protected $casts = [
    'appointment_date' => 'date',
];

public function pet()
{
    return $this->belongsTo(Pet::class);
}

public function service()
{
    return $this->belongsTo(Service::class);
}
}
