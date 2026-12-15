<?php

namespace App\Models;

use App\Enums\UnavailabilityReasonTypeEnum;
use App\Enums\UnavailabilityTypeEnum;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class Unavailability extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    protected function casts(): array
    {
        return [
            'from_date' => 'datetime:Y-m-d',
            'to_date' => 'datetime:Y-m-d',
            'type' => UnavailabilityTypeEnum::class,
            'reason_type' => UnavailabilityReasonTypeEnum::class,
        ];
    }

    public function doctorUnavailability()
    {
        return $this->hasOne(DoctorUnavailability::class, 'unavailability_id');
    }
    public function medicalCenterUnavailability()
    {
        return $this->hasOne(MedicalCenterUnavailability::class, 'unavailability_id');
    }

}
