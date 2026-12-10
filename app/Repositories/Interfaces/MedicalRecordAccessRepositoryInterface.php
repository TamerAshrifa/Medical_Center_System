<?php

namespace App\Repositories\Interfaces;

interface MedicalRecordAccessRepositoryInterface extends RepositoryInterface
{
    public function paginatePatientMedicalRecordAccesses(int $perPage = 10, bool $withUnactive = true, int $patientId);
    public function paginateDoctorMedicalRecordAccesses(int $perPage = 10, bool $withUnactive = true, int $doctorId);
    public function paginateVisitMedicalRecordAccesses(int $perPage = 10, bool $withUnactive = true, int $visitId);
    public function exists(int $visitId, int $patientId, int $canAccessedByDoctorId): bool;
    public function hasAccess(int $visitId, int $doctorId): bool;

}
