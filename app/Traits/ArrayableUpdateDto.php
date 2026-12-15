<?php

namespace App\Traits;

/**
 * Same as ArrayableDto, for the "*Update" DTOs: properties that are null (= not sent by the client)
 * are left out, so only the attributes that must change are returned.
 */
trait ArrayableUpdateDto
{
    use ArrayableDto {
        toArray as private allAttributes;
    }

    public function toArray(): array
    {
        return array_filter($this->allAttributes(), fn($value) => !is_null($value));
    }
}
