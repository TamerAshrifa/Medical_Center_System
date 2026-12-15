<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class Visit extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    protected function casts(): array
    {
        return [
            'actual_time' => 'datetime:H:i',
        ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    public function medicalRecordAccesses()
    {
        return $this->hasMany(MedicalRecordAccess::class, 'visit_id');
    }


}
