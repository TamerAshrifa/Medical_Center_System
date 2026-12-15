<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\ChecksOwnership;

class PaginateDoctorUnavailabilitiesMiddleware
{
    use ChecksOwnership;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $this->denyIfNotOwnRouteId(
            $request,
            UserRoleEnum::DOCTOR,
            'doctor_id',
            'Doctors can\'t see other doctors\' unavailabilities'
        ) ?? $next($request);
    }
}
