<?php

namespace App\Repositories;

use App\Models\Visit;
use App\Repositories\Interfaces\VisitRepositoryInterface;

class VisitRepository extends Repository implements VisitRepositoryInterface
{
    public function paginate(int $perPage = 10)
    {
        return Visit::
            with([
                ...with_user('appointment.patient'),
                ...with_user('appointment.doctor'),
            ])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    public function paginatePatientVisits(int $perPage = 10, int $patientId)
    {
        return Visit::
            whereHas('appointment', fn($q) => $q->where('patient_id', $patientId))
            ->with(with_user('appointment.doctor'))
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    public function paginateDoctorVisits(int $perPage = 10, int $doctorId)
    {
        return Visit::
            whereHas('appointment', fn($q) => $q->where('doctor_id', $doctorId))
            ->with(with_user('appointment.patient'))
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    public function find($failIfNotExists = true, bool $withAppointment, int $id): Visit|null
    {
        $query = Visit::query()
            ->when($withAppointment, fn($q) => $q->with([
                ...with_user('appointment.patient'),
                ...with_user('appointment.doctor'),
            ]));
        return $failIfNotExists ? $query->findOrFail($id) : $query->find($id);
    }
}
