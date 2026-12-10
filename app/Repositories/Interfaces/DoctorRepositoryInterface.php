<?php

namespace App\Repositories\Interfaces;

use App\Models\Doctor;

interface DoctorRepositoryInterface extends RepositoryInterface
{
    public function paginate(
        int $perPage = 10,
        bool $withUnactive = true,
        bool $withRoom = false,
        bool $withAdderAdmin = false,
        bool $withUser = false,
    );

    public function find(
        int $doctorId,
        bool $failIfNotExists = true,
        bool $withRoom = false,
        bool $withAdderAdmin = false,
        bool $withUser = false,
    ): Doctor;
    public function allDoctorsEmails();
    public function fullname(int $id): string;
    public function search(string $searchWord, bool $isSearcherAdmin);

}
