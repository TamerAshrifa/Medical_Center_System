<?php

namespace App\Repositories;

use App\Models\Room;
use App\Repositories\Interfaces\RoomRepositoryInterface;

class RoomRepository extends Repository implements RoomRepositoryInterface
{
    public function paginate(int $perPage = 10)
    {
        return Room::query()
            ->with([
                'doctor:id,user_id,room_id',
                'doctor.user:id,first_name,last_name,photo',
            ])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

}