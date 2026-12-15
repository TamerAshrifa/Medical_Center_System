<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use App\Models\Appointment;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\ChecksOwnership;

class CancelAppointmentMiddleware
{
    use ChecksOwnership;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $this->denyIfNotOwner(
            UserRoleEnum::PATIENT,
            Appointment::where('id', $request->route('id'))->valueOrFail('patient_id'),
            'Patients can\'t cancel other patients\' appointments'
        ) ?? $next($request);
    }
}
