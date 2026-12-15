<?php

namespace App\Services;

use App\DTOs\Room\RoomDTO;
use App\DTOs\Room\RoomDTOUpdate;
use App\GeneralClasses\Response;
use App\Models\Room;
use App\Repositories\Interfaces\RoomRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use App\Traits\UpdatesOnlyWhenDirty;

class RoomService extends Service
{
    use UpdatesOnlyWhenDirty;

    public function __construct(
        protected RoomRepositoryInterface $roomRepository,
    ) {
        parent::__construct();
    }

    public function paginate(): Response
    {
        $records = $this->roomRepository->paginate($this->perPage);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function add(RoomDTO $dto): Response
    {
        return ok('Room added successfully', Room::create($dto->toArray()), 201);
    }
    public function show(int $id): Response
    {
        return ok(
            null,
            Room::query()
                ->with(with_user('lastUpdateByAdmin'))->findOrFail($id)
        );
    }
    public function update(RoomDTOUpdate $dto, int $id): Response
    {
        $room = Room::with([
            'doctor:id,user_id,room_id',
            'doctor.user:id,first_name,last_name,photo',
        ])->findOrFail($id);

        // Nothing is saved when the data didn't change, otherwise the admin who made the update is recorded
        return $this->updateIfDirty(
            $room,
            $dto->toArray(),
            'Room',
            function ($room) {
                $room->last_update_by_admin_id = Auth::id();
            }
        );
    }
    public function delete(int $id): Response
    {
        $room = Room::with([
            'doctor:id,user_id,room_id',
            'doctor.user:id,first_name,last_name,photo',
        ])->findOrFail($id);

        if ($room->delete() <= 0)
            return fail('Failed to delete room, please try again', 500);

        return ok(null, null, 204);
    }

}