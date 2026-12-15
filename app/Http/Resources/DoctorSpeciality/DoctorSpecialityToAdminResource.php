<?php

namespace App\Http\Resources\DoctorSpeciality;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\FormatsTimestamps;

class DoctorSpecialityToAdminResource extends JsonResource
{
    use FormatsTimestamps;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'doctor_fullname' => $this->doctor->user->first_name . ' ' .
                $this->doctor->user->last_name,
            'speciality_id' => $this->speciality_id,
            'speciality_name' => $this->speciality->name,
            'experience_starting_date' => $this->experience_starting_date->format('Y-m-d'),
            'view_experience' => $this->view_experience,
            ...$this->timestamps(),
        ];
    }
}
