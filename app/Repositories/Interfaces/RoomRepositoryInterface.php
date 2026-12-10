<?php

namespace App\Repositories\Interfaces;

interface RoomRepositoryInterface extends RepositoryInterface
{
    public function paginate(int $perPage = 10);
}
