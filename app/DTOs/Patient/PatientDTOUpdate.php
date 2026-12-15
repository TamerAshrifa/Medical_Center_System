<?php

namespace App\DTOs\Patient;

use App\Traits\ArrayableUpdateDto;

readonly class PatientDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?int $blood_type_id,
        public ?string $allergies,
        public ?string $chronic_diseases,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            blood_type_id: isset($request['blood_type_id']) ? $request['blood_type_id'] : null,
            allergies: isset($request['allergies']) ? $request['allergies'] : null,
            chronic_diseases: isset($request['chronic_diseases']) ? $request['chronic_diseases'] : null,
        );
    }
}