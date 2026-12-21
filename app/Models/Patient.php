<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, HasStandardTimestamps, SoftDeletes;

    protected $guarded = [
        "id",
    ];
    public function bloodType()
    {
        return $this->belongsTo(BloodType::class, 'blood_type_id');
    }
    public function user()
    {
        // withTrashed: the history of a deleted patient must still show who he/she was
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function medicalRecordsAccesses()
    {
        return $this->hasMany(MedicalRecordAccess::class, 'patient_id');
    }
    public function complaints()
    {
        return $this->hasMany(PatientComplaint::class, 'patient_id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class, 'patient_id');
    }



}
