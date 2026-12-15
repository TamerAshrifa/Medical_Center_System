<?php

namespace App\Http\Requests\AuthController;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HasUserProfileRules;

class RegisterRequest extends FormRequest
{
    use HasUserProfileRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->newUserRules();
    }
}
