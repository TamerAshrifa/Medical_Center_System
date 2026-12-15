<?php

namespace App\Traits;

use App\Enums\UserRoleEnum;
use Illuminate\Database\Eloquent\Builder;

/**
 * For the repositories of the models that belong to a user (Doctor, Patient, Admin).
 */
trait SearchesUsersByFirstName
{
    /**
     * Restrict the query to the records whose user has the given role and a first name containing
     * $searchWord, and eager-load that user's name.
     */
    protected function searchByUserFirstName(Builder $query, UserRoleEnum $role, string $searchWord): Builder
    {
        return $query
            ->with('user:id,first_name,last_name')
            ->whereHas('user', function ($q) use ($role, $searchWord) {
                $q->where('role', $role->value)
                    ->where('first_name', 'LIKE', "%$searchWord%");
            });
    }
}
