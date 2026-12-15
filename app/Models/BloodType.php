<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class BloodType extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    // public $timestamps = false;

    public function patients()
    {
        return $this->hasMany(Patient::class, 'blood_type_id');
    }
}
