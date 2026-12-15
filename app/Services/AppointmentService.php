<?php

namespace App\Services;

use App\DTOs\Appointment\AppointmentDTO;
use App\DTOs\MedicalRecordAccess\MedicalRecordAccessDTO;
use App\DTOs\Visit\VisitDTO;
use App\Enums\AppointmentStatusEnum;
use App\GeneralClasses\Response;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Visit;
use App\Models\WeekDay;
use App\Repositories\Interfaces\AppointmentRepositoryInterface;
use App\Repositories\Interfaces\UnavailabilityRepositoryInterface;
use App\Repositories\SchedulingRepository;
use App\Repositories\VisitRepository;
use Carbon\Carbon;
use DB;

class AppointmentService extends Service
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected MedicalRecordAccessService $medicalRecordAccessService,
        protected SchedulingRepository $schedulingRepository,
        protected VisitRepository $visitRepository,
        protected UnavailabilityRepositoryInterface $unavailabilityRepository,
    ) {
        parent::__construct();
    }
    public function paginate(?AppointmentStatusEnum $status, bool $withExpired = false): Response
    {
        $records = $this->appointmentRepository->paginate($status, $withExpired, $this->perPage);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function paginateDoctorAppointments(?AppointmentStatusEnum $status, bool $withExpired = false, int $doctorId): Response
    {
        $records = $this->appointmentRepository->paginateDoctorAppointments($status, $withExpired, $this->perPage, $doctorId);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function paginatePatientAppointments(?AppointmentStatusEnum $status, bool $withExpired = false, int $patientId): Response
    {
        $records = $this->appointmentRepository->paginatePatientAppointments($status, $withExpired, $this->perPage, $patientId);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function create(AppointmentDTO $dto): Response
    {
        if (
            Appointment::where('doctor_id', $dto->doctor_id)
                ->where('datetime', $dto->datetime)
                ->where('status', AppointmentStatusEnum::PENDING)
                ->exists()
        ) {
            return fail('Sorry, This appointment time was already taken, please book at another time', 409);
        }
        if ($this->unavailabilityRepository->isMedicalCenterUnavailability(date_ymd($dto->datetime)))
            return fail(
                'Sorry, The medical center has a vacation time on this date, please book at available time',
                409
            );

        if (
            $this->unavailabilityRepository->isDoctorUnavailability(
                date_ymd($dto->datetime),
                $dto->doctor_id
            )
        )
            return fail('Sorry, The doctor has a vacation time on this date, please book at available time', 409);


        $availableTimesResponse = $this->allAvailableTimesToBook($dto->datetime, $dto->doctor_id);
        if (!$availableTimesResponse->did_succeed)
            return fail('Sorry, This appointment time isn\'t available to book', 409);
        $availableTimes = $availableTimesResponse->data;
        return !in_array(Carbon::parse($dto->datetime)->format('H:i'), $availableTimes)
            ? fail(
                'Sorry, This appointment time can\'t be booked, please select a time from available times to book with the doctor',
                409
            )
            : ok(
                'Appointment booked successfully',
                Appointment::create(array_merge($dto->toArray(), [
                    'booking_key' => $dto->doctor_id . ' - ' . $dto->datetime,
                ])),
                201
            );
    }
    public function find($failIfNotExists, bool $withPatient, bool $withDoctor, int $id): Response
    {
        return ok(null, $this->appointmentRepository->find($failIfNotExists, $withPatient, $withDoctor, $id));
    }
    public function cancel(int $id): Response
    {
        $didCancelled = $this->appointmentRepository->updateAppointmentStatus(AppointmentStatusEnum::CANCELLED, $id);

        return !$didCancelled
            ? fail('Failed to cancel the appointment, please try again', 500)
            : ok('Appointment cancelled successfully');
    }
    public function makeAppointmentMissed(int $id): Response
    {
        $didSucceed = $this->appointmentRepository->updateAppointmentStatus(AppointmentStatusEnum::MISSED, $id);

        return !$didSucceed
            ? fail('Failed to make the appointment missed, please try again', 500)
            : ok('Appointment was made missed successfully');
    }
    public function makeAppointmentAttended(VisitDTO $dto): Response
    {
        // Checking if the appointment was already made attended, if yes, then return a response to the user
        if (
            Appointment::where('id', $dto->appointment_id)->whereHas('visit')->exists()
        )
            return ok('This appointment was already made attended');


        DB::transaction(function () use ($dto) {
            $this->appointmentRepository->updateAppointmentStatus(AppointmentStatusEnum::ATTENDED, $dto->appointment_id);

            $createdVisitId = Visit::create($dto->toArray())->id;

            $appointment = Appointment::findOrFail($dto->appointment_id, ['patient_id', 'doctor_id']);

            $this->medicalRecordAccessService->create(MedicalRecordAccessDTO::fromRequest([
                'visit_id' => $createdVisitId,
                'patient_id' => $appointment->patient_id,
                'can_accessed_by_doctor_id' => $appointment->doctor_id,
            ]));
        });


        return ok('Appointment attended successfully, a visit was made');
    }
    public function allAvailableTimesToBook(string $dateOfDay, int $doctorId): Response
    {
        if (!Doctor::where('id', $doctorId)->valueOrFail('is_active'))
            return fail('Sorry, doctor is no more available in the medical center', 200);

        $dateOfDay = date_ymd($dateOfDay);
        $dayWorkTimes = $this->schedulingRepository->allAvailableTimesToBook($dateOfDay, $doctorId, false);

        if ($dayWorkTimes->isEmpty())
            return fail('Sorry, doctor is not available on the specified day', 200);

        $dayWorkTime = null;

        $idOfDay = WeekDay::query()->where('name', Carbon::parse($dateOfDay)->dayName)->valueOrFail('id');
        foreach ($dayWorkTimes as $day)
            if ($day->weekday_id == $idOfDay) {
                $dayWorkTime = $day;
                break;
            }

        if (!$dayWorkTime)
            return fail('Sorry, doctor is not available on the specified day', 200);

        $appointment_duration = Doctor::where('id', $doctorId)->valueOrFail('appointment_duration');
        $dayTime = $dayWorkTime->start_time->copy();
        $availableTimes = [];

        while ($dayTime->copy()->addMinutes($appointment_duration)->lessThanOrEqualTo($dayWorkTime->end_time)) {
            $availableTimes[] = $dayTime->format('H:i');
            $dayTime = $dayTime->addMinutes($appointment_duration);
        }

        if (empty($availableTimes))
            return ok(null, []);

        $appointments = $this->appointmentRepository->getBookedAppointmentsOfDoctorInDate($dateOfDay, $doctorId);

        foreach ($appointments as $app) {
            $valueToRemoveIfExists = $app->datetime->format('H:i');
            if (in_array($valueToRemoveIfExists, $availableTimes, true))
                $availableTimes = array_values(array_filter(
                    $availableTimes,
                    fn($item) => $item !== $valueToRemoveIfExists
                ));
        }
        return ok(null, $availableTimes);
    }

}