<?php

namespace App\DTOs\Doctor;

use App\Traits\ArrayableUpdateDto;

readonly class DoctorDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?int $room_id,
        public ?int $appointment_duration,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            room_id: isset($request['room_id']) ? $request['room_id'] : null,
            appointment_duration: isset($request['appointment_duration']) ?
            $request['appointment_duration'] : null,
        );
    }
}