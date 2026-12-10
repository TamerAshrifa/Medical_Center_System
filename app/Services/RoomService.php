<?php

namespace App\Services;

use App\DTOs\Room\RoomDTO;
use App\DTOs\Room\RoomDTOUpdate;
use App\GeneralClasses\Response;
use App\Models\Room;
use App\Repositories\Interfaces\RoomRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class RoomService extends Service
{
    public function __construct(
        protected RoomRepositoryInterface $roomRepository,
    ) {
        parent::__construct();
    }

    public function paginate(): Response
    {
        $records = $this->roomRepository->paginate($this->perPage);
        return new Response(
            true,
            $this->paginationMessage($records),
            $records->items(),
        );
    }
    public function add(RoomDTO $dto): Response
    {
        return new Response(
            true,
            Response::messageToArray('Room added successfully'),
            Room::create($dto->toArray()),
            201
        );
    }
    public function show(int $id): Response
    {
        return new Response(
            true,
            null,
            Room::query()
                ->with([
                    'lastUpdateByAdmin:id,user_id',
                    'lastUpdateByAdmin.user:id,first_name,last_name',
                ])->findOrFail($id),
        );
    }
    public function update(RoomDTOUpdate $dto, int $id): Response
    {
        $room = Room::with([
            'doctor:id,user_id,room_id',
            'doctor.user:id,first_name,last_name,photo',
        ])->findOrFail($id);

        $roomArray = $dto->toArray();

        // The next method doesn't save into database, just fill the model with the new data,
        // and then we can check if there are any changes or not using isDirty() method
        $room->fill($roomArray);
        if (!$room->isDirty())
            return new Response(
                true,
                Response::messageToArray('No changes detected'),
            );

        $room->last_update_by_admin_id = Auth::id();
        $room->save();
        return new Response(
            true,
            Response::messageToArray('Room updated successfully'),
            $room,
        );
    }
    public function delete(int $id): Response
    {
        $room = Room::with([
            'doctor:id,user_id,room_id',
            'doctor.user:id,first_name,last_name,photo',
        ])->findOrFail($id);

        if ($room->delete() <= 0)
            return new Response(
                false,
                Response::messageToArray('Failed to delete room, please try again'),
                null,
                500
            );

        return new Response(
            true,
            null,
            null,
            204
        );
    }

}