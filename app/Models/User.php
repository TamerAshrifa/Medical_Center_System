<?php

namespace App\Models;

use App\Enums\UserRoleEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\HasStandardTimestamps;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasStandardTimestamps;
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
