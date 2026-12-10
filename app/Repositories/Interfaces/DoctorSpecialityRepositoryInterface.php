<?php

namespace App\Repositories\Interfaces;

use App\DTOs\DoctorSpeciality\DoctorSpecialityDTOUpdate;
use App\Models\DoctorSpeciality;

interface DoctorSpecialityRepositoryInterface extends RepositoryInterface
{

    public function update(DoctorSpecialityDTOUpdate $dto, int $id): bool;


    public function find(
        int $id,
        $failIfNotExists = true,
        $withDoctor = false,
        $withSpeciality = false
    ): DoctorSpeciality|null;

    public function paginate(int $perPage = 10);

    public function allForSpeciality(int $specialityId, bool $activeDoctorsOnly);

}