<?php

namespace App\Repositories;

use App\Enums\UserRoleEnum;
use App\Models\Admin;
use App\Repositories\Interfaces\AdminRepositoryInterface;
use App\Traits\SearchesUsersByFirstName;

class AdminRepository extends Repository implements AdminRepositoryInterface
{
    use SearchesUsersByFirstName;

    public function search(string $searchWord)
    {
        return $this->searchByUserFirstName(Admin::query(), UserRoleEnum::ADMIN, $searchWord)
            ->get();
    }

}