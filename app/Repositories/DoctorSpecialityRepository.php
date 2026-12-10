<?php

namespace App\Repositories;

use App\DTOs\DoctorSpeciality\DoctorSpecialityDTO;
use App\DTOs\DoctorSpeciality\DoctorSpecialityDTOUpdate;
use App\Models\DoctorSpeciality;
use App\Repositories\Interfaces\DoctorSpecialityRepositoryInterface;

class DoctorSpecialityRepository extends Repository implements DoctorSpecialityRepositoryInterface
{
    public function find(
        int $id,
        $failIfNotExists = true,
        $withDoctor = false,
        $withSpeciality = false
    ): DoctorSpeciality|null {
        $entities = [];
        if ($withDoctor)
            $entities = array_merge($entities, [
                'doctor:id,user_id',
                'doctor.user:id,first_name,last_name',
            ]);
        if ($withSpeciality)
            $entities[] = 'speciality:id,name';

        return $failIfNotExists ?
            DoctorSpeciality::with($entities)->findOrFail($id) :
            DoctorSpeciality::with($entities)->find($id);
    }
    public function paginate(int $perPage = 10)
    {
        return DoctorSpeciality::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    public function update(DoctorSpecialityDTOUpdate $dto, int $id): bool
    {
        $record = $this->find($id);

        $record->fill($dto->toArray());
        if (!$record->isDirty())
            return true;

        return $record->save();
    }

    public function allForSpeciality(int $specialityId, bool $activeDoctorsOnly)
    {
        return DoctorSpeciality::query()
            ->when($activeDoctorsOnly, fn($q) => $q->whereHas(
                'doctor',
                fn($q) => $q->where('is_active', true)
            ))
            ->with([
                'doctor:id,user_id',
                'doctor.user:id,first_name,last_name',
            ])
            ->where('speciality_id', $specialityId)
            ->get();
    }
}
