<?php

namespace App\Repositories;

use App\DTOs\DoctorSpeciality\DoctorSpecialityDTOUpdate;
use App\Models\DoctorSpeciality;
use App\Repositories\Interfaces\DoctorSpecialityRepositoryInterface;
use App\Traits\UpdatesOnlyWhenDirty;

class DoctorSpecialityRepository extends Repository implements DoctorSpecialityRepositoryInterface
{
    use UpdatesOnlyWhenDirty;

    public function find(
        int $id,
        $failIfNotExists = true,
        $withDoctor = false,
        $withSpeciality = false
    ): DoctorSpeciality|null {
        $entities = [];
        if ($withDoctor)
            $entities = array_merge($entities, with_user('doctor'));
        if ($withSpeciality)
            $entities[] = 'speciality:id,name';

        // whereHas('doctor'): the specialities of a deleted doctor are treated as not existing
        return $failIfNotExists ?
            DoctorSpeciality::whereHas('doctor')->with($entities)->findOrFail($id) :
            DoctorSpeciality::whereHas('doctor')->with($entities)->find($id);
    }
    public function paginate(int $perPage = 10)
    {
        return DoctorSpeciality::query()
            ->whereHas('doctor')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    public function update(DoctorSpecialityDTOUpdate $dto, int $id): bool
    {
        $record = $this->find($id);


        return $this->saveIfDirty($record, $dto->toArray());
    }

    public function allForSpeciality(int $specialityId, bool $activeDoctorsOnly)
    {
        return DoctorSpeciality::query()
            ->whereHas('doctor', fn($q) => $q->when($activeDoctorsOnly, fn($q2) => $q2->active()))
            ->with(with_user('doctor'))
            ->where('speciality_id', $specialityId)
            ->get();
    }
}
