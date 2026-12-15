<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\FormatsTimestamps;

class AdminToAdminResource extends JsonResource
{
    use FormatsTimestamps;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $addedByAdminFullname = $this->addedByAdmin ?
            $this->addedByAdmin->user->first_name . ' ' . $this->addedByAdmin->user->last_name :
            null;
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user_fullname' => $this->user->first_name . ' ' . $this->user->last_name,
            'is_active' => $this->is_active,
            'added_by_admin_id' => $this->added_by_admin_id,
            'added_by_admin_fullname' => $addedByAdminFullname,
            ...$this->timestamps(),
        ];
    }
}
