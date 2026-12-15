<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class MedicalCenterUnavailability extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];

    public function madeByAdmin()
    {
        return $this->belongsTo(Admin::class, 'made_by_admin_id');
    }

    public function unavailability()
    {
        return $this->belongsTo(Unavailability::class, 'unavailability_id');
    }

}
