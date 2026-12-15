<?php

namespace App\Traits;

use App\Enums\UserRoleEnum;
use App\GeneralClasses\Response;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * For the services that turn a role-less user into a doctor / admin / patient.
 */
trait AssignsUserRole
{
    /**
     * Refuse (409) to give a role to a user that already has one.
     *
     * @return Response|null the failure response, or null when the user has no role yet
     */
    protected function failIfUserHasRole(User $user): ?Response
    {
        return ($user->role != null) ?
            fail('User is already a ' . $user->role->value . ', it can\'t be modified', 409) :
            null;
    }

    /**
     * Give the user the role and create the matching profile record (Doctor, Admin, Patient...)
     * in a single transaction.
     *
     * @param Closure(): Model $createProfile creates and returns the profile record
     * @return Model the created profile
     */
    protected function assignRole(User $user, UserRoleEnum $role, Closure $createProfile): Model
    {
        return DB::transaction(function () use ($user, $role, $createProfile) {
            $user->role = $role;
            $user->save();

            return $createProfile();
        });
    }
}
