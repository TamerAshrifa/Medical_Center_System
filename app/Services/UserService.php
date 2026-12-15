<?php

namespace App\Services;

use App\DTOs\User\UserDTO;
use App\DTOs\User\UserDTOUpdate;
use App\GeneralClasses\Response;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserService extends Service
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
    ) {
        parent::__construct();
    }

    public function paginate(): Response
    {
        $records = User::orderBy('created_at', 'desc')->paginate($this->perPage);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function create(UserDTO $dto): Response
    {
        return ok('User added successfully', $this->userRepository->create($dto, now()), 201);
    }
    public function show(int $id): Response
    {
        return ok(null, User::findOrFail($id));
    }
    public function update(int $id, UserDTOUpdate $userDTO): Response
    {
        return !$this->userRepository->update($id, $userDTO)
            ? ok('Failed to updated user, please try again')
            : ok('User updated successfully');
    }
    public function delete(int $id): Response
    {
        return $this->userRepository->deleteByObject(User::findOrFail($id))
            ? ok(null, null, 204)
            : fail('Failed to delete user, please try again', 500);
    }
    public function searchForNonRoledUser(string $searchWord): Response
    {
        return ok(null, $this->userRepository->searchForNonRoledUser($searchWord));
    }
}