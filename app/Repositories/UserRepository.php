<?php

namespace App\Repositories;

use App\DTOs\User\UserDTOUpdate;
use App\Models\User;
use App\DTOs\User\UserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Storage;

class UserRepository extends Repository implements UserRepositoryInterface
{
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
            if ($photo)
                Storage::disk('public')->delete($photo);
            return true;
        }
        return false;
    }
    public function update(int $id, UserDTOUpdate $dto): bool
    {
        $user = User::findOrFail($id);
        $user->fill($dto->toArray());

        if (!$user->isDirty())
            return true;

        return $user->save();
    }
    public function searchForNonRoledUser(string $searchWord)
    {
        return User::query()
            ->where('role', null)
            ->where('first_name', 'LIKE', "%$searchWord%")
            ->get();
    }
}
