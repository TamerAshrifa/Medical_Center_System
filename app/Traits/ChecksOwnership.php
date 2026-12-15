<?php

namespace App\Traits;

use App\Enums\UserRoleEnum;
use App\GeneralClasses\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * For authorization middleware that must make sure a doctor / patient only touches their own records.
 *
 * The deny* methods return the 403 response when access must be refused and null otherwise, so a
 * middleware can be written as:
 *
 *     return $this->denyIfNotOwnRouteId($request, UserRoleEnum::DOCTOR, 'doctor_id', 'Not allowed')
 *         ?? $next($request);
 */
trait ChecksOwnership
{
    /**
     * The id of the logged-in user's own doctor / patient / admin profile.
     * (Like the old inline `Auth::user()->doctor->id`, it fails when the user has no such profile.)
     */
    protected function ownProfileId(UserRoleEnum $role): ?int
    {
        $user = Auth::user();

        return match ($role) {
            UserRoleEnum::ADMIN => $user->admin->id,
            UserRoleEnum::DOCTOR => $user->doctor->id,
            UserRoleEnum::PATIENT => $user->patient->id,
        };
    }

    /**
     * Deny when the logged-in user is a $role and the route parameter $param is not the id of their own profile.
     * Users with another role are not restricted here.
     *
     * @param string|array $message the error message, exactly as error_response() expects it
     */
    protected function denyIfNotOwnRouteId(
        Request $request,
        UserRoleEnum $role,
        string $param,
        string|array $message
    ): ?Response {
        return (Auth::user()->role == $role && $request->route($param) != $this->ownProfileId($role))
            ? error_response($message)
            : null;
    }

    /**
     * Deny when $ownerId (the owner of the requested record) is not the id of the logged-in user's own $role profile.
     *
     * @param string|array $message the error message, exactly as error_response() expects it
     */
    protected function denyIfNotOwner(UserRoleEnum $role, mixed $ownerId, string|array $message): ?Response
    {
        return ($ownerId != $this->ownProfileId($role))
            ? error_response($message)
            : null;
    }
}
