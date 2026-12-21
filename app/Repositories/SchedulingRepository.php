<?php

namespace App\Repositories;

use App\Enums\WorkScheduleTypeEnum;
use App\Models\WorkSchedule;
use App\Repositories\Interfaces\SchedulingRepositoryInterface;
use App\Repositories\Interfaces\UnavailabilityRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class SchedulingRepository extends Repository implements SchedulingRepositoryInterface
{
    public function __construct(
        protected UnavailabilityRepositoryInterface $unavailabilityRepository,
    ) {
    }

    public function paginateDoctorsWorkSchedules(bool $withExpired = false, bool $withUnactiveDoctors = false, int $perPage = 10)
    {
        return WorkSchedule::whereHas('doctorWorkSchedule')
            ->with([
                'doctorWorkSchedule',
                'doctorWorkSchedule.doctor:id,user_id,is_active',
                'doctorWorkSchedule.doctor.user:id,first_name,last_name',
            ])
            // Always requires an existing (not deleted) doctor; the active-only filter stays optional
            ->whereHas('doctorWorkSchedule.doctor', fn($q) => $q->when(!$withUnactiveDoctors, fn($q2) => $q2->active()))
            ->where('type', WorkScheduleTypeEnum::DOCTOR->value)
            ->orderBy('created_at', 'desc')
            ->when(!$withExpired, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('effective_to_date', '>=', Carbon::today())
                        ->orWhereNull('effective_to_date');
                });
            })
            ->paginate($perPage);
    }
    public function paginateDoctorWorkSchedules(int $doctorId, bool $withExpired = false, int $perPage = 10)
    {
        // whereHas('doctor'): the schedules of a deleted doctor are not listed
        return WorkSchedule::query()
            ->whereHas(
                'doctorWorkSchedule',
                fn($q) => $q->where('doctor_id', $doctorId)->whereHas('doctor')
            )
            ->with([
                'doctorWorkSchedule',
                ...with_user('doctorWorkSchedule.doctor'),
            ])
            ->where('type', WorkScheduleTypeEnum::DOCTOR->value)
            ->when(!$withExpired, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('effective_to_date', '>=', Carbon::today())
                        ->orWhereNull('effective_to_date');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    public function paginateMedicalCenterWorkSchedules(bool $withExpired = false, int $perPage = 10)
    {
        return WorkSchedule::query()
            ->whereHas('medicalCenterWorkSchedule')
            ->with([
                'medicalCenterWorkSchedule',
                ...with_user('medicalCenterWorkSchedule.madeByAdmin'),
            ])
            ->where('type', WorkScheduleTypeEnum::MEDICAL_CENTER->value)
            ->when(!$withExpired, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('effective_to_date', '>=', Carbon::now())
                        ->orWhereNull('effective_to_date');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    public function allMedicalCenterWorkSchedules(bool $withExpired = false, bool $withMedicalCenterWorkSchedule = false, bool $withDayWorkTimes = false)
    {
        return WorkSchedule::whereHas('medicalCenterWorkSchedule')
            ->where('type', WorkScheduleTypeEnum::MEDICAL_CENTER->value)
            ->when(!$withExpired, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('effective_to_date', '>=', Carbon::today())
                        ->orWhereNull('effective_to_date');
                });
            })
            ->when($withMedicalCenterWorkSchedule, fn($q) => $q->with('medicalCenterWorkSchedule'))
            ->when($withDayWorkTimes, fn($q) => $q->with('dayWorkTimes'))
            ->orderBy('created_at', 'asc')
            ->get();
    }
    public function findOldestMedicalCenterWorkSchedule(bool $considerExpiration = true, $failIfNotExists = true): WorkSchedule|null
    {
        $today = Carbon::today();
        $query = WorkSchedule::query()
            ->where('type', WorkScheduleTypeEnum::MEDICAL_CENTER->value)
            ->when(
                $considerExpiration,
                function ($q) use ($today) {
                    $q->whereNull('effective_to_date')
                        ->orWhere('effective_to_date', '>=', $today);
                }
            )
            ->orderBy('effective_from_date');

        return $failIfNotExists ?
            $query->firstOrFail() :
            $query->first();
    }
    public function getDoctorsNotExpiredWorkSchedulesContainOrAfterDate(string $addedScheduleEffectiveFromDate)
    {
        return WorkSchedule::query()
            ->selectRaw('day_work_times.weekday_id, min(day_work_times.start_time) as start_time, max(day_work_times.end_time) as end_time')
            ->join('day_work_times', 'work_schedules.id', '=', 'day_work_times.work_schedule_id')
            ->where('work_schedules.type', WorkScheduleTypeEnum::DOCTOR->value)
            ->where(function ($q) use ($addedScheduleEffectiveFromDate) {
                $q->where('work_schedules.effective_to_date', '>=', $addedScheduleEffectiveFromDate)
                    ->orWhereNull('work_schedules.effective_to_date');
            })
            ->groupBy('day_work_times.weekday_id')
            ->get();
    }
    public function findLastDoctorWorkSchedule($failIfNotExists = true, int $doctorId): WorkSchedule|null
    {
        $query = WorkSchedule::query()
            ->whereHas('doctorWorkSchedule', fn($q) => $q->where('doctor_id', $doctorId))
            ->where('type', WorkScheduleTypeEnum::DOCTOR->value)
            ->WhereNull('effective_to_date');

        return $failIfNotExists ? $query->firstOrFail() : $query->first();
    }
    public function updateLastWorkScheduleExpireDate(string $effectiveToDate, WorkScheduleTypeEnum $type, int $makerId): bool
    {
        $workSchedule = ($type == WorkScheduleTypeEnum::MEDICAL_CENTER) ?
            // Find last medical center work schedule 
            WorkSchedule::where('type', WorkScheduleTypeEnum::MEDICAL_CENTER->value)
                ->whereNull('effective_to_date')
                ->first() :
            $this->findLastDoctorWorkSchedule(false, $makerId);

        if (!$workSchedule)
            return true;

        return $workSchedule->update([
            'effective_to_date' => $effectiveToDate
        ]) > 0;
    }
    public function allAvailableTimesToBook(string $dateOfDay, int $doctorId, bool $failIfScheduleNotExists = true)
    {
        $d = date_ymd($dateOfDay);
        if (
            $this->unavailabilityRepository->isMedicalCenterUnavailability($d) ||
            $this->unavailabilityRepository->isDoctorUnavailability($d, $doctorId)
        )
            return Collection::empty();

        $query = WorkSchedule::query()
            ->with(['dayWorkTimes'])
            ->whereHas('doctorWorkSchedule', fn($q) => $q->where('doctor_id', $doctorId))
            ->where(function ($query) use ($dateOfDay) {
                $query->where(function ($query) use ($dateOfDay) {
                    $query->where('effective_from_date', '<=', $dateOfDay)
                        ->where('effective_to_date', '>=', $dateOfDay);
                })
                    ->orWhere(function ($query) use ($dateOfDay) {
                        $query->where('effective_from_date', '<=', $dateOfDay)
                            ->whereNull('effective_to_date');
                    });
            })
            ->orderByRaw('effective_to_date is null asc');

        if ($failIfScheduleNotExists)
            return $query->firstOrFail()->dayWorkTimes;

        $returned = $query->first();
        return $returned ?
            $returned->dayWorkTimes :
            Collection::empty();
    }
}
