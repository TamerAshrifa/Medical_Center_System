<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\OtpTypeEnum;
use App\Traits\HasStandardTimestamps;

class Otp extends Model
{
    use HasStandardTimestamps;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => OtpTypeEnum::class,
        ];
    }

}
