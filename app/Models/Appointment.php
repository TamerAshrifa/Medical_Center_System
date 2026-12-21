<?php

namespace App\Models;

use App\Enums\AppointmentStatusEnum;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;
use Illuminate\Database\Eloquent\Builder;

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

    /**
     * Pending appointments that are not expired yet (today or later), which is the same
     * definition of "expired" the appointments listings use. They block deleting the
     * patient / doctor they belong to.
     */
    public function scopeUpcomingPending(Builder $query): Builder
    {
        return $query
            ->where($this->qualifyColumn('status'), AppointmentStatusEnum::PENDING->value)
            ->where($this->qualifyColumn('datetime'), '>=', today());
    }

    // withTrashed on both: appointments are history and must stay readable after the patient / doctor is deleted
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id')->withTrashed();
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id')->withTrashed();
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
