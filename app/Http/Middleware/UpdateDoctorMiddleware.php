<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRoleEnum;
use App\Traits\ChecksOwnership;

class UpdateDoctorMiddleware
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
            $request->route('doctor_id'),
            'Doctors can\'t update other doctors information'
        ) ?? $next($request);
    }
}
