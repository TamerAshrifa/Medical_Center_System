<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class WeekDay extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    public function dayWorkTimes()
    {
        return $this->hasMany(DayWorkTime::class, 'weekday_id');
    }
}
