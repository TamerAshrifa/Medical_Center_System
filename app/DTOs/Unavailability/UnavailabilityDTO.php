<?php

namespace App\DTOs\Unavailability;

use App\Enums\UnavailabilityReasonTypeEnum;
use App\Enums\UnavailabilityTypeEnum;
use App\Traits\ArrayableDto;

readonly class UnavailabilityDTO
{
    use ArrayableDto;

    public function __construct(
        public string $from_date,
        public string $to_date,
        public UnavailabilityTypeEnum $type,
        public UnavailabilityReasonTypeEnum $reason_type,
        public ?string $justification,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            from_date: $request['from_date'],
            to_date: $request['to_date'],
            type: $request['type'],
            reason_type: $request['reason_type'],
            justification: isset($request['justification']) ? $request['justification'] : null,
        );
    }
}