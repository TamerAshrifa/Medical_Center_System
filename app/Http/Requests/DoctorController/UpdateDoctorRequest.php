<?php

namespace App\Http\Requests\DoctorController;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'room_id' => [
                'sometimes',
                'integer',
                'exists:rooms,id',
                Rule::unique('doctors', 'room_id')->ignore($this->route('doctor_id'))
            ],
            'appointment_duration' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
