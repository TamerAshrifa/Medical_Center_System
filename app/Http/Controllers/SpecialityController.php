<?php

namespace App\Http\Controllers;

use App\DTOs\Speciality\SpecialityDTO;
use App\DTOs\Speciality\SpecialityDTOUpdate;
use App\Enums\UserRoleEnum;
use App\Http\Requests\SpecialityController\StoreSpecialityRequest;
use App\Http\Requests\SpecialityController\UpdateSpecialityRequest;
use App\Http\Resources\Speciality\SpecialityToAdminResource;
use App\Http\Resources\Speciality\SpecialityToDoctorResource;
use App\Http\Resources\Speciality\SpecialityToPatientResource;
use App\Services\SpecialityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Traits\RespondsWithRoleResource;

/**
 * @group Speciality APIs
 */
class SpecialityController extends Controller
{
    use RespondsWithRoleResource;

    public function __construct(
        protected SpecialityService $specialityService,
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
            UserRoleEnum::ADMIN->value => SpecialityToAdminResource::class,
            UserRoleEnum::PATIENT->value => SpecialityToPatientResource::class,
            UserRoleEnum::DOCTOR->value => SpecialityToDoctorResource::class,
        ], $recordOrCollection, $isCollection);
    }
    /**
     * Add New Speciality
     * 
     * ###For: Web
     * Only admins are allowed to use this API. There is a middleware CheckAdmin on this API route
     */
    public function store(StoreSpecialityRequest $request): JsonResponse
    {
        $specialityData = array_merge($request->validated(), [
            'added_by_admin_id' => Auth::user()->admin->id,
        ]);
        $response = $this->specialityService->add(SpecialityDTO::fromRequest($specialityData));

        return $this->respondWithResource($response);
    }

    /**
     * View All Specialities
     * 
     * ###For: Mobile(Patient - Doctor), Web
     * Everyone in the system is allowed to use this API.
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     */
    public function index(): JsonResponse
    {
        $response = $this->specialityService->paginate($this->currentUserRole());

        return $this->respondWithResource($response, true);
    }

    /**
     * View a Specified Speciality
     * 
     * ###For: Mobile(Patient - Doctor), Web
     * Everyone in the system is allowed to use this API.
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * @urlParam specialityId integer required min:1 
     */
    public function show(int $specialityId): JsonResponse
    {
        $response = $this->specialityService->show($specialityId, $this->currentUserRole());

        return $this->respondWithResource($response);
    }

    /**
     * Update a Speciality
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     * @urlParam specialityId integer required min:1 
     */
    public function update(UpdateSpecialityRequest $request, int $specialityId): JsonResponse
    {
        $response = $this->specialityService->update(
            SpecialityDTOUpdate::fromRequest($request->validated()),
            $specialityId
        );

        return $this->respondWithResource($response);
    }

    /**
     * Delete a Speciality
     * 
     * ###For: Web
     * Only admins are allowed to use this API.
     * @urlParam specialityId integer required min:1 
     */

    public function destroy(int $specialityId)
    {
        $response = $this->specialityService->delete($specialityId);

        if (!$response->did_succeed)
            return $this->jsonResponse($response);

        return response()->noContent(204);
    }
}

