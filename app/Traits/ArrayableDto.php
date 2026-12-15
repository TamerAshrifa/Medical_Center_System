<?php

namespace App\Traits;

use BackedEnum;

/**
 * Gives a DTO its toArray(): every property of the DTO, in declaration order, with backed enums
 * replaced by their value. Use it for DTOs whose constructor properties are exactly the
 * model attributes they carry.
 */
trait ArrayableDto
{
    public function toArray(): array
    {
        return array_map(
            fn($value) => $value instanceof BackedEnum ? $value->value : $value,
            get_object_vars($this)
        );
    }
}
