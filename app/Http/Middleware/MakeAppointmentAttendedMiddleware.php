<?php

namespace App\Http\Middleware;

use App\Models\Appointment;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRoleEnum;
use App\Traits\ChecksOwnership;

class MakeAppointmentAttendedMiddleware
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
            UserRoleEnum::DOCTOR,
            Appointment::where('id', $request->route('id'))->valueOrFail('doctor_id'),
            'Doctors can\'t modify other doctors\' appointments'
        ) ?? $next($request);
    }
}
