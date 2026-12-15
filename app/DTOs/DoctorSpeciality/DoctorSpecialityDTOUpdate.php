<?php

namespace App\DTOs\DoctorSpeciality;

use App\Traits\ArrayableUpdateDto;

readonly class DoctorSpecialityDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?string $experience_starting_date,
        public ?bool $view_experience,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            experience_starting_date: isset($request['experience_starting_date']) ?
            $request['experience_starting_date'] : null,
            view_experience: isset($request['view_experience']) ?
            $request['view_experience'] : null,
        );
    }

}