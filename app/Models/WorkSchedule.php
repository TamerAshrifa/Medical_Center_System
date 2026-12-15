<?php

namespace App\Models;

use App\Enums\WorkScheduleTypeEnum;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class WorkSchedule extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    protected function casts(): array
    {
        return [
            'effective_from_date' => 'datetime:Y-m-d',
            'effective_to_date' => 'datetime:Y-m-d',
            'type' => WorkScheduleTypeEnum::class,
        ];
    }
    public function dayWorkTimes()
    {
        return $this->hasMany(DayWorkTime::class, 'work_schedule_id');
    }
    public function doctorWorkSchedule()
    {
        return $this->hasOne(DoctorWorkSchedule::class, 'work_schedule_id');
    }
    public function medicalCenterWorkSchedule()
    {
        return $this->hasOne(MedicalCenterWorkSchedule::class, 'work_schedule_id');
    }

}
