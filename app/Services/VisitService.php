<?php

namespace App\Services;

use App\DTOs\Visit\VisitDTOUpdate;
use App\GeneralClasses\Response;
use App\Models\Visit;
use App\Repositories\Interfaces\VisitRepositoryInterface;

class VisitService extends Service
{
    public function __construct(
        protected VisitRepositoryInterface $visitRepositoryInterface,
    ) {
        parent::__construct();
    }
    public function paginate(): Response
    {
        $records = $this->visitRepositoryInterface->paginate($this->perPage);

        return ok($this->paginationMessage($records), $records->items());
    }
    public function paginateDoctorVisits(int $doctorId): Response
    {
        $records = $this->visitRepositoryInterface->paginateDoctorVisits($this->perPage, $doctorId);

        return ok($this->paginationMessage($records), $records->items());
    }
    public function paginatePatientVisits(int $patientId): Response
    {
        $records = $this->visitRepositoryInterface->paginatePatientVisits($this->perPage, $patientId);

        return ok($this->paginationMessage($records), $records->items());
    }
    public function find($failIfNotExists, bool $withAppointment, int $id): Response
    {
        return ok(null, $this->visitRepositoryInterface->find($failIfNotExists, $withAppointment, $id));
    }
    public function update(VisitDTOUpdate $dto, int $id): Response
    {
        return !Visit::findOrFail($id)->update($dto->toArray())
            ? fail('Visit wasn\'t updated, please try again', 200)
            : ok('Visit updated successfully');
    }
}
