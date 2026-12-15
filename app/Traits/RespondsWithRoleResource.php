<?php

namespace App\Traits;

use App\GeneralClasses\Response;
use Illuminate\Http\JsonResponse;

/**
 * For controllers (extending App\Http\Controllers\Controller) that present the same records
 * with a different API Resource depending on the logged-in user's role.
 *
 * Each controller keeps a small private method (e.g. resource()) that lists its role => Resource map
 * and delegates to resourceForRole(); respondWithResource() replaces the repeated
 * "wrap the data, then return jsonResponse()" tail of the actions.
 */
trait RespondsWithRoleResource
{
    /**
     * Wrap $recordOrCollection with the Resource that matches the current user's role.
     *
     * @param array<string, class-string> $resources role value => Resource class
     *        (e.g. UserRoleEnum::ADMIN->value => DoctorToAdminResource::class). The optional 'default'
     *        key serves the roles that are not listed (and users that have no role). When nothing
     *        matches, null is returned.
     * @param mixed $recordOrCollection a model/DTO, or a collection of them when $isCollection is true
     */
    protected function resourceForRole(array $resources, $recordOrCollection, bool $isCollection)
    {
        $role = $this->currentUserRole();

        $resourceClass = $role ? ($resources[$role->value] ?? null) : null;
        $resourceClass ??= $resources['default'] ?? null;

        if (!$resourceClass)
            return null;

        return $isCollection ?
            $resourceClass::collection($recordOrCollection) :
            new $resourceClass($recordOrCollection);
    }

    /**
     * Wrap the response data (when there is any) with the controller's role-based resource method,
     * then send the response as JSON.
     *
     * @param string $resourceMethod name of the controller method that builds the resource
     *                               (signature: ($recordOrCollection, bool $isCollection))
     */
    protected function respondWithResource(
        Response $response,
        bool $isCollection = false,
        string $resourceMethod = 'resource'
    ): JsonResponse {
        if ($response->data)
            $response->data = $this->{$resourceMethod}($response->data, $isCollection);

        return $this->jsonResponse($response);
    }
}
