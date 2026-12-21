<?php

namespace App\Repositories;

use App\DTOs\User\UserDTOUpdate;
use App\Models\User;
use App\DTOs\User\UserDTO;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\Traits\UpdatesOnlyWhenDirty;
use App\Models\Otp;
use Illuminate\Support\Facades\DB;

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

    /**
     * Soft deletes the user: the row and the photo file are kept, so the history that refers to
     * the user stays readable and the account can be restored. Logging in is blocked because the
     * soft-delete scope hides the user; its tokens and pending OTPs are revoked so that a later
     * restore doesn't bring old credentials back to life.
     */
    public function deleteByObject(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            if (!$user->delete())
                return false;

            $user->tokens()->delete();
            Otp::where('user_id', $user->id)->delete();

            return true;
        });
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
