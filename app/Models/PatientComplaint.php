<?php

namespace App\Models;

use App\Enums\PatientComplaintStatusEnum;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class PatientComplaint extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
    protected function casts(): array
    {
        return [
            'status' => PatientComplaintStatusEnum::class,
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id')->withTrashed();
    }


    public function reviewedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'reviewed_by_admin_id');
    }

}
