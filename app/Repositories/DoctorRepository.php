<?php

namespace App\Repositories;

use App\Enums\UserRoleEnum;
use App\Models\Doctor;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Traits\SearchesUsersByFirstName;

class DoctorRepository extends Repository implements DoctorRepositoryInterface
{
    use SearchesUsersByFirstName;

    public function __construct(
        protected UserRepositoryInterface $userRepository,
    ) {
    }


    private function includedEntities(bool $withRoom, bool $withAdderAdmin, bool $withUser): array
    {
        $included = [];
        if ($withRoom)
            $included[] = 'room:id,name';
        if ($withAdderAdmin)
            $included = array_merge($included, with_user('addedByAdmin'));
        if ($withUser)
            $included[] = 'user:id,first_name,last_name';

        return $included;
    }
    public function paginate(
        int $perPage = 10,
        bool $withUnactive = true,
        bool $withRoom = false,
        bool $withAdderAdmin = false,
        bool $withUser = false,
    ) {
        return Doctor::query()
            ->with($this->includedEntities($withRoom, $withAdderAdmin, $withUser))
            ->when(!$withUnactive, fn($q) => $q->active())
            ->orderBy('created_at')
            ->paginate($perPage);
    }

    public function find(
        int $doctorId,
        bool $failIfNotExists = true,
        bool $withRoom = false,
        bool $withAdderAdmin = false,
        bool $withUser = false,
    ): Doctor {
        $query = Doctor::query()
            ->with($this->includedEntities($withRoom, $withAdderAdmin, $withUser));
        return $failIfNotExists ?
            $query->findOrFail($doctorId) :
            $query->find($doctorId);
    }

    public function fullname(int $id): string
    {
        $query = Doctor::query()
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->where('doctors.id', $id)
            ->select([
                'users.first_name',
                'users.last_name',
            ])->first();

        return $query->first_name . ' ' . $query->last_name;
    }

    public function allDoctorsEmails()
    {
        return Doctor::query()
            ->active()
            ->join('users', 'doctors.user_id', '=', 'users.id')
            // raw join bypasses the soft-delete scope of User, 
            // so we explicitly filter out the deleted users
            ->whereNull('users.deleted_at')
            ->pluck('users.email');
    }

    public function search(string $searchWord, bool $isSearcherAdmin)
    {
        return $this->searchByUserFirstName(Doctor::query(), UserRoleEnum::DOCTOR, $searchWord)
            ->when(!$isSearcherAdmin, fn($q) => $q->active())
            ->get();
    }

}
