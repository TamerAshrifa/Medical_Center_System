<?php

namespace App\DTOs\PatientComplaint;

use App\Traits\ArrayableDto;

readonly class PatientComplaintDTO
{
    use ArrayableDto;

    public function __construct(
        public int $patient_id,
        public string $content,
    ) {
    }
    public static function fromRequest(array $request): self
    {
        return new self(
            patient_id: $request['patient_id'],
            content: $request['content'],
        );
    }
}