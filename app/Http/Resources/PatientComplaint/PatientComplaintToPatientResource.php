<?php

namespace App\Http\Resources\PatientComplaint;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\FormatsTimestamps;

class PatientComplaintToPatientResource extends JsonResource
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
            'content' => $this->content,
            'status' => $this->status,
            'reply' => $this->reply,
            'created_at' => $this->createdAt(),
            'responsed_at' => $this->created_at === $this->updated_at ? null : $this->updatedAt(),
        ];

    }
}
