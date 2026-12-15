<?php

namespace App\Http\Controllers;

use App\DTOs\Room\RoomDTO;
use App\DTOs\Room\RoomDTOUpdate;
use App\Enums\UserRoleEnum;
use App\Http\Requests\RoomController\StoreRoomRequest;
use App\Http\Requests\RoomController\UpdateRoomRequest;
use App\Http\Resources\Room\RoomToAdminResource;
use App\Http\Resources\Room\RoomToDoctorResource;
use App\Http\Resources\Room\RoomToPatientResource;
use App\Services\RoomService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Traits\RespondsWithRoleResource;

/**
 * @group Room APIs
 */
class RoomController extends Controller
{
    use RespondsWithRoleResource;

    public function __construct(
        protected RoomService $roomService,
    ) {
    }

    /**
     * This private method is GRAVE important, it looks like it's not being used in this class, 
     * but it's used by the RespondsWithRoleResource trait to determine which Resource class to 
     * use for the current user's role; So, DON'T DELETE IT OR CHANGE ITS NAME! otherwise 
     * the trait will break and the API responses will be wrong!
     */
    private function resource($recordOrCollection, bool $isCollection)
    {
        return $this->resourceForRole([
            UserRoleEnum::ADMIN->value => RoomToAdminResource::class,
            UserRoleEnum::DOCTOR->value => RoomToDoctorResource::class,
            UserRoleEnum::PATIENT->value => RoomToPatientResource::class,
        ], $recordOrCollection, $isCollection);
    }
    /**
     * Add New Room
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     */
    public function store(StoreRoomRequest $request): JsonResponse
    {
        $roomData = array_merge($request->validated(), [
            'last_update_by_admin_id' => Auth::id(),
        ]);
        $response = $this->roomService->add(RoomDTO::fromRequest($roomData));

        return $this->respondWithResource($response);
    }

    /**
     * View All Rooms
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     */
    public function index(): JsonResponse
    {
        $response = $this->roomService->paginate();

        return $this->respondWithResource($response, true);
    }

    /**
     * View a Specified Room
     * 
     * ###For: Mobile(Patient - Doctor), Web
     * Everyone in the system is allowed to use this API.
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * @urlParam roomId integer required min:1 
     */
    public function show(int $roomId): JsonResponse
    {
        $response = $this->roomService->show($roomId);

        return $this->respondWithResource($response);
    }

    /**
     * Update Room
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     * @urlParam roomId integer required min:1
     */
    public function update(UpdateRoomRequest $request, int $roomId): JsonResponse
    {
        $response = $this->roomService->update(RoomDTOUpdate::fromRequest($request->validated()), $roomId);

        return $this->respondWithResource($response);
    }

    /**
     * Delete Room
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     * @urlParam roomId integer required min:1
     */
    public function destroy(int $roomId)
    {
        $response = $this->roomService->delete($roomId);

        if (!$response->did_succeed)
            return $this->jsonResponse($response);

        return response()->noContent(204);
    }
}
