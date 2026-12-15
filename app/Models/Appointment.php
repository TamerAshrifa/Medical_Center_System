<?php

namespace App\Models;

use App\Enums\AppointmentStatusEnum;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class Appointment extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];

    protected function casts(): array
    {
        return [
            'datetime' => 'datetime:Y-m-d H:i',
            'status' => AppointmentStatusEnum::class,
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function visit()
    {
        return $this->hasOne(Visit::class, 'appointment_id');
    }

    public function transfer()
    {
        return $this->hasOne(Transfer::class, 'appointment_id');
    }

}
