<?php

namespace App\Http\Controllers;

use App\DTOs\User\UserDTO;
use App\DTOs\User\UserDTOUpdate;
use App\Enums\UserRoleEnum;
use App\Http\Requests\UserController\StoreUserRequest;
use App\Http\Requests\UserController\UpdateUserRequest;
use App\Http\Resources\User\UserToAdminResource;
use App\Http\Resources\User\UserToDoctorResource;
use App\Http\Resources\User\UserToPatientResource;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Traits\RespondsWithRoleResource;

/**
 * @group User APIs
 */
class UserController extends Controller
{
    use RespondsWithRoleResource;



    public function __construct(
        protected UserService $userService,
    ) {
    }

    /**
     * This private method is GRAVE important, it looks like it's not being used in this class, 
     * but it's used by the RespondsWithRoleResource trait to determine which Resource class to 
     * use for the current user's role; So, DON'T DELETE IT OR CHANGE ITS NAME! otherwise 
     * the trait will break and the API responses will be wrong!
     */
    private function resource($userOrCollectionOfIt, bool $isCollection)
    {
        return $this->resourceForRole([
            UserRoleEnum::ADMIN->value => UserToAdminResource::class,
            UserRoleEnum::PATIENT->value => UserToPatientResource::class,
            UserRoleEnum::DOCTOR->value => UserToDoctorResource::class,
            'default' => UserToPatientResource::class,
        ], $userOrCollectionOfIt, $isCollection);
    }
    /**
     * Add New User
     * 
     * ###For: Web
     * Only admins are allowed to use this API. There is a middleware CheckAdmin on this API route
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $userData = $request->validated();
        if ($request->hasFile('photo')) {
            $userData['photo'] = store_user_photo($request->file('photo'));
        }
        $response = $this->userService->create(UserDTO::fromRequest($userData));

        if (!$response->did_succeed) {
            delete_user_photo($userData['photo'] ?? null);

            return $this->jsonResponse($response);
        }

        return $this->respondWithResource($response);
    }

    /**
     * View All Users
     * 
     * ###For: Web
     * Only admins are allowed to use this API. There is a middleware CheckAdmin on this API route
     */
    public function index(): JsonResponse
    {
        $response = $this->userService->paginate();

        return $this->respondWithResource($response, true);
    }

    /**
     * View a Specified User
     * 
     * ###For: Mobile(Patient - Doctor), Web
     * Everyone in the system is allowed to use this API.
     * ###⚠ Important Info: The response's "data" field content would change based on the logged-in user role!
     * @urlParam id integer required min:1
     */
    public function show(int $id): JsonResponse
    {
        $loggedUser = Auth::user();
        if ($loggedUser->role == null || $loggedUser->role == UserRoleEnum::PATIENT)
            if ($loggedUser->id != $id)
                return error_response('Patients can\'t see other patients profiles');

        $response = $this->userService->show($id);

        return $this->respondWithResource($response);
    }

    /**
     * Update a User
     * 
     * ###For: Mobile(Patient - Doctor), Web
     * Everyone in the system is allowed to use this API.
     * @urlParam id integer required min:1
     */
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        if (Auth::id() != $id)
            return error_response('No one can edit another user\'s information');

        $userData = $request->validated();

        if ($request->hasFile('photo')) {
            $userData['photo'] = store_user_photo($request->file('photo'));
        }
        $response = $this->userService->update($id, UserDTOUpdate::fromRequest($userData));

        if (!$response->did_succeed)
            delete_user_photo($userData['photo'] ?? null);

        return $this->respondWithResource($response);
    }

    /**
     * Delete a User
     * 
     * ###For: Web
     * Only admins are allowed to use this API. There is a middleware CheckAdmin on this API route
     * @urlParam id integer required min:1
     */
    public function destroy(int $id)
    {
        $response = $this->userService->delete($id);

        if (!$response->did_succeed)
            return $this->jsonResponse($response);

        return response()->noContent(204);
    }

    /**
     * Search for a non-roled user
     * ###For: Web
     * Only admins are allowed to use this API.
     * This API is to search for a non-roled user by first_name, returns a collection of non-roled users have similar first_name; This API is used when adding a (Patient - Doctor - Admin) to link them with a specified non-roled user
     * @urlParam search_word string required 
     */
    public function searchForNonRoledUser(string $search_word)
    {
        $response = $this->userService->searchForNonRoledUser($search_word);

        return $this->respondWithResource($response, true);
    }
}
