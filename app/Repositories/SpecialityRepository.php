<?php

namespace App\Repositories;

use App\Models\Speciality;
use App\Repositories\Interfaces\SpecialityRepositoryInterface;

class SpecialityRepository extends Repository implements SpecialityRepositoryInterface
{
    private function getIncludedEntities(bool $withAdderAdmin, bool $withDoctors): array
    {
        $included = [];
        if ($withAdderAdmin)
            $included = array_merge($included, with_user('addedByAdmin'));
        if ($withDoctors)
            $included = array_merge($included, with_user('doctors'));

        return $included;
    }
    public function paginate(
        int $perPage = 10,
        bool $withAdderAdmin = false,
        bool $withDoctors = false
    ) {
        return Speciality::query()
            ->with($this->getIncludedEntities($withAdderAdmin, $withDoctors))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function find(
        int $id,
        bool $withAdderAdmin = false,
        bool $withDoctors = false,
        bool $failIfNotExists = true,
    ): Speciality {
        $query = Speciality::query()
            ->with($this->getIncludedEntities($withAdderAdmin, $withDoctors));
        return $failIfNotExists ?
            $query->findOrFail($id) :
            $query->find($id);
    }

}