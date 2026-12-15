<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class DoctorUnavailability extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
    public function unavailability()
    {
        return $this->belongsTo(Unavailability::class, 'unavailability_id');
    }

}
