<?php

namespace App\DTOs\DoctorSpeciality;

use App\Traits\ArrayableDto;

readonly class DoctorSpecialityDTO
{
    use ArrayableDto;

    public function __construct(
        public int $doctor_id,
        public int $speciality_id,
        public string $experience_starting_date,
        public bool $view_experience,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            doctor_id: $request['doctor_id'],
            speciality_id: $request['speciality_id'],
            experience_starting_date: $request['experience_starting_date'],
            view_experience: $request['view_experience'],
        );
    }
}