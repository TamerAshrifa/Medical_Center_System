<?php

namespace App\Repositories;

use App\Enums\PatientComplaintStatusEnum;
use App\Models\PatientComplaint;
use App\Repositories\Interfaces\PatientComplaintRepositoryInterface;

class PatientComplaintRepository extends Repository implements PatientComplaintRepositoryInterface
{
    private function relations(): array
    {
        return [
            ...with_user('patient'),
            ...with_user('reviewedByAdmin'),
        ];
    }
    public function paginate(int $perPage = 10, bool $withReviewed = true)
    {
        return PatientComplaint::query()
            ->with($this->relations())
            ->when(!$withReviewed, fn($q) => $q->whereNot('status', PatientComplaintStatusEnum::REVIEWED->value))
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    public function allPatientComplaints(int $patientId)
    {
        return PatientComplaint::query()
            ->with($this->relations())
            ->where('patient_id', $patientId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function makePatientComplaintReviewed(string $reply, int $reviewedByAdminId, int $id): bool
    {
        return PatientComplaint::findOrFail($id)->update([
            'reply' => $reply,
            'reviewed_by_admin_id' => $reviewedByAdminId,
            'status' => PatientComplaintStatusEnum::REVIEWED->value,
        ]);
    }
    public function isReviewed(int $id): bool
    {
        return PatientComplaint::
            where('id', $id)
            ->where('status', PatientComplaintStatusEnum::REVIEWED->value)
            ->exists();
    }
}
