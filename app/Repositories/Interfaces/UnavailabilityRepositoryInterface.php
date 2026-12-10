<?php

namespace App\Repositories\Interfaces;

use App\Models\Unavailability;

interface UnavailabilityRepositoryInterface extends RepositoryInterface
{
    public function paginateDoctorsUnavailabilities(bool $withPassed = false, int $perPage = 10);
    public function paginateDoctorUnavailabilities(bool $withPassed = false, int $perPage = 10, int $doctorId);
    public function paginateMedicalUnavailabilities(bool $withPassed = false, int $perPage = 10);
    public function isMedicalCenterUnavailability(string $dateOfDay): Unavailability|null;
    public function isDoctorUnavailability(string $dateOfDay, int $doctorId): Unavailability|null;
    public function isThereConflictWithAnotherUnavailabilityForDoctor(string $startDate, string $endDate, int $doctorId): bool;
    public function isThereConflictWithAnotherUnavailabilityForMedicalCenter(string $startDate, string $endDate): bool;

}
