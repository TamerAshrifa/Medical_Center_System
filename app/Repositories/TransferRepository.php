<?php

namespace App\Repositories;

use App\Enums\AppointmentStatusEnum;
use App\Models\Transfer;
use App\Repositories\Interfaces\TransferRepositoryInterface;

class TransferRepository extends Repository implements TransferRepositoryInterface
{
    public function allPatientTransfers(bool $withAttended, int $patientId)
    {
        return Transfer::
            where('patient_id', $patientId)
            ->when(!$withAttended, function ($q) {
                $q->where(function ($q) {
                    $q->whereDoesntHave('appointment')
                        ->orWhereHas(
                            'appointment',
                            fn($q2) => $q2->whereNot('status', AppointmentStatusEnum::ATTENDED->value)
                        );
                });
            })
            ->orderByDesc('created_at')
            ->get();
    }

    public function paginate(bool $withAttended, int $perPage)
    {
        return Transfer::
            when(!$withAttended, function ($q) {
                $q->where(function ($q) {
                    $q->whereDoesntHave('appointment')
                        ->orWhereHas(
                            'appointment',
                            fn($q2) => $q2->whereNot('status', AppointmentStatusEnum::ATTENDED->value)
                        );
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    public function paginateReceivedTransfers(int $perPage, bool $withAttended, int $doctorId)
    {
        return Transfer::
            where('receiving_doctor_id', $doctorId)
            ->when(!$withAttended, function ($q) {
                $q->where(function ($q) {
                    $q->whereDoesntHave('appointment')
                        ->orWhereHas(
                            'appointment',
                            fn($q2) => $q2->whereNot('status', AppointmentStatusEnum::ATTENDED->value)
                        );
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }
    public function paginateReferredTransfers(int $perPage, bool $withAttended, int $doctorId)
    {
        return Transfer::
            where('referring_doctor_id', $doctorId)
            ->when(!$withAttended, function ($q) {
                $q->where(function ($q) {
                    $q->whereDoesntHave('appointment')
                        ->orWhereHas(
                            'appointment',
                            fn($q2) => $q2->whereNot('status', AppointmentStatusEnum::ATTENDED->value)
                        );
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

}
