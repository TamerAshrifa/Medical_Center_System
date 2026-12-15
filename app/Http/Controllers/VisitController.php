<?php

namespace App\Http\Controllers;

use App\DTOs\Visit\VisitDTOUpdate;
use App\Enums\UserRoleEnum;
use App\Http\Requests\VisitController\UpdateVisitRequest;
use App\Http\Resources\Visit\VisitToAdminResource;
use App\Http\Resources\Visit\VisitToDoctorResource;
use App\Http\Resources\Visit\VisitToPatientResource;
use App\Services\VisitService;
use App\Traits\RespondsWithRoleResource;

/**
 * @group Visit APIs
 */
class VisitController extends Controller
{
    use RespondsWithRoleResource;

    /**
     * This private method is GRAVE important, it looks like it's not being used in this class, 
     * but it's used by the RespondsWithRoleResource trait to determine which Resource class to 
     * use for the current user's role; So, DON'T DELETE IT OR CHANGE ITS NAME! otherwise 
     * the trait will break and the API responses will be wrong!
     */
    private function resource($visitOrCollectionOfIt, bool $isCollection)
    {
        return $this->resourceForRole([
            UserRoleEnum::ADMIN->value => VisitToAdminResource::class,
            UserRoleEnum::DOCTOR->value => VisitToDoctorResource::class,
            UserRoleEnum::PATIENT->value => VisitToPatientResource::class,
            'default' => VisitToPatientResource::class,
        ], $visitOrCollectionOfIt, $isCollection);
    }

    public function __construct(
        protected VisitService $visitService,
    ) {
    }


    /**
     * View all visits in the system
     * 
     * ###For: Web
     * Only admins are allowed to use this API
     */
    public function paginate()
    {
        $response = $this->visitService->paginate();

        return $this->respondWithResource($response, true);
    }

    /**
     * View all visits of a specified doctor
     * 
     * ###For: Web, Mobile(Doctor)
     * Only admins and doctors are allowed to use this API
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * @urlParam doctor_id integer required min:1 The ID number of doctor to view it's visits 
     */
    public function paginateDoctorVisits(int $doctor_id)
    {
        $response = $this->visitService->paginateDoctorVisits($doctor_id);

        return $this->respondWithResource($response, true);
    }

    /**
     * View all visits of a specified patient
     * 
     * ###For: Web, Mobile(Patient)
     * Only admins and patients are allowed to use this API
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * @urlParam patient_id integer required min:1 The ID number of patient to view it's visits 
     */
    public function paginatePatientVisits(int $patient_id)
    {
        $response = $this->visitService->paginatePatientVisits($patient_id);

        return $this->respondWithResource($response, true);
    }

    /**
     * View a specified visit
     * 
     * ###For: Web, Mobile(Patient, Doctor)
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * Everyone in the system is allowed to use this API
     * @urlParam id integer required min:1 The ID number of visit to be showen 
     */
    public function show(int $id)
    {
        $response = $this->visitService->find(true, true, $id);

        return $this->respondWithResource($response);
    }

    /**
     * Update a specified visit
     * 
     * ###For: Mobile(Doctor)
     * Only doctors are allowed to use this API
     * @urlParam id integer required min:1 The ID number of visit to be updated 
     */
    public function update(UpdateVisitRequest $request, int $id)
    {
        $response = $this->visitService->update(VisitDTOUpdate::fromRequest($request->validated()), $id);

        return $this->respondWithResource($response);
    }

}

