<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasStandardTimestamps;

class ExceptionLog extends Model
{
    use HasStandardTimestamps;

    protected $guarded = [
        "id",
    ];
}
