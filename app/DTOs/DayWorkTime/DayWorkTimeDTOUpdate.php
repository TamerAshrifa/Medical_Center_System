<?php

namespace App\DTOs\DayWorkTime;

use App\Traits\ArrayableUpdateDto;

readonly class DayWorkTimeDTOUpdate
{
    use ArrayableUpdateDto;

    public function __construct(
        public ?string $start_time,
        public ?string $end_time,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            start_time: isset($request['start_time']) ?
            $request['start_time'] : null,
            end_time: isset($request['end_time']) ?
            $request['end_time'] : null,
        );
    }

}