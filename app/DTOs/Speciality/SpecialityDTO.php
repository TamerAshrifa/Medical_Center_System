<?php

namespace App\DTOs\Speciality;

use App\Traits\ArrayableDto;

readonly class SpecialityDTO
{
    use ArrayableDto;

    public function __construct(
        public string $name,
        public int $added_by_admin_id,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            name: $request['name'],
            added_by_admin_id: $request['added_by_admin_id'],
        );
    }
}