<?php

namespace App\Repositories;

use App\Enums\UserRoleEnum;
use App\Models\Patient;
use App\Repositories\Interfaces\PatientRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use DB;

class PatientRepository extends Repository implements PatientRepositoryInterface
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
    ) {
    }

    public function paginate(int $perPage = 10)
    {
        return Patient::query()
            ->with([
                'user:id,first_name,last_name',
                'bloodType:id,name'
            ])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    public function delete(Patient $patient): bool
    {
        $user = $patient->user;
        try {
            return DB::transaction(function () use ($patient, $user) {
                if (!$patient->delete() || !($this->userRepository->deleteByObject($user)))
                    throw new \LogicException();
                return true;
            });
        } catch (\LogicException $e) {
            return false;
        }
    }

    public function search(string $searchWord)
    {
        return Patient::query()
            ->with('user:id,first_name,last_name')
            ->whereHas('user', function ($q) use ($searchWord) {
                $q->where('role', UserRoleEnum::PATIENT->value)
                    ->where('first_name', 'LIKE', "%$searchWord%");
            })
            ->get();
    }


}