<?php

namespace App\Services;

use App\DTOs\Doctor\DoctorDTO;
use App\DTOs\Doctor\DoctorDTOUpdate;
use App\Enums\UserRoleEnum;
use App\GeneralClasses\Response;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\User;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use DB;
use App\Traits\AssignsUserRole;
use App\Traits\UpdatesOnlyWhenDirty;

class DoctorService extends Service
{
    use AssignsUserRole, UpdatesOnlyWhenDirty;

    public function __construct(
        protected DoctorRepositoryInterface $doctorRepository,
        protected UserRepositoryInterface $userRepository
    ) {
        parent::__construct();
    }

    private function fillIncludedEntities(bool &$withRoom, bool &$withAdderAdmin, UserRoleEnum $currentUserRole): void
    {
        switch ($currentUserRole) {
            case UserRoleEnum::ADMIN:
                $withRoom = $withAdderAdmin = true;
                break;
            case UserRoleEnum::PATIENT:
                $withRoom = $withAdderAdmin = false;
                break;
            case UserRoleEnum::DOCTOR:
                $withRoom = true;
                $withAdderAdmin = false;
                break;
        }
    }
    public function paginate(bool $withUnactive = false, UserRoleEnum $currentUserRole): Response
    {
        $isWithRoom = $isWithAdderAdmin = false;
        $this->fillIncludedEntities($isWithRoom, $isWithAdderAdmin, $currentUserRole);
        $records = $this->doctorRepository->paginate(
            $this->perPage,
            $withUnactive,
            $isWithRoom,
            $isWithAdderAdmin
        );

        return ok($this->paginationMessage($records), $records->items());
    }
    public function add(DoctorDTO $dto): Response
    {
        $user = User::findOrFail($dto->user_id);
        if ($response = $this->failIfUserHasRole($user))
            return $response;

        $addedDoctor = $this->assignRole($user, UserRoleEnum::DOCTOR, fn() => Doctor::create($dto->toArray()));

        return ok('Doctor added successfully', $addedDoctor, 201);
    }
    public function show(int $id, UserRoleEnum $currentUserRole): Response
    {
        $isWithRoom = $isWithAdderAdmin = false;
        $this->fillIncludedEntities($isWithRoom, $isWithAdderAdmin, $currentUserRole);

        $doctor = $this->doctorRepository->find($id, true, $isWithRoom, $isWithAdderAdmin);

        return ok(null, $doctor);
    }
    public function update(DoctorDTOUpdate $dto, int $id): Response
    {
        $doctor = $this->doctorRepository->find($id);

        return $this->updateIfDirty($doctor, $dto->toArray(), 'Doctor');
    }
    public function delete(int $id): Response
    {
        $doctor = $this->doctorRepository->find($id);

        if ($doctor->appointments()->upcomingPending()->exists())
            return fail(
                'Sorry, this doctor can\'t be deleted while having upcoming pending appointments, please wait until they are completed or cancelled',
                409
            );

        $user = $doctor->user;
        try {
            DB::transaction(function () use ($doctor, $user) {
                // Same state as deactivate(): the deleted doctor must not keep occupying a room (the
                // unique:doctors,room_id validation still sees soft deleted rows), and if he/she is restored
                // later, he/she has to be activated again with a room.
                // The speciality links are plain data nobody refers to; they are removed as the hard delete used to
                // do through the cascade, otherwise they would silently block deleting those specialities.
                $doctor->doctorSpecialities()->delete();
                if (
                    !$doctor->update(['is_active' => false, 'room_id' => null]) ||
                    !$doctor->delete() ||
                    !$this->userRepository->deleteByObject($user)
                )
                    throw new \LogicException();
            });
        } catch (\LogicException $e) {
            return fail('Failed to delete the doctor, please try again', 500);
        }

        return ok(null, null, 204);
    }
    public function search(string $searchWord, bool $isSearcherAdmin): Response
    {
        return ok(null, $this->doctorRepository->search($searchWord, $isSearcherAdmin));
    }

    public function deactivate(int $id): Response
    {
        return Doctor::where('id', $id)->update([
            'is_active' => false,
            'room_id' => null,
        ]) > 0 ?
            ok('Doctor deactivated successfully') :
            fail('Failed to deactivate the doctor, please try again', 500);
    }
    public function activate(int $id, $roomId): Response
    {
        $occupant = Room::findOrFail($roomId)->doctor;
        if ($occupant && $occupant->id != $id)
            return fail('Sorry, the room is already occupied by another doctor, please select another room', 409);

        return Doctor::where('id', $id)->update([
            'is_active' => true,
            'room_id' => $roomId,
        ]) > 0 ?
            ok('Doctor activated successfully') :
            fail('Failed to activate the doctor, please try again', 500);
    }

}