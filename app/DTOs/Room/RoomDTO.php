<?php

namespace App\DTOs\Room;

use App\Traits\ArrayableDto;

readonly class RoomDTO
{
    use ArrayableDto;

    public function __construct(
        public string $name,
        public float $monthly_rent,
        public int $last_update_by_admin_id,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            name: $request['name'],
            monthly_rent: $request['monthly_rent'],
            last_update_by_admin_id: $request['last_update_by_admin_id'],
        );
    }
}