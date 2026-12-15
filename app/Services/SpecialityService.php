<?php

namespace App\Services;

use App\DTOs\Speciality\SpecialityDTO;
use App\DTOs\Speciality\SpecialityDTOUpdate;
use App\Enums\UserRoleEnum;
use App\GeneralClasses\Response;
use App\Models\Speciality;
use App\Repositories\Interfaces\SpecialityRepositoryInterface;
use App\Traits\UpdatesOnlyWhenDirty;

class SpecialityService extends Service
{
    use UpdatesOnlyWhenDirty;

    public function __construct(
        protected SpecialityRepositoryInterface $specialityRepository,
    ) {
        parent::__construct();
    }

    private function fillIncludedEntities(
        UserRoleEnum $role,
        bool &$withAdderAdmin,
        bool &$withDoctors,
    ): void {
        switch ($role) {
            case UserRoleEnum::ADMIN:
                $withAdderAdmin = $withDoctors = true;
                break;
            case UserRoleEnum::PATIENT:
                $withAdderAdmin = $withDoctors = false;
                break;
            case UserRoleEnum::DOCTOR:
                $withAdderAdmin = $withDoctors = false;
                break;
        }
    }
    public function paginate(UserRoleEnum $userRole): Response
    {
        $isWithAdderAdmin = $isWithDoctors = false;
        $this->fillIncludedEntities($userRole, $isWithAdderAdmin, $isWithDoctors);

        $records = $this->specialityRepository->paginate($this->perPage, $isWithAdderAdmin, $isWithDoctors);

        return ok($this->paginationMessage($records), $records->items());
    }
    public function add(SpecialityDTO $dto): Response
    {
        return ok('Speciality added successfully', Speciality::create($dto->toArray()), 201);
    }
    public function show(int $id, UserRoleEnum $userRole): Response
    {
        $isWithAdderAdmin = $isWithDoctors = false;
        $this->fillIncludedEntities($userRole, $isWithAdderAdmin, $isWithDoctors);

        return ok(null, $this->specialityRepository->find($id, $isWithAdderAdmin, $isWithDoctors));
    }
    public function update(SpecialityDTOUpdate $dto, int $id): Response
    {
        $speciality = $this->specialityRepository->find($id);

        return $this->updateIfDirty($speciality, $dto->toArray(), 'Speciality');
    }
    public function delete(int $id): Response
    {
        $speciality = $this->specialityRepository->find($id);

        return $speciality->delete() <= 0
            ? fail('Failed to delete speciality, please try again', 500)
            : ok(null, null, 204);
    }

}