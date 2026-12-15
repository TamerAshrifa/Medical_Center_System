<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class DayWorkTime extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
        ];
    }


    public function weekDay()
    {
        return $this->belongsTo(WeekDay::class, 'weekday_id');
    }
    public function workSchedule()
    {
        return $this->belongsTo(WorkSchedule::class, 'work_schedule_id');
    }
}
