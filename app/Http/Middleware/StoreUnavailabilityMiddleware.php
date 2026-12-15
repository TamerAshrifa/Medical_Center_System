<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\ChecksOwnership;

class StoreUnavailabilityMiddleware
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
            'maker_id',
            'Doctors can\'t make unavailabilities for other doctors'
        ) ?? $next($request);
    }
}
