<?php

namespace App\DTOs\Room;

use App\Traits\ArrayableUpdateDto;

readonly class RoomDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?string $name,
        public ?float $monthly_rent,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            name: isset($request['name']) ? $request['name'] : null,
            monthly_rent: isset($request['monthly_rent']) ? $request['monthly_rent'] : null,
        );
    }
}