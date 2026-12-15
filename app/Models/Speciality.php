<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class Speciality extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    public function addedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'added_by_admin_id');
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_specialities');
    }

    public function doctorSpecialities()
    {
        return $this->hasMany(DoctorSpeciality::class, 'speciality_id');
    }
}
