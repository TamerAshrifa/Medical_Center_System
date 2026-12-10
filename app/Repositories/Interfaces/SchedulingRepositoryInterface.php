<?php

namespace App\Repositories\Interfaces;

use App\Enums\WorkScheduleTypeEnum;
use App\Models\WorkSchedule;

interface SchedulingRepositoryInterface extends RepositoryInterface
{
    public function paginateDoctorsWorkSchedules(bool $withExpired = false, bool $withUnactiveDoctors = false, int $perPage = 10);
    public function paginateDoctorWorkSchedules(int $doctorId, bool $withExpired = false, int $perPage = 10);
    public function paginateMedicalCenterWorkSchedules(bool $withExpired = false, int $perPage = 10);
    public function allMedicalCenterWorkSchedules(bool $withExpired = false, bool $withMedicalCenterWorkSchedule = false, bool $withDayWorkTimes = false);
    public function findOldestMedicalCenterWorkSchedule(bool $considerExpiration = true, $failIfNotExists = true): WorkSchedule|null;
    public function getDoctorsNotExpiredWorkSchedulesContainOrAfterDate(string $addedScheduleEffectiveFromDate);
    public function findLastDoctorWorkSchedule($failIfNotExists = true, int $doctorId): WorkSchedule|null;
    public function updateLastWorkScheduleExpireDate(string $effectiveToDate, WorkScheduleTypeEnum $type, int $makerId): bool;
    public function allAvailableTimesToBook(string $dateOfDay, int $doctorId, bool $failIfScheduleNotExists = true);
}