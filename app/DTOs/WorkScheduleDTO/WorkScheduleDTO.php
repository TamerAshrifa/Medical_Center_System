<?php

namespace App\DTOs\WorkScheduleDTO;

use App\Enums\WorkScheduleTypeEnum;
use App\Traits\ArrayableDto;

readonly class WorkScheduleDTO
{
    use ArrayableDto;

    public function __construct(
        public string $effective_from_date,
        public WorkScheduleTypeEnum $type,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            effective_from_date: $request['effective_from_date'],
            type: $request['type'],
        );
    }

}