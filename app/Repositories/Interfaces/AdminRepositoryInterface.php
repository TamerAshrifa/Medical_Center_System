<?php

namespace App\Repositories\Interfaces;

use App\Models\Admin;

interface AdminRepositoryInterface extends RepositoryInterface
{
    public function search(string $searchWord);
}
