<?php

namespace App\Services;

use App\DTOs\DoctorSpeciality\DoctorSpecialityDTO;
use App\DTOs\DoctorSpeciality\DoctorSpecialityDTOUpdate;
use App\GeneralClasses\Response;
use App\Models\DoctorSpeciality;
use App\Repositories\Interfaces\DoctorSpecialityRepositoryInterface;

class DoctorSpecialityService extends Service
{
    public function __construct(
        protected DoctorSpecialityRepositoryInterface $doctorSpecialityRepository,
    ) {
        parent::__construct();
    }

    public function paginate(): Response
    {
        $records = $this->doctorSpecialityRepository->paginate($this->perPage);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function allForDoctor(int $doctorId): Response
    {
        return ok(
            null,
            DoctorSpeciality::query()
                ->whereHas('doctor')
                ->with('speciality:id,name')
                ->where('doctor_id', $doctorId)
                ->get()
        );
    }
    public function allForSpeciality(int $specialityId, bool $activeDoctorsOnly): Response
    {
        return ok(null, $this->doctorSpecialityRepository->allForSpeciality($specialityId, $activeDoctorsOnly));
    }
    public function create(DoctorSpecialityDTO $dto): Response
    {
        if (
            DoctorSpeciality::where('doctor_id', $dto->doctor_id)
                ->where('speciality_id', $dto->speciality_id)
                ->exists()
        ) {
            return fail('Speciality already exists', 409);
        }

        return ok('Speciality added successfully', DoctorSpeciality::create($dto->toArray()), 201);
    }
    public function find(
        int $id,
        $failIfNotExists = true,
        $withDoctor = false,
        $withSpeciality = false
    ): Response {
        return ok(null, $this->doctorSpecialityRepository->find($id, $failIfNotExists, $withDoctor, $withSpeciality));
    }
    public function update(int $id, DoctorSpecialityDTOUpdate $dto): Response
    {
        if (!$this->doctorSpecialityRepository->update($dto, $id))
            return fail('Failed to delete the speciality, please try again', 200);

        return ok('Your speciality updated successfully');
    }
    public function delete(int $id): Response
    {
        return $this->doctorSpecialityRepository->find($id)->delete() > 0 ?
            ok(null, null, 204) :
            fail('Failed to delete speciality, please try again', 500);
    }

}