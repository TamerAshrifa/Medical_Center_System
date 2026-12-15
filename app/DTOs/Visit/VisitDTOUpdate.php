<?php

namespace App\DTOs\Visit;

use App\Traits\ArrayableUpdateDto;

readonly class VisitDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?string $medical_diagnosis,
        public ?string $prescription,
        public ?string $notes,
        public ?string $notes_for_other_doctors,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            medical_diagnosis: isset($request['medical_diagnosis']) ? $request['medical_diagnosis'] : null,
            prescription: isset($request['prescription']) ? $request['prescription'] : null,
            notes: isset($request['notes']) ? $request['notes'] : null,
            notes_for_other_doctors: isset($request['notes_for_other_doctors']) ?
            $request['notes_for_other_doctors'] : null,
        );
    }
}