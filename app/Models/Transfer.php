<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class Transfer extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    public function referringDoctor()
    {
        return $this->belongsTo(Doctor::class, 'referring_doctor_id')->withTrashed();
    }
    public function receivingDoctor()
    {
        return $this->belongsTo(Doctor::class, 'receiving_doctor_id')->withTrashed();
    }
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id')->withTrashed();
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }


}
