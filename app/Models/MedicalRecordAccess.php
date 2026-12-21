<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;
use App\Traits\HasActiveState;

class MedicalRecordAccess extends Model
{
    use HasStandardTimestamps, HasActiveState;

    protected $guarded = [
        "id",
    ];
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id')->withTrashed();
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'can_accessed_by_doctor_id')->withTrashed();
    }
}
