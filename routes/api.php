<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorSpecialityController;
use App\Http\Controllers\MedicalRecordAccessController;
use App\Http\Controllers\PatientComplaintController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SpecialityController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\UnavailabilityController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\WorkScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1)  ->  final URL: /api/v1/...
|--------------------------------------------------------------------------
|
| URL conventions
|   - Resources are plural, lowercase, kebab-case nouns:   /work-schedules
|   - The HTTP verb carries the action:                    GET read | POST create | PUT update | DELETE remove
|   - Non-CRUD actions are POST sub-resources:             POST /appointments/{id}/cancel
|   - A child collection is nested under its parent:       GET  /doctors/{doctor_id}/visits
|   - A value segment always follows the word naming it:   /doctors/{doctor_id}   /status/{status}
|
| Route parameters (names AND order) are a contract with other classes, do not
| rename or reorder them without updating those classes:
|   - Middleware read them by name, e.g. $request->route('doctor_id').
|   - Laravel passes them to controller methods by position.
| For the same reason the filter flags (status, with_expired, with_passed ...)
| stay path segments, written as labelled pairs that come before the owner id:
|   /appointments/status/{status}/with-expired/{with_expired}/doctors/{doctor_id}
|
*/

// Route parameter constraints: a malformed id or flag never reaches the controller, it is
// answered with 404 (instead of a TypeError 500, or a silently coerced boolean).
$constraints = array_merge(
    // Numeric identifiers
    array_fill_keys([
        'id', 'user_id', 'doctor_id', 'doctorId', 'patient_id', 'visit_id', 'transfer_id',
        'receiving_doctor_id', 'maker_id', 'room_id', 'roomId', 'speciality_id', 'specialityId',
    ], '[0-9]+'),
    // Boolean flags
    array_fill_keys([
        'with_expired', 'with_unactive', 'with_attended', 'with_passed', 'with_reviewed',
        'with_unactive_doctors', 'active_doctors_only',
    ], '0|1|true|false'),
);

Route::where($constraints)->prefix('v1')->name('api.v1.')->group(function () {

    // Authentication (public, rate limited)
    Route::controller(AuthController::class)->prefix('auth')->middleware('throttle:3,1')->group(function () {
        Route::post('register', 'register')->name('auth.register');
        Route::post('verify-otp', 'verifyOtp')->name('auth.verify-otp');
        Route::post('login', 'login')->name('auth.login');
        Route::post('forgot-password', 'forgotPassword')->name('auth.forgot-password');
        Route::post('reset-password', 'resetPassword')->name('auth.reset-password');
    });

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('auth/logout', [AuthController::class, 'logout'])
            ->middleware('throttle:1,1')
            ->name('auth.logout');

        // Users
        Route::controller(UserController::class)->group(function () {
            Route::post('users', 'store')
                ->middleware('CheckAdmin')
                ->name('users.store');
            Route::get('users', 'index')
                ->middleware('CheckAdmin')
                ->name('users.index');
            // Users that have no role yet (used to link them to a new patient / doctor / admin)
            Route::get('users/without-role/search/{search_word}', 'searchForNonRoledUser')
                ->middleware('CheckAdmin')
                ->name('users.search-without-role');
            Route::get('users/{id}', 'show')
                ->name('users.show');
            Route::put('users/{id}', 'update')
                ->name('users.update');
        });

        // Patients
        Route::controller(PatientController::class)->group(function () {
            Route::post('patients', 'store')
                ->middleware('StorePatientMiddleware')
                ->name('patients.store');
            Route::get('patients', 'index')
                ->middleware('CheckAdmin')
                ->name('patients.index');
            Route::get('patients/search/{search_word}', 'search')
                ->middleware('CheckDoctor')
                ->name('patients.search');
            Route::get('patients/{id}', 'show')
                ->middleware('ShowPatientMiddleware')
                ->name('patients.show');
            Route::put('patients/{id}', 'update')
                ->middleware(['CheckPatientOnly', 'UpdatePatientMiddleware'])
                ->name('patients.update');
            Route::delete('patients/{id}', 'destroy')
                ->middleware('CheckAdmin')
                ->name('patients.destroy');
        });

        // Admins
        Route::controller(AdminController::class)->middleware('CheckAdmin')->group(function () {
            Route::get('admins/search/{search_word}', 'search')
                ->name('admins.search');
            // {user_id}: the (role-less) user to promote to admin
            Route::post('admins/users/{user_id}', 'store')
                ->name('admins.store');
            Route::post('admins/{id}/deactivate', 'destroy')
                ->name('admins.deactivate');
            Route::post('admins/{id}/activate', 'activate')
                ->name('admins.activate');
        });

        // Monthly reports (handled by AdminController, admins only)
        Route::controller(AdminController::class)->middleware('CheckAdmin')->group(function () {
            Route::get('monthly-reports', 'paginateMonthlyReports')
                ->name('monthly-reports.index');
            Route::post('monthly-reports', 'requestMonthlyReport')
                ->middleware('throttle:1,1')
                ->name('monthly-reports.store');
        });

        // Rooms
        Route::controller(RoomController::class)->group(function () {
            Route::post('rooms', 'store')
                ->middleware('CheckAdmin')
                ->name('rooms.store');
            Route::get('rooms', 'index')
                ->middleware('CheckAdmin')
                ->name('rooms.index');
            Route::get('rooms/{roomId}', 'show')
                ->name('rooms.show');
            Route::put('rooms/{roomId}', 'update')
                ->middleware('CheckAdmin')
                ->name('rooms.update');
            Route::delete('rooms/{roomId}', 'destroy')
                ->middleware('CheckAdmin')
                ->name('rooms.destroy');
        });

        // Doctors
        Route::controller(DoctorController::class)->group(function () {
            Route::post('doctors', 'store')
                ->middleware('CheckAdmin')
                ->name('doctors.store');
            Route::get('doctors/with-inactive/{with_unactive}', 'index')
                ->name('doctors.index');
            Route::get('doctors/search/{search_word}', 'search')
                ->name('doctors.search');
            Route::get('doctors/{doctor_id}', 'show')
                ->name('doctors.show');
            Route::put('doctors/{doctor_id}', 'update')
                ->middleware(['CheckDoctorOnly', 'UpdateDoctorMiddleware'])
                ->name('doctors.update');
            Route::delete('doctors/{doctorId}', 'destroy')
                ->middleware('CheckAdmin')
                ->name('doctors.destroy');
            Route::post('doctors/{id}/deactivate', 'deactivate')
                ->middleware('CheckAdmin')
                ->name('doctors.deactivate');
            Route::post('doctors/{id}/activate/rooms/{room_id}', 'activate')
                ->middleware('CheckAdmin')
                ->name('doctors.activate');
        });

        // Specialities
        Route::controller(SpecialityController::class)->group(function () {
            Route::post('specialities', 'store')
                ->middleware('CheckAdmin')
                ->name('specialities.store');
            Route::get('specialities', 'index')
                ->name('specialities.index');
            Route::get('specialities/{specialityId}', 'show')
                ->name('specialities.show');
            Route::put('specialities/{specialityId}', 'update')
                ->middleware('CheckAdmin')
                ->name('specialities.update');
            Route::delete('specialities/{specialityId}', 'destroy')
                ->middleware('CheckAdmin')
                ->name('specialities.destroy');
        });

        // Doctor specialities (a speciality linked to a doctor, with the doctor's experience data)
        Route::controller(DoctorSpecialityController::class)->group(function () {
            Route::post('doctor-specialities', 'store')
                ->middleware('CheckDoctor')
                ->name('doctor-specialities.store');
            Route::get('doctor-specialities', 'index')
                ->middleware('CheckAdmin')
                ->name('doctor-specialities.index');
            Route::get('doctors/{doctor_id}/specialities', 'indexForDoctor')
                ->name('doctor-specialities.by-doctor');
            Route::get('specialities/{speciality_id}/doctors/active-only/{active_doctors_only}', 'indexForSpeciality')
                ->name('doctor-specialities.by-speciality');
            Route::get('doctor-specialities/{id}', 'show')
                ->name('doctor-specialities.show');
            Route::put('doctor-specialities/{id}', 'update')
                ->middleware(['CheckDoctor', 'UpdateDoctorSpecialityMiddleware'])
                ->name('doctor-specialities.update');
            Route::delete('doctor-specialities/{id}', 'destroy')
                ->middleware(['CheckDoctor', 'DeleteDoctorSpecialityMiddleware'])
                ->name('doctor-specialities.destroy');
        });

        // Scheduling
        Route::controller(WorkScheduleController::class)->group(function () {
            Route::get('week-days', 'indexWeekDays')
                ->name('week-days.index');
            Route::post('work-schedules', 'store')
                ->middleware('CheckDoctor')
                ->name('work-schedules.store');
            Route::get('work-schedules/doctors/with-expired/{with_expired}/with-inactive-doctors/{with_unactive_doctors}', 'paginateDoctorsWorkSchedules')
                ->middleware('CheckAdmin')
                ->name('work-schedules.doctors');
            Route::get('work-schedules/medical-center/with-expired/{with_expired}', 'paginateMedicalCenterWorkSchedules')
                ->middleware('CheckAdmin')
                ->name('work-schedules.medical-center');
            Route::get('doctors/{doctor_id}/work-schedules/with-expired/{with_expired}', 'paginateDoctorWorkSchedules')
                ->middleware(['CheckDoctor', 'PaginateDoctorWorkSchedulesMiddleware'])
                ->name('work-schedules.by-doctor');
        });

        // Appointments
        Route::controller(AppointmentController::class)->group(function () {
            Route::get('doctors/{doctor_id}/available-times', 'allAvailableTimesToBook')
                ->middleware('CheckPatientOnly')
                ->name('appointments.available-times');
            Route::post('doctors/{doctor_id}/appointments', 'store')
                ->middleware('CheckPatientOnly')
                ->name('appointments.store');
            Route::get('appointments/status/{status}/with-expired/{with_expired}', 'paginate')
                ->middleware('CheckAdmin')
                ->name('appointments.index');
            Route::get('appointments/status/{status}/with-expired/{with_expired}/doctors/{doctor_id}', 'paginateDoctorAppointments')
                ->middleware(['CheckDoctor', 'PaginateDoctorAppointmentsMiddleware'])
                ->name('appointments.by-doctor');
            Route::get('appointments/status/{status}/with-expired/{with_expired}/patients/{patient_id}', 'paginatePatientAppointments')
                ->middleware(['CheckPatient', 'PaginatePatientAppointmentsMiddleware'])
                ->name('appointments.by-patient');
            Route::get('appointments/{id}', 'show')
                ->middleware('ShowAppointmentMiddleware')
                ->name('appointments.show');
            Route::post('appointments/{id}/cancel', 'cancelAppointment')
                ->middleware(['CheckPatientOnly', 'CancelAppointmentMiddleware'])
                ->name('appointments.cancel');
            Route::post('appointments/{id}/mark-missed', 'makeAppointmentMissed')
                ->middleware(['CheckDoctorOnly', 'MakeAppointmentMissedMiddleware'])
                ->name('appointments.mark-missed');
            Route::post('appointments/{id}/mark-attended', 'makeAppointmentAttended')
                ->middleware(['CheckDoctorOnly', 'MakeAppointmentAttendedMiddleware'])
                ->name('appointments.mark-attended');
        });

        // Visits
        Route::controller(VisitController::class)->group(function () {
            Route::get('visits', 'paginate')
                ->middleware('CheckAdmin')
                ->name('visits.index');
            Route::get('doctors/{doctor_id}/visits', 'paginateDoctorVisits')
                ->middleware(['CheckDoctor', 'PaginateDoctorVisitsMiddleware'])
                ->name('visits.by-doctor');
            Route::get('patients/{patient_id}/visits', 'paginatePatientVisits')
                ->middleware(['CheckPatient', 'PaginatePatientVisitsMiddleware'])
                ->name('visits.by-patient');
            Route::get('visits/{id}', 'show')
                ->middleware('ShowVisitMiddleware')
                ->name('visits.show');
            Route::put('visits/{id}', 'update')
                ->middleware(['CheckDoctorOnly', 'UpdateVisitMiddleware'])
                ->name('visits.update');
        });

        // Medical record accesses (access permissions a patient gives to doctors)
        Route::controller(MedicalRecordAccessController::class)->group(function () {
            Route::post('medical-record-accesses/doctors/{doctor_id}/visits/{visit_id}', 'store')
                ->middleware(['CheckPatientOnly', 'StoreMedicalRecordAccessMiddleware'])
                ->name('medical-record-accesses.store');
            Route::get('medical-record-accesses/with-inactive/{with_unactive}/doctors/{doctor_id}', 'paginateDoctorMedicalRecordAccesses')
                ->middleware(['CheckDoctor', 'PaginateDoctorMedicalRecordAccessesMiddleware'])
                ->name('medical-record-accesses.by-doctor');
            Route::get('medical-record-accesses/with-inactive/{with_unactive}/patients/{patient_id}', 'paginatePatientMedicalRecordAccesses')
                ->middleware(['CheckPatient', 'PaginatePatientMedicalRecordAccessesMiddleware'])
                ->name('medical-record-accesses.by-patient');
            Route::get('medical-record-accesses/with-inactive/{with_unactive}/visits/{visit_id}', 'paginateVisitMedicalRecordAccesses')
                ->middleware(['CheckPatient', 'PaginateVisitMedicalRecordAccessesMiddleware'])
                ->name('medical-record-accesses.by-visit');
            Route::delete('medical-record-accesses/{id}', 'destroy')
                ->middleware(['CheckPatientOnly', 'DestroyMedicalRecordAccessMiddleware'])
                ->name('medical-record-accesses.destroy');
        });

        // Patient complaints
        Route::controller(PatientComplaintController::class)->group(function () {
            Route::post('complaints', 'store')
                ->middleware(['CheckPatientOnly', 'throttle:1,1'])
                ->name('complaints.store');
            Route::get('complaints/with-reviewed/{with_reviewed}', 'paginate')
                ->middleware('CheckAdmin')
                ->name('complaints.index');
            Route::get('patients/{patient_id}/complaints', 'allPatientComplaints')
                ->middleware(['CheckPatient', 'AllPatientComplaintsMiddleware'])
                ->name('complaints.by-patient');
            Route::get('complaints/{patient_id}', 'show')
                ->middleware(['CheckPatient', 'ShowPatientComplaintMiddleware'])
                ->name('complaints.show');
            // {reply}: the admin's reply text, {id}: the complaint being reviewed
            Route::post('complaints/reply/{reply}/review/{id}', 'makePatientComplaintReviewed')
                ->middleware('CheckAdmin')
                ->name('complaints.review');
        });

        // Transfers (a doctor refers a patient to another doctor)
        Route::controller(TransferController::class)->group(function () {
            Route::post('transfers/patients/{patient_id}/receiving-doctors/{receiving_doctor_id}', 'store')
                ->middleware(['CheckDoctorOnly', 'StoreTransferMiddleware'])
                ->name('transfers.store');
            Route::get('transfers/with-attended/{with_attended}', 'paginate')
                ->middleware('CheckAdmin')
                ->name('transfers.index');
            Route::get('transfers/with-attended/{with_attended}/patients/{patient_id}', 'allPatientTransfers')
                ->middleware(['CheckPatient', 'AllPatientTransfersMiddleware'])
                ->name('transfers.by-patient');
            Route::get('transfers/with-attended/{with_attended}/referring-doctors/{doctor_id}', 'paginateReferredTransfers')
                ->middleware(['CheckDoctor', 'PaginateReferredTransfersMiddleware'])
                ->name('transfers.referred-by-doctor');
            Route::get('transfers/with-attended/{with_attended}/receiving-doctors/{doctor_id}', 'paginateReceivedTransfers')
                ->middleware(['CheckDoctor', 'PaginateReceivedTransfersMiddleware'])
                ->name('transfers.received-by-doctor');
            Route::get('transfers/{id}', 'show')
                ->middleware('ShowTransferMiddleware')
                ->name('transfers.show');
            Route::post('transfers/{transfer_id}/appointments', 'makeAppointmentForTransfer')
                ->middleware(['CheckPatientOnly', 'MakeAppointmentForTransferMiddleware'])
                ->name('transfers.book-appointment');
            Route::post('transfers/{transfer_id}/reschedule-appointment', 'makeAnotherAppointmentForTransfer')
                ->middleware(['CheckPatientOnly', 'MakeAnotherAppointmentForTransferMiddleware'])
                ->name('transfers.reschedule-appointment');
        });

        // Unavailabilities (periods when a doctor, or the whole medical center, can't receive patients)
        Route::controller(UnavailabilityController::class)->group(function () {
            // {maker_id}: the doctor's id, or the admin's own id for a medical-center unavailability
            Route::post('unavailabilities/makers/{maker_id}', 'store')
                ->middleware(['CheckDoctor', 'StoreUnavailabilityMiddleware'])
                ->name('unavailabilities.store');
            Route::get('unavailabilities/with-passed/{with_passed}/doctors', 'paginateDoctorsUnavailabilities')
                ->middleware('CheckAdmin')
                ->name('unavailabilities.doctors');
            Route::get('unavailabilities/with-passed/{with_passed}/doctors/{doctor_id}', 'paginateDoctorUnavailabilities')
                ->middleware(['CheckDoctor', 'PaginateDoctorUnavailabilitiesMiddleware'])
                ->name('unavailabilities.by-doctor');
            Route::get('unavailabilities/with-passed/{with_passed}/medical-center', 'paginateMedicalUnavailabilities')
                ->middleware('CheckAdmin')
                ->name('unavailabilities.medical-center');
        });
    });
});