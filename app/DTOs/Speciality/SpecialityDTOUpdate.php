<?php

namespace App\DTOs\Speciality;

use App\Traits\ArrayableUpdateDto;

readonly class SpecialityDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?string $name,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            name: isset($request['name']) ? $request['name'] : null
        );
    }
}