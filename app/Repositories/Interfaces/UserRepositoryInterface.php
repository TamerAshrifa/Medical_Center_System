<?php

namespace App\Repositories\Interfaces;

use App\DTOs\User\UserDTOUpdate;
use App\Models\User;
use App\DTOs\User\UserDTO;

interface UserRepositoryInterface extends RepositoryInterface
{
    public function create(UserDTO $dto, $emailVerifiedAt = null): User;
    public function deleteByObject(User $user): bool;
    public function update(int $id, UserDTOUpdate $dto): bool;
    public function searchForNonRoledUser(string $searchWord);

}
