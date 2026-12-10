<?php

namespace App\Repositories\Interfaces;

interface TransferRepositoryInterface extends RepositoryInterface
{
    public function allPatientTransfers(bool $withAttended, int $patientId);
    public function paginate(bool $withAttended, int $perPage);
    public function paginateReceivedTransfers(int $perPage, bool $withAttended, int $doctorId);
    public function paginateReferredTransfers(int $perPage, bool $withAttended, int $doctorId);

}
