<?php

namespace App\DTOs\Transfer;

use App\Traits\ArrayableDto;

readonly class TransferDTO
{
    use ArrayableDto;

    public function __construct(
        public int $referring_doctor_id,
        public int $receiving_doctor_id,
        public int $patient_id,
        public string $message,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            referring_doctor_id: $request['referring_doctor_id'],
            receiving_doctor_id: $request['receiving_doctor_id'],
            patient_id: $request['patient_id'],
            message: $request['message'],
        );
    }
}