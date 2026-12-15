<?php

namespace App\Services;

use App\DTOs\PatientComplaint\PatientComplaintDTO;

use App\GeneralClasses\Response;
use App\Models\PatientComplaint;
use App\Repositories\Interfaces\PatientComplaintRepositoryInterface;

class PatientComplaintService extends Service
{
    public function __construct(
        protected PatientComplaintRepositoryInterface $patientComplaintRepository,
    ) {
        parent::__construct();
    }
    public function allPatientComplaints(int $patientId): Response
    {
        return ok(null, $this->patientComplaintRepository->allPatientComplaints($patientId));
    }
    public function paginate(bool $withReviewed): Response
    {
        $records = $this->patientComplaintRepository->paginate($this->perPage, $withReviewed);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function find(int $id): Response
    {
        return ok(null, PatientComplaint::findOrFail($id));
    }
    public function create(PatientComplaintDTO $dto): Response
    {
        return ok(
            'Complaint was made successfully, you will be notified when the admins reply to you',
            PatientComplaint::create($dto->toArray()),
            201
        );
    }
    public function makeReviewed(string $reply, int $reviewedByAdminId, int $id): Response
    {
        if ($this->patientComplaintRepository->isReviewed($id))
            return fail('Complaint was already made reviewed', 409);
        $this->patientComplaintRepository->makePatientComplaintReviewed($reply, $reviewedByAdminId, $id);

        return ok('Complaint was made reviewed successfully');
    }
}
