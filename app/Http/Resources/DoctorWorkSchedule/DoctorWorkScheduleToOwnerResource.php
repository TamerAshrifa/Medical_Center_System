<?php

namespace App\Http\Resources\DoctorWorkSchedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\FormatsTimestamps;

class DoctorWorkScheduleToOwnerResource extends JsonResource
{
    use FormatsTimestamps;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->createdAt(),
        ];
    }
}
