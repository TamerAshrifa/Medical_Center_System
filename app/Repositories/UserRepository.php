<?php

namespace App\Repositories;

use App\DTOs\User\UserDTOUpdate;
use App\Models\User;
use App\DTOs\User\UserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\Traits\UpdatesOnlyWhenDirty;

class UserRepository extends Repository implements UserRepositoryInterface
{
    use UpdatesOnlyWhenDirty;

    public function create(UserDTO $dto, $emailVerifiedAt = null): User
    {
        $userData = $dto->toArray();
        $userData['email_verified_at'] = $emailVerifiedAt;
        $userData['password'] = Hash::make($userData['password']);
        return User::create($userData);
    }

    public function deleteByObject(User $user): bool
    {
        $photo = $user->photo;
        if ($user->delete()) {
            delete_user_photo($photo);
            return true;
        }
        return false;
    }
    public function update(int $id, UserDTOUpdate $dto): bool
    {
        $user = User::findOrFail($id);

        return $this->saveIfDirty($user, $dto->toArray());
    }
    public function searchForNonRoledUser(string $searchWord)
    {
        return User::query()
            ->where('role', null)
            ->where('first_name', 'LIKE', "%$searchWord%")
            ->get();
    }
}
