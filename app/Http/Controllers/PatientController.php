<?php

namespace App\Http\Controllers;

use App\DTOs\Patient\PatientDTO;
use App\DTOs\Patient\PatientDTOUpdate;
use App\Enums\UserRoleEnum;
use App\Http\Requests\PatientController\StorePatientRequest;
use App\Http\Requests\PatientController\UpdatePatientRequest;
use App\Http\Resources\Patient\PatientToAdminResource;
use App\Http\Resources\Patient\PatientToDoctorResource;
use App\Http\Resources\Patient\PatientToItselfResource;
use App\Models\User;
use App\Services\PatientService;
use App\Traits\RespondsWithRoleResource;

/**
 * @group Patient APIs
 */
class PatientController extends Controller
{
    use RespondsWithRoleResource;

    public function __construct(
        protected PatientService $patientService,
    ) {
    }

    /**
     * This private method is GRAVE important, it looks like it's not being used in this class, 
     * but it's used by the RespondsWithRoleResource trait to determine which Resource class to 
     * use for the current user's role; So, DON'T DELETE IT OR CHANGE ITS NAME! otherwise 
     * the trait will break and the API responses will be wrong!
     */
    private function resource($recordOrCollection, bool $isCollection)
    {
        return $this->resourceForRole([
            UserRoleEnum::ADMIN->value => PatientToAdminResource::class,
            UserRoleEnum::DOCTOR->value => PatientToDoctorResource::class,
            UserRoleEnum::PATIENT->value => PatientToItselfResource::class,
        ], $recordOrCollection, $isCollection);
    }
    /**
     * Add New Patient
     * 
     * ###For: Mobile (Patient), Web
     * Only non-completed users, and admins are allowed to use this API.
     * (Non-completed users are the users who were created but without specifing their role)
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     */
    public function store(StorePatientRequest $request)
    {
        $user = User::find($request->user_id);
        if ($user->role != null)
            return error_response('User is already a ' . $user->role->value . ', it can\'t be modified', 409);

        $response = $this->patientService->add(PatientDTO::fromRequest($request->validated()));

        return $this->respondWithResource($response);
    }

    /**
     * Show All Patients
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     */
    public function index()
    {
        $response = $this->patientService->paginate();

        return $this->respondWithResource($response, true);
    }

    /**
     * Show Specified Patient
     * 
     * ###For: Mobile (Patient, Doctor), Web
     * Everyone in the system can use this API, but patients can only see their own information
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * @urlParam id integer required min:1
     */
    public function show(int $id)
    {
        $response = $this->patientService->show($id);

        return $this->respondWithResource($response);
    }

    /**
     * Update Patient
     * 
     * ###For: Mobile (Patient)
     * Only patients are allowed to use this API.
     * @urlParam patientId integer required min:1
     */
    public function update(UpdatePatientRequest $request, int $id)
    {
        $response = $this->patientService->update(
            PatientDTOUpdate::fromRequest($request->validated()),
            $id
        );

        return $this->respondWithResource($response);
    }

    /**
     * Delete Patient
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     * The patient (and the user account) is soft deleted: it is hidden and can't log in anymore,
     * but the appointments, visits and transfers history is kept.
     * Responds with 409 while the patient has upcoming pending appointments.
     * @urlParam id integer required
     */
    public function destroy(int $id)
    {
        $response = $this->patientService->delete($id);

        if (!$response->did_succeed)
            return $this->jsonResponse($response);

        return response()->noContent(204);
    }

    /**
     * Search for a Patient
     * 
     * ###For: Mobile(Doctor), Web
     * Only Doctors and Admins are allowed to use this API.
     * This API is to search for a patient by first_name, returns a collection of patients have similar first_name
     * @urlParam search_word string required 
     */
    public function search(string $search_word)
    {
        $response = $this->patientService->search($search_word);

        return $this->respondWithResource($response, true);
    }

}
