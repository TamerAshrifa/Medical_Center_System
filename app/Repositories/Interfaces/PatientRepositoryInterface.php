<?php

namespace App\Repositories\Interfaces;

use App\Models\Patient;

interface PatientRepositoryInterface extends RepositoryInterface
{
    public function paginate(int $perPage = 10);
    public function delete(Patient $patient): bool;
    public function search(string $searchWord);
}
