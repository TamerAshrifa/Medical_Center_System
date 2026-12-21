<?php

namespace App\Models;

use App\Enums\UserRoleEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\HasStandardTimestamps;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasStandardTimestamps, SoftDeletes;

    protected $guarded = [
        'id',
        'role'
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime:Y-m-d H:i:s',
            'password' => 'hashed',
            'date_of_birth' => 'datetime:Y-m-d',
            'gender' => 'boolean',
            'role' => UserRoleEnum::class,
        ];
    }

    protected static function booted(): void
    {
        // The photo file is kept while the user is only soft deleted (so a restore brings it back);
        // it is removed together with the row when the user is permanently deleted.
        static::forceDeleted(fn(User $user) => delete_user_photo($user->photo));
    }

    public function patient()
    {
        return $this->hasOne(Patient::class, 'user_id');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id');
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class, 'user_id');
    }

    public static function arrayToUser($userArray): User
    {
        $user = new User();
        $user->fill($userArray);
        return $user;
    }


}
