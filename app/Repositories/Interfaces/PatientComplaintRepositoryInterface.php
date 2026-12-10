<?php

namespace App\Repositories\Interfaces;

interface PatientComplaintRepositoryInterface extends RepositoryInterface
{
    public function paginate(int $perPage = 10, bool $withReviewed = true);
    public function allPatientComplaints(int $patientId);
    public function makePatientComplaintReviewed(string $reply, int $reviewedByAdminId, int $id): bool;
    public function isReviewed(int $id): bool;

}
