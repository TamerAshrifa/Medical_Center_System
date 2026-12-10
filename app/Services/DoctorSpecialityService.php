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
        return new Response(
            true,
            $this->paginationMessage($records),
            $records->items()
        );
    }
    public function allForDoctor(int $doctorId): Response
    {
        return new Response(
            true,
            null,
            DoctorSpeciality::query()
                ->with('speciality:id,name')
                ->where('doctor_id', $doctorId)
                ->get()
        );
    }
    public function allForSpeciality(int $specialityId, bool $activeDoctorsOnly): Response
    {
        return new Response(
            true,
            null,
            $this->doctorSpecialityRepository->allForSpeciality($specialityId, $activeDoctorsOnly)
        );
    }
    public function create(DoctorSpecialityDTO $dto): Response
    {
        if (
            DoctorSpeciality::where('doctor_id', $dto->doctor_id)
                ->where('speciality_id', $dto->speciality_id)
                ->exists()
        ) {
            return new Response(
                false,
                Response::messageToArray('Speciality already exists'),
                null,
                409
            );
        }

        return new Response(
            true,
            Response::messageToArray('Speciality added successfully'),
            DoctorSpeciality::create($dto->toArray()),
            201
        );
    }
    public function find(
        int $id,
        $failIfNotExists = true,
        $withDoctor = false,
        $withSpeciality = false
    ): Response {
        return new Response(
            true,
            null,
            $this->doctorSpecialityRepository->find($id, $failIfNotExists, $withDoctor, $withSpeciality)
        );
    }
    public function update(int $id, DoctorSpecialityDTOUpdate $dto): Response
    {
        if (!$this->doctorSpecialityRepository->update($dto, $id))
            return new Response(
                false,
                Response::messageToArray('Failed to delete the speciality, please try again'),
            );

        return new Response(
            true,
            Response::messageToArray('Your speciality updated successfully'),
        );
    }
    public function delete(int $id): Response
    {
        return $this->doctorSpecialityRepository->find($id)->delete() > 0 ?
            new Response(true, null, null, 204) :
            new Response(
                false,
                Response::messageToArray('Failed to delete speciality, please try again'),
                null,
                500
            );
    }

}